<?php
/**
 * 5xx error page. In debug mode CakePHP's developer error page is shown instead.
 *
 * @var \App\View\AppView $this
 * @var string $message
 * @var \Throwable $error
 */
use Cake\Core\Configure;
use Cake\Error\Debugger;

if (Configure::read('debug')) :
    $this->setLayout('dev_error');

    $this->assign('title', $message);
    $this->assign('templateName', 'error500.php');

    $this->start('file');
    if ($error instanceof Error) :
        $file = $error->getFile();
        $line = $error->getLine();
        ?>
        <strong>Error in: </strong>
        <?= $this->Html->link(sprintf('%s, line %s', Debugger::trimPath($file), $line), Debugger::editorUrl($file, $line)) ?>
        <?php
    endif;
    echo $this->element('auto_table_warning');
    $this->end();
    ?>
    <h2><?= __d('cake', 'An Internal Error Has Occurred.') ?></h2>
    <p class="error">
        <strong><?= __d('cake', 'Error') ?>: </strong>
        <?= h($message) ?>
    </p>
    <?php
    return;
endif;

echo $this->element('error_page');
