<?php
include_once '../../../helper/php/global_function.php';

if (!isPostRequest()) {
    redirectTo('index.html');
}

$saldoAwal = isset($_POST['saldo_awal']) ? (int)$_POST['saldo_awal'] : 0;
$bulan = isset($_POST['bulan']) ? (int)$_POST['bulan'] : 0;
$errors = [];

if ($saldoAwal < 0) {
    $errors[] = 'Saldo awal tidak boleh negatif';
}
if ($bulan < 1) {
    $errors[] = 'Jumlah bulan harus minimal 1';
}

$hasil = [];
$saldo = $saldoAwal;
$totalBunga = 0;
$totalBiaya = 0;

if (empty($errors)) {
    for ($i = 1; $i <= $bulan; $i++) {
        $rate = ($saldo < 1100000) ? 0.03 : 0.04;
        $bunga = ($rate / 12.0) * $saldo;
        $saldoSetelahBunga = $saldo + $bunga;
        $biayaAdmin = 9000;
        $saldoAkhir = $saldoSetelahBunga - $biayaAdmin;
        $hasil[] = [
            'bulan' => $i,
            'saldo_awal' => $saldo,
            'rate' => $rate,
            'bunga' => $bunga,
            'biaya' => $biayaAdmin,
            'saldo_akhir' => $saldoAkhir
        ];
        $saldo = $saldoAkhir;
        $totalBunga += $bunga;
        $totalBiaya += $biayaAdmin;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Hasil Simulasi Saldo Tabungan</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>
<body class="flex items-center justify-center min-h-screen bg-gray-900">
  <div class="w-full max-w-2xl p-6 bg-white border border-gray-200 rounded-lg shadow-lg dark:bg-gray-800 dark:border-gray-700">
    <?php if (!empty($errors)): ?>
      <div class="p-4 mb-4 text-red-800 bg-red-100 rounded-lg dark:bg-red-900 dark:text-red-200">
        <h3 class="mb-2 text-lg font-semibold"><i class="fas fa-exclamation-triangle mr-2"></i>Error Validasi</h3>
        <ul class="list-disc list-inside space-y-1">
          <?php foreach ($errors as $e): ?>
            <li><?php echo htmlspecialchars($e); ?></li>
          <?php endforeach; ?>
        </ul>
        <a href="index.html" class="inline-block mt-4 px-4 py-2 text-white bg-blue-600 rounded-lg hover:bg-blue-700"><i class="fas fa-arrow-left mr-2"></i>Kembali</a>
      </div>
    <?php else: ?>
      <div class="text-center mb-6">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-100 dark:bg-blue-900 rounded-full mb-3">
          <i class="fas fa-chart-line text-3xl text-blue-600 dark:text-blue-300"></i>
        </div>
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Hasil Simulasi</h2>
        <p class="text-gray-600 dark:text-gray-400 mt-2">Perhitungan saldo akhir selama <?php echo $bulan; ?> bulan</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
          <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Saldo Awal</h3>
          <p class="text-lg font-bold text-gray-900 dark:text-white"><?php echo formatRupiah($saldoAwal); ?></p>
        </div>
        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
          <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Total Bunga</h3>
          <p class="text-lg font-bold text-green-600 dark:text-green-400"><?php echo formatRupiah($totalBunga); ?></p>
        </div>
        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
          <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Total Biaya Admin</h3>
          <p class="text-lg font-bold text-red-600 dark:text-red-400"><?php echo formatRupiah($totalBiaya); ?></p>
        </div>
      </div>

      <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700 mb-6">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
          <thead class="bg-gray-100 dark:bg-gray-700">
            <tr>
              <th class="px-3 py-2 text-left font-semibold text-gray-200">Bulan</th>
              <th class="px-3 py-2 text-left font-semibold text-gray-200">Saldo Awal</th>
              <th class="px-3 py-2 text-left font-semibold text-gray-200">Rate</th>
              <th class="px-3 py-2 text-left font-semibold text-gray-200">Bunga</th>
              <th class="px-3 py-2 text-left font-semibold text-gray-200">Biaya</th>
              <th class="px-3 py-2 text-left font-semibold text-gray-200">Saldo Akhir</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
            <?php foreach ($hasil as $row): ?>
              <tr class="hover:bg-gray-50 dark:hover:bg-gray-600">
                <td class="px-3 py-2 font-medium dark:text-gray-200"><?php echo $row['bulan']; ?></td>
                <td class="px-3 py-2 dark:text-gray-200"><?php echo formatRupiah($row['saldo_awal']); ?></td>
                <td class="px-3 py-2 dark:text-gray-200"><?php echo ($row['rate'] * 100) . '%'; ?></td>
                <td class="px-3 py-2 text-green-600 dark:text-green-400"><?php echo formatRupiah($row['bunga']); ?></td>
                <td class="px-3 py-2 text-red-600 dark:text-red-400"><?php echo formatRupiah($row['biaya']); ?></td>
                <td class="px-3 py-2 font-semibold dark:text-gray-200"><?php echo formatRupiah($row['saldo_akhir']); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <div class="bg-blue-50 dark:bg-blue-900 rounded-lg p-4 mb-4">
        <p class="text-sm text-gray-700 dark:text-gray-300">Saldo akhir setelah <?php echo $bulan; ?> bulan:</p>
        <p class="text-2xl font-bold text-blue-700 dark:text-blue-300 mt-1"><?php echo formatRupiah($saldo); ?></p>
      </div>

      <div class="flex gap-2">
        <a href="index.html" class="flex-1 text-center px-4 py-2.5 text-white bg-blue-600 rounded-lg hover:bg-blue-700"><i class="fas fa-arrow-left mr-2"></i>Hitung Lagi</a>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
