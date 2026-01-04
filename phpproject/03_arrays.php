<?php


$people = array('joe', 'Jeremy', 'Sara');
$ids = [23, 55, 12];
$cars = ['Honda', 'Toyota', 'Ford'];
$cars[3] = 'Chevy';
$cars[] = 'BMW';

$people = array('joe' => 35, 'Jeremy' => 22, 'Sara' => 25);
$ids = [22 => 'joe', 44 => 'Jeremy', 63 => 'Sara'];

$cars = array(
  array('Honda', 20, 10),
  array('Toyota', 30, 20),
  array('Ford', 23, 12),
);

echo $cars[1][2];
echo '<br>';

$person = array(
  'first_name' => 'joe',
  'last_name' => 'Joonguini',
  'email' => 'joe@gmail.com',
);

echo $person['first_name'];
echo '<br>';


$person2 = [
  'first_name' => 'joe',
  'last_name' => 'Joonguini',
  'email' => 'joe@gmail.com',
];

echo $person2['first_name'];
echo '<br>';


$people = array(
  array(
    'first_name' => 'joe',
    'last_name' => 'Joonguini',
    'email' => 'joe@gmail.com',
  ),
  array(
    'first_name' => 'Jeremy',
    'last_name' => 'McPeak',
    'email' => 'jeremy@gmail.com',
  ),
  array(
    'first_name' => 'Sara',
    'last_name' => 'Jones',
    'email' => 'sara@gmail.com',
  ),
);

echo $people[1]['email'];
echo '<br>';


$jsonobj = '{"first_name":"joe","last_name": "Joonguini","email":"joe@gmail.com"}';
$obj = json_decode($jsonobj);
echo $obj->first_name;
echo '<br>';

$arr = array('first_name' => 'joe', 'last_name' => 'Joonguini', 'email' => 'joe@gmail.com');
$json = json_encode($arr);
echo $json;
echo '<br>';


$fruits = array('apple', 'orange', 'pear');


echo count($fruits);
echo '<br>';


var_dump(in_array('apple', $fruits));
echo '<br>';


$fruits[] = 'grape';
array_push($fruits, 'blueberry', 'strawberry');
array_unshift($fruits, 'mango');


array_pop($fruits);
array_shift($fruits);
unset($fruits[2]);


$chunked_array = array_chunk($fruits, 2);
print_r($chunked_array);
echo '<br>';


$arr1 = [1, 2, 3];
$arr2 = [4, 5, 6];
$arr3 = array_merge($arr1, $arr2);
print_r($arr3);
echo '<br>';

$arr4 = [...$arr1, ...$arr2];
print_r($arr4);
echo '<br>';

$a = ['green', 'red', 'yellow'];
$b = ['avocado', 'apple', 'banana'];
$c = array_combine($a, $b);
print_r($c);
echo '<br>';


$keys = array_keys($c);
print_r($keys);
echo '<br>';


$values = array_values($c);
print_r($values);
echo '<br>';

$flipped = array_flip($c);
print_r($flipped);
echo '<br>';

$numbers = range(1, 20);
print_r($numbers);
echo '<br>';


$newNumbers = array_map(function($number) {
  return "Number ${number}";
}, $numbers);
print_r($newNumbers);
echo '<br>';


$lessThan10 = array_filter($numbers, fn($number) => $number <= 10);
print_r($lessThan10);
echo '<br>';


$sum = array_reduce($numbers, fn($carry, $number) => $carry + $number);
echo $sum;
echo '<br>';
?>