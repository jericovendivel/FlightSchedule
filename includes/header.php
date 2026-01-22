<!-- Vendivel, Jerico B.
 CYB - 201 -->
<?php ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Flight Schedule | Cards Layout</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>
<header class="site-header">
  <div class="container header-flex">
    <div>
      <h1>Flight Schedule</h1>
    </div>
    <div class="chip">
      Updated:
      <?= (new DateTime("now", new DateTimeZone("Asia/Manila")))->format("M j, Y • g:i A") ?>
      (Asia/Manila)
    </div>
  </div>
</header>
