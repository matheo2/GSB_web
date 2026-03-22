<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - <?php echo htmlspecialchars(APP_NAME); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="public/css/app.css">
</head>
<body class="login-page">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-xl-10">
                <div class="card border-0 shadow-lg login-shell">
                    <div class="row g-0">
                        <div class="col-lg-5 login-brand-panel">
                            <span class="hero-kicker text-white-50">Application web BTS GSB</span>
                            <h1 class="display-6 fw-semibold mt-3">Suivi des visites, frais et validations.</h1>
                            <p class="mt-3 mb-4">Cet espace web est distinct du mobile : il sert au pilotage, a la validation manageriale, au traitement administratif et au reporting simple.</p>
                            <div class="login-feature-list">
                                <div><i class="bi bi-check-circle"></i> Comptes rendus de visite</div>
                                <div><i class="bi bi-check-circle"></i> Notes de frais</div>
                                <div><i class="bi bi-check-circle"></i> Validation manager</div>
                                <div><i class="bi bi-check-circle"></i> Validation administrative</div>
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <div class="card-body p-4 p-lg-5">
                                <div class="mb-4">
                                    <span class="login-brand-tag">Connexion</span>
                                    <h2 class="h3 mt-3 mb-2"><?php echo htmlspecialchars(APP_NAME); ?></h2>
                                    <p class="text-muted mb-0">Entrez vos identifiants pour acceder a votre espace.</p>
                                </div>
                                <?php if (isset($_SESSION['error'])): ?>
                                    <div class="alert alert-danger" role="alert">
                                        <i class="bi bi-exclamation-triangle"></i>
                                        <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
                                    </div>
                                <?php endif; ?>
                                <form action="index.php?controller=login&action=authenticate" method="POST" class="row g-3">
                                    <div class="col-12">
                                        <label for="login" class="form-label">Identifiant</label>
                                        <div class="input-group input-group-lg">
                                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                                            <input type="text" class="form-control" id="login" name="login" required autofocus>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label for="password" class="form-label">Mot de passe</label>
                                        <div class="input-group input-group-lg">
                                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                            <input type="password" class="form-control" id="password" name="password" required>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary btn-lg w-100"><i class="bi bi-box-arrow-in-right"></i> Se connecter</button>
                                    </div>
                                </form>
                                <div class="login-demo-box mt-4">
                                    <h3 class="h6 mb-3">Comptes de demonstration</h3>
                                    <div class="table-responsive">
                                        <table class="table table-sm align-middle mb-0">
                                            <thead><tr><th>Role</th><th>Login</th><th>Mot de passe</th></tr></thead>
                                            <tbody>
                                                <tr><td>Visiteur medical</td><td><code>vmartin</code></td><td><code>gsb2026</code></td></tr>
                                                <tr><td>Responsable secteur</td><td><code>rsector</code></td><td><code>gsb2026</code></td></tr>
                                                <tr><td>Service administratif</td><td><code>sadmin</code></td><td><code>gsb2026</code></td></tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
