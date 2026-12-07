<?php
/**
 * @var \App\View\AppView $this
 */
?>
<aside class="relative border-b bg-sidebar px-4 py-3 md:fixed md:inset-y-0 md:left-0 md:w-56 md:border-r md:border-b-0 md:p-5">
    <a href="<?= $this->Url->build(['_name' => 'tasks:index']) ?>" class="inline-flex items-center gap-2.5 text-lg font-bold tracking-tight text-foreground">
        <span class="grid size-7 place-items-center rounded-lg bg-brand text-brand-foreground">
            <?= $this->Ui->icon('check', size: 18, strokeWidth: 3) ?>
        </span>
        <span>Task Manager</span>
    </a>

    <nav class="mt-8 max-md:absolute max-md:top-2.5 max-md:right-4 max-md:mt-0">
        <a href="<?= $this->Url->build(['_name' => 'tasks:index']) ?>" class="inline-flex items-center gap-2 rounded-md px-2.5 py-2 text-sm font-medium text-secondary-foreground hover:bg-secondary">
            <?= $this->Ui->icon('list_todo', size: 17) ?>
            Tasks
        </a>
    </nav>
</aside>
