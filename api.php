<?php
require_once __DIR__ . '/config.php';
app_json(array(
    'success' => true,
    'songs' => app_list_songs(),
));
