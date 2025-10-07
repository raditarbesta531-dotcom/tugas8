<?php
// evaluasi_cowok.php

$hasil = "";
if (isset($_POST['tampil'])) {
    $ekspresi = $_POST['ekspresi'];
    // Gunakan eval untuk menghitung ekspresi
    try {
        // hanya angka, operator + - * / . ( ) yang boleh
        if (preg_match('/^[0-9+\-.*\/() ]+$/', $ekspresi)) {
            eval("\$hasil = $ekspresi;");
        } else {
            $hasil = "⚠️ Input Salah!";
        }
    } catch (Throwable $e) {
        $hasil = "💥 Error!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Kalkulator Ganteng</title>
    <style>
        /* Background gelap keren */
        body {
            background: linear-gradient(135deg, #1f1f1f, #3a3a3a);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            color: #eee;
        }

        .kalkulator {
            background: #121212;
            padding: 30px 25px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.7);
            width: 300px;
            text-align: center;
            animation: pulse 4s infinite alternate ease-in-out;
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 15px #0d47a1; }
            100% { box-shadow: 0 0 40px #2196f3; }
        }

        h2 {
            margin-bottom: 20px;
            font-weight: 900;
            letter-spacing: 2px;
            color: #2196f3;
            user-select: none;
        }

        input[type=text] {
            width: 90%;
            height: 45px;
            font-size: 24px;
            text-align: right;
            margin-bottom: 20px;
            border: 2px solid #2196f3;
            border-radius: 15px;
            padding: 8px 12px;
            background-color: #1b1b1b;
            color: #eee;
            font-weight: 700;
            user-select: text;
        }

        input[type=text]:focus {
            outline: none;
            border-color: #64b5f6;
            box-shadow: 0 0 8px #64b5f6;
        }

        .tombol {
            width: 60px;
            height: 60px;
            margin: 6px;
            font-size: 22px;
            border: none;
            border-radius: 50%;
            background: #2196f3;
            color: white;
            cursor: pointer;
            transition: background 0.25s ease, transform 0.15s ease;
            font-weight: 700;
            box-shadow: 0 4px 6px rgba(33, 150, 243, 0.5);
            user-select: none;
        }

        .tombol:hover {
            background: #64b5f6;
            transform: scale(1.1);
            box-shadow: 0 6px 10px rgba(100, 181, 246, 0.8);
        }

        .tombol:active {
            transform: scale(0.95);
            box-shadow: 0 3px 6px rgba(100, 181, 246, 0.9);
        }

        .tombol-clear {
            background: #ef5350;
            box-shadow: 0 4px 6px rgba(239, 83, 80, 0.7);
        }

        .tombol-clear:hover {
            background: #f44336;
            box-shadow: 0 6px 10px rgba(244, 67, 54, 0.9);
        }

        .tombol-equal {
            width: 248px;
            border-radius: 20px;
            background: #43a047;
            box-shadow: 0 4px 6px rgba(67, 160, 71, 0.7);
            font-size: 24px;
        }

        .tombol-equal:hover {
            background: #388e3c;
            box-shadow: 0 6px 10px rgba(56, 142, 60, 0.9);
        }

        .hasil {
            margin-top: 18px;
            font-size: 24px;
            font-weight: 900;
            color: #64b5f6;
            user-select: none;
            min-height: 28px;
        }
    </style>
</head>
<body>
    <div class="kalkulator">
        <h2> Kalkulator </h2>
        <form method="post" autocomplete="off">
            <input type="text" name="ekspresi" value="<?php echo isset($_POST['ekspresi']) ? htmlspecialchars($_POST['ekspresi']) : ''; ?>" readonly />
            <br />
            <?php
            $tombol = [
                ['7','8','9','/'],
                ['4','5','6','*'],
                ['1','2','3','-'],
                ['0','.','C','+'],
            ];
            foreach ($tombol as $row) {
                foreach ($row as $btn) {
                    if ($btn === "C") {
                        echo "<button class='tombol tombol-clear' type='button' onclick='clearInput()'>C</button>";
                    } else {
                        echo "<button class='tombol' type='button' onclick='addInput(\"$btn\")'>$btn</button>";
                    }
                }
                echo "<br>";
            }
            ?>
            <button class="tombol tombol-equal" type="submit" name="tampil">=</button>
        </form>

        <div class="hasil">
            <?php echo $hasil !== "" ? "🎯 Hasil: $hasil" : ""; ?>
        </div>
    </div>

    <script>
        function addInput(val) {
            const input = document.querySelector("input[name=ekspresi]");
            input.value += val;
        }
        function clearInput() {
            const input = document.querySelector("input[name=ekspresi]");
            input.value = "";
        }
    </script>
</body>
</html>
