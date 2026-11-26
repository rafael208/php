<?php
// Посетитель зашёл впервые?
$firstVisit = !isset($_COOKIE['visitCounter']);

// Счётчик посещений: читаем значение из cookie
$visitCounter = $firstVisit ? 0 : (int) $_COOKIE['visitCounter'];

// Дата последнего посещения
$lastVisit = isset($_COOKIE['lastVisit'])
    ? date('d-m-Y H:i:s', (int) $_COOKIE['lastVisit'])
    : '';

// Куки обновляем один раз в день
$newVisit = $firstVisit
    || !isset($_COOKIE['lastVisit'])
    || date('d-m-Y', (int) $_COOKIE['lastVisit']) != date('d-m-Y');

if ($newVisit) {
    $visitCounter++;
    setcookie('visitCounter', $visitCounter, time() + 60 * 60 * 24 * 30);
    setcookie('lastVisit', time(), time() + 60 * 60 * 24 * 30);
}
?>
