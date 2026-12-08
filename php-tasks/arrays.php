//Задание 1
<?php
$languages = ['PHP', 'JavaScript', 'Python'];
echo $languages[1]; 
echo "<br>";

print_r($languages); 
?>

//Задание 2
<?php
$animals = ['кот', 'собака', 'попугай'];

$animals[1] = 'свинка';
$animals[] = 'хомяк';

print_r($animals);
?>

//Задание 3
<?php
$months = ['январь', 'февраль', 'март', 'апрель'];

unset($months[3]); 

print_r($months);
?>

//Задание 4
<?php
$book = [
    'title' => 'Капитанская дочка',
    'author' => 'А. С. Пушкин',
    'pages' => 192
];

print_r($book);
?>

//Задание 4
<?php
$car = [
    'brand' => 'Toyota',
    'model' => 'Camry'
];

print_r($car);
?>
