# PHP Event Card: my answers

## 1. Before the extra rules: which lines does the page source show between `<body>` and `</body>`?

```html
    <main>
      <article>
        <h1>Community code hour</h1>
        <p>Topic: Building pages with PHP</p>
        <p>Length: 30 minutes</p>
      </article>
    </main>
```

## 2. After the extra rules: which lines does the page source show between `<body>` and `</body>`?

```html
    <main>
      <article>
        <h1>Community code hour in Lab 3</h1>
        <p>Topic: Building pages with PHP</p>
        <p>Room: Lab 3</p>
        <p>Length: 30 minutes, with a 10 minute break</p>
      </article>
    </main>
```

## 3. A classmate typed the heading by hand. The club changes `$eventTitle` to `'Evening code hour'`. What do the tab and the heading show now? Which line must the classmate change, and how?

```php
<title><?= $eventTitle ?></title>
...
<h1>Community code hour</h1>
```

The tab changes to `Evening code hour`, but the heading stays `Community code hour` because it was typed in by hand. I would change the heading line to `<h1><?= $eventTitle ?></h1>` so it uses the variable too.

## 4. A classmate's room line has a mistake. What does the page show? Which part of the line is wrong?

```php
<p>Room: <?= $room ></p>
```

The page gets a PHP parse error because the echo is not closed. The line needs `?>` after `$room`, like this: `<p>Room: <?= $room ?></p>`.

## 5. The club wants the tab to show `Community code hour - Saturday coding club`, and the heading must not change. Which line do you change, and what does it look like? Why does the heading not change?


I would change the title line to `<title><?= $eventTitle ?> - Saturday coding club</title>`. The heading stays the same because I only changed the `<title>` line, not the heading line.
