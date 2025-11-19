# Laporan Praktikum 10
---

## Informasi

**Nama:** Ibnu Shabill Al Zahari  
**NIM:** 2411102441264  
**Mata Kuliah:** Praktikum Pemrograman Web  
**Tanggal:** 19 November 2025

---

## 1. Pendahuluan

Praktikum kali ini berfokus pada penerapan terintegrasi antara statemen kontrol perulangan dan statemen kontrol kondisional dalam pemecahan masalah yang melibatkan kalkulasi berulang dan enumerasi kombinatorial. Konsep dasar seperti pemilihan menggunakan if, elseif, else, serta struktur perulangan for dan nested loop menjadi fondasi untuk membangun algoritma yang efisien, terstruktur, dan mudah diuji. Pemahaman ini sangat penting ketika mengolah data yang berubah secara bertahap setiap periode atau ketika mengeksplorasi ruang solusi yang dibatasi oleh relasi matematis .

---

## 2. Perulangan(for)

Folder `06_for` memuat contoh penggunaan perulangan for dan kombinasi dengan statemen kondisional untuk berbagai pola: iterasi terkontrol, perulangan bersarang, dan akumulasi nilai. Setiap berkas mendemonstrasikan bagaimana batas awal, syarat berhenti, dan langkah inkremen membentuk kerangka iterasi deterministik. Kondisional disisipkan guna menyeleksi cabang perilaku  sehingga memperlihatkan kolaborasi antara evaluasi boolean dan progresi counter.

materi ini menguatkan pemahaman bahwa for cocok untuk jumlah iterasi yang diketahui atau dapat dirumuskan lebih dulu, sementara while digunakan jika terminasi bergantung pada kondisi dinamis. Nested loop menambah daya ekspresif untuk menghasilkan struktur tabel atau kombinasi numerik. Contoh-contoh tersebut menjadi landasan langsung bagi penyelesaian soal pada bagian berikut yang memerlukan iterasi sistematis dan pengambilan keputusan berbasis kondisi runtime.

---

## 3. Latihan Praktikum PHP

### 3.1 Soal 1
Seorang nasabah bank, mula-mula memiliki saldo awal Rp. 1.000.000,- disuatu bank X. Bank tersebut memiliki kebijakan memberikan bunga 3% p.a jika besar saldo kurang dari Rp. 1.100.000,- dan 4% p.a bila saldo lebih besar atau sama dengan Rp. 1.100.000,- . Perhitungan bunga dihitung dari besar saldo terakhir. Selain itu di setiap bulannya nasabah dikenai biaya administrasi Rp. 9.000,-. Buatlah script PHP untuk menentukan saldo akhir setelah N bulan. Buatlah form untuk mengisikan saldo awalnya dan N (jangka waktu tabungan).

Implementasi pada `soal_1.php` menggunakan loop for yang mengiterasi dari bulan ke-1 hingga bulan ke-n. Di setiap iterasi, kondisi menentukan rate bunga berdasarkan saldo masuk bulan tersebut. Bunga dihitung proporsional rate/12 dikalikan saldo, lalu saldo diperbarui setelah menambah bunga dan mengurangi biaya administrasi. Struktur kondisional sederhanaoperator ternary menghasilkan alur yang ringkas: pemilihan rate, perhitungan bunga, pengurangan biaya, dan penyusunan record hasil. Akumulasi total bunga dan total biaya berjalan paralel agar metrik agregat tersedia segera setelah simulasi selesai.

Data bulanan disimpan sebagai elemen array agar dapat ditampilkan dalam tabel informatif bulan, saldo awal, rate, bunga, biaya, dan saldo akhir. Pendekatan ini menegaskan pentingnya memisahkan logika komputasi dari presentasi. Validasi input mencegah anomali (saldo negatif atau bulan kurang dari 1) sehingga integritas perhitungan terjaga. Hasil akhir menampilkan ringkasan agregat (total bunga dan total biaya) serta saldo final sebagai indikator kinerja tabungan sepanjang periode simulasi. Kombinasi perulangan deterministik dan seleksi kondisional menghasilkan solusi yang mudah dievaluasi dan diperluas.

### 3.2 Soal 2
Dengan menggunakan script PHP, tampilkan semua pasangan nilai x, y dan z yang memenuhi persamaan x + y + z = 25, dengan x, y, dan z adalah bilangan asli. Serta tampilkan pula banyaknya pasangan x, y, dan z yang memenuhi persaman tersebut

Implementasi pada `soal_2.php` menggunakan nested loop x bergerak dari batas terendah hingga nilai yang memastikan sisa cukup untuk y dan z; y kemudian diiterasi dengan mempertimbangkan sisa dari target dikurangi x; z diturunkan langsung dari persamaan z = target − x − y, dan dicek agar memenuhi syarat domain. Pola ini meniadakan loop ketiga penuh untuk z sehingga efisiensi meningkat (kompleksitas mendekati O(n^2) daripada O(n^3)). Kondisional digunakan untuk memilih mode domain (≥1 atau ≥0) yang memodifikasi titik awal iterasi serta batas maksimum agar kombinasi invalid tersaring secara otomatis.

Hasil enumerasi ditampilkan dalam bentuk tabel terurut dengan indeks baris sebagai identitas kombinasi. Secara matematis, jumlah solusi untuk mode ≥0 sejalan dengan rumus kombinatorika  sementara mode ≥1 terkait substitusi variabel . Dengan menampilkan keduanya, praktikum memperlihatkan bagaimana perulangan terstruktur dapat mereplikasi teknik analitis sekaligus memberikan verifikasi eksplisit. Pendekatan ini memperkuat pemahaman keterkaitan antara model matematis dan implementasi algoritmik.

---

## 4. Kesimpulan

Praktikum ini menegaskan peran sentral kolaborasi antara perulangan dan statemen kondisional dalam pemodelan proses berulang dan enumerasi solusi. Pada simulasi tabungan, pengambilan keputusan dinamis berpadu dengan iterasi bulanan untuk menghasilkan rekam jejak yang transparan. Pada enumerasi triple numerik, nested loop yang dioptimalkan dan pemangkasan batas iterasi menampilkan efisiensi struktur for dalam memetakan ruang keadaan terhingga.

Pemahaman ambang logis, validasi domain, serta penyusunan data hasil dalam struktur terorganisir meningkatkan keterbacaan dan maintainability kode. Praktikum ini memperlihatkan bahwa desain algoritma yang jelas memisahkan pemilihan kondisi, proses iteratif, dan akumulasi metrik merupakan praktik inti dalam pengembangan aplikasi web yang akurat dan mudah dievaluasi. Konsep yang diperkuat di sini menjadi dasar untuk kasus yang lebih kompleks seperti simulasi finansial multi-parameter atau enumerasi komposisi dengan constraint tambahan.

---

## 5. Daftar Pustaka
Manual. (2025). PHP: for - Manual. Php.net. https://www.php.net/manual/en/control-structures.for.php
GeeksforGeeks. (2017, October 13). PHP | Decision Making. GeeksforGeeks. https://www.geeksforgeeks.org/php/php-decision-making/

‌
