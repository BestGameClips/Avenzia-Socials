<?php

if (PHP_SAPI !== 'cli') {
    exit(1);
}

$directory = $argv[1] ?? getcwd();
$target = rtrim($directory, '/\\').'/.env';
$source = $target.'.example';
if (! is_file($source) || is_file($target)) {
    fwrite(STDERR, "Un .env.example est requis et aucun .env existant ne sera écrasé.\n");
    exit(1);
}
umask(0077);
$secret = bin2hex(random_bytes(32));
$key = base64_encode(random_bytes(32));
$content = str_replace(
    ["APP_KEY=\n", "AVENZIA_SETUP_TOKEN=\n"],
    ["APP_KEY=base64:$key\n", "AVENZIA_SETUP_TOKEN=$secret\n"],
    file_get_contents($source),
);
$stream = fopen($target, 'x');
if (! $stream || fwrite($stream, $content) !== strlen($content)) {
    fwrite(STDERR, "Impossible d’écrire .env.\n");
    exit(1);
}
fclose($stream);
fwrite(STDOUT, "Le jeton est disponible dans AVENZIA_SETUP_TOKEN du fichier .env.\n");
