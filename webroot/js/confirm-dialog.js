// Asks for confirmation with the styled <dialog id="confirm-dialog"> before
// submitting any form with a data-confirm message (e.g. the delete buttons).
// Optional data-confirm-title / data-confirm-button on the form override the
// default "Delete task?" / "Delete task" labels.
(() => {
  const dialog = () => document.getElementById("confirm-dialog");

  document.addEventListener("submit", (event) => {
    const form = event.target;
    const element = dialog();
    if (!(form instanceof HTMLFormElement) || !form.dataset.confirm || !element) {
      return;
    }

    event.preventDefault();

    const title = element.querySelector("#confirm-dialog-title");
    const message = element.querySelector("#confirm-dialog-message");
    const confirmButton = element.querySelector('button[value="confirm"]');
    title.dataset.default ??= title.textContent;
    confirmButton.dataset.default ??= confirmButton.textContent;

    title.textContent = form.dataset.confirmTitle || title.dataset.default;
    confirmButton.textContent = form.dataset.confirmButton || confirmButton.dataset.default;
    message.textContent = form.dataset.confirm;

    element.returnValue = "";
    element.addEventListener(
      "close",
      () => {
        if (element.returnValue === "confirm") {
          // submit() skips the submit event, so the dialog is not shown again.
          form.submit();
        }
      },
      { once: true },
    );
    element.showModal();
  });
})();
