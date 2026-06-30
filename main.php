<?php
// index.php

$appName = "Rational Innovation";
$year = date("Y");
$date = date("d/m/Y");
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $appName; ?></title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #111;
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            text-align: center;
            padding: 40px;
        }

        h1 {
            color: #ff7a00;
            font-size: 42px;
            margin-bottom: 10px;
        }

        p {
            font-size: 18px;
            color: #ccc;
        }

        .button {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 24px;
            background: #ff7a00;
            color: #111;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
        }

        .footer {
            margin-top: 40px;
            font-size: 14px;
            color: #777;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1><?= $appName; ?></h1>
        <p>Technology that transforms businesses.</p>

        <a class="button" href="https://www.rationalinnovation.pt" target="_blank">
            Visit Website
        </a>

        <div class="footer">
            <p><?= $date; ?></p>
            &copy; <?= $year; ?> Rational Innovation. All rights reserved.
        </div>
    </div>

</body>
</html>