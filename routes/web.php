<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;

// ============================================
// PERTEMUAN 1 & 2
// ============================================
Route::get('/', function () {
    return view('welcome');
});

Route::get('/latihan-php', function () {
    $nama = 'Adhie Mulia Sembiring';
    $nilai = [80, 85, 90, 78, 88];

    $hitungRataRata = function (array $data): float {
        $total = 0;
        foreach ($data as $angka) {
            $total += $angka;
        }
        return $total / count($data);
    };

    $rataRata = $hitungRataRata($nilai);
    if ($rataRata >= 75) {
        $status = 'Lulus';
    } else {
        $status = 'Perlu Perbaikan';
    }

    return view('latihan-php', compact('nama', 'nilai', 'rataRata', 'status'));
});

// ============================================
// PERTEMUAN 3 (DISEMBUNYIKAN KARENA BENTROK)
// ============================================
/*
Route::get('/mahasiswa/create', function () {
    return view('mahasiswa-form');
})->name('mahasiswa.create');

Route::post('/mahasiswa/store', function (\Illuminate\Http\Request $request) {
    $request->merge([
        'nim'   => trim($request->input('nim', '')),
        'nama'  => trim(strip_tags($request->input('nama', ''))),
        'email' => trim($request->input('email', '')),
        'usia'  => trim($request->input('usia', '')),
    ]);

    $validated = $request->validate([
        'nim'   => ['required', 'regex:/^[0-9]{8,12}$/'],
        'nama'  => ['required', 'string', 'min:3', 'max:100'],
        'email' => ['required', 'email', 'max:100'],
        'usia'  => ['required', 'integer', 'min:15', 'max:100'],
    ], [
        'nim.required'   => 'NIM wajib diisi.',
        'nim.regex'      => 'NIM harus berupa 8–12 digit angka.',
        'nama.required'  => 'Nama wajib diisi.',
        'nama.min'       => 'Nama minimal 3 karakter.',
        'email.required' => 'Email wajib diisi.',
        'email.email'    => 'Format email tidak valid.',
        'usia.required'  => 'Usia wajib diisi.',
        'usia.integer'   => 'Usia harus berupa angka.',
        'usia.min'       => 'Usia minimal 15 tahun.',
        'usia.max'       => 'Usia maksimal 100 tahun.',
    ]);

    return view('mahasiswa-hasil', ['data' => $validated]);
})->name('mahasiswa.store');
*/

// ============================================
// PERTEMUAN 5 (DISEMBUNYIKAN SEMENTARA)
// ============================================
/*
Route::get('/mahasiswa', function () {
    try {
        $dsn = 'mysql:host=' . env('DB_HOST') . ';port=' . env('DB_PORT') . ';dbname=' . env('DB_DATABASE') . ';charset=utf8mb4';
        $pdo = new PDO($dsn, env('DB_USERNAME'), env('DB_PASSWORD'));
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $pdo->prepare('
            SELECT m.nim, m.nama, m.email, m.usia, p.nama AS nama_prodi
            FROM mahasiswa m
            INNER JOIN program_studi p ON m.program_studi_id = p.id
            ORDER BY m.nim
        ');
        $stmt->execute();
        $mahasiswa = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return view('mahasiswa', [
            'mahasiswa' => $mahasiswa,
            'nim' => null,
            'error' => null,
        ]);
    } catch (\PDOException $e) {
        \Log::error('Koneksi PDO gagal: ' . $e->getMessage());
        return view('mahasiswa', [
            'mahasiswa' => [],
            'nim' => null,
            'error' => 'Terjadi kesalahan pada koneksi database.',
        ]);
    }
})->name('mahasiswa.index');

Route::get('/mahasiswa/{nim}', function ($nim) {
    try {
        $dsn = 'mysql:host=' . env('DB_HOST') . ';port=' . env('DB_PORT') . ';dbname=' . env('DB_DATABASE') . ';charset=utf8mb4';
        $pdo = new PDO($dsn, env('DB_USERNAME'), env('DB_PASSWORD'));
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $pdo->prepare('
            SELECT m.nim, m.nama, m.email, m.usia, p.nama AS nama_prodi
            FROM mahasiswa m
            INNER JOIN program_studi p ON m.program_studi_id = p.id
            WHERE m.nim = :nim
        ');
        $stmt->execute([':nim' => $nim]);
        $mahasiswa = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return view('mahasiswa', [
            'mahasiswa' => $mahasiswa,
            'nim' => $nim,
            'error' => null,
        ]);
    } catch (\PDOException $e) {
        \Log::error('Koneksi PDO gagal: ' . $e->getMessage());
        return view('mahasiswa', [
            'mahasiswa' => [],
            'nim' => $nim,
            'error' => 'Terjadi kesalahan pada koneksi database.',
        ]);
    }
})->name('mahasiswa.show');
*/

// ============================================
// PERTEMUAN 6 & 7 (CRUD MAHASISWA - PDO)
// ============================================
Route::get('/mahasiswa', function (Request $request) {
    $kataKunci = trim((string) $request->query('q', ''));
    $programStudiId = $request->query('program_studi_id', '');

    try {
        $pdo = DB::connection()->getPdo();

        $sql = 'SELECT m.id, m.nim, m.nama, m.email, m.usia, m.program_studi_id, p.nama AS nama_prodi
                FROM mahasiswa AS m
                JOIN program_studi AS p ON p.id = m.program_studi_id
                WHERE 1 = 1';
        $parameter = [];

        if ($kataKunci !== '') {
            $sql .= ' AND (m.nim LIKE :kata_kunci_nim OR m.nama LIKE :kata_kunci_nama OR m.email LIKE :kata_kunci_email)';
            $nilaiPencarian = '%' . $kataKunci . '%';
            $parameter['kata_kunci_nim'] = $nilaiPencarian;
            $parameter['kata_kunci_nama'] = $nilaiPencarian;
            $parameter['kata_kunci_email'] = $nilaiPencarian;
        }

        if ($programStudiId !== '') {
            $sql .= ' AND m.program_studi_id = :program_studi_id';
            $parameter['program_studi_id'] = (int) $programStudiId;
        }

        $sql .= ' ORDER BY m.nim';
        
        $ambilMahasiswa = $pdo->prepare($sql);
        $ambilMahasiswa->execute($parameter);
        $daftarMahasiswa = $ambilMahasiswa->fetchAll(\PDO::FETCH_ASSOC);

        $ambilProdi = $pdo->prepare('SELECT id, nama AS nama_prodi FROM program_studi ORDER BY nama');
        $ambilProdi->execute();
        $daftarProgramStudi = $ambilProdi->fetchAll(\PDO::FETCH_ASSOC);

        return view('mahasiswa', compact('daftarMahasiswa', 'daftarProgramStudi', 'kataKunci', 'programStudiId'));
    } catch (\Throwable $error) {
        report($error);
        return response('Data tidak dapat dibaca. Periksa koneksi dan query.', 500);
    }
})->name('mahasiswa.index');

Route::post('/mahasiswa', function (Request $request) {
    $data = $request->validate([
        'nim' => ['required', 'string', 'max:20'],
        'nama' => ['required', 'string', 'max:100'],
        'email' => ['required', 'email', 'max:100'],
        'usia' => ['required', 'integer', 'min:15', 'max:100'],
        'program_studi_id' => ['required', 'integer'],
    ]);

    try {
        $pdo = DB::connection()->getPdo();
        $cek = $pdo->prepare('SELECT COUNT(*) FROM mahasiswa WHERE nim = :nim OR email = :email');
        $cek->execute(['nim' => $data['nim'], 'email' => $data['email']]);

        if ((int) $cek->fetchColumn() > 0) {
            return back()->withInput()->with('gagal', 'NIM atau email sudah digunakan.');
        }

        $simpan = $pdo->prepare('INSERT INTO mahasiswa (nim, nama, email, usia, program_studi_id) VALUES (:nim, :nama, :email, :usia, :program_studi_id)');
        $simpan->execute($data);

        return redirect()->route('mahasiswa.index')->with('berhasil', 'Data mahasiswa berhasil ditambahkan.');
    } catch (\Throwable $error) {
        report($error);
        return back()->withInput()->with('gagal', 'Data gagal disimpan. Periksa koneksi dan data.');
    }
})->name('mahasiswa.store');

Route::get('/mahasiswa/{id}/edit', function (int $id) {
    try {
        $pdo = DB::connection()->getPdo();
        $ambilMahasiswa = $pdo->prepare('SELECT id, nim, nama, email, usia, program_studi_id FROM mahasiswa WHERE id = :id');
        $ambilMahasiswa->execute(['id' => $id]);
        $mahasiswa = $ambilMahasiswa->fetch(\PDO::FETCH_ASSOC);

        if (!$mahasiswa) {
            return redirect()->route('mahasiswa.index')->with('gagal', 'Data mahasiswa tidak ditemukan.');
        }

        $ambilProdi = $pdo->prepare('SELECT id, nama AS nama_prodi FROM program_studi ORDER BY nama');
        $ambilProdi->execute();
        $daftarProgramStudi = $ambilProdi->fetchAll(\PDO::FETCH_ASSOC);

        return view('mahasiswa-edit', compact('mahasiswa', 'daftarProgramStudi'));
    } catch (\Throwable $error) {
        report($error);
        return redirect()->route('mahasiswa.index')->with('gagal', 'Data gagal dibuka untuk diubah.');
    }
})->name('mahasiswa.edit');

Route::put('/mahasiswa/{id}', function (Request $request, int $id) {
    $data = $request->validate([
        'nim' => ['required', 'string', 'max:20'],
        'nama' => ['required', 'string', 'max:100'],
        'email' => ['required', 'email', 'max:100'],
        'usia' => ['required', 'integer', 'min:15', 'max:100'],
        'program_studi_id' => ['required', 'integer'],
    ]);

    try {
        $pdo = DB::connection()->getPdo();
        $cek = $pdo->prepare('SELECT COUNT(*) FROM mahasiswa WHERE (nim = :nim OR email = :email) AND id <> :id');
        $cek->execute(['nim' => $data['nim'], 'email' => $data['email'], 'id' => $id]);

        if ((int) $cek->fetchColumn() > 0) {
            return back()->withInput()->with('gagal', 'NIM atau email sudah digunakan mahasiswa lain.');
        }

        $ubah = $pdo->prepare('UPDATE mahasiswa SET nim = :nim, nama = :nama, email = :email, usia = :usia, program_studi_id = :program_studi_id WHERE id = :id');
        $ubah->execute([
            'nim' => $data['nim'], 'nama' => $data['nama'], 'email' => $data['email'],
            'usia' => $data['usia'], 'program_studi_id' => $data['program_studi_id'], 'id' => $id,
        ]);

        return redirect()->route('mahasiswa.index')->with('berhasil', 'Data mahasiswa berhasil diperbarui.');
    } catch (\Throwable $error) {
        report($error);
        return back()->withInput()->with('gagal', 'Data gagal diperbarui. Periksa koneksi dan data.');
    }
})->name('mahasiswa.update');

Route::delete('/mahasiswa/{id}', function (int $id) {
    try {
        $pdo = DB::connection()->getPdo();
        $hapus = $pdo->prepare('DELETE FROM mahasiswa WHERE id = :id');
        $hapus->execute(['id' => $id]);

        if ($hapus->rowCount() === 0) {
            return redirect()->route('mahasiswa.index')->with('gagal', 'Data mahasiswa tidak ditemukan.');
        }

        return redirect()->route('mahasiswa.index')->with('berhasil', 'Data mahasiswa berhasil dihapus.');
    } catch (\Throwable $error) {
        report($error);
        return redirect()->route('mahasiswa.index')->with('gagal', 'Data gagal dihapus. Periksa relasi atau koneksi.');
    }
})->name('mahasiswa.destroy');

// ============================================
// PERTEMUAN 9 
// ============================================

Route::get('/buku-mvc', function () {
    $buku = [
        ['kode' => 'BK001', 'judul' => 'Dasar PHP'],
        ['kode' => 'BK002', 'judul' => 'Belajar Laravel'],
        ['kode' => 'BK003', 'judul' => 'Logika Web'],
        ['kode' => 'BK004', 'judul' => 'Pemrograman MVC'],
    ];
    $cari = request('cari', '');
    if ($cari) {
        $buku = array_filter($buku, function($b) use ($cari) {
            return stripos($b['judul'], $cari) !== false;
        });
    }
    return view('buku-mvc', compact('buku', 'cari'));
});

Route::get('/buku-mvc/{kode}', function ($kode) {
    $buku = [
        ['kode' => 'BK001', 'judul' => 'Dasar PHP'],
        ['kode' => 'BK002', 'judul' => 'Belajar Laravel'],
        ['kode' => 'BK003', 'judul' => 'Logika Web'],
        ['kode' => 'BK004', 'judul' => 'Pemrograman MVC'],
    ];
    $detail = null;
    foreach ($buku as $b) {
        if ($b['kode'] === $kode) {
            $detail = $b;
            break;
        }
    }
    if (!$detail) {
        abort(404);
    }
    return view('buku-mvc-detail', compact('detail'));
});

// ============================================
// PERTEMUAN 10 (CRUD BUKU - ELOQUENT)
// ============================================
// Route Autentikasi
Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.proses');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Route yang dilindungi (wajib login)
Route::middleware('auth')->group(function () {
    // Semua role (Admin & Pembaca) bisa melihat daftar
    Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');
    
    // Hanya Admin yang bisa akses fungsi tulis (create, store, edit, update, destroy)
    Route::middleware('can:kelola-buku')->group(function () {
        Route::resource('buku', BukuController::class)->except(['index', 'show']);
    });
});