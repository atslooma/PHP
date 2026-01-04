<?php

$name = 'joe'; 
$name2 = "joe";

$age = 35;
$negative = -3;

$gpa = 3.7;
$price = 987.23;

$employed = true;
$online = false;

$quanity = null;

$langs = array('JavaScript', 'Ruby', 'Python', 'C#', 'PHP');
$langs2 = ['JavaScript', 'Ruby', 'Python', 'C#'];

$person = new stdClass();
$person->first = 'joe';
$person->email = 'joe@gmail.com';
$person->age = 35;

$file = fopen('sample.txt', 'r');


$firstName = 'joe';
$lastName = 'Smith';
$isOn = true;

define('SITE_NAME', 'Joonguini Programming in the Kitchen');
define('PI', 3.14159);

const STATUS = 'active';

echo SITE_NAME;
echo '<br>';
echo PI;
echo '<br>';
echo STATUS;
echo '<br>';


$firstName = 'joe';
$lastName = 'Smith';
$fullName = $firstName . ' ' . $lastName;
echo $fullName;
echo '<br>';

$fullName2 = "$firstName $lastName";
echo $fullName2;
echo '<br>';

$fullName3 = "{$firstName} {$lastName}";
echo $fullName3;
echo '<br>';

$fullName4 = $firstName;
$fullName4 .= ' ';
$fullName4 .= $lastName;
echo $fullName4;
echo '<br>';


$sentence = "She said \"Hello\" to me.";
echo $sentence;
echo '<br>';

$sentence2 = 'She said "Hello" to me.';
echo $sentence2;
echo '<br>';

$sentence3 = "She said 'Hello' to me.";
echo $sentence3;
echo '<br>';

$sentence4 = 'She said \'Hello\' to me.';
echo $sentence4;
echo '<br>';


var_dump(isset($firstName));
echo '<br>';

var_dump(empty($firstName));
echo '<br>';

echo gettype($firstName);
echo '<br>';

var_dump(is_string($firstName));
echo '<br>';

var_dump(is_int($age));
echo '<br>';

var_dump(is_bool($employed));
echo '<br>';

var_dump(is_array($langs));
echo '<br>';

var_dump(is_object($person));
echo '<br>';

var_dump(is_null($quanity));
echo '<br>';


$globalVar = 'I am global';

function testFunction() {
  $localVar = 'I am local';
  echo $localVar;
  echo '<br>';
  
  global $globalVar;
  echo $globalVar;
  echo '<br>';
}

testFunction();

function testFunction2() {
  echo $GLOBALS['globalVar'];
  echo '<br>';
}

testFunction2();
?>