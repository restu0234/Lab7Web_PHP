<!Doctype html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Praktikum PHP</title>
    </head>
    <body>
        <!-- Latihan 1 Menjalankan PHP -->
        <h1>Belajar PHP</h1>
        <?php
            echo "<p>PHP berhasil dijalankan.</p>";
            echo "<p>Waktu Server: " . date("d-m-Y H:i:s") ."</p>";
        ?>

        <!-- Latihan 2 membuat Variabel, Operator, dan percabangan -->
        <?php
        $nama = "Siti";
        $tugas = "85" ;
        $uts = "78" ;
        $uas = "90" ;
        $rataRata = ((float)$tugas + (float)$uts + (float)$uas) / 3;
        $nilaiAkhir = ($tugas * 0.30) + ($uts * 0.30) + ($uas * 0.40);

        if ($nilaiAkhir >= 85) {
            $predikat = "A";
        } elseif ($nilaiAkhir >= 75) {
            $predikat = "B";
        } elseif ($nilaiAkhir >= 60) {
            $predikat = "C" ;
        } else {
            $predikat = "D";
        }
        echo "Nama: " . htmlspecialchars($nama) . "<br>" ;
        echo "Nilai rata-rata: " . number_format($rataRata, 2) . "<br>";
        echo "Nilai akhir:" . number_format($nilaiAkhir, 2) . "<br>";
        echo "Predikat: " . $predikat;
        ?>
        <br><br>
        <?php
        $nama = "Restu";
        $tugas = "95" ;
        $uts = "98" ;
        $uas = "95" ;
        $rataRata = ((float)$tugas + (float)$uts + (float)$uas) / 3;
        $nilaiAkhir = ($tugas * 0.30) + ($uts * 0.30) + ($uas * 0.40);

        if ($nilaiAkhir >= 85) {
            $predikat = "A";
        } elseif ($nilaiAkhir >= 75) {
            $predikat = "B";
        } elseif ($nilaiAkhir >= 60) {
            $predikat = "C" ;
        } else {
            $predikat = "D";
        }
        echo "Nama: " . htmlspecialchars($nama) . "<br>" ;
        echo "Nilai rata-rata: " . number_format($rataRata, 2) . "<br>";
        echo "Nilai akhir:" . number_format($nilaiAkhir, 2) . "<br>";
        echo "Predikat: " . $predikat;
        ?>
        <br><br>
        <?php
        $nama = "Doni";
        $tugas = "75" ;
        $uts = "68" ;
        $uas = "70" ;
        $rataRata = ((float)$tugas + (float)$uts + (float)$uas) / 3;
        $nilaiAkhir = ($tugas * 0.30) + ($uts * 0.30) + ($uas * 0.40);

        if ($nilaiAkhir >= 85) {
            $predikat = "A";
        } elseif ($nilaiAkhir >= 75) {
            $predikat = "B";
        } elseif ($nilaiAkhir >= 60) {
            $predikat = "C" ;
        } else {
            $predikat = "D";
        }
        echo "Nama: " . htmlspecialchars($nama) . "<br>" ;
        echo "Nilai rata-rata: " . number_format($rataRata, 2) . "<br>";
        echo "Nilai akhir:" . number_format($nilaiAkhir, 2) . "<br>";
        echo "Predikat: " . $predikat;
        ?>
        <!-- Latihan 3 Perulangan dan Array -->
        <?php
        $mahasiswa = ["Alya", "Bima", "Citra", "Doni", "Restu", "Aji", "Tutu"];
        echo "<h3>Daftar Mahasiswa</h3><ol>";
        foreach ($mahasiswa as $nama) {
            echo "<li>" . htmlspecialchars($nama) . "</li>";
        }
        echo "</ol>";
        ?>
        <!-- Latihan 4 Membuat function -->
        <?php
        // Function bawaan dari soal
        function hitungDiskon($harga, $persen) {
            $potongan = $harga * ($persen / 100);
            return $harga - $potongan;
        }

        $hargaAkhir = hitungDiskon(150000, 10);
        echo "Harga setelah diskon: Rp" . number_format($hargaAkhir, 0, ",", ".") . "<br>";

        // 1. Function tambahan: Menghitung luas persegi panjang
        function luasPersegiPanjang($panjang, $lebar) {
            return $panjang * $lebar;
        }

        $luas = luasPersegiPanjang(12, 5);
        echo "Luas persegi panjang: " . $luas . " cm²<br>";

        // 2. Function tambahan: Menentukan kelulusan berdasarkan nilai
        function cekKelulusan($nilai, $kkm = 75) {
            if ($nilai >= $kkm) {
                return "Lulus";
            } else {
                return "Tidak Lulus";
            }
        }

        $nilaiMahasiswa = 82;
        echo "Nilai: " . $nilaiMahasiswa . " — Status: " . cekKelulusan($nilaiMahasiswa) . "<br>" ;
        
        // 3. Function tambahan: Mengubah angka menjadi format Rupiah
        function formatRupiah($angka, $denganSpasi = false) {
            $prefix = $denganSpasi ? "Rp " : "Rp";
            return $prefix . number_format((float)$angka, 0, ",", ".");
        }

        $hargaProduk = 150000;
        echo "Harga produk: " . formatRupiah($hargaProduk) . "<br>";
        echo "Harga produk (dengan spasi): " . formatRupiah($hargaProduk, true) . "<br>";
        ?>
        <br><BR>
        <!-- Latihan 5 memproses form dengan GET -->
        <!-- cari.php-->
         <form method="GET" action="">
            <label for="kata">Kata kunci:</label>
            <input id="kata" name="kata" type="text">
            <button type="submit">Cari</button>
        </form>
        <?php
        if (isset($_GET["kata"])) {
            $kata = trim($_GET["kata"]);
            echo  "kata kunci: ". htmlspecialchars($kata, ENT_QUOTES, "UTF-8");
        }
        ?>
        <br><br>
        <p>Eksperimen Mandiri modifikasi contoh GET agar dapat mencari nama dari data array sederhana</p>
        <?php
        $daftarNama = [
            "Restu Aji Prasetyo",
            "Siti Isti'adatul Munawaroh",
            "Eka Sari Praditya",
            "Rafli Ryan Saputra",
            "Miftah Ma'aruf"
        ];
        $kata = trim($_GET["kata"] ?? "");
        $hasilPencarian = [];

        if ($kata !== "") {
            $hasilPencarian = array_filter($daftarNama, function ($nama) use ($kata) {
                return stripos($nama, $kata) !== false;
            });
        }
        ?>

        <form method="GET" action="">
            <label for="kata">Kata Kunci:</label>
            <input id="kata" name="kata" type="text" value="<?= htmlspecialchars($kata, ENT_QUOTES, 'UTF-8') ?>">
            <button type="submit">Cari</button>
        </form>

        <?php if ($kata !== ""): ?>
            <h3>Hasil pencarian untuk "<?= htmlspecialchars($kata, ENT_QUOTES, 'UTF-8') ?>":</h3>

            <?php if (!empty($hasilPencarian)): ?>
            <ul>
                <?php foreach ($hasilPencarian as $nama): ?>
                    <li><?= htmlspecialchars($nama, ENT_QUOTES, "UTF-8") ?></li>
                <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>Nama tidak ditemukan.</p>
            <?php endif; ?>
        <?php endif; ?>
        

        <BR><BR>
        <!-- Latihan 6 Memproses form dengan POST -->
        <!-- index.php -->
         <form method="POST" action="">
            <label for="nama">Nama:</label><br>
            <input id="nama" name="nama" type="text" required><br>
            <label for="prodi">Program Studi</label><br>
            <input id="prodi" name="prodi" type="text" required><br><br>
            <button type="submit" name="kirim">Kirim Data</button><br>
        </form>
        <br>
        <?php
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $nama = trim($_POST["nama"] ?? "");
            $prodi = trim($_POST["prodi"] ?? "");

            if ($nama === "" || $prodi === "") {
                echo "<p>Semua kolom wajib diisi.</p>";
            } else {
                echo "<h3>Data diterima</h3>";
                echo "Nama: " . htmlspecialchars($nama, ENT_QUOTES, "UTF-8") . "<br>";
                echo "Program Studi: " . htmlspecialchars($prodi, ENT_QUOTES, "UTF-8");
            }

        }
        ?>
        <hr><br>
        <!-- Latihan 7 Pengolahan data sederhana -->
        <?php 
        $hasil = null; 
        if ($_SERVER["REQUEST_METHOD"] === "POST") { 
            $barang = trim($_POST["barang"] ?? ""); 
            $hargaInput = $_POST["harga"] ?? ""; 
            $jumlahInput = $_POST["jumlah"] ?? ""; 
        
            if ($barang === "" || !is_numeric($hargaInput) || 
                !ctype_digit((string)$jumlahInput) || 
                (float)$hargaInput < 0 || (int)$jumlahInput < 1) { 
                $error = "Periksa kembali nama barang, harga, dan jumlah."; 
            } else { 
                $harga = (float)$hargaInput; 
                $jumlah = (int)$jumlahInput; 
                $subtotal = $harga * $jumlah; 
            } 
        } 
        ?> 
        <form method="POST"> 
        <label>Nama barang <input name="barang" required></label> 
        <label>Harga <input name="harga" type="number" min="0" step="0.01" required></label> 
        <label>Jumlah <input name="jumlah" type="number" min="1" step="1" required></label> 
        <button type="submit">Hitung</button> 
        </form> 
        <?php 
        if (isset($error)) { 
            echo "<p>" . htmlspecialchars($error) . "</p>"; 
        } elseif (isset($subtotal)) { 
            echo "<p>Barang: " . htmlspecialchars($barang) . "</p>"; 
            echo "<p>Subtotal: Rp" . number_format($subtotal, 0, ",", ".") . "</p>"; 
        } 
        ?>
    </body>
</html>