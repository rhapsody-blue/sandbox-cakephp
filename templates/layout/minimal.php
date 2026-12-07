<?php
/**
 * Layout without the sidebar, used by the global 404 page.
 *
 * @var \App\View\AppView $this
 */
?>
<!DOCTYPE html>
<html lang="en" class="h-full antialiased">
<head>
    <?= $this->element('head') ?>
</head>
<body class="min-h-full">
    <?= $this->fetch('content') ?>
</body>
</html>
