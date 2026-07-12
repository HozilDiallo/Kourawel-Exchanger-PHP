<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Kourawel Exchanger') ?> - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="d-flex" style="min-height: 100vh;">
        <div class="bg-dark text-white" style="width: 250px; flex-shrink: 0;">
            <div class="p-3 border-bottom border-secondary">
                <h5 class="mb-0"><i class="fas fa-exchange-alt me-2"></i>Kourawel</h5>
                <small class="text-secondary">Espace Admin</small>
            </div>
            <div class="p-3">
                <div class="text-center mb-3">
                    <div class="bg-secondary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 64px; height: 64px;">
                        <i class="fas fa-user-shield fa-2x"></i>
                    </div>
                    <p class="mt-2 mb-0 fw-bold"><?= htmlspecialchars(\Auth::user()['name'] . ' ' . \Auth::user()['surname']) ?></p>
                    <small class="text-secondary"><?= htmlspecialchars(\Auth::user()['country'] ?? 'Admin') ?></small>
                </div>
            </div>
            <ul class="nav nav-pills flex-column px-2">
                <li class="nav-item">
                    <a class="nav-link text-white <?= str_contains($_innerView ?? '', 'admin.dashboard') ? 'active bg-primary' : '' ?>" href="/admin/dashboard">
                        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white <?= str_contains($_innerView ?? '', 'admin.transactions') ? 'active bg-primary' : '' ?>" href="/admin/transactions">
                        <i class="fas fa-exchange-alt me-2"></i>Transactions
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white <?= str_contains($_innerView ?? '', 'admin.others') ? 'active bg-primary' : '' ?>" href="/admin/others">
                        <i class="fas fa-list me-2"></i>Historique
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white <?= str_contains($_innerView ?? '', 'admin.settings') ? 'active bg-primary' : '' ?>" href="/admin/settings">
                        <i class="fas fa-cog me-2"></i>Paramètres
                    </a>
                </li>
                <li class="nav-item mt-3">
                    <a class="nav-link text-danger" href="/auth/logout">
                        <i class="fas fa-sign-out-alt me-2"></i>Déconnexion
                    </a>
                </li>
            </ul>
        </div>

        <div class="flex-grow-1 p-4 bg-light">
            <?php if ($msg = sessionFlash('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($msg) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (!empty($_SESSION['errors'])): ?>
                <?php foreach ($_SESSION['errors'] as $field => $errs): ?>
                    <?php $msgs = is_array($errs) ? $errs : [$errs]; ?>
                    <?php foreach ($msgs as $msg): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($msg) ?></div>
                    <?php endforeach; ?>
                <?php endforeach; ?>
                <?php unset($_SESSION['errors']); ?>
            <?php endif; ?>
            <?php view($_innerView, $_innerData); ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="/js/app.js"></script>
</body>
</html>
