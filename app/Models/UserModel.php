<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['uuid', 'username', 'is_online', 'last_seen'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Validation
    protected $validationRules = [
        'uuid' => 'required|is_unique[users.uuid]|max_length[36]',
    ];

    protected $validationMessages = [
        'uuid' => [
            'required' => 'UUID is required',
            'is_unique' => 'UUID must be unique',
            'max_length' => 'UUID cannot exceed 36 characters',
        ],
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = [];
    protected $afterInsert = [];
    protected $beforeUpdate = [];
    protected $afterUpdate = [];
    protected $afterFind = [];
    protected $afterDelete = [];

    /**
     * Generate a unique UUID for a new user
     */
    public function generateUuid(): string
    {
        do {
            $uuid = $this->generateRandomUuid();
        } while ($this->where('uuid', $uuid)->first());

        return $uuid;
    }

    /**
     * Generate a random UUID v4
     */
    private function generateRandomUuid(): string
    {
        return sprintf(
            '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff)
        );
    }

    /**
     * Get online users except current user
     */
    public function getOnlineUsers(string $excludeUuid = null): array
    {
        $query = $this->where('is_online', 1);

        if ($excludeUuid) {
            $query->where('uuid !=', $excludeUuid);
        }

        return $query->findAll();
    }

    /**
     * Update user's online status
     */
    public function updateOnlineStatus(string $uuid, bool $isOnline): bool
    {
        return $this->where('uuid', $uuid)
            ->set(['is_online' => $isOnline, 'last_seen' => date('Y-m-d H:i:s')])
            ->update();
    }
}
