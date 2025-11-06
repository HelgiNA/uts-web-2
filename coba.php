<?php
// === Data Awal ===
$dataAnggota = ['Hans', 'Rafi', 'Doni', 'Arka', 'Reza'];
$dataPosisi = [
    ['namaPosisi' => 'Lead Developer', 'upahPerjam' => 450000, 'upahLembur' => 18, 'upahFee' => 5],
    ['namaPosisi' => 'QA Engineer', 'upahPerjam' => 250000, 'upahLembur' => 12, 'upahFee' => 1],
    ['namaPosisi' => 'DevOps Engineer', 'upahPerjam' => 350000, 'upahLembur' => 10, 'upahFee' => 2.5],
    ['namaPosisi' => 'Backend Dev', 'upahPerjam' => 300000, 'upahLembur' => 15, 'upahFee' => 3],
    ['namaPosisi' => 'Frontend Dev', 'upahPerjam' => 300000, 'upahLembur' => 15, 'upahFee' => 3],
];

// === Fungsi Hitung Gaji ===
function hitungGaji($jamKerja, $hargaProjek, $posisi)
{
    // Validasi input
    if ($jamKerja < 0 || $hargaProjek < 0) {
        return ['error' => 'Input tidak valid! Nilai tidak boleh negatif.'];
    }

    // Hitung jam lembur
    $jamLembur = 0;
    if ($jamKerja > 160) {
        $jamLembur = $jamKerja - 160;
        $jamKerja = 160;
    }

    $upahPerjam = $posisi['upahPerjam'];
    $upahLembur = ($posisi['upahLembur'] / 100) * $upahPerjam;
    $upahFee = ($posisi['upahFee'] / 100) * $hargaProjek;

    $gajiPokok = $jamKerja * $upahPerjam;
    $gajiLembur = $jamLembur * $upahLembur;
    $totalGaji = $gajiPokok + $gajiLembur + $upahFee;

    return [
        'jamKerja' => $jamKerja,
        'jamLembur' => $jamLembur,
        'gajiPokok' => $gajiPokok,
        'gajiLembur' => $gajiLembur,
        'fee' => $upahFee,
        'total' => $totalGaji
    ];
}

// === Proses Perhitungan ===
$hasil = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hargaProjek = $_POST['hargaProjek'];

    // Loop semua anggota dan posisi sesuai index
    foreach ($dataAnggota as $index => $nama) {
        $jamKerja = $_POST['jamKerja'][$index];
        $posisi = $dataPosisi[$index];
        $hasil[$index] = [
            'nama' => $nama,
            'posisi' => $posisi['namaPosisi'],
            'gaji' => hitungGaji($jamKerja, $hargaProjek, $posisi)
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perhitungan Gaji Tim Software</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-5">
        <div class="card shadow p-4">
            <h2 class="text-center mb-4">💼 Perhitungan Gaji Tim Software</h2>
            <form method="POST" action="">
                <div class="row g-3">
                    <?php foreach ($dataAnggota as $index => $nama): ?>
                    <div class="col-md-6">
                        <div class="card mb-3 border-secondary">
                            <div class="card-body">
                                <h5 class="card-title"><?= $nama ?></h5>
                                <p class="text-muted"><?= $dataPosisi[$index]['namaPosisi'] ?></p>
                                <label>Jam Kerja (per bulan)</label>
                                <input type="number" name="jamKerja[]" class="form-control" required min="0"
                                    placeholder="contoh: 160">
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="mb-3">
                    <label>Nilai Harga Proyek</label>
                    <input type="number" name="hargaProjek" class="form-control" required min="0"
                        placeholder="contoh: 10000000">
                </div>

                <div class="text-center">
                    <button class="btn btn-primary px-5">Hitung Gaji</button>
                </div>
            </form>
        </div>

        <?php if (!empty($hasil)): ?>
        <div class="card shadow mt-5">
            <div class="card-body">
                <h4 class="text-center mb-4">📊 Hasil Perhitungan Gaji Bulanan</h4>
                <table class="table table-bordered table-striped">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>Nama</th>
                            <th>Posisi</th>
                            <th>Jam Kerja</th>
                            <th>Jam Lembur</th>
                            <th>Gaji Pokok</th>
                            <th>Gaji Lembur</th>
                            <th>Fee</th>
                            <th>Total Gaji</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($hasil as $item): 
                            $gaji = $item['gaji']; ?>
                        <tr>
                            <td><?= $item['nama'] ?></td>
                            <td><?= $item['posisi'] ?></td>
                            <td><?= $gaji['jamKerja'] ?></td>
                            <td><?= $gaji['jamLembur'] ?></td>
                            <td>Rp <?= number_format($gaji['gajiPokok'], 0, ',', '.') ?></td>
                            <td>Rp <?= number_format($gaji['gajiLembur'], 0, ',', '.') ?></td>
                            <td>Rp <?= number_format($gaji['fee'], 0, ',', '.') ?></td>
                            <td><strong>Rp <?= number_format($gaji['total'], 0, ',', '.') ?></strong></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
    </div>
</body>

</html>