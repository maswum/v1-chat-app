<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\MessageModel;

class Chat extends BaseController
{
    protected $userModel;
    protected $messageModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->messageModel = new MessageModel();
    }

    public function index()
    {
        $userUuid = session()->get('user_uuid');

        log_message('debug', 'Chat index - Session user_uuid: ' . $userUuid);

        if (!$userUuid) {
            return redirect()->to('/');
        }

        // Get current user
        $currentUser = $this->userModel->where('uuid', $userUuid)->first();

        log_message('debug', 'Current user found: ' . json_encode($currentUser));

        if (!$currentUser) {
            session()->remove('user_uuid');
            return redirect()->to('/');
        }

        // Get online users (excluding current user)
        $onlineUsers = $this->userModel->getOnlineUsers($userUuid);

        log_message('debug', 'Online users count: ' . count($onlineUsers));
        foreach ($onlineUsers as $user) {
            log_message('debug', 'Online user: ' . $user['uuid']);
        }

        log_message('debug', 'Online users: ' . json_encode($onlineUsers));

        // Get recent conversations
        $recentConversations = $this->messageModel->getRecentConversations($userUuid);

        // Get conversation partners from recent conversations
        $conversationUsers = [];
        foreach ($recentConversations as $conversation) {
            $user = $this->userModel->where('uuid', $conversation['other_user'])->first();
            if ($user) {
                $conversationUsers[] = $user;
            }
        }

        return view('chat', [
            'currentUser' => $currentUser,
            'onlineUsers' => $onlineUsers,
            'conversationUsers' => $conversationUsers,
        ]);
    }

    public function getOnlineUsers()
    {
        $userUuid = session()->get('user_uuid');

        if (!$userUuid) {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(401);
        }

        $onlineUsers = $this->userModel->getOnlineUsers($userUuid);

        return $this->response->setJSON(['users' => $onlineUsers]);
    }

    public function getMessages()
    {
        $userUuid = session()->get('user_uuid');
        $otherUserUuid = $this->request->getGet('with');

        if (!$userUuid || !$otherUserUuid) {
            return $this->response->setJSON(['error' => 'Missing parameters'])->setStatusCode(400);
        }

        $messages = $this->messageModel->getConversation($userUuid, $otherUserUuid);

        // Debug: Log the messages
        log_message('debug', 'Messages retrieved: ' . json_encode($messages));
        log_message('debug', 'User UUID: ' . $userUuid);
        log_message('debug', 'Other User UUID: ' . $otherUserUuid);

        // Mark messages as read
        $this->messageModel->markAsRead($otherUserUuid, $userUuid);

        return $this->response->setJSON(['messages' => $messages]);
    }

    public function sendMessage()
    {
        $userUuid = session()->get('user_uuid');

        if (!$userUuid) {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(401);
        }

        $receiverUuid = $this->request->getPost('receiver_uuid');
        $message = trim($this->request->getPost('message'));

        if (!$receiverUuid || !$message) {
            return $this->response->setJSON(['error' => 'Missing parameters'])->setStatusCode(400);
        }

        // Validate receiver exists
        $receiver = $this->userModel->where('uuid', $receiverUuid)->first();
        if (!$receiver) {
            return $this->response->setJSON(['error' => 'Receiver not found'])->setStatusCode(404);
        }

        // Save message
        $messageId = $this->messageModel->insert([
            'sender_uuid' => $userUuid,
            'receiver_uuid' => $receiverUuid,
            'message' => $message,
        ]);

        if (!$messageId) {
            return $this->response->setJSON(['error' => 'Failed to send message'])->setStatusCode(500);
        }

        $newMessage = $this->messageModel->find($messageId);

        return $this->response->setJSON([
            'success' => true,
            'message' => $newMessage
        ]);
    }

    public function updateOnlineStatus()
    {
        $userUuid = session()->get('user_uuid');
        $isOnline = $this->request->getPost('is_online') ? 1 : 0;

        if (!$userUuid) {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(401);
        }

        $updated = $this->userModel->updateOnlineStatus($userUuid, $isOnline);

        return $this->response->setJSON(['success' => $updated]);
    }

    public function logout()
    {
        $userUuid = session()->get('user_uuid');

        if ($userUuid) {
            // Mark user as offline
            $this->userModel->updateOnlineStatus($userUuid, false);
        }

        session()->destroy();
        return redirect()->to('/');
    }
}
