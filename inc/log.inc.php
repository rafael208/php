<?php
// Текущая временная метка
$dt = time();
// Запрошенная страница
$page = $_SERVER['REQUEST_URI'];
// Страница, с которой пришёл посетитель
$ref = $_SERVER['HTTP_REFERER'] ?? '';
// Одна строка журнала: время|страница|откуда пришёл
$path = "$dt|$page|$ref\n";
// Дописываем строку в файл журнала
file_put_contents('log/' . PATH_LOG, $path, FILE_APPEND | LOCK_EX);
?>
