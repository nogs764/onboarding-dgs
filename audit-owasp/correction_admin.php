<?php
session_start();

// CORRECTION A01 : vérification du rôle admin avant tout accès
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    die('Accès refusé. Cette page est réservée aux administrateurs.');
}

$db = new PDO('sqlite:/var/www/html/data/app.db');
$users = $db->query("SELECT id,username,password,role,email FROM users")->fetchAll(PDO::FETCH_ASSOC);
?>
