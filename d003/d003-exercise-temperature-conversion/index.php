<?php

function celsius_to_fahrenheit($celsius)
{
    return 0; // TODO: use the contract's calculation.
}

$celsius = 0;
$fahrenheit = celsius_to_fahrenheit($celsius);
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Temperature conversion</title>
  </head>
  <body>
    <main>
      <h1>Temperature conversion</h1>
      <p><?= $celsius ?> C equals <?= $fahrenheit ?> F.</p>
    </main>
  </body>
</html>
