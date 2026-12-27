# Session-Based Counter: my answers

## 1. Before the extra rules, look at the second check-in.

(a) Give the requests that the terminal shows.

the terminal show a post with status 302 then a get /index.php with status 200

(b) Give the value of `$_SESSION['check_ins']` before and after each request.

$_SESSION['check_ins'] is 1; after it, it is 2. During the redirected GET, it remains 2


## 2. After the extra rules, look at Undo when the count is 0.

(a) Describe what your code does for Undo when the count is 0.

it does not decrease the count so the stays 0

(b) Give the lines that stop the count from going below 0.

<?php
if ($checkIns > 0) {
    $_SESSION['check_ins'] = $checkIns - 1
}

## 3. A classmate wrote the increment like this.

```php
if ($action === 'increment') {
    $_SESSION['check_ins'] = $checkIns + 1;
    header('Location: index.php');
    exit;
}

$checkIns = 0;
if (isset($_SESSION['check_ins'])) {
    $checkIns = $_SESSION['check_ins'];
}
```

(a) State what the page shows after one check-in.

the page show 1 after one check-in

(b) Explain why the page shows this number.

$_SESSION['check_ins'] as 1, redirects, and then reads 1 into $checkIns.


## 4. Another classmate wrote `$_SESSION['check_ins'] = 0;` for Clear, in place of `unset()`.

(a) State whether the page shows the same thing.

yes the page shows 0

(b) Describe what is different in the session.


## 5. The page counts check-ins per browser. A member checks in on their phone and on their laptop on the same day.

(a) State what each device shows.

both devices show their own separate count

(b) Explain whether the two counts are a problem for the club.