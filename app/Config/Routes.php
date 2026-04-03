<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/chat', 'Chat::index');
$routes->get('/chat/online-users', 'Chat::getOnlineUsers');
$routes->get('/chat/messages', 'Chat::getMessages');
$routes->post('/chat/send-message', 'Chat::sendMessage');
$routes->post('/chat/update-status', 'Chat::updateOnlineStatus');
$routes->get('/logout', 'Chat::logout');
