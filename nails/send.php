<?php
header('Content-Type: text/html; charset=utf-8');

function field($key) {
    return trim(str_replace(["\r", "\n"], ' ', $_POST[$key] ?? ''));
}

$data = [field('name'), field('phone'), field('service'), field('time')];

if (in_array('', $data, true)) {
    exit('Заполните все поля.');
}

if (!preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/', field('time'))) {
    exit('Проверьте дату.');
}
$line = implode('; ', $data) . "\n";

if (file_put_contents(__DIR__ . '/../zayavki.txt', $line, FILE_APPEND | LOCK_EX) === false) {
    exit('Не удалось сохранить заявку.');
}

echo 'Спасибо, вы записаны на демо!';