# Sessions and cookies

Members of the coding club practise at home between the meetings. Some practise 15 minutes a
day, and some 30 minutes. The club page now has two buttons, so that a member can save a
**practice target**, and the page shows it each time the member opens the page.

In D004, the page answered a form, and then forgot it. That is a problem for a target: the member
saves it once, and the page must still show it on the next visit. In this lesson, the page
remembers the target from one request to the next, with a **session**.

At the end of this lesson, the page works like this:

| What the member does | What the page shows |
| --- | --- |
| Opens the page for the first time | Practice target: 0 minutes |
| Selects Save 30 minutes | Practice target: 30 minutes |
| Opens the page again, or reloads it | Practice target: 30 minutes |
| Selects Clear | Practice target: 0 minutes |

As before, you predict, then run, then compare.

## A page that forgets

Start with the tools of D004: a form, and PHP that reads it.

1. Copy the folder `d005-lesson-sessions-and-cookies` to a place outside the lesson folder. This is your
   working folder for the lesson. It has `lesson.md`, this lesson as one Markdown file, and `answers.md`, with the questions that you
   answer at the end of the lesson.
2. Open the folder in VS Code.
3. In the folder, make a file with the name `index.php`.
4. Copy this code into `index.php`, and save it:

   ~~~php
   <?php

   $practiceTarget = 0;

   $action = '';
   if ($_SERVER['REQUEST_METHOD'] === 'POST') {
       if (isset($_POST['action'])) {
           $action = $_POST['action'];
       }
   }

   if ($action === 'short') {
       $practiceTarget = 15;
   } elseif ($action === 'long') {
       $practiceTarget = 30;
   }
   ?>
   <!doctype html>
   <html lang="en">
     <head>
       <meta charset="utf-8">
       <title>Practice target</title>
     </head>
     <body>
       <h1>Practice target</h1>
       <p>Practice target: <?= $practiceTarget ?> minutes</p>

       <form method="post">
         <button name="action" value="short">Save 15 minutes</button>
         <button name="action" value="long">Save 30 minutes</button>
       </form>
     </body>
   </html>
   ~~~

5. Open the terminal in VS Code with `` Ctrl+` ``.
6. Check the path of the terminal before you run a command in it. Some VS Code settings open the
   terminal in another folder. The prompt must end with the name of your working folder, for example
   `PS C:\Users\you\Documents\d005-lesson-sessions-and-cookies>` on Windows, or
   `you@MacBook d005-lesson-sessions-and-cookies %` on macOS. Then run `ls`: the list must show
   `index.php`.
   - If the prompt shows another folder, or `ls` does not show `index.php`, type `exit` to close
     this terminal. In the VS Code Explorer, right-click `index.php`, click "Open in Integrated
     Terminal", and check again.
7. Run `php -S localhost:8000`.
8. Open `http://localhost:8000` in your browser.

The page shows "Practice target: 0 minutes". The form has no menu, only two buttons. Both
buttons have `name="action"`. The browser sends the pair of the button that the member selects,
and only that one: **Save 30 minutes** sends `action=long`.

This block sets `$action` to `''` first, and changes it only for a POST request with an `action`
key. It does the same job as the `if` and `else` of D004, in fewer lines.

### Predict the next visit

Select **Save 30 minutes**. The page shows "Practice target: 30 minutes". Now open the page again:
select the address bar, and press Enter. Predict the target on the page.

<details>
<summary>Check your prediction</summary>

The page shows "Practice target: 0 minutes" again. The target is gone.

Each request runs `index.php` from the first line. The POST request set `$practiceTarget` to `30`,
and PHP sent the page. Then the request ended, and with it all its variables. The next request,
a GET, starts again with `$practiceTarget = 0;`. No variable lives from one request to the next.

</details>

## Remember a value with a session

A **session** keeps values on the server between the requests of one browser. PHP gives you the
array `$_SESSION`. A value that you put into `$_SESSION` in one request is still in `$_SESSION`
in the next request from the same browser.

`session_start()` must run first, at the top of the file. It finds the session of the browser,
or starts a new one, and fills `$_SESSION` with the values of that session.

Replace the PHP block at the top of `index.php` with this block, and save:

~~~php
<?php

session_start();

$action = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
    }
}

if ($action === 'short') {
    $_SESSION['practice_target'] = 15;
} elseif ($action === 'long') {
    $_SESSION['practice_target'] = 30;
}

$practiceTarget = 0;
if (isset($_SESSION['practice_target'])) {
    $practiceTarget = $_SESSION['practice_target'];
}
?>
~~~

The block now has two parts:

1. A button puts the target into the session: `$_SESSION['practice_target'] = 30;`.
2. Each request reads the target from the session into `$practiceTarget`. A new session has no
   key `'practice_target'`, so `isset()` comes first, as with `$_POST` in D004. Without a saved
   target, `$practiceTarget` stays `0`.

### Predict the next visit with a session

Select **Save 30 minutes**. Then open the page again with the address bar. Predict the target.

<details>
<summary>Check your prediction</summary>

The page shows "Practice target: 30 minutes". The POST request put `30` into the session. The
GET request, a new run of `index.php`, found it in `$_SESSION`.

</details>

### Predict a private window

Open a private window of your browser (in Chrome: **File > New Incognito Window**). Open
`http://localhost:8000` in it. Predict the target.

<details>
<summary>Check your prediction</summary>

The private window shows "Practice target: 0 minutes". The normal window still shows 30. Each
browser has its own session, and the private window counts as a different browser. The next
section shows how the server knows which browser sends a request.

</details>

Close the private window.

## The session cookie

The server keeps the values of the session. The browser keeps only a long random number, the
**session id**, in a **cookie**. A cookie is a small named value that the server gives to the
browser, and that the browser sends back with each later request to the same site.

The first `session_start()` for a browser adds this line to the head of the response. Your id is
different:

~~~text
Set-Cookie: PHPSESSID=7ced7d96339ca99bebbd2c5a65804454; path=/; HttpOnly; SameSite=Lax
~~~

You can see the cookie in the browser:

1. Right-click the page, and select **Inspect**.
2. Select the **Application** tab. If you do not see it, select `>>` to find it.
3. Under **Cookies**, select `http://localhost:8000`.

The table has one row: the name `PHPSESSID`, and the id as its value. Its **HttpOnly** column
has a tick: JavaScript in the page cannot read this cookie.

![The browser sends the request with the cookie PHPSESSID=7ced7d. The server uses the id to find the session data practice_target = 30, and the page shows Practice target: 30 minutes. The browser keeps only the id, and the server keeps the value.](assets/visuals/01-session-id-and-data.png)

*The browser keeps the session id. The server keeps the values of the session.*

### Predict a deleted cookie

In the Application tab, select the `PHPSESSID` row, and press the Delete key. Then reload the
page. Predict the target.

<details>
<summary>Check your prediction</summary>

The page shows "Practice target: 0 minutes". The browser sent no session id, so
`session_start()` started a new, empty session. The old session with 30 is still on the server,
but no browser has its id any more. PHP deletes such old sessions after some time.

</details>

Select **Save 30 minutes** again, so that the session has a target.

## The browser asks to send the form again

Select **Save 15 minutes**. Then reload the page with the reload button of the browser (not with
the address bar).

### Predict the reload

What does the browser do?

<details>
<summary>Check your prediction</summary>

The browser asks whether to send the form again (in Chrome: "Confirm Form Resubmission"). The
last request was a POST, and a reload repeats the last request. If the member confirms, the
browser sends `action=short` again.

For a target, a repeated POST does no harm. For a page that adds one to a counter, as in E07, or
that orders a T-shirt, each reload adds one more.

</details>

Cancel the question.

## Answer a POST with a redirect

The fix is a **redirect**. After it changes the session, the page does not send HTML. It sends
only an answer that says "load `index.php`". The browser then loads the page with a new GET
request. The last request is now a GET, so a reload repeats the GET, and the browser asks
nothing.

`header('Location: index.php');` adds the redirect to the head of the response. `exit;` stops
the file there, so that PHP sends no HTML after it. Replace the `if` that saves the target with
this code, and save:

~~~php
if ($action === 'short') {
    $_SESSION['practice_target'] = 15;
    header('Location: index.php');
    exit;
} elseif ($action === 'long') {
    $_SESSION['practice_target'] = 30;
    header('Location: index.php');
    exit;
}
~~~

### Predict the terminal

Select **Save 30 minutes**. Predict how many new request lines the terminal shows.

<details>
<summary>Check your prediction</summary>

Two lines:

~~~text
[Sat Dec 12 17:24:51 2026] [::1]:52289 [302]: POST /
[Sat Dec 12 17:24:51 2026] [::1]:52290 [200]: GET /index.php
~~~

The code `302` means "the page is at another address": the redirect. The browser follows it at
once, with `GET /index.php`. The page shows "Practice target: 30 minutes", and the address bar
shows `http://localhost:8000/index.php`.

Reload the page with the reload button. The browser asks nothing now, because the last request
was a GET.

</details>

This pattern has a name: **Post/Redirect/Get**. A POST changes something, the response
redirects, and a GET shows the result.

`header()` must come before any HTML. The head of a response goes to the browser before its
HTML. When the HTML has started, the head is gone, and PHP can no longer add a line to it. See
"When something goes wrong".

## Clear the target

The member also wants to remove the target. `unset()` removes one key from an array. Copy this
button into the form, below the other two:

~~~php
<button name="action" value="clear">Clear</button>
~~~

Then copy this code into the PHP block, right after the `if` that saves the target, and save:

~~~php
if ($action === 'clear') {
    unset($_SESSION['practice_target']);
    header('Location: index.php');
    exit;
}
~~~

Select **Clear**. The page shows "Practice target: 0 minutes". The key is gone from the session,
so `isset()` is `false`, and `$practiceTarget` stays `0`. The session itself still exists, with
the same id.

## An unknown action

The page cannot trust the value of `action`, as in D004. Test a value that the page does not
know: select **Save 15 minutes** first. Then, in the developer tools, change the `value` of the
**Clear** button from `clear` to `huge`, and select **Clear**.

### Predict the unknown action

Predict the target on the page, and the line in the terminal.

<details>
<summary>Check your prediction</summary>

The page shows "Practice target: 15 minutes", and the terminal shows `[200]: POST /`, not
`[302]`. `'huge'` matches no `if`, so the code changes nothing and sends no redirect. The page
shows the target that is in the session.

</details>

Reload the page with the address bar, so that the developer tools change is gone.

## What a session does not do

A session remembers values for one browser. It does not prove who the member is. Anyone who uses
the same browser gets the same session. The session also ends: the browser usually deletes the
`PHPSESSID` cookie when it closes, and PHP deletes a session that nobody used for some time. Keep
nothing in a session that must last, such as a list of members. That needs a database, in a later
module.

## Put the page together

This is the whole page. If your file is different, copy this code into `index.php`, and save.

~~~php
<?php

session_start();

$action = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
    }
}

if ($action === 'short') {
    $_SESSION['practice_target'] = 15;
    header('Location: index.php');
    exit;
} elseif ($action === 'long') {
    $_SESSION['practice_target'] = 30;
    header('Location: index.php');
    exit;
}

if ($action === 'clear') {
    unset($_SESSION['practice_target']);
    header('Location: index.php');
    exit;
}

$practiceTarget = 0;
if (isset($_SESSION['practice_target'])) {
    $practiceTarget = $_SESSION['practice_target'];
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Practice target</title>
  </head>
  <body>
    <h1>Practice target</h1>
    <p>Practice target: <?= $practiceTarget ?> minutes</p>

    <form method="post">
      <button name="action" value="short">Save 15 minutes</button>
      <button name="action" value="long">Save 30 minutes</button>
      <button name="action" value="clear">Clear</button>
    </form>
  </body>
</html>
~~~

Test the table at the start of the lesson, one row at a time.

## Challenge: one button to switch

The club wants a smaller form. A new button **Switch** changes the target to the other value.

Rules:

- Add a button **Switch** with `name="action"` and `value="switch"`. Keep the other three buttons.
- With the target 15, **Switch** saves 30. With the target 30, **Switch** saves 15.
- With no target, **Switch** saves 15.
- After the change, the page redirects, as for the other buttons.

| Target before | Switch | Target after |
| ---: | --- | ---: |
| 0 (no target) | selected | 15 |
| 15 | selected | 30 |
| 30 | selected | 15 |

<details>
<summary>Hint 1</summary>

The new value depends on the value in the session now. Which variable holds that value? Where
in the file must PHP read it, so that it is ready when the switch runs?

</details>

<details>
<summary>Hint 2</summary>

Inside the `if` for `'switch'`, a second `if` chooses the new value. Is "no target" a separate
case, or can it go with one of the two others?

</details>

## Use what you learned in the exercises

Do the two exercises of this lesson. The list of the exercises, and what you submit, are in
the exercises.

## When something goes wrong

### The value is gone after the redirect, and PHP shows no message

Check that `session_start();` is in the file, at the top of the PHP block. Without it, `$_SESSION`
is an ordinary array that ends with the request. PHP gives no warning for this.

### `Warning: Cannot modify header information - headers already sent by (output started at ...)`

PHP had already sent HTML when `header()` ran. The message names the file and the line where the
output started. Move the PHP code with `header()` above all HTML. Look also for a space or an
empty line before `<?php` in the first line.

The built-in server holds back the first 4096 characters of the output, so on a small page you
may not see this warning. Do not count on that: a bigger page, or a server with other settings,
shows it.

### `Warning: session_start(): Session cannot be started after headers have already been sent`

The same problem, for `session_start()`: it adds the cookie to the head of the response, so it
must also come before all HTML.

### The browser asks to send the form again

A POST answers with HTML in place of a redirect. Check that each `if` that changes the session
ends with `header('Location: index.php');` and `exit;`.

### The page shows HTML or a warning after the redirect line

`exit;` is missing after `header()`. Without it, PHP runs the rest of the file, also the code
that must not run.

### Each browser shows a different target

That is how sessions work: each browser, and each private window, has its own session.

## Explain what you learned

Each question uses code that is not in the lesson. Work out the answer first, then check it in
your working folder with the server.

Your working folder already has `answers.md`, with these questions. Write your answers in
the file:

````markdown
# Sessions and cookies: my answers

One to three sentences for each answer is enough.

## 1. A member opens this page, selects Like twice, then opens the page in a private window. What does each window show? Write the requests that the browser sends, with their methods.

```php
<?php

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_SESSION['likes'])) {
        $_SESSION['likes'] = $_SESSION['likes'] + 1;
    } else {
        $_SESSION['likes'] = 1;
    }
    header('Location: index.php');
    exit;
}

$likes = 0;
if (isset($_SESSION['likes'])) {
    $likes = $_SESSION['likes'];
}
?>
<p>Likes: <?= $likes ?></p>
<form method="post">
  <button>Like</button>
</form>
```


## 2. A classmate removed the two lines `header('Location: index.php');` and `exit;` from the page of question 1. The page still counts. What happens when the member selects Like and then reloads with the reload button?


## 3. A classmate made the page of the section "Remember a value with a session", with no redirect, but forgot `session_start();`. Right after Save 30 minutes, the page shows 30. When they open the page again, it shows 0, and PHP shows no message. Why does it work for one request, and not for the next one?


## 4. A classmate says: "The session keeps the target in the browser, so the member can change it in the developer tools." Is that right? What does the browser keep, and what does the server keep?


## 5. A club member saved 30 on the computer in the lab. At home, on their own laptop, the page shows 0. Why? What would the club need to show the same target on both computers?
````

1. Open `answers.md` in your working folder.
2. Write your answer below each question.
3. Save the file.

## What comes next

Next, do the two exercises (see the exercises). E08 shows how a page keeps a
value in a cookie of its own, in the browser.

This is the last lesson of CS 1.1. With variables, conditions, loops, functions, forms and
sessions, you can now build a small PHP site that answers each request and remembers values for
each browser.

## References

The lesson gives you everything that you need for the exercises. To learn more about PHP, spend
some of your own time on this free video series:

- [PHP For Beginners](https://laracasts.com/series/php-for-beginners-2023-edition): a free video
  series by Jeffrey Way on Laracasts. Its episodes on sessions use them for a login, which goes
  beyond this module.

Use the PHP manual and MDN as your references:

- [The PHP manual on sessions](https://www.php.net/manual/en/book.session.php).
- [The PHP manual on `header()`](https://www.php.net/manual/en/function.header.php).
- [MDN: Using HTTP cookies](https://developer.mozilla.org/en-US/docs/Web/HTTP/Guides/Cookies):
  how a server gives a cookie to the browser, and how the browser sends it back.
