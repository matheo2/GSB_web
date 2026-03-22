<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title ?? APP_NAME); ?> - <?php echo htmlspecialchars(APP_NAME); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="public/css/app.css">
    <?php if (!empty($additional_css)): ?>
        <?php foreach ($additional_css as $cssFile): ?>
            <link rel="stylesheet" href="<?php echo htmlspecialchars($cssFile); ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body class="app-body">
    <?php if (Auth::check()): ?>
        <?php $navPage = $currentPage ?? ($_GET['controller'] ?? 'dashboard'); ?>
        <nav class="navbar navbar-expand-lg navbar-dark navbar-gsb">
            <div class="container-fluid px-4">
                <a class="navbar-brand" href="index.php?controller=dashboard">
                    <span class="brand-mark">GSB</span>
                    <span class="brand-text"><?php echo htmlspecialchars(APP_NAME); ?></span>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainNavbar">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link <?php echo $navPage === 'dashboard' ? 'active' : ''; ?>" href="index.php?controller=dashboard">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        </li>
                        <?php if (Auth::hasRole('visiteur_medical')): ?>
                            <li class="nav-item">
                                <a class="nav-link <?php echo $navPage === 'report' ? 'active' : ''; ?>" href="index.php?controller=report">
                                    <i class="bi bi-journal-medical"></i> Comptes rendus
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo $navPage === 'expense' ? 'active' : ''; ?>" href="index.php?controller=expense">
                                    <i class="bi bi-receipt-cutoff"></i> Notes de frais
                                </a>
                            </li>
                        <?php endif; ?>
                        <?php if (Auth::hasRole('responsable_secteur')): ?>
                            <li class="nav-item">
                                <a class="nav-link <?php echo $navPage === 'manager' ? 'active' : ''; ?>" href="index.php?controller=manager">
                                    <i class="bi bi-clipboard2-check"></i> Validation manager
                                </a>
                            </li>
                        <?php endif; ?>
                        <?php if (Auth::hasRole('service_administratif')): ?>
                            <li class="nav-item">
                                <a class="nav-link <?php echo $navPage === 'administration' ? 'active' : ''; ?>" href="index.php?controller=administration">
                                    <i class="bi bi-cash-stack"></i> Validation administrative
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>

                    <div class="d-flex align-items-center gap-3 nav-user">
                        <div class="text-end d-none d-md-block">
                            <div class="small text-white-50">Connecte en tant que</div>
                            <div class="fw-semibold"><?php echo htmlspecialchars(Auth::user()['prenom'] . ' ' . Auth::user()['nom']); ?></div>
                        </div>
                        <span class="role-pill"><?php echo htmlspecialchars(AppHelper::roleLabel(Auth::user()['role'])); ?></span>
                        <a href="index.php?controller=login&action=logout" class="btn btn-outline-light btn-sm">
                            <i class="bi bi-box-arrow-right"></i> Deconnexion
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    <?php endif; ?>

    <main class="main-content">
        <div class="container-fluid px-4 py-4">
            <?php if (isset($_SESSION['message'])): ?>
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <?php echo htmlspecialchars($_SESSION['message']); unset($_SESSION['message']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php echo $content; ?>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
