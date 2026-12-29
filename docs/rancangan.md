# Rancangan Praktik Pertemuan 13 — Katalog Buku Laboratorium

## 1. Kebutuhan
| Pengguna | Masalah | Kebutuhan terukur |
|---|---|---|
| Admin (petugas lab) | Daftar buku sulit ditelusuri | Cari judul dan filter kategori; tetap bisa tambah/ubah/hapus |
| Pembaca (mahasiswa) | Tidak cepat menemukan buku | Cari dan filter tanpa akses fungsi tulis |

Batasan rancangan: menggunakan HTML dan kontrol browser standar tanpa CSS, satu aplikasi/repository individu dilanjutkan dari Modul 12, tidak menambah fitur peminjaman atau tabel baru, dan implementasi Modul 14 direncanakan pada branch `praktik/filter-buku`.

## 2. Matriks hak akses
| Fitur | Admin | Pembaca |
|---|---|---|
| Login/logout | Ya | Ya |
| Daftar dan cari buku | Ya | Ya |
| Filter kategori | Ya | Ya |
| Tambah/ubah/hapus | Ya | Tidak (403) |

## 3. Skema data
- users: id, name, email (unik), password (hash), role (admin/pembaca), kolom bawaan Laravel lainnya
- kategoris: id, nama (unik), timestamps. Satu kategori punya banyak buku.
- bukus: id, kode (unik), judul, kategori_id (FK ke kategoris.id), timestamps

## 4. Alur MVC pencarian
1. Pembaca membuka GET /buku?cari=Laravel -> BukuController@index, input divalidasi.
2. Model Buku difilter bersama relasi Kategori -> hanya BK002.
3. View buku/index.blade.php menampilkan satu baris tanpa kolom Aksi.
4. Pembaca membuka /buku/create -> middleware auth lalu can:kelola-buku -> 403.

## 5. Backlog (Modul 14)
1. Validasi cari (maks 100 karakter) dan kategori_id yang ada.
2. BukuController@index memfilter data dengan Eloquent.
3. Blade menampilkan filter dan tetap membedakan peran.
4. Uji CRUD admin, larangan pembaca, dan relasi kategori.
5. Commit perubahan dan susun laporan.

## 6. Kriteria penerimaan
1. Diberikan akun pembaca; ketika GET /buku?cari=Laravel; maka hanya BK002 tampil dan tidak ada kolom Aksi.
2. Diberikan akun admin; ketika GET /buku?cari=Laravel; maka hanya BK002 tampil beserta kolom Aksi dan tautan Tambah Buku.
3. Diberikan akun pembaca; ketika memilih kategori Pemrograman; maka BK001 dan BK002 tampil.
4. Diberikan cari kosong dan kategori Semua; maka seluruh buku tampil.
5. Diberikan akun pembaca; ketika mengetik URL /buku/create; maka muncul 403.
6. Diberikan cari lebih dari 100 karakter atau kategori_id yang tidak ada; maka ditolak validasi dan data tidak berubah.

## 7. Konsultasi dan Revisi Rancangan
- Tanggal / dengan siapa: 29 Desember 2026 / Sholaudin Putra Akbar (2401020137) — diskusi/peer review rancangan.
- Komentar yang diberikan: `wireframe-admin.html` belum menampilkan tautan "Tambah Buku" seperti yang tertulis pada Kriteria Penerimaan #2, kedua wireframe perlu diberi catatan eksplisit bahwa tampilannya hanya rancangan (bukan program berjalan), serta batasan rancangan dan rencana branch Modul 14 sebaiknya dicantumkan.
- Revisi:
  - Sebelum: `wireframe-admin.html` tanpa tautan "Tambah Buku", kedua wireframe tanpa label keterangan rancangan, dan `rancangan.md` belum mencantumkan batasan rancangan serta rencana branch `praktik/filter-buku`.
  - Sesudah: Menambahkan `<p><a href="#">Tambah Buku</a></p>` pada `wireframe-admin.html`, menambahkan catatan label rancangan pada `wireframe-admin.html` dan `wireframe-pembaca.html`, serta menambahkan batasan rancangan dan rencana branch `praktik/filter-buku` pada `rancangan.md`.

## 8. Repository
https://github.com/adhielism/praktikum_web_2401020165