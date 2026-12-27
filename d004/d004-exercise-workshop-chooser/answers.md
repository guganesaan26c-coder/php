# Workshop Chooser: my answers

## 1. Before the extra rules, look at each of the six rows of the table.

(a) Give the value of the variable that holds the choice.

$workshop is layout, accessibility, or an invalid/missing value.

(b) Identify the block of your code that sets the message.

the if elself and else blocks set $message

## 2. After the extra rules, the second paragraph appears only for Accessibility.

(a) Describe how you made the second paragraph appear only for Accessibility.

it appears only inside the Accessibility condition.

(b) State where the second paragraph is in the page source for Layout.

it is not in the page source for layout


## 3. A classmate wrote this code.

```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['workshop'])) {
        $message = 'Layout workshop selected.';
    } else {
        $message = 'Choose a listed workshop.';
    }
}
```

(a) Identify the rows of the table that give the wrong message.

 Accessibility,Choose a workshop missing  invalid value give wrong messages.

(b) Explain why these rows give the wrong message.

the code only checks if the key exists


## 4. Another classmate removed the `if` with `$_SERVER['REQUEST_METHOD']`, and kept the rest.

(a) Describe what the page shows on the first load now.

it shows choose a listed workshop

(b) Explain why the first load gives this result.

the key is missing on the on the first load so the else block runs


## 5. In the menu, the label of an option is "Layout", and its value is `layout`.

(a) Identify which of the label and the value the browser sends.

the browser send layout not 'layout'.

(b) Identify which of the label and the value your comparison must use.

php comparison must be layout