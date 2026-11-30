/* Validasi form di sisi browser (login dan registrasi) dengan percabangan if.
   Validasi yang sama diulang di PHP, karena JavaScript bisa dilewati. */

function tandaiError(input, teks) {
  input.classList.add("is-invalid");
  const kotak = input.closest(".mb-3, .mb-4").querySelector(".invalid-feedback");
  if (kotak) { kotak.textContent = teks; }
}

function bersihkanError(form) {
  form.querySelectorAll(".is-invalid").forEach(function (el) { el.classList.remove("is-invalid"); });
}

// Error hilang begitu pengguna mulai memperbaiki isian
document.querySelectorAll("form input").forEach(function (input) {
  input.addEventListener("input", function () { input.classList.remove("is-invalid"); });
});

/* ---------------- Tampilkan / sembunyikan password ---------------- */
document.querySelectorAll(".pw-toggle").forEach(function (tombol) {
  tombol.addEventListener("click", function () {
    const input = tombol.parentElement.querySelector("input");
    const sedangTersembunyi = input.type === "password";

    input.type = sedangTersembunyi ? "text" : "password";
    tombol.setAttribute("aria-pressed", sedangTersembunyi ? "true" : "false");
    tombol.setAttribute("aria-label", sedangTersembunyi ? "Sembunyikan password" : "Tampilkan password");
    input.focus();
  });
});

/* ---------------- Login ---------------- */
const formLogin = document.getElementById("formLogin");
if (formLogin) {
  formLogin.addEventListener("submit", function (e) {
    bersihkanError(formLogin);
    const username = formLogin.username.value.trim();
    const password = formLogin.password.value;
    let pesan = "";

    if (username === "") {
      tandaiError(formLogin.username, "Username belum diisi.");
      pesan = "Username belum diisi.";
    } else if (password === "") {
      tandaiError(formLogin.password, "Password belum diisi.");
      pesan = "Password belum diisi.";
    }

    if (pesan !== "") {
      e.preventDefault();
      tampilNotif(pesan, "danger");
    }
    // jika lolos, form dikirim ke login.php dan PHP memeriksa ke database
  });
}

/* ---------------- Registrasi ---------------- */
const formDaftar = document.getElementById("formDaftar");
if (formDaftar) {
  formDaftar.addEventListener("submit", function (e) {
    bersihkanError(formDaftar);
    const f = formDaftar;
    const nama = f.nama.value.trim();
    const username = f.username.value.trim();
    const email = f.email.value.trim();
    const password = f.password.value;
    const ulang = f.ulang.value;
    let jumlahError = 0;

    if (nama === "") { tandaiError(f.nama, "Nama lengkap belum diisi."); jumlahError++; }

    if (username === "") {
      tandaiError(f.username, "Username belum diisi."); jumlahError++;
    } else if (!/^[A-Za-z0-9_]{4,30}$/.test(username)) {
      tandaiError(f.username, "Username 4 sampai 30 karakter: huruf, angka, atau garis bawah."); jumlahError++;
    }

    if (email === "") {
      tandaiError(f.email, "Email belum diisi."); jumlahError++;
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email)) {
      tandaiError(f.email, "Format email belum benar, contoh: nama@contoh.id"); jumlahError++;
    }

    if (password === "") {
      tandaiError(f.password, "Password belum diisi."); jumlahError++;
    } else if (password.length < 6) {
      tandaiError(f.password, "Password minimal 6 karakter."); jumlahError++;
    }

    if (ulang === "") {
      tandaiError(f.ulang, "Ulangi password untuk memastikan tidak salah ketik."); jumlahError++;
    } else if (ulang !== password) {
      tandaiError(f.ulang, "Password dan ulangannya tidak sama."); jumlahError++;
    }

    if (jumlahError > 0) {
      e.preventDefault();
      tampilNotif("Ada " + jumlahError + " isian yang perlu diperbaiki.", "danger");
      const pertama = f.querySelector(".is-invalid");
      if (pertama) { pertama.focus(); }
    }
  });
}
