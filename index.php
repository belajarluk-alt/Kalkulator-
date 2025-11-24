<?php
// Inisialisasi variabel untuk menyimpan input, hasil, dan pesan error
 $angka1 = $angka2 = $operasi = $hasil = "";
 $error = "";

// Cek apakah form telah disubmit dengan metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form
    $angka1 = $_POST['angka1'];
    $angka2 = isset($_POST['angka2']) ? $_POST['angka2'] : ''; // Angka2 bisa kosong untuk fungsi tertentu
    $operasi = $_POST['operasi'];

    // Validasi input angka1
    if (!is_numeric($angka1)) {
        $error = "Masukkan angka pertama yang valid.";
    } else {
        // Konversi input menjadi float untuk mendukung desimal
        $angka1 = floatval($angka1);
    }

    // Jika tidak ada error, lanjutkan perhitungan
    if (empty($error)) {
        // Gunakan switch untuk menentukan operasi
        switch ($operasi) {
            case 'tambah':
                if (is_numeric($angka2)) {
                    $hasil = $angka1 + floatval($angka2);
                } else {
                    $error = "Operasi penjumlahan memerlukan dua angka.";
                }
                break;
            case 'kurang':
                if (is_numeric($angka2)) {
                    $hasil = $angka1 - floatval($angka2);
                } else {
                    $error = "Operasi pengurangan memerlukan dua angka.";
                }
                break;
            case 'kali':
                if (is_numeric($angka2)) {
                    $hasil = $angka1 * floatval($angka2);
                } else {
                    $error = "Operasi perkalian memerlukan dua angka.";
                }
                break;
            case 'bagi':
                if (is_numeric($angka2)) {
                    // Cek agar tidak ada pembagian dengan nol
                    if (floatval($angka2) == 0) {
                        $error = "Error: Tidak dapat membagi dengan nol.";
                    } else {
                        $hasil = $angka1 / floatval($angka2);
                    }
                } else {
                    $error = "Operasi pembagian memerlukan dua angka.";
                }
                break;
            case 'sin':
                // Fungsi trigonometri PHP menggunakan radian, bukan derajat.
                // Kita perlu mengkonversi derajat ke radian terlebih dahulu.
                $hasil = sin(deg2rad($angka1));
                break;
            case 'cos':
                $hasil = cos(deg2rad($angka1));
                break;
            case 'tan':
                $hasil = tan(deg2rad($angka1));
                break;
            case 'sqrt':
                // Cek agar angka tidak negatif
                if ($angka1 < 0) {
                    $error = "Error: Tidak bisa menghitung akar kuadrat dari angka negatif.";
                } else {
                    $hasil = sqrt($angka1);
                }
                break;
            case 'pangkat':
                if (is_numeric($angka2)) {
                    $hasil = pow($angka1, floatval($angka2));
                } else {
                    $error = "Operasi pangkat memerlukan dua angka (angka dan eksponen).";
                }
                break;
            case 'log':
                // Cek agar angka positif
                if ($angka1 <= 0) {
                    $error = "Error: Logaritma natural hanya untuk angka positif.";
                } else {
                    $hasil = log($angka1);
                }
                break;
            default:
                $error = "Operasi tidak valid.";
                break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Kalkulator Sederhana PHP</title>
</head>
<body>

    <h1>Kalkulator Sederhana PHP</h1>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <label for="angka1">Angka 1:</label><br>
        <input type="number" name="angka1" id="angka1" step="any" required value="<?php echo htmlspecialchars($angka1); ?>"><br><br>

        <label for="operasi">Operasi:</label><br>
        <select name="operasi" id="operasi">
            <option value="tambah" <?php if ($operasi == 'tambah') echo 'selected'; ?>>+ (Tambah)</option>
            <option value="kurang" <?php if ($operasi == 'kurang') echo 'selected'; ?>>- (Kurang)</option>
            <option value="kali" <?php if ($operasi == 'kali') echo 'selected'; ?>>* (Kali)</option>
            <option value="bagi" <?php if ($operasi == 'bagi') echo 'selected'; ?>>/ (Bagi)</option>
            <option value="sin" <?php if ($operasi == 'sin') echo 'selected'; ?>>sin (Sinus)</option>
            <option value="cos" <?php if ($operasi == 'cos') echo 'selected'; ?>>cos (Kosinus)</option>
            <option value="tan" <?php if ($operasi == 'tan') echo 'selected'; ?>>tan (Tangen)</option>
            <option value="sqrt" <?php if ($operasi == 'sqrt') echo 'selected'; ?>>sqrt (Akar Kuadrat)</option>
            <option value="pangkat" <?php if ($operasi == 'pangkat') echo 'selected'; ?>>pow (Pangkat)</option>
            <option value="log" <?php if ($operasi == 'log') echo 'selected'; ?>>log (Logaritma Natural)</option>
        </select><br><br>

        <label for="angka2">Angka 2 (jika diperlukan):</label><br>
        <input type="number" name="angka2" id="angka2" step="any" value="<?php echo htmlspecialchars($angka2); ?>"><br><br>

        <button type="submit">Hitung</button>
    </form>

    <hr>

    <?php
    // Tampilkan pesan error jika ada
    if (!empty($error)) {
        echo "<p style='color:red; font-weight:bold;'>Error: $error</p>";
    }

    // Tampilkan hasil jika ada dan tidak ada error
    if ($hasil !== "" && empty($error)) {
        echo "<h2>Hasil: $hasil</h2>";
    }
    ?> 

</body>
</html>