<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    app_json(array('success' => false, 'message' => 'Método não permitido.'), 405);
}

$csrf = isset($_POST['csrf_token']) ? (string) $_POST['csrf_token'] : '';
if (empty($_SESSION['mp3_csrf']) || !hash_equals((string) $_SESSION['mp3_csrf'], $csrf)) {
    app_json(array('success' => false, 'message' => 'Sessão expirada. Atualize a página e tente novamente.'), 403);
}

if (UPLOAD_PASSWORD !== '') {
    $providedPassword = isset($_POST['upload_password']) ? (string) $_POST['upload_password'] : '';
    if (!hash_equals(UPLOAD_PASSWORD, $providedPassword)) {
        app_json(array('success' => false, 'message' => 'Chave de envio incorreta.'), 403);
    }
}

if (!is_dir(UPLOAD_DIR) && !@mkdir(UPLOAD_DIR, 0755, true)) {
    app_json(array('success' => false, 'message' => 'Não foi possível criar a pasta upload.'), 500);
}
if (!is_writable(UPLOAD_DIR)) {
    app_json(array('success' => false, 'message' => 'A pasta upload não permite gravação. Ajuste a permissão da pasta na hospedagem.'), 500);
}

if (!isset($_FILES['music'])) {
    $message = !empty($_SERVER['CONTENT_LENGTH']) ? 'O envio excedeu o limite permitido pela hospedagem. Aumente post_max_size e upload_max_filesize no PHP.' : 'Selecione pelo menos um arquivo MP3.';
    app_json(array('success' => false, 'message' => $message), 400);
}

$files = $_FILES['music'];
$names = isset($files['name']) && is_array($files['name']) ? $files['name'] : array();
$successNames = array();
$errors = array();

foreach ($names as $index => $originalName) {
    $errorCode = isset($files['error'][$index]) ? (int) $files['error'][$index] : UPLOAD_ERR_NO_FILE;
    if ($errorCode !== UPLOAD_ERR_OK) {
        $errorText = 'Falha no envio de ' . (string) $originalName . '.';
        if ($errorCode === UPLOAD_ERR_INI_SIZE || $errorCode === UPLOAD_ERR_FORM_SIZE) {
            $errorText = (string) $originalName . ': arquivo maior que o limite de upload do servidor.';
        } elseif ($errorCode === UPLOAD_ERR_NO_FILE) {
            continue;
        } elseif ($errorCode === UPLOAD_ERR_PARTIAL) {
            $errorText = (string) $originalName . ': o arquivo chegou incompleto.';
        }
        $errors[] = $errorText;
        continue;
    }

    $tmpPath = isset($files['tmp_name'][$index]) ? $files['tmp_name'][$index] : '';
    $fileSize = isset($files['size'][$index]) ? (int) $files['size'][$index] : 0;
    if (!$tmpPath || !is_uploaded_file($tmpPath)) {
        $errors[] = (string) $originalName . ': arquivo temporário inválido.';
        continue;
    }
    if ($fileSize <= 0) {
        $errors[] = (string) $originalName . ': arquivo vazio ou inválido.';
        continue;
    }
    if ($fileSize > MAX_UPLOAD_BYTES) {
        $errors[] = (string) $originalName . ': excede o limite de ' . MAX_UPLOAD_MB . ' MB.';
        continue;
    }

    $safeName = app_clean_filename($originalName);
    if ($safeName === false) {
        $errors[] = (string) $originalName . ': somente arquivos .mp3 são aceitos.';
        continue;
    }

    $mimeType = 'application/octet-stream';
    if (function_exists('finfo_open')) {
        $finfo = @finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo) {
            $detected = @finfo_file($finfo, $tmpPath);
            if (is_string($detected) && $detected !== '') {
                $mimeType = $detected;
            }
            finfo_close($finfo);
        }
    }
    if (!app_looks_like_mp3($tmpPath, $mimeType)) {
        $errors[] = (string) $originalName . ': o conteúdo não parece ser um áudio MP3 válido.';
        continue;
    }

    $stem = pathinfo($safeName, PATHINFO_FILENAME);
    $targetName = $safeName;
    $counter = 2;
    while (file_exists(UPLOAD_DIR . DIRECTORY_SEPARATOR . $targetName)) {
        $targetName = $stem . ' (' . $counter . ').mp3';
        $counter++;
    }

    $destination = UPLOAD_DIR . DIRECTORY_SEPARATOR . $targetName;
    if (!@move_uploaded_file($tmpPath, $destination)) {
        $errors[] = (string) $originalName . ': não foi possível salvar na pasta upload.';
        continue;
    }
    @chmod($destination, 0644);
    $successNames[] = $targetName;
}

if (count($successNames) === 0) {
    app_json(array(
        'success' => false,
        'message' => count($errors) ? implode(' ', $errors) : 'Nenhum arquivo válido foi enviado.',
    ), 400);
}

$message = count($successNames) . (count($successNames) === 1 ? ' música enviada com sucesso.' : ' músicas enviadas com sucesso.');
if (count($errors)) {
    $message .= ' Alguns arquivos não foram enviados: ' . implode(' ', $errors);
}
app_json(array(
    'success' => true,
    'message' => $message,
    'uploaded' => $successNames,
    'songs' => app_list_songs(),
));
