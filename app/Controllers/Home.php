<?php

namespace App\Controllers;

use App\Models\UserModel;

class Home extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        // Generate unique user ID
        $uuid = $this->userModel->generateUuid();

        // Create user record
        $this->userModel->insert([
            'uuid' => $uuid,
            'is_online' => 1,
        ]);

        // Store user UUID in session
        session()->set('user_uuid', $uuid);

        // Debug logging
        log_message('debug', 'Created user with UUID: ' . $uuid);
        log_message('debug', 'Session user_uuid set to: ' . session()->get('user_uuid'));

        // Redirect to chat page
        return redirect()->to('/chat');
    }
}
