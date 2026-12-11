<?php
/* views/components/header.php — KOMPONEN (sudah jadi)
   Bagian atas setiap halaman: doctype, <head>, link CSS, kepala aplikasi.
   Variabel opsional: $judul_halaman (teks di tab browser). */
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($judul_halaman ?? 'Todo List') ?> · Todo List MVC</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <header class="app-header">
    <a class="brand" href="index.php">Todo List <span>MVC</span></a>
    <p class="brand-sub">Praktikum Pemrograman Web Dasar · Minggu 11–12</p>
  </header>

  <main class="wadah">
