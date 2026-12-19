<?php if(session('duplicate_message')): ?>
    <div id="tauf-duplicate-modal" role="alertdialog" aria-modal="true" aria-labelledby="tauf-duplicate-title" aria-describedby="tauf-duplicate-text"
        class="fixed inset-0 z-[100] flex items-center justify-center overflow-y-auto bg-tauf-ink/75 p-4 backdrop-blur-sm">
        <div class="absolute inset-0" data-duplicate-close aria-hidden="true"></div>

        <div class="relative w-full max-w-xl rounded-3xl bg-white p-7 shadow-2xl sm:p-10" role="document">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-tauf-red/10 text-4xl font-bold text-tauf-red" aria-hidden="true">!</div>

            <p class="mt-6 text-center text-xs font-bold uppercase tracking-[0.3em] text-tauf-red">Attention</p>

            <h2 id="tauf-duplicate-title" class="mt-2 text-center font-serif text-3xl font-bold leading-tight text-tauf-ink sm:text-4xl">
                Inscription déjà enregistrée
            </h2>

            <p id="tauf-duplicate-text" class="mt-5 rounded-2xl bg-tauf-red/5 px-5 py-5 text-center text-lg font-semibold leading-relaxed text-tauf-red sm:text-xl">
                <?php echo e(session('duplicate_message')); ?>

            </p>

            <p class="mt-4 text-center text-sm leading-relaxed text-tauf-gray">
                Pour éviter les doublons, une seule inscription est acceptée par élève et par édition.
                Si vous avez déjà envoyé votre inscription, vous n’avez rien à faire.
            </p>

            <div class="mt-7 flex justify-center">
                <a href="<?php echo e(url()->current()); ?>" data-duplicate-close
                    class="inline-flex items-center justify-center rounded-full bg-tauf-green px-10 py-3.5 text-sm font-bold text-white shadow-lg transition hover:bg-tauf-green-dark focus:outline-none">
                    J’ai compris
                </a>
            </div>
        </div>
    </div>

    <script>
        (function () {
            var modal = document.getElementById('tauf-duplicate-modal');
            if (!modal) return;

            var previousOverflow = document.body.style.overflow;
            document.body.style.overflow = 'hidden';

            function close(event) {
                if (event) event.preventDefault();
                modal.remove();
                document.body.style.overflow = previousOverflow;
                document.removeEventListener('keydown', onKeydown);
            }

            function onKeydown(event) {
                if (event.key === 'Escape') close();
            }

            modal.querySelectorAll('[data-duplicate-close]').forEach(function (element) {
                element.addEventListener('click', close);
            });
            document.addEventListener('keydown', onKeydown);

            var action = modal.querySelector('a[data-duplicate-close]');
            if (action) action.focus();
        })();
    </script>
<?php endif; ?>
<?php /**PATH C:\Project\tauf_ong\resources\views/components/front/duplicate-alert.blade.php ENDPATH**/ ?>