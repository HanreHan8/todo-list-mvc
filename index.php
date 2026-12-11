<?php
// index.php — CONTROLLER HALAMAN: daftar todo
// Dibuka lewat http://localhost/todo-list-mvc/
// Tugasnya: ambil data dari Model, lalu muat View views/daftar.php.
// File ini kamu isi mulai Langkah 3. Hapus baris echo di bawah saat itu.

session_start();
require 'models/todo.php';

$todos = ambil_semua_todo();
$pilihan_kategori = daftar_kategori();
$pilihan_prioritas= daftar_prioritas();

// flash: titipan dari controller aksi, dipakai sekali lalu dibuang
$errors = $_SESSION['errors'] ?? [];
$nilai = $_SESSION['old'] ?? ['judul' = '', 'kategori' = '', 'prioritas' = 'Sedang'];
$pesan = $_SESSION['pesan'] ?? '';
unset($_SESSION['errors'], $_SESSION['old'], $_SESSION['pesan']);   

include 'views/daftar.php';

