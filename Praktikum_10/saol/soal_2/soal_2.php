<?php
include_once '../../../helper/php/global_function.php';

if (!isPostRequest()) {
  redirectTo('index.html');
}

$mode = isset($_POST['mode']) ? $_POST['mode'] : 'positif';
$mulaiDari = $mode === 'nol' ? 0 : 1;
$target = 25;
$pasangan = [];

if ($mulaiDari === 1) {
  for ($x = 1; $x <= $target - 2; $x++) {
    for ($y = 1; $y <= $target - $x - 1; $y++) {
      $z = $target - $x - $y;
      if ($z >= 1) {
        $pasangan[] = [$x, $y, $z];
      }
    }
  }
} else {
  for ($x = 0; $x <= $target; $x++) {
    for ($y = 0; $y <= $target - $x; $y++) {
      $z = $target - $x - $y;
      if ($z >= 0) {
        $pasangan[] = [$x, $y, $z];
      }
    }
  }
}

$jumlah = count($pasangan);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Hasil Pasangan (x,y,z)</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>
<body class="flex items-center justify-center min-h-screen bg-gray-900">
  <div class="w-full max-w-3xl p-6 bg-white border border-gray-200 rounded-lg shadow-lg dark:bg-gray-800 dark:border-gray-700">
    <div class="text-center mb-6">
      <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-100 dark:bg-blue-900 rounded-full mb-3">
        <i class="fas fa-list text-3xl text-blue-600 dark:text-blue-300"></i>
      </div>
      <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Daftar Pasangan (x, y, z)</h2>
      <p class="text-gray-600 dark:text-gray-400 mt-2">Domain: bilangan asli <?php echo $mulaiDari === 1 ? '≥ 1' : '≥ 0'; ?> dengan x + y + z = 25</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
      <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
        <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Persamaan</h3>
        <p class="font-bold text-gray-900 dark:text-white">x + y + z = 25</p>
      </div>
      <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
        <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Domain</h3>
        <p class="font-bold text-gray-900 dark:text-white"><?php echo $mulaiDari === 1 ? 'x,y,z ≥ 1' : 'x,y,z ≥ 0'; ?></p>
      </div>
      <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
        <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Jumlah Pasangan</h3>
        <p class="font-bold text-blue-600 dark:text-blue-300"><?php echo $jumlah; ?></p>
      </div>
    </div>

    <div class="overflow-x-auto max-h-[480px] rounded-lg border border-gray-200 dark:border-gray-700 mb-6">
      <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
        <thead class="bg-gray-100 dark:bg-gray-700 dark:text-gray-200 sticky top-0">
          <tr>
            <th class="px-3 py-2 text-left font-semibold">#</th>
            <th class="px-3 py-2 text-left font-semibold">x</th>
            <th class="px-3 py-2 text-left font-semibold">y</th>
            <th class="px-3 py-2 text-left font-semibold">z</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
          <?php foreach ($pasangan as $idx => $p): ?>
            <tr class="hover:bg-gray-50 dark:hover:bg-gray-600 dark:text-gray-200">
              <td class="px-3 py-2 font-medium"><?php echo $idx + 1; ?></td>
              <td class="px-3 py-2"><?php echo $p[0]; ?></td>
              <td class="px-3 py-2"><?php echo $p[1]; ?></td>
              <td class="px-3 py-2"><?php echo $p[2]; ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <div class="flex gap-2">
      <a href="index.html" class="flex-1 text-center px-4 py-2.5 text-white bg-blue-600 rounded-lg hover:bg-blue-700"><i class="fas fa-arrow-left mr-2"></i>Kembali</a>
    </div>
  </div>
</body>
</html>
