// À l'insertion
$hash = password_hash('admin123', PASSWORD_BCRYPT);
$db->exec("INSERT INTO users (username,password,role,email)
    VALUES ('admin','$hash','admin','admin@dgs.local')");

// À la vérification login
if (password_verify($motDePasseSaisi, $hashEnBase)) {
    // connexion autorisée
}
//  "secret" de signature
<?php
define('APP_VERSION', '1.0.3');
define('DB_ENGINE', 'SQLite');
// CORRECTION A05 : version du moteur non exposée publiquement
// CORRECTION A05 : mode debug désactivé
define('PHP_INFO_PUBLIC', false);
define('DEBUG_MODE', false);
// CORRECTION A02 : secret chargé depuis variable d'environnement
define('SECRET_TOKEN', getenv('APP_SECRET'));
