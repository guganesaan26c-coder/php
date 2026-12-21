<?php

$weatherAvailable = true;
$temperature = 24;
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Weather report</title>
</head>

<body>
  <main>
    <h1>Weather report</h1>

    <?php if (!$weatherAvailable): ?>
      <p>Weather data is unavailable.</p>
    <?php else: ?>
      <p>Temperature: <?= $temperature ?> degrees</p>

      <?php if ($temperature >= 30): ?>
        <p>Hot</p>
      <?php elseif ($temperature >= 20): ?>
        <p>Warm</p>
      <?php elseif ($temperature < 0): ?>
        <p>Freezing</p>
      <?php else: ?>
        <p>Cool</p>
      <?php endif; ?>
    <?php endif; ?>
  </main>
</body>

</html>