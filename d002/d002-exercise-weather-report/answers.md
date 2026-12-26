# Weather Report: my answers

## 1. Before the extra rule: which word does the page show for 32, 30, 24, 20, 19 and 12? Which lines of your code decide the word for 30?

32 and 30 show "Hot." 24 and 20 show "Warm." 19 and 12 show "Cool."

The first hot line decides 30: `<?php if ($temperature >= 30): ?>, while >= makes 30 match it.

## 2. After the extra rule: which word does the page show for 5, 0, -1 and -12? Where in the chain did you put the check for "Freezing", and why there?

5 and 0 show "Cool." -1 and -12 show "Freezing."



## 3. A classmate wrote the checks in this order. Which temperatures get the wrong word? What do you change?

i dont know this answer 


## 4. The club changes the rule: "Hot" is now 35 degrees or more. Which line do you change? Which of the temperatures 32, 30, 24, 20, 19 and 12 now show a different word?

Change $temperature >= 30 to `$temperature >= 35`.


## 5. The temperature can be a number with a decimal, for example `29.5`. Which word does your page show for `29.5`? Is it right?

It shows "Warm." This is right because 29.5 is at least 20 and below 30.