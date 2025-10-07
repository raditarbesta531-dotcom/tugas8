<?php
$hasil = "";

// Proses saat form disubmit
if (isset($_POST['submit'])) {
    $angka1 = $_POST['angka1'];
    $angka2 = $_POST['angka2'];
    $operasi = $_POST['operasi'];

    // Validasi input angka
    if (!is_numeric($angka1) || !is_numeric($angka2)) {
        $hasil = "⚠️ Bro, isi dua-duanya pakai angka ya!";
    } else {
        switch ($operasi) {
            case "tambah":
                $total = $angka1 + $angka2;
                $hasil = "$angka1 + $angka2 = <strong>$total</strong>";
                break;
            case "kurang":
                $total = $angka1 - $angka2;
                $hasil = "$angka1 - $angka2 = <strong>$total</strong>";
                break;
            case "kali":
                $total = $angka1 * $angka2;
                $hasil = "$angka1 × $angka2 = <strong>$total</strong>";
                break;
            case "bagi":
                if ($angka2 == 0) {
                    $hasil = "❌ Gagal bro! Nggak bisa bagi sama nol!";
                } else {
                    $total = $angka1 / $angka2;
                    $hasil = "$angka1 ÷ $angka2 = <strong>$total</strong>";
                }
                break;
            default:
                $hasil = "⚠️ Operasi nggak dikenal, bro!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator Switch</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            background-color: #121212;
            color: #f0f0f0;
            text-align: center;
            padding: 40px;
        }

        h1 {
            color: #00bfff;
            font-size: 32px;
            text-shadow: 2px 2px 4px #000;
        }

        form {
            background-color: #1e1e1e;
            padding: 30px;
            display: inline-block;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0,255,255,0.2);
        }

        input[type="number"],
        select {
            padding: 10px;
            margin: 10px 0;
            width: 220px;
            border-radius: 6px;
            border: none;
            background-color: #2c2c2c;
            color: #00bfff;
            font-size: 16px;
        }

        input[type="submit"] {
            padding: 10px 25px;
            background-color: #00bfff;
            color: black;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
        }

        input[type="submit"]:hover {
            background-color: #0099cc;
        }

        .hasil {
            margin-top: 20px;
            font-size: 20px;
            color: #00ffcc;
        }

        .label {
            font-weight: bold;
            margin-bottom: 5px;
            display: block;
            color: #aaa;
        }
    </style>
</head>
<body>

    <h1>Kalkulator Switch PHP</h1>

    <form method="POST" action="">
        <label class="label">Angka Pertama</label>
        <input type="number" name="angka1" placeholder="Masukkan angka" required><br>

        <label class="label">Operasi</label>
        <select name="operasi" required>
            <option value="">-- Pilih Operasi --</option>
            <option value="tambah">Tambah (+)</option>
            <option value="kurang">Kurang (-)</option>
            <option value="kali">Kali (×)</option>
            <option value="bagi">Bagi (÷)</option>
        </select><br>

        <label class="label">Angka Kedua</label>
        <input type="number" name="angka2" placeholder="Masukkan angka" required><br>

        <input type="submit" name="submit" value="Hitung Bro!">
    </form>

    <?php if (!empty($hasil)): ?>
        <div class="hasil">
            <p><?php echo $hasil; ?></p>
        </div>
    <?php endif; ?>

</body>
</html>
