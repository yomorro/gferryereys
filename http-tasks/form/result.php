<?php
header('Content-Type: text/html; charset=utf-8');

$name = isset($_GET['name']) ? trim($_GET['name']) : '';
$city = isset($_GET['city']) ? trim($_GET['city']) : '';

if ($name === '' || $city === '') {
    echo 'Заполните имя и город. <a href="index.php">Вернуться к форме</a>';
} else {
    $name = $name;
    $city = $city;
    echo "$name, ваш город — $city";
}