<?php
// Set error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Use absolute paths based on the script location
define('PROJECT_ROOT', dirname(__DIR__));
require_once PROJECT_ROOT . '/vendor/autoload.php';

// Simple router
$request_uri = $_SERVER['REQUEST_URI'];
$public_dir = dirname($_SERVER['SCRIPT_NAME']);
$path = parse_url($request_uri, PHP_URL_PATH);

// Remove public directory path from the request path if it exists
if (strpos($path, $public_dir) === 0) {
    $path = substr($path, strlen($public_dir));
}
$path = '/' . ltrim($path, '/');

// Serve static files directly
if (preg_match('/\.(css|js|png|jpg|jpeg|gif|ico|svg)$/', $path)) {
    $file_path = __DIR__ . $path;
    if (file_exists($file_path)) {
        $mime_types = [
            'css' => 'text/css',
            'js' => 'application/javascript',
            'png' => 'image/png',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'gif' => 'image/gif',
            'ico' => 'image/x-icon',
            'svg' => 'image/svg+xml'
        ];
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        if (isset($mime_types[$ext])) {
            header('Content-Type: ' . $mime_types[$ext]);
        }
        readfile($file_path);
        exit;
    }
    // If file doesn't exist, continue to 404 handling
}

try {
    $loader = new \Twig\Loader\FilesystemLoader(PROJECT_ROOT . '/templates');
    $twig = new \Twig\Environment($loader, [
        'debug' => true,
        'cache' => false
    ]);

    // Add the asset function
    $twig->addFunction(new \Twig\TwigFunction('asset', function ($path) {
        return '/' . ltrim($path, '/');
    }));

    // Route handling
    switch ($path) {
        case '/':
        case '/home':
            echo $twig->render('home.twig', ['title' => 'Home Page']);
            break;
        case '/login':
            echo $twig->render('login.twig', ['title' => 'Login']);
            break;
        case '/dashboard':
            echo $twig->render('dashboard.twig', ['title' => 'Dashboard']);
            break;
        case '/ticketportal':
            echo $twig->render('ticket_portal.twig', ['title' => 'Ticket Management Portal']);
            break;
        default:
            http_response_code(404);
            echo $twig->render('base.html.twig', [
                'title' => '404 Not Found',
                'content' => 'Sorry, the page you are looking for could not be found.'
            ]);
    }
} catch (\Exception $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo '<h1>Error</h1>';
    echo '<p>Sorry, something went wrong. Please try again later.</p>';
    if (ini_get('display_errors')) {
        echo '<pre>' . $e->getMessage() . '</pre>';
    }
}
