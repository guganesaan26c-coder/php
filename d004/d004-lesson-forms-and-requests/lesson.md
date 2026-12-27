# Forms and requests

On Saturday, the coding club splits into two groups: the beginners group, and the project group,
which builds a website for the college library. Until now, members told the organiser their group
by chat, and the organiser kept the list by hand. Now the club page gets a form: a member chooses
a group and sends the form, and the page answers.

In D001 to D003, all the values were in the PHP file. In this lesson, a value comes from the
member, through the browser. That brings two new problems. The page must know whether the member
sent the form or only opened the page. And the page cannot trust what arrives, because the member
controls the browser.

At the end of this lesson, the page answers like this:

| What the member does | What the page shows |
| --- | --- |
| Opens the page | Choose a group and send the form. |
| Sends Beginners | You joined the beginners group. |
| Sends Project | You joined the project group. |
| Sends "Choose a group" | Choose a group from the list. |
| Sends any other value | Choose a group from the list. |

As before, you predict, then run, then compare.

## Run the form

Start with the form alone, with no PHP that reads it.

1. Copy the folder `d004-lesson-forms-and-requests` to a place outside the lesson folder. This is your
   working folder for the lesson. It has `lesson.md`, this lesson as one Markdown file, and `answers.md`, with the questions that you
   answer at the end of the lesson.
2. Open the folder in VS Code.
3. In the folder, make a file with the name `index.php`.
4. Copy this code into `index.php`, and save it:

   ~~~php
   <?php

   $message = 'Choose a group and send the form.';
   ?>
   <!doctype html>
   <html lang="en">
     <head>
       <meta charset="utf-8">
       <title>Saturday groups</title>
     </head>
     <body>
       <h1>Saturday groups</h1>

       <form method="post">
         <label for="group">Group</label>
         <select id="group" name="group">
           <option value="">Choose a group</option>
           <option value="beginners">Beginners</option>
           <option value="project">Project</option>
         </select>

         <button type="submit">Join</button>
       </form>

       <p><?= $message ?></p>
     </body>
   </html>
   ~~~

5. Open the terminal in VS Code with `` Ctrl+` ``.
6. Check the path of the terminal before you run a command in it. Some VS Code settings open the
   terminal in another folder. The prompt must end with the name of your working folder, for example
   `PS C:\Users\you\Documents\d004-lesson-forms-and-requests>` on Windows, or
   `you@MacBook d004-lesson-forms-and-requests %` on macOS. Then run `ls`: the list must show
   `index.php`.
   - If the prompt shows another folder, or `ls` does not show `index.php`, type `exit` to close
     this terminal. In the VS Code Explorer, right-click `index.php`, click "Open in Integrated
     Terminal", and check again.
7. Run `php -S localhost:8000`.
8. Open `http://localhost:8000` in your browser.

The page shows the menu, the **Join** button, and "Choose a group and send the form.".

### Predict the request of the button

Choose **Project**, and select **Join**. Before you look at the terminal, predict: does the
browser send a request to the server? Is it the same request as the first load?

<details>
<summary>Check your prediction</summary>

Yes, the browser sends a new request, and it is different. The terminal shows a new line:

~~~text
[Sat Dec 12 17:21:13 2026] [::1]:52230 [200]: POST /
~~~

The first load was `GET /`. The form sends `POST /`. **GET** and **POST** are two **methods** of
a request. The browser uses GET to get a page, and POST to send form data to the server.
`method="post"` on the `<form>` chooses POST.

The form has no `action` attribute, so the browser sends the form to the same address: `/`. The
server runs `index.php` again, and sends the page back. The page looks the same, because the PHP
does not read the form data yet.

</details>

## What the browser sends

The browser sends each control of the form as a pair: a **name** and a **value**. The name comes
from the `name` attribute of the control. The value comes from the `value` attribute of the
chosen option. For your form, the request holds this pair:

~~~text
group=project
~~~

You can see it in the browser:

1. Right-click the page, and select **Inspect**. The developer tools open.
2. Select the **Network** tab.
3. Choose **Beginners**, and select **Join**.
4. In the Network tab, select the request with the name `localhost`.
5. Select the **Payload** tab. It shows `group: beginners`.

The `<select>` has two attributes with the word "group" in them, and they do different jobs:

- `name="group"` gives the name of the pair in the request. PHP reads the value by this name.
- `id="group"` connects the `<label for="group">` to the menu. The browser does not send it.

![The member chooses Project in the menu with name="group", and selects Join. The browser sends the request POST / with group=project. PHP reads $_POST['group'], compares it, and chooses the message. The response holds You joined the project group.](assets/visuals/01-form-to-message.png)

*The name and the value of the chosen option travel in the request. PHP chooses the message.*

## First load or a sent form

The page must do two different things: on the first load, it asks the member to choose. After a
sent form, it answers. So the page must know which request it answers.

PHP writes the facts about each request into an array, `$_SERVER`, before the first line of your
file runs. Its keys are words, not numbers. `$_SERVER` is a **superglobal**: an array that PHP
makes for each request. You do not create it, and you can read it anywhere in the file, also
inside a function. In D003, a function could not read the variables outside it. A superglobal is
the exception. The name of each superglobal starts with `$_`, so it does not look like one of your
own variables.

### Predict the array in the page

Copy this line into the body, below the message, and save:

~~~php
<p><?= $_SERVER ?></p>
~~~

Reload the page with the address bar. Predict what the new line shows.

<details>
<summary>Check your prediction</summary>

The page shows a warning, and then the word `Array`:

~~~text
Warning: Array to string conversion in /.../d004-lesson-forms-and-requests/index.php on line 26
Array
~~~

`<?=` writes a value into the page, in the same way as `echo`. It can write a string or a number,
but not an array. For an array, PHP writes the word `Array`, and gives the warning.

</details>

To see what is inside an array, use the function `print_r()`. It writes each key of the array
with its value. Replace the line with this line, and save:

~~~php
<pre><?php print_r($_SERVER); ?></pre>
~~~

`print_r()` writes one line for each key. In HTML, the browser joins the lines of a text into one
line, and `<pre>` keeps the line breaks. The line uses `<?php ... ?>`, not `<?=`, because
`print_r()` writes the array itself.

Reload the page. The page shows a long list. Your list has more lines, and the path of your own
folder:

~~~text
Array
(
    [DOCUMENT_ROOT] => /.../d004-lesson-forms-and-requests
    [REMOTE_ADDR] => ::1
    ...
    [REQUEST_URI] => /
    [REQUEST_METHOD] => GET
    ...
    [HTTP_HOST] => localhost:8000
    ...
)
~~~

Find the line `[REQUEST_METHOD] => GET`. It is the method of the request: the same `GET` as in
the line `[200]: GET /` in the terminal.

To read one value of the array, write its key in square brackets. Replace the `print_r()` line
with this line, and save:

~~~php
<p>Method: <?= $_SERVER['REQUEST_METHOD'] ?></p>
~~~

### Predict the method

Reload the page with the address bar: select the address, and press Enter. Then send the form.
Predict the Method line after each step.

<details>
<summary>Check your prediction</summary>

After you open the address, the page shows "Method: GET". After the form, it shows "Method:
POST". The same file runs for both requests. `$_SERVER['REQUEST_METHOD']` tells it which request
it answers.

If you reload with the reload button after you send the form, the browser asks whether to send
the form again. You meet this question again in D005.

</details>

Delete the Method line, and save.

## Read the choice

PHP puts the pairs of a POST request into a second superglobal, the array `$_POST`. Look at it
before you use it. Copy this line into the body, below the message, and save:

~~~php
<pre><?php print_r($_POST); ?></pre>
~~~

### Predict `$_POST`

Reload the page with the address bar. Then choose **Project**, and send the form. Predict the
array after each step.

<details>
<summary>Check your prediction</summary>

After you open the address, the array is empty. A GET request from the address bar sends no
pairs:

~~~text
Array
(
)
~~~

After the form, the array has one key:

~~~text
Array
(
    [group] => project
)
~~~

The key is the `name` of the `<select>`, and the value is the `value` of the chosen option: the
same pair as in the Payload tab.

</details>

Keep the `print_r()` line in the page for now. It shows what arrives in each test of the next
sections.

The names of the pairs are the keys of `$_POST`: `$_POST['group']` is the value that the member
chose. Replace the PHP block at the top of `index.php` with this block, and save:

~~~php
<?php

$message = 'Choose a group and send the form.';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $group = $_POST['group'];

    if ($group === 'beginners') {
        $message = 'You joined the beginners group.';
    } elseif ($group === 'project') {
        $message = 'You joined the project group.';
    } else {
        $message = 'Choose a group from the list.';
    }
}
?>
~~~

This block uses the `if` with braces from D003. `} elseif (...) {` works in the same way as the
`elseif` of D002.

On the first load, the condition `$_SERVER['REQUEST_METHOD'] === 'POST'` is `false`. PHP runs
nothing inside the braces, and the message stays "Choose a group and send the form.".

### Predict the three choices

Send the form three times: with **Beginners**, with **Project**, and with **Choose a group**.
Predict the message for each.

<details>
<summary>Check your prediction</summary>

| Choice | `$group` | Message |
| --- | --- | --- |
| Beginners | `'beginners'` | You joined the beginners group. |
| Project | `'project'` | You joined the project group. |
| Choose a group | `''` | Choose a group from the list. |

The option "Choose a group" has `value=""`, so it sends an empty string. The empty string is
not `'beginners'` and not `'project'`, so the `else` block runs.

</details>

## A missing name

The browser sends a pair only for a control that has a `name`. The page cannot trust that the
pair arrives: a member can change the form in the developer tools, and another program can send
any request to the page.

You can make the pair go missing in your own file. Change `name="group"` to `name="grup"` in the
`<select>`, and save.

### Predict the missing key

Reload the page with the address bar, and send the form with **Project**. Predict what the page
shows.

<details>
<summary>Check your prediction</summary>

The page shows a warning above the heading, and then "Choose a group from the list.":

~~~text
Warning: Undefined array key "group" in /.../d004-lesson-forms-and-requests/index.php on line 6
~~~

The array at the bottom of the page shows `[grup] => project`. The request holds
`grup=project`, so `$_POST` has no key `'group'`. Line 6 reads
`$_POST['group']` anyway. It is the same warning as `$sessions[3]` in D002: PHP reads a key that
the array does not have, and gets nothing.

</details>

The function `isset()` checks first. `isset($_POST['group'])` is `true` when the key is in the
array, and `false` when it is not. It reads no value, so it gives no warning. Replace the line
`$group = $_POST['group'];` with these lines, and save:

~~~php
if (isset($_POST['group'])) {
    $group = $_POST['group'];
} else {
    $group = '';
}
~~~

Send the form with **Project** again. The page shows "Choose a group from the list.", and no
warning. A missing key now goes the same way as the empty choice: `$group` is `''`, and the
`else` block runs.

This protects the page from a request that your form did not send. curl is a program that sends
a request from the terminal, with any names and values. `curl -d name=ali http://localhost:8000`
sends a POST request with no pair `group`. Without `isset()`, the page shows the warning, with the
path of your file on the server. With `isset()`, it shows "Choose a group from the list.".

`isset()` has a cost: it also hides a typo in your own code. With `isset($_POST['grup'])`, the
condition is always `false`, and PHP gives no warning, because PHP cannot tell a key that the
request did not send from a key that you misspelled. Every choice then shows "Choose a group from
the list.". So test every choice after you add `isset()`. If every choice shows the same message,
look at `print_r($_POST)`, and compare its key with the key in your code, letter by letter.

Change `name="grup"` back to `name="group"`, and save. Send the form with **Project**: the page
shows "You joined the project group.".

Delete the `print_r($_POST)` line, and save. `print_r()` writes the sent values into the page.
Use it only to test on your own computer, and then delete it. The next section shows why.

## Never write a sent value into the page

A classmate wants a shorter page. In place of the three messages, they write the choice into the
page directly:

~~~php
<p>You chose: <?= $group ?></p>
~~~

For **Project**, the page shows "You chose: project". It looks fine, but the member controls the
value. Test it. Copy the line of the classmate into the body, below the message, and save. Then:

1. Reload the page with the address bar. The new line shows `Warning: Undefined variable $group`.
   This request is a GET, so PHP skips the block `if (... === 'POST')`, and `$group` gets no
   value. The warning goes away when you send the form.
2. Right-click the menu, and select **Inspect**. The developer tools show the `<select>`.
3. Open the `<select>` with the small triangle, and find `<option value="project">`.
4. Double-click `project` in `value="project"`, type `<b>project</b>`, and press Enter.
5. Choose **Project** in the page, and select **Join**.

### Predict the changed value

Predict how the line of the classmate looks.

<details>
<summary>Check your prediction</summary>

The page shows "You chose: **project**", in bold. And the message says "Choose a group from the
list.", because `'<b>project</b>'` is not `'project'`.

The value `<b>project</b>` went into the page as HTML, and the browser obeyed the tag. A `<b>`
does no harm. But in the same way, a person could put any HTML into the value, also a `<script>`
that runs in the browser of the person who sees the page. This attack is called **cross-site
scripting**.

Your messages do not have this problem. The page writes only text that you wrote in the PHP
file. The value of the member only chooses one of the messages.

</details>

Delete the line of the classmate, and save.

Later modules show a safe way to write a sent value into a page. In this module, the pages never
write a sent value into the page.

## A form value is always a string

The browser sends text. Even a value that looks like a number arrives in `$_POST` as a string:
`value="3"` arrives as `'3'`, not `3`. In D002, you saw that `0 === '0'` is `false`, because the
types differ. So a comparison such as `$_POST['places'] === 3` is always `false`. Compare a form
value with a string: `=== '3'`.

## Put the page together

This is the whole page. If your file is different, copy this code into `index.php`, and save.

~~~php
<?php

$message = 'Choose a group and send the form.';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['group'])) {
        $group = $_POST['group'];
    } else {
        $group = '';
    }

    if ($group === 'beginners') {
        $message = 'You joined the beginners group.';
    } elseif ($group === 'project') {
        $message = 'You joined the project group.';
    } else {
        $message = 'Choose a group from the list.';
    }
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Saturday groups</title>
  </head>
  <body>
    <h1>Saturday groups</h1>

    <form method="post">
      <label for="group">Group</label>
      <select id="group" name="group">
        <option value="">Choose a group</option>
        <option value="beginners">Beginners</option>
        <option value="project">Project</option>
      </select>

      <button type="submit">Join</button>
    </form>

    <p><?= $message ?></p>
  </body>
</html>
~~~

Test the table at the start of the lesson, one row at a time. For "Sends any other value", change
an option value in the developer tools, as in "Never write a sent value into the page".

## Challenge: radio buttons

The club thinks that a menu hides the choices. It wants radio buttons, so that members see both
groups at once.

Rules:

- Replace the `<select>` with two radio buttons, with the labels "Beginners" and "Project". Both
  have `name="group"`, and the values `beginners` and `project`. Each radio button has its own
  `id`, and its own `<label>`.
- No radio button is checked when the page opens.
- The PHP block stays as it is. The page gives the same messages as before.
- Test the case that is new with radio buttons: select **Join** before you choose a group.

| What the member does | What the page shows |
| --- | --- |
| Opens the page | Choose a group and send the form. |
| Chooses Beginners, then Join | You joined the beginners group. |
| Chooses Project, then Join | You joined the project group. |
| Selects Join with no choice | Choose a group from the list. |

<details>
<summary>Hint 1</summary>

A radio button is `<input type="radio" id="..." name="..." value="...">`. Radio buttons with the
same `name` form one group: the member can check only one of them.

</details>

<details>
<summary>Hint 2</summary>

Look at the Payload tab for the last row. What does the browser send for a radio group with no
checked button? Which line of the PHP block handles that case?

</details>

## Use what you learned in the exercises

Do the exercise of this lesson. The exercise, and what you submit, are in
the exercises.

## When something goes wrong

### `Warning: Undefined array key "..."`

The code reads a key that is not in `$_POST`. Check that the `name` in the form and the key in
the PHP are the same word, letter by letter. Then check that `isset()` comes before the read.
The `id` does not count: the browser does not send it.

### `Warning: Array to string conversion`

The code writes a whole array with `<?=` or `echo`, for example `<?= $_POST ?>`. They write only
strings and numbers. To write one value, use its key: `<?= $_SERVER['REQUEST_METHOD'] ?>`. To see
the whole array while you test, use `<pre><?php print_r($_POST); ?></pre>`, and delete the line
after the test.

### The page shows the first message after you send the form

The PHP does not see a POST request. Check that the `<form>` has `method="post"`, and that the
condition is `$_SERVER['REQUEST_METHOD'] === 'POST'`, in capital letters. The terminal shows the
method of each request.

### Every choice shows "Choose a group from the list."

The values do not match. Compare the `value` of each option with the string in each comparison,
letter by letter: `'project'` is not `'Project'`. The Payload tab shows what the browser sent.

### The browser asks whether to send the form again

You reloaded the page after you sent the form. The browser repeats the last request, and that was
a POST. Open the address with the address bar to load the page with GET. D005 shows how a page
avoids this question.

### The page shows the whole PHP code

The page has the address `file://...`, not `http://localhost:8000`. Open the page through the
server.

## Explain what you learned

Each question uses code that is not in the lesson. Work out the answer first, then check it in
your working folder with the server.

Your working folder already has `answers.md`, with these questions. Write your answers in
the file:

````markdown
# Forms and requests: my answers

One to three sentences for each answer is enough.

## 1. A member opens this page, chooses Large, and selects Order. Which method has the request? Which pair does the browser send? What does the page show?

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


## 2. In the page of question 1, a classmate changes the PHP to read `$_POST['shirt-size']`. Every order now says "You ordered a small T-shirt." Why? What do you change?


## 3. The page of question 1 has a problem: a value that is not `large` gives "You ordered a small T-shirt.", also for a missing key or a changed value. Change the PHP, so that only `small` gives that message, and any other value gives "Choose a size from the list.".


## 4. A classmate checks the number of tickets with this code. The member chooses `2`, but the page always shows "Choose 1 or 2 tickets.". Why?

```php
if ($_POST['tickets'] === 2) {
    $message = 'You ordered 2 tickets.';
} else {
    $message = 'Choose 1 or 2 tickets.';
}
```


## 5. Your page shows only messages that you wrote. Why is that safer than `<p>You joined: <?= $group ?></p>`? What can a member put into the value?
````

1. Open `answers.md` in your working folder.
2. Write your answer below each question.
3. Save the file.

## What comes next

Next, do the exercise (see the exercises).

The page answers each request, and then forgets it. If the member reloads or opens the page again,
the choice is gone. In D005, the page remembers a choice of the member, from one request to the
next, with a **session**.

## References

The lesson gives you everything that you need for the exercise. To learn more about PHP, spend
some of your own time on this free video series:

- [PHP For Beginners](https://laracasts.com/series/php-for-beginners-2023-edition): a free video
  series by Jeffrey Way on Laracasts. Its episodes on forms and requests show the same ideas with
  a notes app.

Use the PHP manual and MDN as your references:

- [The PHP manual on superglobals](https://www.php.net/manual/en/language.variables.superglobals.php):
  the list of all the superglobals, with `$_SERVER` and `$_POST`.
- [The PHP manual on `$_POST`](https://www.php.net/manual/en/reserved.variables.post.php): the
  array of the POST data.
- [The PHP manual on `print_r()`](https://www.php.net/manual/en/function.print-r.php).
- [The PHP manual on `isset()`](https://www.php.net/manual/en/function.isset.php).
- [MDN: Sending form data](https://developer.mozilla.org/en-US/docs/Learn_web_development/Extensions/Forms/Sending_and_retrieving_form_data):
  how the browser sends a form, with GET and POST.
