# Temperature Conversion: my answers

## 1. Before the extra rule: write the steps of the calculation for `celsius_to_fahrenheit(20)`, from `$celsius` to the returned value.

$celsius become 20 then the calucaulation  is (20 x 9//5)+32 which gives 68


## 2. After the extra rule, the page also converts Fahrenheit to Celsius.

(a) State the Celsius values that the page shows for 212, 32 and 98.6 F.

212 f - 100c;32 f- 0c;98.6f- about 37c.

(b) Explain why the call needs its own variable `$fahrenheitInput`, and not `$celsius`.

i never understand this question 

## 3. A classmate wrote the conversion without parentheses: `return $fahrenheit - 32 * 5 / 9;`. For 212 F, the page shows about 194.2, not 100.

(a) Explain why the page shows about 194.2.

php performs 32 x 5/9 first so it does (212 - 32) x 5/ 9 incorrectly.

(b) Write the wrong line and the corrected line.

Wrong: 212 - 32 × 5 / 9 = 194-2
Correct: (212 - 32) × 5 / 9 = 100

## 4. A classmate wants to show 37 C. They change the call to `celsius_to_fahrenheit(37)`, but the page still shows "0 C equals 98.6 F.".

(a) Explain why the first number is wrong.

wrong: changing only celsius to fahrenheit (37)

(b) Write the wrong line and the corrected line.

correct:set $celsius =37; then use celsius to fahrenheit($celsius)


## 5. `-40` C is the same as `-40` F. Explain why, using the calculation of the contract.

how to calculate i dont know this .....