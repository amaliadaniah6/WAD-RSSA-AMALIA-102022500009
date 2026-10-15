<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($page_title ?? APP_NAME) ?> | <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<?php if (is_logged_in()): ?>
<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?= BASE_URL ?>/dashboard/"><?= APP_NAME ?></a>
        <div class="text-white">
            <?= e($_SESSION['user']['nama']) ?>
            <a href="<?= BASE_URL ?>/auth/logout.php" class="btn btn-sm btn-outline-light ms-2">Logout</a>
        </div>
    </div>
</nav>
<?php endif; ?>
