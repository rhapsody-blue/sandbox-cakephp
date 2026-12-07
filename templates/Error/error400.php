<?php
/**
 * 4xx error page. In debug mode CakePHP's developer error page is shown instead.
 *
 * @var \App\View\AppView $this
 * @var string $message
 * @var string $url
 * @var int $code
 */
use Cake\Core\Configure;

if (Configure::read('debug')) :
    $this->setLayout('dev_error');

    $this->assign('title', $message);
    $this->assign('templateName', 'error400.php');

    $this->start('file');
    echo $this->element('auto_table_warning');
    $this->end();
    ?>
    <h2><?= h($message) ?></h2>
    <p class="error">
        <strong><?= __d('cake', 'Error') ?>: </strong>
        <?= __d('cake', 'The requested address {0} was not found on this server.', "<strong>'{$url}'</strong>") ?>
    </p>
    <?php
    return;
endif;

if ($code === 404) :
    $this->setLayout('minimal');
    $this->assign('pageTitle', 'Page not found');
    ?>
    <section class="flex min-h-[50vh] flex-col items-center justify-center px-6 text-center">
        <div class="mb-3 grid size-[46px] place-items-center rounded-2xl bg-violet-50 text-violet-600">
            <?= $this->Ui->icon('list_todo', size: 22) ?>
        </div>
        <h1 class="mb-2 text-2xl font-bold">Page not found</h1>
        <p class="mb-4 text-xs text-muted-foreground">We couldn&rsquo;t find the page you were looking for.</p>
        <a href="<?= $this->Url->build(['_name' => 'tasks:index']) ?>" class="<?= $this->Ui->buttonClasses(size: 'form') ?>">Return to tasks</a>
    </section>
    <?php
    return;
endif;

echo $this->element('error_page');
