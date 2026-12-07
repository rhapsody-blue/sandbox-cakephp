<?php
/**
 * "Unexpected error" page for every error except 404. For a failed GET request
 * "Retry" reloads the same URL; otherwise it links back to the task list.
 *
 * @var \App\View\AppView $this
 */
$this->setLayout('default');
$this->assign('pageTitle', 'Error');

$retryUrl = null;
if ($this->request->is('get')) {
    $target = $this->request->getRequestTarget();
    // Only same-origin paths: "//host" and "/\host" would leave the app.
    if (preg_match('#\A/(?![/\\\\])#', $target)) {
        $retryUrl = $target;
    }
}

$link = $retryUrl === null
    ? sprintf(
        '<a href="%s" class="%s">Return to tasks</a>',
        $this->Url->build(['_name' => 'tasks:index']),
        $this->Ui->buttonClasses('outline', 'form'),
    )
    : sprintf('<a href="%s" class="%s">Retry</a>', h($retryUrl), $this->Ui->buttonClasses('outline', 'form'));
?>
<section class="<?= $this->Ui->pageClasses() ?>">
    <?= $this->element('alert', ['html' => sprintf(
        '<div class="flex flex-wrap items-center justify-between gap-3"><span>%s</span>%s</div>',
        'An unexpected error occurred. Please try again.',
        $link,
    )]) ?>
</section>
