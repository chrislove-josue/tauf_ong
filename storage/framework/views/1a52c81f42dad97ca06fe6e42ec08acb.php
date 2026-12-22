<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?php echo $__env->yieldContent('code', 'Erreur'); ?> · <?php echo $__env->yieldContent('title', 'Une erreur est survenue'); ?> — ONG TAUF</title>
    <link rel="icon" href="<?php echo e(asset('logo.jpg')); ?>" type="image/jpeg">

    <style>
        :root {
            --tauf-green: #147a3d;
            --tauf-green-dark: #0e5429;
            --tauf-green-light: #e8f3ec;
            --tauf-gold: #f2b418;
            --tauf-ink: #14201a;
            --tauf-cream: #faf8f3;
            --tauf-gray: #5b655f;
        }

        * { box-sizing: border-box; }

        html, body { margin: 0; min-height: 100%; }

        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 32px 18px;
            color: var(--tauf-ink);
            background: linear-gradient(135deg, var(--tauf-cream) 0%, var(--tauf-green-light) 100%);
            font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        .shell { width: 100%; max-width: 720px; }

        .card {
            padding: 44px 38px;
            text-align: center;
            background: #fff;
            border: 1px solid rgba(20, 122, 61, .12);
            border-radius: 28px;
            box-shadow: 0 24px 70px rgba(14, 84, 41, .12);
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 6px 14px 6px 6px;
            background: var(--tauf-cream);
            border: 1px solid rgba(20, 122, 61, .12);
            border-radius: 999px;
        }

        .brand img {
            width: 42px;
            height: 42px;
            padding: 5px;
            object-fit: contain;
            background: #fff;
            border-radius: 50%;
        }

        .brand span {
            font-size: 13px;
            font-weight: 800;
            letter-spacing: .08em;
            color: var(--tauf-green-dark);
        }

        .code {
            margin: 26px 0 10px;
            font-size: clamp(70px, 15vw, 116px);
            font-weight: 800;
            line-height: .9;
            letter-spacing: -.06em;
            color: var(--tauf-green);
        }

        .code::after {
            content: "";
            display: block;
            width: 66px;
            height: 5px;
            margin: 20px auto 0;
            background: var(--tauf-gold);
            border-radius: 999px;
        }

        h1 {
            margin: 0 0 14px;
            font-size: clamp(26px, 5vw, 38px);
            line-height: 1.2;
            letter-spacing: -.02em;
        }

        .message {
            max-width: 52ch;
            margin: 0 auto;
            font-size: 17px;
            line-height: 1.7;
            color: var(--tauf-gray);
        }

        .hint {
            max-width: 52ch;
            margin: 20px auto 0;
            padding: 13px 16px;
            font-size: 14px;
            line-height: 1.6;
            color: var(--tauf-green-dark);
            background: var(--tauf-green-light);
            border-radius: 14px;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 12px;
            margin-top: 32px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 46px;
            padding: 0 24px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            border: 2px solid transparent;
            border-radius: 999px;
            transition: background-color .2s ease, color .2s ease, transform .2s ease;
        }

        .btn:hover { transform: translateY(-1px); }

        .btn-primary {
            color: #fff;
            background: var(--tauf-green);
        }

        .btn-primary:hover { background: var(--tauf-green-dark); }

        .btn-outline {
            color: var(--tauf-green);
            background: #fff;
            border-color: var(--tauf-green);
        }

        .btn-outline:hover { background: var(--tauf-green-light); }

        .footer {
            margin: 22px 0 0;
            font-size: 12px;
            text-align: center;
            color: var(--tauf-gray);
        }

        @media (max-width: 520px) {
            .card { padding: 32px 22px; border-radius: 22px; }
            .actions { flex-direction: column; }
            .btn { width: 100%; }
        }
    </style>
</head>
<body>
    <main class="shell" role="main">
        <section class="card" aria-labelledby="error-title">
            <div class="brand">
                <img src="<?php echo e(asset('logo.jpg')); ?>" alt="Logo de l’ONG TAUF">
                <span>ONG TAUF</span>
            </div>

            <p class="code" aria-hidden="true"><?php echo $__env->yieldContent('code'); ?></p>
            <h1 id="error-title"><?php echo $__env->yieldContent('title'); ?></h1>
            <p class="message"><?php echo $__env->yieldContent('message'); ?></p>

            <?php if (! empty(trim($__env->yieldContent('hint')))): ?>
                <p class="hint"><?php echo $__env->yieldContent('hint'); ?></p>
            <?php endif; ?>

            <div class="actions">
                <?php $__env->startSection('actions'); ?>
                    <a class="btn btn-primary" href="/">Retour à l’accueil</a>
                    <a class="btn btn-outline" href="/contact">Nous contacter</a>
                <?php echo $__env->yieldSection(); ?>
            </div>
        </section>

        <p class="footer">ONG TAUF · Parakou, Bénin</p>
    </main>
</body>
</html>
<?php /**PATH C:\Project\tauf_ong\resources\views\errors\layout.blade.php ENDPATH**/ ?>