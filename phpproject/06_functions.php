<?php


function registerUser()
{
  echo 'User registered';
}


registerUser();


function registerUser2($username)
{
  echo "User {$username} has been registered!";
}

registerUser2('joe');

function add($num1, $num2)
{
  return $num1 + $num2;
}

$sum = add(5, 5);
echo $sum;

function subtract($num1, $num2 = 10)
{
  return $num1 - $num2;
}

echo subtract(10);
echo subtract(10, 5);

$add = function ($num1, $num2) {
  return $num1 + $num2;
};

echo $add(5, 5);


$multiply = fn($num1, $num2) => $num1 * $num2;

echo $multiply(5, 5);