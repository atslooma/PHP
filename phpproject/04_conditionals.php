<?php


$age = 20;
$salary = 300000;


if ($age >= 20) {
  echo '1 You are not a teenager<br>';
}


if ($age >= 20) {
  echo '2 You are not a teenager<br>';
} else {
  echo '2 You are a teenager<br>';
}

if ($age >= 20) {
  echo '3 You are not a teenager<br>';
} elseif ($age >= 13) {
  echo '3 You are a teenager<br>';
} else {
  echo '3 You are a child<br>';
}


if ($age >= 20) echo '4 You are not a teenager<br>';
else echo '4 You are a teenager<br>';


echo $age >= 20 ? '5 You are not a teenager<br>' : '5 You are a teenager<br>';


$myAge = $age ?: 18;
echo $myAge;
echo '<br>';


$myName = isset($name) ? $name : 'joe';
$myName = $name ?? 'joe';
echo $myName;
echo '<br>';


$userRole = 'admin';

switch ($userRole) {
  case 'admin':
    echo 'You are an admin<br>';
    break;
  case 'editor':
    echo 'You are an editor<br>';
    break;
  case 'user':
    echo 'You are a user<br>';
    break;
  default:
    echo 'You are a guest<br>';
}


var_dump(8 == 8);
echo '<br>';


var_dump(8 === '8');
echo '<br>';


var_dump(8 != 8);
echo '<br>';


var_dump(8 !== '8');
echo '<br>';


var_dump(8 > 6);
echo '<br>';

var_dump(8 < 6);
echo '<br>';


var_dump(8 >= 8);
echo '<br>';


var_dump(8 <= 6);
echo '<br>';


var_dump(8 <=> 6);
echo '<br>';

var_dump(8 <=> 8);
echo '<br>';

var_dump(8 <=> 10);
echo '<br>';




var_dump($age >= 20 && $salary >= 300000);
echo '<br>';


var_dump($age >= 20 || $salary >= 500000);
echo '<br>';


var_dump(!($age >= 20));
echo '<br>';

if ($age >= 20 && $salary >= 300000) {
  echo 'You are rich and not a teenager<br>';
}

if ($age >= 20 || $salary >= 300000) {
  echo 'You are either rich or not a teenager<br>';
}


if (!($age >= 20)) {
  echo 'You are a teenager<br>';
}




$result1 = true && false;
$result2 = true || false;

var_dump($result1);
echo '<br>';
var_dump($result2);
echo '<br>';


$result3 = (true && false) || true;
var_dump($result3);
echo '<br>';



$age = 25;
$salary = 300000;
$creditScore = 700;

if ($age >= 20 && $salary >= 300000 && $creditScore >= 700) {
  echo 'You can get a loan<br>';
} elseif ($age >= 20 && $salary >= 300000) {
  echo 'You can get a loan with higher interest<br>';
} elseif ($age >= 20) {
  echo 'You need to improve your financial situation<br>';
} else {
  echo 'You are too young for a loan<br>';
}



$age = 25;
$hasLicense = true;
$hasInsurance = false;

if ($age >= 18) {
  if ($hasLicense) {
    if ($hasInsurance) {
      echo 'You can drive legally<br>';
    } else {
      echo 'You need insurance to drive legally<br>';
    }
  } else {
    echo 'You need a license to drive<br>';
  }
} else {
  echo 'You are too young to drive<br>';
}



$grade = 'B';

switch ($grade) {
  case 'A':
  case 'A+':
    echo 'Excellent!<br>';
    break;
  case 'B':
  case 'B+':
    echo 'Good!<br>';
    break;
  case 'C':
  case 'C+':
    echo 'Average<br>';
    break;
  case 'D':
    echo 'Below average<br>';
    break;
  case 'F':
    echo 'Failed<br>';
    break;
  default:
    echo 'Invalid grade<br>';
}


$status = 'active';

$message = match($status) {
  'active' => 'User is active',
  'inactive' => 'User is inactive',
  'pending' => 'User is pending',
  default => 'Unknown status'
};

echo $message;
echo '<br>';