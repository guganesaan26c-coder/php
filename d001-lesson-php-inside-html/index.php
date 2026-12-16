<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Saturday coding club</title>
  </head>
  <body>
    <h1>Saturday coding club</h1>
    <p>Topic: PHP inside HTML</p>
    <p>Length: 45 minutes</p>
  </body>
</html>

<?php

$pageTitle = 'Saturday coding club';
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title><?= $pageTitle ?></title>
  </head>
  <body>
    <h1><?= $pageTitle ?></h1>
    <p>Topic: PHP inside HTML</p>
    <p>Length: 45 minutes</p>
  </body>
</html>

<?php

$pageTitle = 'Friday study plan';
$durationMinutes = 60;
$topic = 'PHP inside HTML';
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title><?= $pageTitle ?></title>
  </head>
  <body>
    <h1><?= $pageTitle ?></h1>
    <p>Topic: <?= $topic ?></p>
    <p>Length: <?= $durationMinutes ?> minutes</p>
  </body>
</html>