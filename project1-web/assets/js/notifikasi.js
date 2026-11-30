/* Notifikasi (toast Bootstrap).
   Dipakai oleh PHP (pesan flash setelah redirect) dan oleh validasi.js. */

function tampilNotif(pesan, tipe) {
  const wadah = document.getElementById("wadahNotif");
  if (!wadah || typeof bootstrap === "undefined") { return; }

  const judul = { success: "Berhasil", danger: "Perlu diperbaiki", warning: "Perhatian", info: "Info" };
  const el = document.createElement("div");
  el.className = "toast notif notif-" + tipe;
  el.setAttribute("role", tipe === "danger" ? "alert" : "status");
  el.innerHTML =
    '<div class="toast-header">' +
      '<strong class="me-auto"></strong>' +
      '<button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Tutup"></button>' +
    "</div>" +
    '<div class="toast-body"></div>';
  // textContent, bukan innerHTML, supaya pesan tidak bisa menyisipkan HTML
  el.querySelector("strong").textContent = judul[tipe] || "Info";
  el.querySelector(".toast-body").textContent = pesan;

  wadah.appendChild(el);
  el.addEventListener("hidden.bs.toast", function () { el.remove(); });
  new bootstrap.Toast(el, { delay: 6000 }).show();
}

// Pesan dari PHP (flash) ditampilkan satu kali saat halaman dibuka
document.addEventListener("DOMContentLoaded", function () {
  const data = document.getElementById("dataFlash");
  if (data) {
    tampilNotif(data.dataset.pesan, data.dataset.tipe);
  }
});
