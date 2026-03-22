<?php

$message = '';
$error = '';
$prefillHost = $_GET['host'] ?? 'localhost';
$prefillUser = $_GET['user'] ?? 'root';
$prefillPass = $_GET['pass'] ?? '';

function executeSqlFile(PDO $pdo, $filePath)
{
    if (!file_exists($filePath)) {
        throw new RuntimeException('Le fichier SQL principal est introuvable.');
    }

    $statement = '';

    foreach (file($filePath) as $line) {
        $trimmedLine = trim($line);

        if ($trimmedLine === '' || strpos($trimmedLine, '--') === 0) {
            continue;
        }

        $statement .= $line;

        if (substr($trimmedLine, -1) === ';') {
            $pdo->exec($statement);
            $statement = '';
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dbHost = trim($_POST['db_host'] ?? 'localhost');
    $dbUser = trim($_POST['db_user'] ?? 'root');
    $dbPass = $_POST['db_pass'] ?? '';
    $dbName = 'gsb';

    try {
        $serverPdo = new PDO(
            'mysql:host=' . $dbHost . ';charset=utf8mb4',
            $dbUser,
            $dbPass,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        $serverPdo->exec('CREATE DATABASE IF NOT EXISTS ' . $dbName . ' CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');

        $appPdo = new PDO(
            'mysql:host=' . $dbHost . ';dbname=' . $dbName . ';charset=utf8mb4',
            $dbUser,
            $dbPass,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        executeSqlFile($appPdo, __DIR__ . '/database/gsb.sql');

        $hostExport = var_export($dbHost, true);
        $nameExport = var_export($dbName, true);
        $userExport = var_export($dbUser, true);
        $passExport = var_export($dbPass, true);

        $configContent = <<<PHP
<?php

function envOrDefault(\$key, \$default)
{
    \$value = getenv(\$key);

    return \$value !== false && \$value !== '' ? \$value : \$default;
}

define('DB_HOST', envOrDefault('DB_HOST', {$hostExport}));
define('DB_NAME', envOrDefault('DB_NAME', {$nameExport}));
define('DB_USER', envOrDefault('DB_USER', {$userExport}));
define('DB_PASS', envOrDefault('DB_PASS', {$passExport}));

define('BASE_URL', rtrim(envOrDefault('APP_BASE_URL', 'http://localhost:8000/'), '/') . '/');
define('APP_NAME', envOrDefault('APP_NAME', 'GSB Suivi Web'));
define('PHPMYADMIN_URL', envOrDefault('PHPMYADMIN_URL', 'phpmyadmin/'));

date_default_timezone_set(envOrDefault('APP_TIMEZONE', 'Europe/Paris'));

error_reporting(E_ALL);
ini_set('display_errors', '1');

require_once __DIR__ . '/../helpers/AppHelper.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
PHP;

        if (file_put_contents(__DIR__ . '/config/config.php', $configContent) === false) {
            throw new RuntimeException('Impossible de mettre a jour config/config.php.');
        }

        $message .= "<strong>Installation terminee avec succes.</strong><br><br>";
        $message .= "La base de donnees <code>gsb</code> a ete recreee avec le nouveau schema web.<br>";
        $message .= "Les donnees de demonstration ont ete chargees pour les comptes rendus, les frais et les validations.<br><br>";
        $message .= "<strong>Comptes de test :</strong><br>";
        $message .= "• Visiteur medical : <code>vmartin</code> / <code>gsb2026</code><br>";
        $message .= "• Responsable secteur : <code>rsector</code> / <code>gsb2026</code><br>";
        $message .= "• Service administratif : <code>sadmin</code> / <code>gsb2026</code><br><br>";
        $message .= "<div class='install-actions'><a href='index.php?controller=login' class='btn'>Ouvrir la page de connexion</a></div>";
    } catch (Throwable $exception) {
        $error = 'Erreur : ' . $exception->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installation GSB Suivi Web</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <div class="install-container">
        <div class="install-header">
            <h1>Installation GSB Suivi Web</h1>
            <p>Creation du schema, des roles et des donnees de demonstration</p>
        </div>

        <div class="install-body">
            <?php if ($message): ?>
                <div class="message"><?php echo $message; ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php if (!$message): ?>
                <div class="info-box">
                    Ce script recree la base <code>gsb</code>, charge le schema web BTS et prepare les comptes de test.
                </div>

                <form method="POST">
                    <div class="form-group">
                        <label for="db_host">Hote MySQL</label>
                        <input type="text" id="db_host" name="db_host" class="form-control" value="<?php echo htmlspecialchars($prefillHost); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="db_user">Utilisateur MySQL</label>
                        <input type="text" id="db_user" name="db_user" class="form-control" value="<?php echo htmlspecialchars($prefillUser); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="db_pass">Mot de passe MySQL</label>
                        <input type="password" id="db_pass" name="db_pass" class="form-control" value="<?php echo htmlspecialchars($prefillPass); ?>">
                    </div>

                    <button type="submit" class="btn-install">Installer l application web GSB</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
