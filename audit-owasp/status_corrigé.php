<?php
session_start();
require 'config.php';

// CORRECTION A05 : page réservée aux administrateurs uniquement
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    die('Accès refusé. Cette page est réservée aux administrateurs.');
}

// CORRECTION A05 : désactivation des erreurs visibles côté client
ini_set('display_errors', 0);
ini_set('log_errors', 1);

header('Content-Type: text/plain; charset=utf-8');
echo "DGS Portail - Statut\n";
// CORRECTION A05 : aucune information technique sensible exposée
echo "Statut : OK\n";
