<?php
// models/todo.php — MODEL: semua urusan data todo dan aturannya
// Data disimpan di $_SESSION['todos'], dengan id todo sebagai kunci array.
// Aturan Model: tidak ada echo dan tidak ada $_POST di file ini.
// File ini kamu isi bertahap mulai Langkah 2.

function daftar_kategori() {
  return ['Kuliah', 'Organisasi', 'Pribadi'];
}

function daftar_prioritas() {
  return ['Rendah', 'Sedang', 'Tinggi'];
}

function ambil_semua_todo() {
  return $_SESSION['todos'] ?? [];
}

function validasi_todo($data) {
  $errors = [];

  if ($data['judul'] === '') {
    $errors['judul'] = 'Judul todo wajib diisi.';
  } elseif (strlen($data['judul']) < 3) {
    $errors['judul'] = 'Judul minimal 3 karakter.';
  } elseif (strlen($data['judul']) > 100) {
    $errors['judul'] = 'Judul maksimal 100 karakter.';
  }

  if (!in_array($data['kategori'], daftar_kategori())) {
    $errors['kategori'] = 'Pilih salah satu kategori.';
  }

  if (!in_array($data['prioritas'], daftar_prioritas())) {
    $errors['prioritas'] = 'Pilih salah satu prioritas.';
  }

  return $errors;
}

function tambah_todo($data) {
  $id = $_SESSION['next_id'] ?? 1;

  $_SESSION['todos'][$id] = [
    'id'        => $id,
    'judul'     => $data['judul'],
    'kategori'  => $data['kategori'],
    'prioritas' => $data['prioritas'],
    'selesai'   => false,
  ];

  $_SESSION['next_id'] = $id + 1;
}