<?php
/* views/edit.php — VIEW halaman edit (sudah jadi)
   Dimuat oleh controller halaman edit.php.

   Variabel yang dibutuhkan:
     $todo               todo yang sedang diedit (dipakai untuk id)
     $nilai, $errors, $pilihan_kategori, $pilihan_prioritas
                         untuk komponen form-todo.php */
$judul_halaman = 'Edit todo';
include 'views/components/header.php';
?>

<section class="kartu">
  <h1>Edit todo</h1>

  <form method="post" action="controllers/ubah.php">
    <input type="hidden" name="id" value="<?= $todo['id'] ?>">

    <?php include 'views/components/form-todo.php'; ?>

    <div class="aksi-form">
      <button type="submit" class="tombol">Simpan perubahan</button>
      <a href="index.php" class="tombol tombol-sekunder">Batal</a>
    </div>
  </form>
</section>

<?php include 'views/components/footer.php'; ?>
