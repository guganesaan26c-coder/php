<?php

// TODO: Implement the session and request behavior in the exercise brief.
$checkIns = 0;
// Replace the display fallback when saved state is available.
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Check-in counter</title>
  </head>
  <body>
    <main>
      <h1>Check-in counter</h1>
      <p>Check-ins: <?= $checkIns ?></p>

      <form method="post">
        <button name="action" value="increment">Complete one check-in</button>
        <button name="action" value="clear">Clear</button>
      </form>
    </main>
  </body>
</html>
