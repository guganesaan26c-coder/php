# Forms and requests: my answers

One to three sentences for each answer is enough.

## 1. A member opens this page, chooses Large, and selects Order.

```php
<?php

$message = 'Choose a size.';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['size'])) {
        $size = $_POST['size'];
    } else {
        $size = '';
    }

    if ($size === 'large') {
        $message = 'You ordered a large T-shirt.';
    } else {
        $message = 'You ordered a small T-shirt.';
    }
}
?>
<form method="post">
  <label for="shirt-size">Size</label>
  <select id="shirt-size" name="size">
    <option value="small">Small</option>
    <option value="large">Large</option>
  </select>
  <button type="submit">Order</button>
</form>
<p><?= $message ?></p>
```

(a) Identify the method of the request.

post 

(b) Give the pair that the browser sends.

size=large

(c) State what the page shows.

tou order a large t-shirt

## 2. In the page of question 1, a classmate changes the PHP to read `$_POST['shirt-size']`. Every order now says "You ordered a small T-shirt."

(a) Explain why every order says "You ordered a small T-shirt."

 shirt-size is not the form name, so $size becomes '' and the small message runs.

(b) Write the wrong line and the corrected line.

Wrong: $size = $_POST['shirt-size'];

Correct: $size = $_POST['size'];


## 3. The page of question 1 has a problem: a value that is not `large` gives "You ordered a small T-shirt.", also for a missing key or a changed value. Change the PHP, so that only `small` gives that message, and any other value gives "Choose a size from the list.".   

this question i never understand


## 4. A classmate checks the number of tickets with this code. The member chooses `2`, but the page always shows "Choose 1 or 2 tickets.". Why does the page always show this message?

```php
if ($_POST['tickets'] === 2) {
    $message = 'You ordered 2 tickets.';
} else {
    $message = 'Choose 1 or 2 tickets.';
}
```

answer= the strict=== comparison fails Use $_POST['tickets'] === '2'.


## 5. Your page shows only messages that you wrote.

(a) Explain why that is safer than `<p>You joined: <?= $group ?></p>`.

the messages of the member input is changing or adding HTML to page 

(b) State what a member can put into the value.

a member can put any value including missing or changed values