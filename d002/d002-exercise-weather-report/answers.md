# Weather Report: my answers

## 1. Before the extra rule: which word does the page show for 32, 30, 24, 20, 19 and 12? Which lines of your code decide the word for 30?

At 32 and 30, the page says "Hot". At 24 and 20, it says "Warm", and at 19 and 12, it says "Cool". The first check, `$temperature >= 30`, makes 30 show "Hot".

## 2. After the extra rule: which word does the page show for 5, 0, -1 and -12? Where in the chain did you put the check for "Freezing", and why there?

At 5 and 0, the page says "Cool". At -1 and -12, it says "Freezing". I put the check for temperatures below zero just before `else`, so negative temperatures are caught before the page would call them "Cool".

## 3. A classmate wrote the checks in this order. Which temperatures get the wrong word? What do you change?

```php
<?php if ($temperature >= 20): ?>
  <p>Warm</p>
<?php elseif ($temperature >= 30): ?>
  <p>Hot</p>
<?php else: ?>
  <p>Cool</p>
<?php endif; ?>
```

32 and 30 incorrectly show "Warm", because the first check (`>= 20`) matches before PHP reaches the hot check. Check `>= 30` first, then `>= 20`.

## 4. The club changes the rule: "Hot" is now 35 degrees or more. Which line do you change? Which of the temperatures 32, 30, 24, 20, 19 and 12 now show a different word?

I would change the Hot check from `$temperature >= 30` to `$temperature >= 35`. Then 32 and 30 would say "Warm" instead of "Hot"; the other temperatures would show the same words as before.

## 5. The temperature can be a number with a decimal, for example `29.5`. Which word does your page show for `29.5`? Is it right?

For 29.5, it says "Warm". That seems right because 29.5 is at least 20, but less than 30.
