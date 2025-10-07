<?php
$hasil = "";

// Proses ketika form dikirim
if (isset($_POST['submit'])) {
    $angka1 = $_POST['angka1'];
    $angka2 = $_POST['angka2'];
    $operasi = $_POST['operasi'];

    // Validasi angka
    if (!is_numeric($angka1) || !is_numeric($angka2)) {
        $hasil = "⚠️ Kedua input harus berupa angka!";
    } else {
        // Menggunakan if-elseif-else
        if ($operasi == "tambah") {
            $hasil = $angka1 + $angka2;
            $hasil = "$angka1 + $angka2 = <strong>$hasil</strong>";
        } elseif ($operasi == "kurang") {
            $hasil = $angka1 - $angka2;
            $hasil = "$angka1 - $angka2 = <strong>$hasil</strong>";
        } elseif ($operasi == "kali") {
            $hasil = $angka1 * $angka2;
            $hasil = "$angka1 × $angka2 = <strong>$hasil</strong>";
        } elseif ($operasi == "bagi") {
            if ($angka2 == 0) {
                $hasil = "❌ Tidak bisa membagi dengan nol!";
            } else {
                $hasil = $angka1 / $angka2;
                $hasil = "$angka1 ÷ $angka2 = <strong>$hasil</strong>";
            }
        } else {
            $hasil = "⚠️ Operasi tidak dikenal!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator if-else-if PHP</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #e9f0f7;
            padding: 40px;
            text-align: center;
        }

        form {
            background: #fff;
            padding: 30px;
            display: inline-block;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        input[type="number"],
        select {
            padding: 10px;
            margin: 10px 0;
            width: 200px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        input[type="submit"] {
            padding: 10px 20px;
            background-color: #0078D7;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        .hasil {
            margin-top: 20px;
            font-size: 20px;
            color: #333;
        }

        h1 {
            color: #0078D7;
        }
    </style>
</head>
<body>

    <h1>Kalkulator if-else-if PHP</h1>

    <form method="POST" action="">
        <input type="number" name="angka1" placeholder="Angka pertama" required><br>

        <select name="operasi" required>
            <option value="">Pilih Operasi</option>
            <option value="tambah">Tambah (+)</option>
            <option value="kurang">Kurang (-)</option>
            <option value="kali">Kali (×)</option>
            <option value="bagi">Bagi (÷)</option>
        </select><br>

        <input type="number" name="angka2" placeholder="Angka kedua" required><br>

        <input type="submit" name="submit" value="Hitung">
    </form>

    <?php if (!empty($hasil)): ?>
        <div class="hasil">
            <p><?php echo $hasil; ?></p>
        </div>
    <?php endif; ?>

</body>
</html>
