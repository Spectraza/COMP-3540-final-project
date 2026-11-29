<?php

session_start();

require_once '../core/Database.php';
require_once '../core/Router.php';

require_once '../models/User.php';
require_once '../models/Member.php';

require_once '../controllers/AuthController.php';
require_once '../controllers/DashboardController.php';
require_once '../controllers/MemberController.php';

require_once '../models/Event.php';
require_once '../controllers/EventController.php';

$router = new Router();

//Authentication routes
$router->get('login', AuthController::class, 'showLogin');
$router->post('login', AuthController::class, 'authenticate');
$router->get('logout', AuthController::class, 'logout');

//Dashboard route
$router->get('dashboard', DashboardController::class, 'index');


//Admin, member & user routes
$router->get('members', MemberController::class, 'index');
$router->post('createMember', MemberController::class, 'create');
$router->post('updateMember', MemberController::class, 'update');
$router->post('deleteMember', MemberController::class, 'delete');

$router->post('changePassword', DashboardController::class, 'changePassword');

//Event routes
$router->get('events', EventController::class, 'index');
$router->post('createEvent', EventController::class, 'create');
$router->post('joinEvent', EventController::class, 'join');
$router->post('leaveEvent', EventController::class, 'leave');
$router->post('deleteEvent', EventController::class, 'delete');


$router->dispatch();