<?php if(\Illuminate\Support\Facades\Route::has('admin.media.library')): ?>
    <div data-media-picker-modal class="fixed inset-0 z-[70] hidden items-center justify-center p-4 lg:pl-72">
        <div data-media-picker-backdrop class="absolute inset-0 bg-black/60"></div>

        <div class="relative flex max-h-[85vh] w-full max-w-4xl flex-col overflow-hidden rounded-2xl bg-white shadow-2xl">
            <div class="flex items-center justify-between gap-4 border-b border-gray-100 px-5 py-4">
                <div>
                    <h2 class="font-display text-lg font-bold text-tauf-ink">Médiathèque</h2>
                    <p class="text-xs text-tauf-gray">Cliquez sur une image pour l’utiliser dans le formulaire.</p>
                </div>
                <button type="button" data-media-picker-close class="rounded-full p-2 text-tauf-gray transition hover:bg-gray-100 hover:text-tauf-ink" aria-label="Fermer">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="border-b border-gray-100 px-5 py-3">
                <input
                    type="search"
                    data-media-picker-search
                    placeholder="Rechercher une image…"
                    class="w-full rounded-xl border border-gray-200 px-4 py-2 text-sm focus:border-tauf-green focus:outline-none">
            </div>

            <div class="overflow-y-auto p-5">
                <div data-media-picker-grid class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4">
                    <p class="col-span-full py-10 text-center text-sm text-tauf-gray">Chargement des images…</p>
                </div>
            </div>

            <div class="flex items-center justify-between gap-3 border-t border-gray-100 px-5 py-3">
                <p class="text-xs text-tauf-gray" data-media-picker-count></p>
                <a href="<?php echo e(route('admin.media.create')); ?>" class="btn-primary !py-2 text-xs">Téléverser une image</a>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php /**PATH C:\Project\tauf_ong\resources\views\partials\admin\media-picker.blade.php ENDPATH**/ ?>