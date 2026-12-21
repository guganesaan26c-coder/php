# Favourite List: my answers

## 1. Before the extra rules: which lines does the page source show between `<h1>` and `</main>` for the three favourites? Which lines for `$favourites = [];`?

With the three favourites, View Page Source shows:

```html
      <h1>Favourite web topics</h1>
      <ul>
        <li>Accessible HTML</li>
        <li>Responsive CSS</li>
        <li>Small JavaScript interactions</li>
      </ul>
```

If I change the array to `$favourites = [];`, it shows:

```html
      <h1>Favourite web topics</h1>
      <p>No favourites yet.</p>
```

## 2. After the extra rules: which lines does the page source show between `<h1>` and `</main>` for `$isPublic = false;` and the three favorites?

```html
      <h1>Favourite web topics</h1>
      <p>This list is private.</p>
```

## 3. A classmate checks for an empty list like this. What does the page show for `$favorite's = [];`? Why? What do you change?

```php
<?php if ($favourites === ''): ?>
  <p>No favourites yet.</p>
<?php else: ?>
  <ul>
    <?php foreach ($favourites as $favourite): ?>
      <li><?= $favourite ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
```

It shows an empty `<ul>` and no "No favorites yet." message, because an empty array is not the empty string, so the `else` branch runs and the loop has no items. Change the condition to `$favorite's === []`.

## 4. The array has four favourites. How many times does your loop run? How many times does your `if ($favourites === [])` check run? Why are the two numbers different?

The loop runs four times, once for each favourite. The `if` check only runs once because it decides whether to show the message or the list; after that, the loop goes through each item.
