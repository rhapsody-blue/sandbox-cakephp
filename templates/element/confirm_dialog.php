<?php
/**
 * Shared confirmation dialog for forms with data-confirm (see webroot/js/confirm-dialog.js).
 *
 * @var \App\View\AppView $this
 */
?>
<dialog id="confirm-dialog"
        role="alertdialog"
        aria-labelledby="confirm-dialog-title"
        aria-describedby="confirm-dialog-message"
        class="m-auto w-[calc(100%-2rem)] max-w-sm rounded-xl bg-popover p-4 text-popover-foreground shadow-lg ring-1 ring-foreground/10 backdrop:bg-black/10 backdrop:backdrop-blur-xs">
    <form method="dialog" class="grid gap-4">
        <div class="grid gap-1.5 text-left">
            <h2 id="confirm-dialog-title" class="text-base font-medium">Delete task?</h2>
            <p id="confirm-dialog-message" class="text-sm text-muted-foreground"></p>
        </div>
        <div class="-mx-4 -mb-4 flex flex-col-reverse gap-2 rounded-b-xl border-t bg-muted/50 p-4 sm:flex-row sm:justify-end">
            <button type="submit" value="cancel" class="<?= $this->Ui->buttonClasses('outline') ?>" autofocus>Cancel</button>
            <button type="submit" value="confirm" class="<?= $this->Ui->buttonClasses('destructive') ?>">Delete task</button>
        </div>
    </form>
</dialog>
