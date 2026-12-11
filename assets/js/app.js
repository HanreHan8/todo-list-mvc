/* Todo List MVC · app.js
   File ini SUDAH JADI. Kamu tidak perlu mengubahnya.
   Isinya hanya tambahan kenyamanan: aplikasi tetap jalan tanpa JavaScript,
   karena semua data diproses PHP di server.

   1. Form yang punya atribut data-confirm meminta konfirmasi sebelum dikirim.
      Contoh: <form method="post" action="controllers/hapus.php" data-confirm="Hapus todo ini?">
   2. Pesan sukses (.flash) menghilang sendiri setelah 4 detik.
   3. Kalau ada pesan error, kursor langsung diarahkan ke isian yang salah. */

document.addEventListener("submit", (event) => {
  const pesan = event.target.dataset.confirm;
  if (pesan && !window.confirm(pesan)) {
    event.preventDefault();
  }
});

const flash = document.querySelector(".flash");
if (flash) {
  setTimeout(() => {
    flash.classList.add("hilang");
    setTimeout(() => flash.remove(), 400);
  }, 4000);
}

const pesanError = document.querySelector(".field .error");
if (pesanError) {
  const isian = pesanError.closest(".field").querySelector("input, select");
  if (isian) {
    isian.focus();
  }
}
