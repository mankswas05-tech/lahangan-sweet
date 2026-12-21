<dialog id="reservation-ticket-dialog" aria-labelledby="reservation-ticket-dialog-title" class="m-auto w-[min(96vw,900px)] max-w-none rounded-2xl bg-white p-0 text-stone-800 shadow-2xl backdrop:bg-black/70">
    <div class="flex items-center justify-between gap-4 border-b border-stone-200 px-5 py-4">
        <h2 id="reservation-ticket-dialog-title" class="font-semibold text-[#1B382B]">Tiket reservasi</h2>
        <button type="button" data-close-ticket aria-label="Tutup pratinjau tiket" class="rounded-lg px-3 py-1 text-2xl leading-none text-stone-500 hover:bg-stone-100 hover:text-stone-800 focus:outline-none focus:ring-2 focus:ring-[#1B382B]">&times;</button>
    </div>
    <iframe data-ticket-preview title="Pratinjau tiket reservasi" class="h-[75vh] w-full bg-[#F6F5F0]"></iframe>
    <div class="flex justify-end gap-3 border-t border-stone-200 px-5 py-4">
        <button type="button" data-close-ticket class="rounded-lg border border-stone-200 px-4 py-2 text-sm font-semibold text-stone-700 hover:bg-stone-50">Tutup</button>
        <button type="button" data-print-ticket disabled class="rounded-lg bg-[#1B382B] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#294C3A] disabled:cursor-not-allowed disabled:opacity-50">Cetak</button>
    </div>
</dialog>

<script>
    (() => {
        const dialog = document.getElementById('reservation-ticket-dialog');
        const preview = dialog.querySelector('[data-ticket-preview]');
        const printButton = dialog.querySelector('[data-print-ticket]');
        const title = dialog.querySelector('#reservation-ticket-dialog-title');

        preview.addEventListener('load', () => {
            printButton.disabled = false;
        });

        document.querySelectorAll('[data-open-ticket]').forEach((button) => {
            button.addEventListener('click', () => {
                printButton.disabled = true;
                title.textContent = `Tiket reservasi - ${button.dataset.bookingCode}`;
                preview.src = button.dataset.ticketUrl;
                dialog.showModal();
            });
        });

        printButton.addEventListener('click', () => preview.contentWindow.print());
        dialog.querySelectorAll('[data-close-ticket]').forEach((button) => {
            button.addEventListener('click', () => dialog.close());
        });
        dialog.addEventListener('close', () => {
            preview.src = 'about:blank';
            printButton.disabled = true;
        });
        dialog.addEventListener('click', (event) => {
            if (event.target === dialog) {
                dialog.close();
            }
        });
    })();
</script>
<?php /**PATH C:\xampp\htdocs\lahangan-sweet\resources\views/reservasi/partials/ticket-modal.blade.php ENDPATH**/ ?>