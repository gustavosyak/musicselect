<?php
/**
 * Configurações do MP3 Vault.
 * Compatível com PHP 7.4 ou superior.
 */
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

define('APP_NAME', 'MP3 Vault');
define('UPLOAD_DIR', __DIR__ . DIRECTORY_SEPARATOR . 'upload');
define('MAX_UPLOAD_MB', 100); // Limite por arquivo dentro do sistema.
define('UPLOAD_PASSWORD', ''); // Opcional: defina uma senha para proteger os envios. Vazio = envio público.

define('MAX_UPLOAD_BYTES', MAX_UPLOAD_MB * 1024 * 1024);

if (!is_dir(UPLOAD_DIR)) {
    @mkdir(UPLOAD_DIR, 0755, true);
}

function app_json($data, $statusCode = 200)
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function app_base_url()
{
    $https = (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);
    $scheme = $https ? 'https' : 'http';
    $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
    $scriptName = isset($_SERVER['SCRIPT_NAME']) ? str_replace('\\', '/', $_SERVER['SCRIPT_NAME']) : '/index.php';
    $directory = rtrim(str_replace('\\', '/', dirname($scriptName)), '/.');
    if ($directory === '/') {
        $directory = '';
    }
    return $scheme . '://' . $host . $directory;
}

function app_list_songs()
{
    $songs = array();
    if (!is_dir(UPLOAD_DIR)) {
        return $songs;
    }

    $items = @scandir(UPLOAD_DIR);
    if (!is_array($items)) {
        return $songs;
    }

    foreach ($items as $filename) {
        if ($filename === '.' || $filename === '..') {
            continue;
        }
        $fullPath = UPLOAD_DIR . DIRECTORY_SEPARATOR . $filename;
        if (is_link($fullPath) || !is_file($fullPath)) {
            continue;
        }
        if (strtolower(pathinfo($filename, PATHINFO_EXTENSION)) !== 'mp3') {
            continue;
        }

        $songs[] = array(
            'name' => $filename,
            'url' => app_base_url() . '/upload/' . rawurlencode($filename),
            'size' => (int) @filesize($fullPath),
            'modified' => (int) @filemtime($fullPath),
        );
    }

    usort($songs, function ($a, $b) {
        return $b['modified'] <=> $a['modified'];
    });
    return $songs;
}

function app_clean_filename($originalName)
{
    $name = str_replace('\\', '/', (string) $originalName);
    $name = basename($name);
    $name = preg_replace('/[\x00-\x1F\x7F]/u', '', $name);
    if (!is_string($name) || $name === '') {
        $name = 'musica.mp3';
    }

    $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    if ($extension !== 'mp3') {
        return false;
    }

    $stem = pathinfo($name, PATHINFO_FILENAME);
    $stem = preg_replace('/[^\pL\pN ._()\-]/u', '-', $stem);
    if (!is_string($stem)) {
        $stem = 'musica';
    }
    $stem = trim(preg_replace('/\s+/', ' ', $stem), " .\t\n\r\0\x0B");
    if ($stem === '' || $stem === '.' || $stem === '..') {
        $stem = 'musica';
    }
    if (function_exists('mb_substr')) {
        $stem = mb_substr($stem, 0, 110, 'UTF-8');
    } else {
        $stem = substr($stem, 0, 110);
    }
    return $stem . '.mp3';
}

function app_looks_like_mp3($filePath, $mimeType)
{
    if (in_array(strtolower((string) $mimeType), array('audio/mpeg', 'audio/mp3', 'audio/x-mpeg', 'audio/mpeg3', 'audio/x-mpeg-3'), true)) {
        return true;
    }

    $handle = @fopen($filePath, 'rb');
    if (!$handle) {
        return false;
    }
    $data = fread($handle, 4096);
    fclose($handle);
    if (!is_string($data) || $data === '') {
        return false;
    }

    if (substr($data, 0, 3) === 'ID3') {
        return true;
    }

    // Procura um cabeçalho MPEG válido no início do arquivo (com ou sem metadados).
    $length = strlen($data);
    for ($i = 0; $i < $length - 1; $i++) {
        $first = ord($data[$i]);
        $second = ord($data[$i + 1]);
        if ($first === 255 && ($second & 224) === 224) {
            return true;
        }
    }
    return false;
}
