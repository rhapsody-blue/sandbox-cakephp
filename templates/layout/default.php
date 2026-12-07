<?php
/**
 * Layout with the sidebar, used by every page except the global 404.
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
    <div class="min-h-screen">
        <?= $this->element('sidebar') ?>
        <main class="min-h-screen md:ml-56">
            <?= $this->fetch('content') ?>
        </main>
    </div>

    <?= $this->element('confirm_dialog') ?>
</body>
</html>
