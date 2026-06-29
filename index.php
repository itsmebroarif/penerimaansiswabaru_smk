<?php
/**
 * Front Controller & Routing System
 */

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load configurations and files
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/StudentModel.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/RegistrationController.php';

// Initialize Database connection
$database = new Database();
$db = $database->getConnection();

// Initialize Controllers
$authController = new AuthController($db);
$registrationController = new RegistrationController($db);

// Parse request route
$page = isset($_GET['page']) ? trim($_GET['page']) : 'dashboard';

// Access Control Rules
$isLoggedIn = isset($_SESSION['user_id']);
$userRole = $isLoggedIn ? $_SESSION['role'] : null;

// Allow registration / login action without logging in
$publicPages = ['login'];

if (!$isLoggedIn && !in_array($page, $publicPages)) {
    // If not logged in, redirect to login page
    header("Location: index.php?page=login");
    exit();
}

if ($isLoggedIn && $page === 'login') {
    // Already logged in, redirect to dashboard
    header("Location: index.php?page=dashboard");
    exit();
}

// Student Role Restrictions
if ($isLoggedIn && $userRole === 'student') {
    $allowedStudentPages = ['dashboard', 'wizard', 'logout'];
    if (!in_array($page, $allowedStudentPages)) {
        header("Location: index.php?page=dashboard");
        exit();
    }
}

// Admin Role Restrictions for specific actions
if ($isLoggedIn && $userRole === 'admin') {
    $allowedAdminPages = ['dashboard', 'wizard', 'majors', 'import', 'logout'];
    if (!in_array($page, $allowedAdminPages)) {
        header("Location: index.php?page=dashboard");
        exit();
    }
}

// Dispatch Route
switch ($page) {
    case 'login':
        $authController->login();
        break;

    case 'logout':
        $authController->logout();
        break;

    case 'dashboard':
        if ($userRole === 'admin') {
            $registrationController->adminDashboard();
        } else {
            $registrationController->studentDashboard();
        }
        break;

    case 'wizard':
        $registrationController->wizard();
        break;

    case 'majors':
        $registrationController->majors();
        break;

    case 'import':
        $registrationController->importSpreadsheet();
        break;

    default:
        header("Location: index.php?page=dashboard");
        exit();
}
