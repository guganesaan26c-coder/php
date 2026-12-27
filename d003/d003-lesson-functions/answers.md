# Functions: my answers

One to three sentences for each answer is enough.

## 1. This page calls `calculate_break_minutes` once.

```php
<?php

function calculate_break_minutes($minutes, $breaks)
{
    return $minutes * $breaks;
}

$total = calculate_break_minutes(10, 3);
?>
<p>Breaks: <?= $total ?> minutes</p>
```

(a) Give the values of `$minutes` and `$breaks` during the call.

$minutes is 10 and $breaks is 3.


(b) Give the line on the page.

Breaks: 30 minutes

## 2. A classmate wrote this function. The page shows `Total: 30 minutes` in place of `Total: 60 minutes`.

```php
<?php

function calculate_total_minutes($warmupMinutes, $practiceMinutes)
{
    return $warmupMinutes + $warmupMinutes;
}

$saturdayTotal = calculate_total_minutes(15, 45);
?>
<p>Total: <?= $saturdayTotal ?> minutes</p>
```

(a) Explain why the page shows 30.

The function uses $warmupMinutes twice, so it calculates 15 + 15 = 30

(b) Write the wrong line and the corrected line.

Wrong: return $warmupMinutes + $warmupMinutes;

Correct: return $warmupMinutes + $practiceMinutes;


## 3. A classmate wants to calculate the average length of two sessions. The function returns `67.5` for the sessions 40 and 55.

```php
function calculate_average_minutes($first, $second)
{
    return $first + $second / 2;
}
```

(a) State whether `67.5` is right.

67.5 is not right the average of 40 and 55 is 45.5

(b) Describe what the function calculates.

it calculate 40 + (55 / 2) =67.5

(c) Write the wrong line and the corrected line.

 Wrong: return $first + $second / 2;


## 4. This page shows a warning in place of the total, but the function calculates the right value.

```php
<?php

function calculate_total_minutes($warmupMinutes, $practiceMinutes)
{
    return $warmupMinutes + $practiceMinutes;
}

calculate_total_minutes(15, 45);
?>
<p>Total: <?= $total ?> minutes</p>
```

(a) Explain why the page shows a warning.
 
 <?php
$total = calculate_total_minutes(15, 45);

(b) Write two corrected versions of the code.

<?php
<p>Total: <?= calculate_total_minutes(15, 45) ?> minutes</p>

## 5. The open hour has 0 minutes of warm-up.

(a) Explain why `calculate_total_minutes(0, 50)` gives a total that makes sense, but `calculate_minutes_left(0, 50)` does not.

calculate_total_minutes(0, 50) means 0 warm-up + 50 practice minutes, which gives 50. calculate_minutes_left(0, 50) means capacity 0 and 50 signed-up, so there are no free places and it gives 0.

(b) State what the two numbers mean in each call.

the first two numbers are minutes: the second two numbers are capacity and members