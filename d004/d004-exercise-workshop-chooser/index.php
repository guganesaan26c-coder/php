<?php

$selectedWorkshop = '';
$message = 'Choose a workshop and submit the form.';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['workshop'])) {
        $selectedWorkshop = $_POST['workshop'];
    }

    if ($selectedWorkshop === 'layout') {
        $message = 'Layout workshop selected.';
    } elseif ($selectedWorkshop === 'accessibility') {
        $message = 'Accessibility workshop selected.';
    } elseif ($selectedWorkshop === 'testing') {
        $message = 'Testing workshop selected.';
    } else {
        $message = 'Choose a listed workshop.';
    }
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Workshop chooser</title>
  </head>
  <body>
    <main>
      <h1>Workshop chooser</h1>

      <form method="post">
        <label for="workshop">Workshop</label>
        <select id="workshop" name="workshop">
          <option value="">Choose a workshop</option>
          <option value="layout">Layout</option>
          <option value="accessibility">Accessibility</option>
          <option value="testing">Testing</option>
        </select>

        <button type="submit">Choose</button>
      </form>

      <p><?= $message ?></p>

      <?php if ($selectedWorkshop === 'accessibility'): ?>
        <p>Bring headphones for the screen reader practice.</p>
      <?php endif; ?>
    </main>
  </body>
</html>