<?php
// controllers/tambah.php — CONTROLLER AKSI: tambah todo
session_start();
require '../models/todo.php';

$data = [
  'judul'     => trim($_POST['judul'] ?? ''),
  'kategori'  => $_POST['kategori'] ?? '',
  'prioritas' => $_POST['prioritas'] ?? '',
];

$errors = validasi_todo($data);

if ($errors) {
  $_SESSION['errors'] = $errors;
  $_SESSION['old']    = $data;
} else {
  tambah_todo($data);
  $_SESSION['pesan'] = 'Todo berhasil ditambahkan.';
}

header('Location: ../index.php');
exit;