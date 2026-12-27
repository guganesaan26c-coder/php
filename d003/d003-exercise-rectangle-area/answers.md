# Rectangle Area: my answers

## 1. Before the extra rule, look at the call with width 6 and height 4.

(a) Give the value of each parameter during the call.
 
  $width is a 6 and $height is 4

(b) State the value that the function returns.
  
it return 24

(c) Identify the variable that keeps the returned value.
 
 $area

## 2. After the extra rule, look at the perimeter.

(a) State the perimeter that the page shows for 6 by 4, 5 by 3 and 0 by 4.
  
  20 for 6 by 4 ,16 for 5 by 3and 8 for 0 by 4

(b) Give the line after `return` in your perimeter function.

return 2 * ($width + $height);

## 3. A classmate wrote the perimeter function like this. For 6 by 4, it returns `16`, not `20`.

```php
function calculate_rectangle_perimeter($width, $height)
{
    return 2 * $width + $height;
}
```

(a) Explain why the function returns `16`.   

 2 x 6 + 4=16

(b) Write the wrong line and the corrected line.   

return 2 


## 4. The area of 0 by 4 is 0, but the perimeter is not 0. Why does the 0 change one result to 0 and not the other?

area uses multiplication,so 0 makes the result 0, perimeteer adds both sides so 0 by 4 is 8.


## 5. A classmate wrote the area line in the page as `<p>Area: <?= calculate_rectangle_area(6, 4) ?></p>`. The page shows the right area. What goes wrong if someone changes `$width` to `5`?

changing $width to 5 will not change the areas.