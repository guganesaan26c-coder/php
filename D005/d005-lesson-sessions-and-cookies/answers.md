# Sessions and cookies: my answers

One to three sentences for each answer is enough.

## 1. A member opens this page, selects Like twice, then opens the page in a private window.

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

(a) Describe what each window shows.

the private window shows likes; 0 because it has a separate session

(b) Give the requests that the browser sends, with their methods.


## 2. A classmate removed the two lines `header('Location: index.php');` and `exit;` from the page of question 1. The page still counts. What happens when the member selects Like and then reloads with the reload button?

reloading sends the POST again, so the count increases again and the browser may ask to confirm resending the form.

## 3. A classmate made the page of the section [Remember a value with a session](../03-remember-a-value-with-a-session/), with no redirect, but forgot `session_start();`. Right after Save 30 minutes, the page shows 30. When they open the page again, it shows 0, and PHP shows no message. Why does it work for one request, and not for the next one?

this question i never understand

## 4. A classmate says: "The session keeps the target in the browser, so the member can change it in the developer tools."

(a) State whether the classmate is right.

the classmate is wrong

(b) Describe what the browser keeps, and what the server keeps.

The browser keeps the session ID cookie, while the server keeps values such as the target.

## 5. A club member saved 30 on the computer in the lab. At home, on their own laptop, the page shows 0.

(a) Explain why the laptop shows 0.

the laptop has a different session so it has no saved target and starts a 0.

(b) Describe what the club would need to show the same target on both computers.

The club would need a member account and a database or another server-side storage system to share the target between both computers.

