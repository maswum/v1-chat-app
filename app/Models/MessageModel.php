<?php

namespace App\Models;

use CodeIgniter\Model;

class MessageModel extends Model
{
    protected $table = 'messages';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['sender_uuid', 'receiver_uuid', 'message', 'is_read'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Validation
    protected $validationRules = [
        'sender_uuid' => 'required|max_length[36]',
        'receiver_uuid' => 'required|max_length[36]',
        'message' => 'required|max_length[1000]',
    ];

    protected $validationMessages = [
        'sender_uuid' => [
            'required' => 'Sender UUID is required',
            'max_length' => 'Sender UUID cannot exceed 36 characters',
        ],
        'receiver_uuid' => [
            'required' => 'Receiver UUID is required',
            'max_length' => 'Receiver UUID cannot exceed 36 characters',
        ],
        'message' => [
            'required' => 'Message content is required',
            'max_length' => 'Message cannot exceed 1000 characters',
        ],
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    /**
     * Get conversation between two users
     */
    public function getConversation(string $user1Uuid, string $user2Uuid, int $limit = 50): array
    {
        $query = $this->groupStart()
            ->where('sender_uuid', $user1Uuid)
            ->where('receiver_uuid', $user2Uuid)
            ->groupEnd()
            ->orGroupStart()
            ->where('sender_uuid', $user2Uuid)
            ->where('receiver_uuid', $user1Uuid)
            ->groupEnd()
            ->orderBy('created_at', 'ASC')
            ->limit($limit);

        $result = $query->findAll();

        // Debug logging
        log_message('debug', 'Query result for conversation between ' . $user1Uuid . ' and ' . $user2Uuid . ': ' . json_encode($result));

        return $result;
    }

    /**
     * Get unread messages for a user
     */
    public function getUnreadMessages(string $userUuid): array
    {
        return $this->where('receiver_uuid', $userUuid)
            ->where('is_read', 0)
            ->findAll();
    }

    /**
     * Mark messages as read
     */
    public function markAsRead(string $senderUuid, string $receiverUuid): bool
    {
        return $this->where('sender_uuid', $senderUuid)
            ->where('receiver_uuid', $receiverUuid)
            ->where('is_read', 0)
            ->set(['is_read' => 1])
            ->update();
    }

    /**
     * Get recent conversations for a user
     */
    public function getRecentConversations(string $userUuid, int $limit = 10): array
    {
        $subQuery = $this->db->table('messages')
            ->select('CASE WHEN sender_uuid = ? THEN receiver_uuid ELSE sender_uuid END as other_user, MAX(created_at) as last_message_time', false)
            ->where('sender_uuid', $userUuid)
            ->orWhere('receiver_uuid', $userUuid)
            ->groupBy('CASE WHEN sender_uuid = ? THEN receiver_uuid ELSE sender_uuid END', false)
            ->orderBy('last_message_time', 'DESC')
            ->limit($limit)
            ->getCompiledSelect();

        return $this->db->query($subQuery, [$userUuid, $userUuid])->getResultArray();
    }
}
