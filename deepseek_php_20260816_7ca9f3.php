<?php
// data.php — приёмник и хранитель данных

$dataFile = 'data.txt';

// Если пришёл POST-запрос — сохраняем данные
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['data'])) {
    file_put_contents($dataFile, $_POST['data']);
    echo "OK: Данные сохранены";
    exit;
}

// Если GET-запрос с action=read — отдаём данные
if (isset($_GET['action']) && $_GET['action'] === 'read') {
    if (file_exists($dataFile)) {
        echo file_get_contents($dataFile);
    } else {
        echo "Нет данных";
    }
    exit;
}

// Если просто зашли в браузер — показываем инструкцию
echo "Используй POST с параметром data, или GET?action=read";
?>