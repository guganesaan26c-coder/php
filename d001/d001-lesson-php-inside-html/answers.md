# PHP inside 
One to three sentences for each answer is enough.

## 1. What HTML does the browser receive for this file? Write the lines that View Page Source shows for the body.

<body>
  <h1>Room: Studio 2</h1>
  <p>12 seats in Studio 2</p>
</body>


```php
<?php

$room = 'Studio 2';
$seats = 12;
?>
<body>
  <h1>Room: <?= $room ?></h1>
  <p><?= $seats ?> seats in <?= $room ?></p>
</body>
```


## 2. A classmate's page shows a warning in place of the room. What is wrong? Which line do you change, and how?

The variable was written as `$room`, but the page uses `$Room` with a capital `R`. I would change that line to `<p>Room: <?= $room ?></p>` so the names match.


```php
<?php

$room = 'Studio 2';
?>
<p>Room: <?= $Room ?></p>
```


## 3. A classmate wrote this file. The page shows `Length: 45 minutes minutes`. Why? Change one line so that the page shows `Length: 45 minutes`, and keep the HTML line as it is.

It says "minutes" twice because it is in the variable and also written after the echo in the HTML. I would change the variable to `$durationMinutes = 45;` and leave the HTML line as it is.


```php
<?php

$durationMinutes = '45 minutes';
?>
<p>Length: <?= $durationMinutes ?> minutes</p>
```


## 4. A classmate double-clicks `index.php` in the file manager. The browser shows the whole file as plain text, from `<?php` to `</html>`, with no heading. Why? What must they do to see the page?

Double-clicking just opens the file; it doesn't run the PHP. I would start PHP's built-in server in the folder with `index.php`, then open `http://localhost:8000` in my browser.

## 5. This file has a mistake on line 3. Which line does the parse error name? Why does PHP not name line 3?

```php
<?php

$topic = 'Functions'
$durationMinutes = 30;
?>
<p><?= $topic ?></p>
```
The error usually points to line 4 because that's where PHP notices something is wrong when it reaches the next variable. The actual mistake is on line 3: it needs a semicolon after `'Functions'`.
