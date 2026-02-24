<?php
// download.php

// 1. Получаем имя файла из GET-параметра
if (!isset($_GET['file'])) {
    die('Ошибка: не указан файл для скачивания.');
}

$filename = basename($_GET['file']); // защита от directory traversal
$filepath = 'files/' . $filename;

// 2. Проверяем, существует ли файл
if (!file_exists($filepath)) {
    die('Ошибка: файл не найден.');
}

// 3. Получаем IP-адрес клиента
$client_ip = $_SERVER['REMOTE_ADDR'];

// 4. Формируем строку для записи в лог
$log_entry = sprintf(
    "%s;%s;%s\n",
    $filename,
    date('Y-m-d H:i:s'),
    $client_ip
);

// 5. Записываем в лог-файл (файл откроется или создастся автоматически)
$logfile = 'log.txt';
file_put_contents($logfile, $log_entry, FILE_APPEND | LOCK_EX);

// 6. Выполняем редирект на файл для скачивания
header('Location: ' . $filepath);
exit;