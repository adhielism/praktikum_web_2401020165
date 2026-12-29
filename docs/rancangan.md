# Rancangan Praktik Pertemuan 13 — Katalog Buku Laboratorium

## 1. Kebutuhan
| Pengguna | Masalah | Kebutuhan terukur |
|---|---|---|
| Admin (petugas lab) | Daftar buku sulit ditelusuri | Cari judul dan filter kategori; tetap bisa tambah/ubah/hapus |
| Pembaca (mahasiswa) | Tidak cepat menemukan buku | Cari dan filter tanpa akses fungsi tulis |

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

## 7. Konsultasi (isi setelah bertemu)
- Tanggal / dengan siapa: ...
- Komentar yang diberikan: ...
- Revisi: sebelum ... -> sesudah ...

## 8. Repository
https://github.com/adhielism/praktikum_web_2401020165