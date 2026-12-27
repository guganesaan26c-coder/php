<?php

$action = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
    }
}

if ($action === 'light') {
    // TODO: Set theme_preference to light for one hour with path /.
    header('Location: index.php');
    exit;
}

if ($action === 'dark') {
    // TODO: Set theme_preference to dark for one hour with path /.
    header('Location: index.php');
    exit;
}

if ($action === 'clear') {
    // TODO: Expire theme_preference with the same path /.
    header('Location: index.php');
    exit;
}

$savedTheme = '';
if (isset($_COOKIE['theme_preference'])) {
    if (false /* TODO: allow light */) {
        $savedTheme = 'light';
    } elseif (false /* TODO: allow dark */) {
        $savedTheme = 'dark';
    }
}

$message = 'No saved theme preference.';
if ($savedTheme === 'light') {
    $message = 'Light theme preference saved.';
} elseif ($savedTheme === 'dark') {
    $message = 'Dark theme preference saved.';
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cookie preference extension</title>
  </head>
  <body>
    <main>
      <h1>Cookie preference extension</h1>
      <p><?= $message ?></p>

      <form method="post">
        <button name="action" value="light">Save light</button>
        <button name="action" value="dark">Save dark</button>
        <button name="action" value="clear">Clear</button>
      </form>
    </main>
  </body>
</html>
