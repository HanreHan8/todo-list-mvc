<?php
/* views/daftar.php — VIEW halaman daftar (KERANGKA)
   Dimuat oleh controller halaman index.php.
   Bagian bertanda TODO kamu isi sendiri sesuai langkah di modul.

   Variabel yang dibutuhkan (disiapkan index.php):
     $todos              semua todo dari Model
     $pesan              pesan sukses (flash), string kosong kalau tidak ada
     $nilai, $errors, $pilihan_kategori, $pilihan_prioritas
                         untuk komponen form-todo.php */
$judul_halaman = 'Daftar todo';
include 'views/components/header.php';
?>

<!-- TODO Langkah 6: kalau $pesan tidak kosong, tampilkan di <p class="flash"> -->
 <? php if ($pesan =/=''): ?>
<p class="flash"> <?= $pesan ?></p>
<? php endif; ?>

<section class="kartu">
  <h1>Tambah todo</h1>

  <!-- TODO Langkah 4: tulis <form> yang mengirim POST ke controllers/tambah.php.
       Isinya: komponen views/components/form-todo.php + tombol Tambah. -->
      <form  action="controllers/tambah.php" method='post'>
      <?php include 'views/components/form-todo.php'; ?>
      <button type="submit" class="tombol">Tambah todo</button>
      </form>
</section>

<section class="kartu">
  <h2>Daftar todo</h2>

  <!-- TODO Langkah 3: kalau $todos kosong, tampilkan <p class="kosong">.
       TODO Langkah 7: kalau ada isinya, tampilkan tiap todo dengan foreach di dalam <ul class="todo-list">.
       TODO Langkah 8 dan 9: tambahkan tombol Hapus dan link Edit di tiap todo. -->
 <?php if (count($todos) === 0): ?>
  <p class="kosong">Belum ada todo. Tambahkan lewat form di atas.</p>
<?php else: ?>
  <ul class="todo-list">
    <?php foreach ($todos as $todo): ?>
      <li class="todo" data-prioritas="<?= $todo['prioritas'] ?>">
        <div class="todo-isi">
          <p class="todo-judul"><?= htmlspecialchars($todo['judul']) ?></p>
          <p class="todo-meta">
            <span class="badge"><?= $todo['kategori'] ?></span>
            <span class="badge">Prioritas <?= $todo['prioritas'] ?></span>
          </p>
        </div>
        <div class="todo-aksi">
          <!-- Langkah 8 dan 9: tombol Hapus dan link Edit -->
        </div>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
</section>

<?php include 'views/components/footer.php'; ?>
