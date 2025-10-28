<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;
use Twig\TwigFunction;

// Tell Twig where to find your .twig templates
$loader = new FilesystemLoader(__DIR__ . '/../templates');
$twig = new Environment($loader, [
    'cache' => false, // Set to 'cache' => __DIR__.'/../cache' in production
]);

// Minimal `asset()` function for templates. Adjust if you have a CDN
// or different public base path in production.
$twig->addFunction(new TwigFunction('asset', function (string $path) {
    // Ensure the path is web-friendly (leading slash)
    return '/' . ltrim($path, '/');
}));

return $twig;
