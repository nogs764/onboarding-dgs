<?php
session_start();

// =========================================================================
// CORRECTION 1 : Protection contre le XSS Réfléchi (Paramètre 'nom')
// =========================================================================
$nom_affiche = "";
if (isset($_GET['nom'])) {
    // Utilisation de htmlspecialchars pour neutraliser les balises <script>
    $nom_affiche = htmlspecialchars($_GET['nom'], ENT_QUOTES, 'UTF-8');
}

// =========================================================================
// CORRECTION 2 : Protection contre l'Injection SQL (Connexion)
// =========================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['user'];
    $password = $_POST['password'];

    // Utilisation d'une requête préparée pour empêcher l'exécution de code SQL injecté
    $stmt = $db->prepare('SELECT * FROM users WHERE username = :username AND password = :password');
    $stmt->execute([
        'username' => $user,
        'password' => $password
    ]);
    $resultat = $stmt->fetch();

    if ($resultat) {
        $_SESSION['user'] = $resultat['username'];
        $_SESSION['role'] = $resultat['role'];
        header('Location: forum.php');
        exit;
    } else {
        echo "Identifiants incorrects.";
    }
}
?>

<?php if (!empty($nom_affiche)): ?>
    <p>Bonjour <?php echo $nom_affiche; ?></p>
<?php endif; ?>
