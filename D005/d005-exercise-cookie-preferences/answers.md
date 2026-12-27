# Cookie Preferences: my answers

## 1. Before the extra rules, select Save dark.

(a) Give the requests that the browser sends.

the browser sends a post or get request for the button action then a redirected get to index.php

(b) Identify the request in which `$_COOKIE['theme_preference']` has the value `'dark'` for the first time.

$_COOKIE['theme_preference'] contains 'dark' for the first time in the redirected GET, because the cookie was created in the previous response.



## 2. After the extra rules, the cookie lasts 30 days.

(a) Give your calculation for 30 days.

time() + (30 * 24 * 60 * 60)

(b) State the end time that the Application tab shows for the cookie.

it shows the exact date and time 30 days after the cookie was saved in the application tab


## 3. A classmate wrote the Clear call like this. After Clear, the page still says "Dark theme preference saved.". Why does the page still say this?

```php
setcookie('theme', '', time() - 3600, '/');
```


## 4. Another classmate wants a shorter page, and writes `<p>Saved: <?= $_COOKIE['theme_preference'] ?></p>`.

(a) State what a member can make the page show.

a member can change the cookie to text such as blue,hello or HTML and make the page display it

(b) Explain why the classmate's line is a problem.

the prints into the page it should instead accept only known values such as light ,dark,and contrast


## 5. The lesson kept the practice target in a session, and this exercise keeps the look in a cookie.

(a) State where the value is kept in each case.

a session keeps the value on server and stores only a session ID in the browser

(b) Identify which of the two values the member can change in the developer tools.

a member can change the cookie value in developer tools but not the session value directly