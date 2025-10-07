<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Kalkulator Ganteng</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #ddd;
        }

        .kalkulator-box {
            background-color: #1c1f26;
            padding: 30px 35px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.7);
            width: 350px;
            text-align: center;
            border: 3px solid #2980b9;
        }

        h2 {
            color: #3498db;
            margin-bottom: 20px;
            font-size: 28px;
            font-weight: 700;
            text-shadow: 0 0 5px #2980b9;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: 600;
            color: #8ab6d6;
            text-align: left;
            font-size: 16px;
        }

        input[type="number"],
        select {
            width: 100%;
            padding: 10px 12px;
            margin-top: 7px;
            border-radius: 10px;
            border: 2px solid #2980b9;
            background-color: #253244;
            font-size: 16px;
            color: #eee;
            box-sizing: border-box;
            transition: border-color 0.3s ease;
        }

        input[type="number"]:focus,
        select:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 8px #3498db;
        }

        input[type="submit"] {
            width: 100%;
            padding: 14px;
            margin-top: 30px;
            background-color: #2980b9;
            border: none;
            color: #f0f0f0;
            font-weight: 700;
            font-size: 18px;
            border-radius: 12px;
            cursor: pointer;
            transition: background 0.3s ease;
            letter-spacing: 1px;
            user-select: none;
        }

        input[type="submit"]:hover {
            background-color: #3498db;
        }

        input[type="submit"]:active {
            background-color: #2471a3;
        }

        .hasil {
            margin-top: 25px;
            background-color: #17202a;
            padding: 18px;
            border-left: 6px solid #3498db;
            border-radius: 10px;
            color: #7ec8e3;
            font-size: 20px;
            font-weight: 700;
            box-shadow: 0 0 8px #2980b9;
            user-select: text;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .emoji {
            font-size: 28px;
            margin-right: 12px;
        }
    </style>
</head>
<body>
    <div class="kalkulator-box">
        <h2>🦾 Kalkulator Ganteng 🦾</h2>
        <form method="post">
            <label for="angka1">Angka Pertama</label>
            <input type="number" name="angka1" step="any" required autocomplete="off">

            <label for="angka2">Angka Kedua</label>
            <input type="number" name="angka2" step="any" required autocomplete="off">

            <label for="operator">Operasi</label>
            <select name="operator" required>
                <option value="+"> + Tambah</option>
                <option value="-"> - Kurang</option>
                <option value="*"> × Kali</option>
                <option value="/"> ÷ Bagi</option>
            </select>

            <input type="submit" value="Hitung Bro!">
        </form>

        <?php
        function hitungGanteng($a, $b, $op) {
            switch ($op) {
                case '+': return $a + $b;
                case '-': return $a - $b;
                case '*': return $a * $b;
                case '/': return ($b != 0) ? $a / $b : "🚫 Nggak bisa bagi nol bro!";
                default: return "❓ Operasi gak dikenal!";
            }
        }

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $angka1 = $_POST['angka1']; 
            $angka2 = $_POST['angka2'];
            $operator = $_POST['operator'];

            $hasil = hitungGanteng($angka1, $angka2, $operator);

            echo "<div class='hasil'><span class='emoji'>💪</span>Hasil: $hasil</div>";
        }
        ?>
    </div>
</body>
</html>
