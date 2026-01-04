<?php

for ($i = 0; $i <= 10; $i++) {
  echo 'Number ' . $i . '<br>';
}



$i = 0;
while ($i < 10) {
  echo 'Number ' . $i . '<br>';
  $i++;
}



$i = 0;
do {
  echo 'Number ' . $i . '<br>';
  $i++;
} while ($i < 10);



$people = array('joe', 'Jeremy', 'Sara');

foreach ($people as $person) {
  echo $person . '<br>';
}


$people = array('joe' => 'joe@gmail.com', 'Jeremy' => 'jeremy@gmail.com', 'Sara' => 'sara@gmail.com');

foreach ($people as $person => $email) {
  echo $person . ': ' . $email . '<br>';
}


$people = array('joe', 'Jeremy', 'Sara');

foreach ($people as $index => $person) {
  echo $index . ': ' . $person . '<br>';
}


$posts = array(
  array(
    'title' => 'First Post',
    'author' => 'joe',
    'content' => 'Hello World'
  ),
  array(
    'title' => 'Second Post',
    'author' => 'Jeremy',
    'content' => 'Hello World'
  ),
  array(
    'title' => 'Third Post',
    'author' => 'Sara',
    'content' => 'Hello World'
  )
);

foreach ($posts as $post) {
  echo '<h3>' . $post['title'] . '</h3>';
  echo '<p>' . $post['content'] . '</p>';
  echo '<small>By: ' . $post['author'] . '</small><br><br>';
}


$person = new stdClass();
$person->first_name = 'joe';
$person->last_name = 'Joonguini';
$person->email = 'joe@gmail.com';

foreach ($person as $key => $value) {
  echo $key . ': ' . $value . '<br>';
}


for ($i = 0; $i <= 10; $i++) {
  if ($i === 5) {
    break;
  }
  echo 'Number ' . $i . '<br>';
}

for ($i = 0; $i <= 10; $i++) {
  if ($i === 5) {
    continue;
  }
  echo 'Number ' . $i . '<br>';
}


for ($i = 0; $i <= 5; $i++) {
  for ($j = 0; $j <= 5; $j++) {
    echo $i . '-' . $j . '<br>';
  }
}


$fruits = array('apple', 'orange', 'pear');
$i = 0;

while ($i < count($fruits)) {
  echo $fruits[$i] . '<br>';
  $i++;
}


$fruits = array('apple', 'orange', 'pear');
$i = 0;

do {
  echo $fruits[$i] . '<br>';
  $i++;
} while ($i < count($fruits));


$fruits = array('apple', 'orange', 'pear');

for ($i = 0; $i < count($fruits); $i++) {
  echo $fruits[$i] . '<br>';
}

$fruits = array('apple', 'orange', 'pear');

foreach ($fruits as $index => $fruit) {
  echo $index . ': ' . $fruit . '<br>';
}


$numbers = range(1, 10);

foreach ($numbers as $number) {
  echo $number . '<br>';
}


for ($i = 0; $i <= 20; $i += 2) {
  echo $i . '<br>';
}


$numbers = array(1, 2, 3, 4, 5, 6, 7, 8, 9, 10);

foreach ($numbers as $number) {
  if ($number % 2 === 0) {
    echo $number . ' is even<br>';
  } else {
    echo $number . ' is odd<br>';
  }
}

$people = array(
  array(
    'first_name' => 'joe',
    'last_name' => 'Joonguini',
    'email' => 'joe@gmail.com',
    'age' => 35
  ),
  array(
    'first_name' => 'Jeremy',
    'last_name' => 'McPeak',
    'email' => 'jeremy@gmail.com',
    'age' => 22
  ),
  array(
    'first_name' => 'Sara',
    'last_name' => 'Jones',
    'email' => 'sara@gmail.com',
    'age' => 25
  )
);

foreach ($people as $person) {
  if ($person['age'] >= 25) {
    echo $person['first_name'] . ' is an adult<br>';
  } else {
    echo $person['first_name'] . ' is young<br>';
  }
}


$numbers = array(1, 2, 3, 4, 5, 6, 7, 8, 9, 10);

foreach ($numbers as $number) {
  if ($number === 5) {
    continue; 
  }
  if ($number === 8) {
    break; 
  }
  echo $number . '<br>';
}


$fruits = array('apple', 'orange', 'pear', 'banana', 'grape');


array_walk($fruits, function($fruit) {
  echo 'I like ' . $fruit . '<br>';
});

$upperFruits = array_map('strtoupper', $fruits);
foreach ($upperFruits as $fruit) {
  echo $fruit . '<br>';
}


$longFruits = array_filter($fruits, function($fruit) {
  return strlen($fruit) > 4;
});

foreach ($longFruits as $fruit) {
  echo $fruit . ' is a long fruit name<br>';
}
?>