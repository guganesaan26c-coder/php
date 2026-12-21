# Conditions and loops: my answers

One to three sentences for each answer is enough.

## 1. What does this code show for `$placesLeft = 3`? What does it show for `$placesLeft = 0`? Is that right? What do you change?

```php
<?php if ($placesLeft <= 3): ?>
  <p>Only a few places left.</p>
<?php elseif ($placesLeft === 0): ?>
  <p>This meeting is full.</p>
<?php else: ?>
  <p><?= $placesLeft ?> places left.</p>
<?php endif; ?>
```

If there are 3 places left, it says "Only a few places left." If there are 0, it says that too, which is wrong. PHP checks the first condition first, so I would check for 0 before checking whether there are 3 or fewer places.

## 2. The club changes the rule: "a few places" is now 1 to 5 places, not 1 to 3. Which line of the lesson's page do you change, and how? Which values of `$placesLeft` now show a different message?

I would change `$placesLeft <= 3` to `$placesLeft <= 5`. Then 4 and 5 places show "Only a few places left." instead of the number; 0 still shows the full message.

## 3. A classmate put the heading inside the loop. Which lines does the page source show between `<ul>` and `</ul>`? Where must the heading go?

```php
<?php
$sessions = ['Quiz', 'Talk', 'Pair programming'];
?>
<ul>
  <?php foreach ($sessions as $session): ?>
    <h2>Programme</h2>
    <li><?= $session ?></li>
  <?php endforeach; ?>
</ul>
```

The page source has the heading three times, once before each session. I would move `<h2>Programme</h2>` above the `<ul>` so the loop only repeats the list items.

## 4. A classmate's page shows "The programme is not ready yet." and an empty list for `$sessions = [];`. What is wrong? What do you change?

```php
<?php if ($sessions === []): ?>
  <p>The programme is not ready yet.</p>
<?php endif; ?>
<ul>
  <?php foreach ($sessions as $session): ?>
    <li><?= $session ?></li>
  <?php endforeach; ?>
</ul>
```

The `<ul>` is outside the `if`, so it still appears when there are no sessions. I would add an `else` and put the whole list inside it, so an empty array shows the message instead of an empty list.

## 5. Why does `$sessions === []` give `false` for `$sessions = ['Quiz'];`, but `$placesLeft === 0` gives `true` for `$placesLeft = 0`? What does each comparison check?

`$sessions === []` checks if the list has nothing in it. Since `['Quiz']` has one item, the answer is false. `$placesLeft === 0` checks if the number of places is zero, so it is true when `$placesLeft` is 0.
