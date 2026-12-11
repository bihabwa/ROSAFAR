<?php
declare(strict_types=1);
session_start();
?>
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>ROSAFAR | Gestion de pharmacie</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-success"><div class="container"><a class="navbar-brand fw-bold" href="index.php">ROSAFAR</a><span class="navbar-text text-white">Gestion de pharmacie</span></div></nav>
<main class="container py-5"><div class="row align-items-center g-4"><div class="col-lg-7">
<p class="text-success fw-semibold">BIENVENUE</p><h1 class="display-5 fw-bold">Gérez votre pharmacie avec simplicité.</h1>
<p class="lead text-secondary">ROSAFAR centralise les médicaments, les lots, les stocks et les ventes dans un seul espace.</p>
<a class="btn btn-success btn-lg" href="login.php">Accéder à l'application</a></div>
<div class="col-lg-5"><div class="welcome-panel p-4 rounded-4"><h2 class="h4">Votre pharmacie, mieux organisée</h2><ul><li>Suivi des stocks</li><li>Dates de péremption</li><li>Historique des ventes</li><li>Rapports de gestion</li></ul></div></div></div></main>
<footer class="text-center text-secondary py-4">ROSAFAR — Projet de gestion de pharmacie</footer>
</body></html>
