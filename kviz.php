<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Kvíz</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f8ff;
            text-align: center;
            padding: 30px;
        }

        h1 {
            color: darkblue;
        }

        form {
            background: white;
            padding: 20px;
            width: 400px;
            margin: auto;
            border-radius: 10px;
            box-shadow: 0 0 10px gray;
        }

        label {
            font-weight: bold;
        }

        input {
            padding: 8px;
            width: 80%;
            margin-top: 5px;
            margin-bottom: 15px;
        }

        button {
            padding: 10px 20px;
            background-color: royalblue;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: darkblue;
        }

        img {
            margin-top: 20px;
            width: 250px;
            border-radius: 10px;
        }

        .vysledek {
            margin-top: 30px;
            font-size: 22px;
        }
    </style>
</head>
<body>

<h1>Kvíz</h1>

<form method="GET">

    <label>1) Kolik je 2 + 2?</label><br>
    <input type="text" name="o1"><br>

    <label>2) Hlavní město ČR?</label><br>
    <input type="text" name="o2"><br>

    <label>3) Barva trávy?</label><br>
    <input type="text" name="o3"><br>

    <button type="submit">Odeslat</button>

</form>

<hr>

<?php

if (isset($_GET["o1"])) {

    $body = 0;

    if ($_GET["o1"] == "4") {
        $body++;
    }

    if (strtolower($_GET["o2"]) == "praha") {
        $body++;
    }

    if (strtolower($_GET["o3"]) == "zelená") {
        $body++;
    }

    echo "<div class='vysledek'>";
    echo "Máš $body / 3 správně<br><br>";

    if ($body == 3) {

        echo "Génius 😎<br>";
        echo "<img src='https://m.media-amazon.com/images/S/pv-target-images/dbd2d5b50cdcdbef82f2856627028afe168effd19da43fce5472dac880e22ffa.jpg'>";

    } elseif ($body == 2) {

        echo "Dobrý 👍<br>";
        echo "<img src='https://st.depositphotos.com/1001911/1554/v/450/depositphotos_15540341-stock-illustration-thumb-up-emoticon.jpg'>";

    } else {

        echo "Slabý 😅<br>";
        echo "<img src='https://st2.depositphotos.com/1001911/7684/v/450/depositphotos_76840879-stock-illustration-depressed-emoticon.jpg'>";
    }

    echo "</div>";
}

?>

</body>
</html>