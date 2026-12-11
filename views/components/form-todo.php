<?php
/* views/components/form-todo.php — KOMPONEN (sudah jadi)
   Isian form todo. Dipakai ulang di dua halaman: form tambah (views/daftar.php)
   dan form edit (views/edit.php). Tag <form> dan tombolnya ada di halaman pemakai.

   Variabel yang harus sudah ada sebelum file ini di-include
   (disiapkan oleh controller halaman, index.php atau edit.php):
     $nilai              isi awal tiap field, mis. ['judul' => '', 'kategori' => '', 'prioritas' => 'Sedang']
     $errors             pesan error per field, mis. ['judul' => 'Judul todo wajib diisi.']
     $pilihan_kategori   daftar kategori dari Model, mis. ['Kuliah', 'Organisasi', 'Pribadi']
     $pilihan_prioritas  daftar prioritas dari Model, mis. ['Rendah', 'Sedang', 'Tinggi'] */
?>
<div class="field">
  <label for="judul">Judul todo</label>
  <input type="text" id="judul" name="judul" maxlength="100" required
         placeholder="Contoh: Kerjakan laporan praktikum"
         value="<?= htmlspecialchars($nilai['judul']) ?>">
  <?php if (isset($errors['judul'])): ?>
    <p class="error"><?= $errors['judul'] ?></p>
  <?php endif; ?>
</div>

<div class="field">
  <label for="kategori">Kategori</label>
  <select id="kategori" name="kategori" required>
    <option value="">Pilih kategori</option>
    <?php foreach ($pilihan_kategori as $kategori): ?>
      <option value="<?= $kategori ?>" <?= $nilai['kategori'] === $kategori ? 'selected' : '' ?>><?= $kategori ?></option>
    <?php endforeach; ?>
  </select>
  <?php if (isset($errors['kategori'])): ?>
    <p class="error"><?= $errors['kategori'] ?></p>
  <?php endif; ?>
</div>

<fieldset class="field">
  <legend>Prioritas</legend>
  <div class="radio-group">
    <?php foreach ($pilihan_prioritas as $prioritas): ?>
      <label class="radio">
        <input type="radio" name="prioritas" value="<?= $prioritas ?>" required
               <?= $nilai['prioritas'] === $prioritas ? 'checked' : '' ?>>
        <?= $prioritas ?>
      </label>
    <?php endforeach; ?>
  </div>
  <?php if (isset($errors['prioritas'])): ?>
    <p class="error"><?= $errors['prioritas'] ?></p>
  <?php endif; ?>
</fieldset>
