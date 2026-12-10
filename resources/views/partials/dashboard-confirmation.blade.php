<dialog id="dashboard-confirmation" aria-labelledby="dashboard-confirmation-title" aria-describedby="dashboard-confirmation-message"
    class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border border-slate-200 bg-white p-0 text-slate-900 shadow-2xl backdrop:bg-slate-950/60">
    <div class="border-t-4 border-[#F5B800] px-5 py-6 sm:px-6">
        <h2 id="dashboard-confirmation-title" class="text-xl font-bold text-[#002a52]">Confirm deletion</h2>
        <p id="dashboard-confirmation-message" class="mt-2 break-words leading-relaxed text-slate-700"></p>

        <div class="mt-6 flex flex-wrap justify-end gap-3">
            <button type="button" data-confirm-cancel autofocus class="min-h-11 rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 focus-visible:ring-2 focus-visible:ring-[#0056B3] focus-visible:ring-offset-2">
                Cancel
            </button>
            <button type="button" data-confirm-submit class="min-h-11 rounded-lg bg-red-700 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800 focus-visible:ring-2 focus-visible:ring-[#0056B3] focus-visible:ring-offset-2 data-[tone=neutral]:bg-[#0056B3] data-[tone=neutral]:hover:bg-[#002a52]">
                Delete
            </button>
        </div>
    </div>
</dialog>

<script>
    (() => {
        const dialog = document.getElementById('dashboard-confirmation');
        const title = document.getElementById('dashboard-confirmation-title');
        const message = document.getElementById('dashboard-confirmation-message');
        const cancelButton = dialog.querySelector('[data-confirm-cancel]');
        const confirmButton = dialog.querySelector('[data-confirm-submit]');

        let pending = null;
        let approvedForm = null;

        document.addEventListener('submit', (event) => {
            const form = event.target;

            if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-confirm') || form === approvedForm || event.defaultPrevented) {
                return;
            }

            event.preventDefault();

            if (pending) {
                return;
            }

            pending = { form, submitter: event.submitter };
            title.textContent = form.dataset.confirmTitle ?? 'Confirm deletion';
            message.textContent = form.dataset.confirm;
            confirmButton.textContent = form.dataset.confirmAction ?? 'Delete';
            confirmButton.dataset.tone = form.dataset.confirmTone ?? 'danger';

            dialog.showModal();
            cancelButton.focus();
        });

        function dismiss() {
            const trigger = pending?.submitter;
            pending = null;
            dialog.close();
            trigger?.focus();
        }

        cancelButton.addEventListener('click', dismiss);

        dialog.addEventListener('cancel', (event) => {
            event.preventDefault();
            dismiss();
        });

        confirmButton.addEventListener('click', () => {
            if (!pending) {
                return;
            }

            const { form, submitter } = pending;
            dismiss();
            approvedForm = form;

            try {
                form.requestSubmit(submitter?.form === form ? submitter : undefined);
            } finally {
                approvedForm = null;
            }
        });
    })();
</script>
