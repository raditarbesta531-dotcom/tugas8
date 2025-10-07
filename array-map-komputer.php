<?php
// evaluasi_cowok_small.php

$hasil = "";
if (isset($_POST['tampil'])) {
    $ekspresi = $_POST['ekspresi'];
    if (preg_match('/^[0-9+\-.*\/() ]+$/', $ekspresi)) {
        try {
            eval("\$hasil = $ekspresi;");
        } catch (Throwable $e) {
            $hasil = "⚠️ Error perhitungan!";
        }
    } else {
        $hasil = "❌ Input salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Kalkulator Anak Cowok (Small)</title>
    <style>
        body {
            background: linear-gradient(135deg, #1a1a1a, #2c3e50);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #eee;
            user-select: none;
            margin: 0;
        }
        .kalkulator {
            background: #121212;
            padding: 25px 30px;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.7);
            width: 260px;
            text-align: center;
            font-weight: 700;
            letter-spacing: 1px;
        }
        h2 {
            margin-bottom: 18px;
            font-size: 24px;
            color: #f39c12;
            text-shadow: 0 0 8px #f39c12;
        }
        input[type=text] {
            width: 100%;
            height: 40px;
            font-size: 22px;
            font-weight: 700;
            color: #f39c12;
            background: #222;
            border: 2px solid #f39c12;
            border-radius: 12px;
            padding-right: 12px;
            text-align: right;
            margin-bottom: 20px;
            box-shadow: inset 0 0 7px #f39c12;
            user-select: text;
        }
        .tombol {
            width: 50px;
            height: 50px;
            margin: 6px 5px;
            font-size: 18px;
            border: none;
            border-radius: 12px;
            background: #34495e;
            color: #f39c12;
            cursor: pointer;
            font-weight: 700;
            box-shadow: 0 4px #222;
            transition: all 0.2s ease;
            user-select: none;
        }
        .tombol:hover {
            background: #f39c12;
            color: #121212;
            box-shadow: 0 6px #b3740c;
            transform: scale(1.08);
        }
        .tombol:active {
            transform: translateY(2px);
            box-shadow: 0 2px #b3740c;
        }
        .clear {
            background: #c0392b;
            color: #fff;
            box-shadow: 0 4px #811a14;
        }
        .clear:hover {
            background: #e74c3c;
            box-shadow: 0 6px #811a14;
            color: #fff;
        }
        .clear:active {
            box-shadow: 0 2px #811a14;
            transform: translateY(2px);
        }
        .sama-dengan {
            width: 230px;
            height: 45px;
            margin-top: 12px;
            border-radius: 16px;
            background: #f39c12;
            color: #121212;
            font-size: 22px;
            font-weight: 900;
            box-shadow: 0 6px #b3740c;
            cursor: pointer;
            border: none;
            transition: background 0.3s ease;
        }
        .sama-dengan:hover {
            background: #e67e22;
        }
        .sama-dengan:active {
            box-shadow: 0 4px #b3740c;
            transform: translateY(2px);
        }
        .hasil {
            margin-top: 22px;
            font-size: 20px;
            font-weight: 900;
            color: #f39c12;
            text-shadow: 0 0 8px #f39c12;
        }
    </style>
</head>
<body>
    <div class="kalkulator">
        <h2>🔥 Kalkulator 🔥</h2>
        <form method="post" autocomplete="off">
            <input type="text" name="ekspresi" value="<?php echo isset($_POST['ekspresi']) ? htmlspecialchars($_POST['ekspresi']) : ''; ?>" readonly>
            <br>
            <?php
            $tombol = [
                ['7','8','9','/'],
                ['4','5','6','*'],
                ['1','2','3','-'],
                ['0','.','C','+'],
            ];
            foreach ($tombol as $row) {
                foreach ($row as $btn) {
                    if ($btn === 'C') {
                        echo "<button class='tombol clear' type='button' onclick='clearInput()'>C</button>";
                    } else {
                        echo "<button class='tombol' type='button' onclick='addInput(\"$btn\")'>$btn</button>";
                    }
                }
                echo "<br>";
            }
            ?>
            <button class="sama-dengan" type="submit" name="tampil">=</button>
        </form>

        <?php if ($hasil !== ""): ?>
            <div class="hasil">💥 Hasil: <?php echo $hasil; ?> 💥</div>
        <?php endif; ?>
    </div>

    <script>
        function addInput(val) {
            document.querySelector("input[name=ekspresi]").value += val;
        }
        function clearInput() {
            document.querySelector("input[name=ekspresi]").value = "";
        }
    </script>
</body>
</html>
