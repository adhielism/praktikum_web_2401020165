<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><title>Detail Buku</title></head>
<body>
  <h1>Detail Buku</h1>
  <p>Kode: {{ $detail['kode'] }}</p>
  <p>Judul: {{ $detail['judul'] }}</p>
  <p><a href="{{ url('/buku-mvc') }}">Kembali ke daftar</a></p>
</body>
</html>