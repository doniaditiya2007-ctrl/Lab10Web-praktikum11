<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($pageTitle, ENT_QUOTES, "UTF-8") ?></title>
<link rel="stylesheet" href="/Lab10Web/assets/style.css">
</head>
<body>
<header class="topbar">
    <div class="container">
        <h1>Aplikasi Modular PHP</h1>
        <p>Praktikum 11 — Autentikasi dan Manajemen Sesi</p>
    </div>
</header>
<div class="container layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main class="content">
