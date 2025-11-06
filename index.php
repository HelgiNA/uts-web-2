<?php
/**
 * ===============================================================
 * TUGAS PRAKTIKUM PEMROGRAMAN WEB 2
 * ===============================================================
 * Judul      : Program Perhitungan Gaji Tim Software Development
 * Deskripsi  :
 *   Program ini digunakan untuk menghitung total gaji bulanan
 *   anggota tim pengembang perangkat lunak berdasarkan:
 *     - Jabatan/posisi kerja
 *     - Jam kerja per bulan
 *     - Jam lembur (jika melebihi 160 jam)
 *     - Fee proyek (persentase dari nilai proyek)
 *
 * Fitur Utama:
 *   ✅ Menggunakan fungsi hitungGaji() dengan parameter dinamis
 *   ✅ Menghitung gaji pokok, lembur, dan fee proyek
 *   ✅ Menggunakan array asosiatif untuk mendefinisikan posisi kerja
 *   ✅ Validasi input dan tampilan hasil dengan Bootstrap 5
 *
 * Materi yang diterapkan:
 *   - Array asosiatif & multidimensi
 *   - Function dengan parameter & return value (hitungGaji)
 *   - Struktur kendali if...else
 *   - Perhitungan aritmatika dan logika lembur
 *   - Form input dan metode POST
 *   - Styling modern dengan Bootstrap
 *
 * Dibuat oleh  : Helgi Nur Allamsyah
 * NIM          : 202404010
 * Kelas        : Teknologi Rekayasa Perangkat Lunak
 * ===============================================================
 */

 // ---------------------------------------------------------------
 // DATA DASAR PROGRAM
 // ---------------------------------------------------------------
 // Daftar nama anggota tim dan data posisi beserta tarif upah.
 // Masing-masing posisi memiliki upah pokok, persentase lembur,
 // dan persentase fee proyek.
 // ---------------------------------------------------------------
$dataAnggota = ['Hans', 'Rafi', 'Doni', 'Arka', 'Reza'];

$dataPosisi = [
    [
        'namaPosisi' => 'Lead Developer',
        'upahPerjam' => 450000,
        'upahLembur' => 18,
        'upahFee' => 5,
    ],
    [
        'namaPosisi' => 'QA Engineer',
        'upahPerjam' => 250000,
        'upahLembur' => 12,
        'upahFee' => 1,
    ],
    [
        'namaPosisi' => 'DevOps Engineer',
        'upahPerjam' => 350000,
        'upahLembur' => 10,
        'upahFee' => 2.5,
    ],
    [
        'namaPosisi' => 'Backend Dev',
        'upahPerjam' => 300000,
        'upahLembur' => 15,
        'upahFee' => 3,
    ],
    [
        'namaPosisi' => 'Frontend Dev',
        'upahPerjam' => 300000,
        'upahLembur' => 15,
        'upahFee' => 3,
    ],
];

 // ---------------------------------------------------------------
 // FUNGSI PERHITUNGAN GAJI
 // ---------------------------------------------------------------
 /**
  * Fungsi: hitungGaji
  * --------------------------------------------------------------
  * Tujuan   : Menghitung total gaji karyawan berdasarkan posisi,
  *             jam kerja, dan nilai proyek.
  * Parameter:
  *   - $posisiIndex : index posisi dalam array $dataPosisi
  *   - $jamKerja    : jumlah jam kerja aktual per bulan
  *   - $hargaProjek : nilai proyek (Rupiah)
  *   - $dataPosisi  : array data posisi berisi detail tarif
  * Return    : array hasil perhitungan (rincian gaji)
  * --------------------------------------------------------------
  */
function hitungGaji($posisiIndex, $jamKerja, $hargaProjek, $dataPosisi)
{
    $posisi = $dataPosisi[$posisiIndex - 1];
    $jamLembur = 0;

    // Batas jam kerja ideal = 160 jam/bulan
    if ($jamKerja > 160) {
        $jamLembur = $jamKerja - 160;
        $jamKerja = 160;
    }

    // Ambil komponen tarif dari posisi yang dipilih
    $upahPerjam = $posisi['upahPerjam'];
    $upahLembur = ($posisi['upahLembur'] / 100) * $upahPerjam;
    $feePersen  = $posisi['upahFee'] / 100;

    // Perhitungan komponen gaji
    $gajiPokok   = $jamKerja * $upahPerjam;
    $gajiLembur  = $jamLembur * $upahLembur;
    $feeProject  = $hargaProjek * $feePersen;
    $total       = $gajiPokok + $gajiLembur + $feeProject;

    // Kembalikan hasil perhitungan dalam bentuk array
    return [
        'posisi' => $posisi['namaPosisi'],
        'jamKerja' => $jamKerja,
        'jamLembur' => $jamLembur,
        'upahPerjam' => $upahPerjam,
        'upahLembur' => $upahLembur,
        'feeProject' => $feeProject,
        'total' => $total
    ];
}

 // ---------------------------------------------------------------
 // PROSES FORM INPUT & VALIDASI
 // ---------------------------------------------------------------
$hasil = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama        = $_POST['anggota'];
    $posisiIndex = $_POST['posisi'];
    $jamKerja    = $_POST['jamKerja'];
    $hargaProjek = $_POST['hargaProjek'];

    // Validasi input (tidak boleh bernilai negatif)
    if ($jamKerja < 0 || $hargaProjek < 0) {
        $error = "Input tidak valid! Nilai tidak boleh negatif.";
    } else {
        // Jalankan fungsi perhitungan jika valid
        $hasil = hitungGaji($posisiIndex, $jamKerja, $hargaProjek, $dataPosisi);
    }
}
?>

<!-- ============================================================= -->
<!-- BAGIAN TAMPILAN (HTML + BOOTSTRAP) -->
<!-- ============================================================= -->
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Perhitungan Gaji Tim Software</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-5">
        <h2 class="text-center mb-4">💻 Perhitungan Gaji Tim Software</h2>

        <!-- Form Input Data -->
        <div class="card shadow p-4">
            <form method="POST">
                <div class="row mb-3">
                    <!-- Nama Anggota -->
                    <div class="col-md-6">
                        <label class="form-label">Nama Anggota</label>
                        <select name="anggota" class="form-select" required>
                            <?php foreach ($dataAnggota as $anggota): ?>
                            <option value="<?= $anggota ?>"><?= $anggota ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Posisi Anggota -->
                    <div class="col-md-6">
                        <label class="form-label">Posisi</label>
                        <select name="posisi" class="form-select" required>
                            <?php foreach ($dataPosisi as $i => $p): ?>
                            <option value="<?= $i + 1 ?>"><?= $p['namaPosisi'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Input Jam Kerja dan Nilai Proyek -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Jam Kerja (per bulan)</label>
                        <input type="number" name="jamKerja" class="form-control" required min="0"
                            placeholder="contoh: 165">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Harga Proyek (Rp)</label>
                        <input type="number" name="hargaProjek" class="form-control" required min="0"
                            placeholder="contoh: 10000000">
                    </div>
                </div>

                <!-- Tombol Proses -->
                <div class="text-end">
                    <button type="submit" class="btn btn-primary px-4">Hitung Gaji</button>
                </div>
            </form>
        </div>

        <!-- Tampilkan Pesan Error -->
        <?php if ($error): ?>
        <div class="alert alert-danger mt-4"><?= $error ?></div>
        <?php endif; ?>

        <!-- Tampilkan Hasil Perhitungan -->
        <?php if ($hasil): ?>
        <div class="card mt-5 border-0 shadow-lg p-4">
            <!-- Header Profil -->
            <div class="d-flex align-items-center mb-4">
                <div class="bg-gradient text-white rounded-circle d-flex align-items-center justify-content-center shadow"
                    style="width:70px; height:70px; background: linear-gradient(135deg, #007bff, #00b4d8);">
                    <i class="bi bi-person-workspace fs-2"></i>
                </div>
                <div class="ms-3">
                    <h4 class="mb-0 text-primary fw-bold"><?= htmlspecialchars($nama) ?></h4>
                    <small class="text-muted d-block"><?= $hasil['posisi'] ?></small>
                    <small class="text-secondary fst-italic">Periode Gaji: Bulan Ini</small>
                </div>
            </div>

            <hr>

            <!-- Tabel Rincian Gaji -->
            <h5 class="mb-3 text-secondary fw-bold">📊 Rincian Komponen Gaji Bulanan</h5>

            <table class="table table-striped table-hover align-middle border rounded">
                <thead class="table-primary text-center">
                    <tr>
                        <th style="width:35%">Komponen</th>
                        <th style="width:25%">Nilai</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Jam Kerja</td>
                        <td><span class="badge bg-success"><?= $hasil['jamKerja'] ?> jam</span></td>
                        <td>Standar kerja ideal: <b>160 jam/bulan</b></td>
                    </tr>
                    <tr>
                        <td>Jam Lembur</td>
                        <td><span class="badge bg-warning text-dark"><?= $hasil['jamLembur'] ?> jam</span></td>
                        <td>Jam tambahan di luar waktu ideal</td>
                    </tr>
                    <tr>
                        <td>Upah Per Jam</td>
                        <td>Rp <?= number_format($hasil['upahPerjam'], 0, ',', '.') ?></td>
                        <td>Tarif dasar sesuai posisi</td>
                    </tr>
                    <tr>
                        <td>Upah Lembur / Jam</td>
                        <td>Rp <?= number_format($hasil['upahLembur'], 0, ',', '.') ?></td>
                        <td><?= $dataPosisi[$posisiIndex - 1]['upahLembur'] ?>% dari upah per jam</td>
                    </tr>
                    <tr>
                        <td>Fee Project</td>
                        <td>Rp <?= number_format($hasil['feeProject'], 0, ',', '.') ?></td>
                        <td><?= $dataPosisi[$posisiIndex - 1]['upahFee'] ?>% dari nilai proyek</td>
                    </tr>
                    <tr class="table-primary text-center">
                        <th colspan="3" class="fs-5 text-success py-3">
                            💰 <b>Total Gaji Bulanan: Rp <?= number_format($hasil['total'], 0, ',', '.') ?></b>
                        </th>
                    </tr>
                </tbody>
            </table>

            <!-- Tombol Aksi -->
            <div class="text-end mt-4">
                <button class="btn btn-outline-primary px-4" onclick="window.print()">
                    Cetak Slip Gaji
                </button>
                <button class="btn btn-outline-success px-4 ms-2" onclick="window.location.reload()">
                    Hitung Ulang
                </button>
            </div>
        </div>
        <?php endif; ?>
    </div>
</body>

</html>