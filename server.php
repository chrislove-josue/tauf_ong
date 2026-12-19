<?php

/*
 * Routeur utilisé par `php artisan serve` (laravel 11+).
 *
 * En plus du routage Laravel standard, il refuse toute exécution de code PHP
 * depuis le disque public /medias et toute tentative de traversée de chemin.
 */

$publicPath = getcwd();
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';

// Décoder les séquences percent-encodées, y compris sur deux niveaux.
for ($i = 0; $i < 3; $i++) {
    $decoded = rawurldecode($uri);
    if ($decoded === $uri) {
        break;
    }

    $uri = $decoded;
}

$deny = static function (): never {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    echo "Accès interdit.\n";
    exit;
};

// Ni traversée de répertoire, ni séparateur Windows dans l'URL.
if (str_contains($uri, '\\') || preg_match('#(?:^|/)\.\.(?:/|$)#', $uri)) {
    $deny();
}

// Le dossier /medias ne doit jamais exécuter de PHP (défense en profondeur).
if (preg_match('#^/medias/.*\.(?:php\d*|phtml|phar)(?:/|$)#i', $uri)) {
    $deny();
}

if ($uri !== '/' && file_exists($publicPath.$uri)) {
    return false;
}

require_once $publicPath.'/index.php';
