<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rollo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #faf5f0;
            background-image: url('RolloBG.png');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: #4a352b;
            margin: 0;
            padding: 20px;
        }
        .brand-header {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .brand-logo {
            width: 48px;
            height: 48px;
            object-fit: contain;
            border-radius: 8px;
        }
        .brand-header h1 {
            margin: 0;
        }
        .container {
            max-width: 650px;
            margin: auto;
            background: #ffffff;
            padding: 25px;
            border-radius: 12px;
            border: 1px solid #eadfd6;
        }
        h1, h2, h3 {
            margin-top: 0;
            color: #5c3a28;
        }
        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }
        input, select, button {
            width: 100%;
            padding: 10px;
            margin: 6px 0 12px;
            box-sizing: border-box;
            border-radius: 8px;
            border: 1px solid #d8c7ba;
        }
        button {
            background: #8c583a;
            color: #ffffff;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }
        .nav-bar {
            display: flex;
            gap: 10px;
            margin: 12px 0;
        }
        .nav-btn {
            display: inline-block;
            padding: 8px 14px;
            background: #f6ede6;
            color: #5c3a28;
            text-decoration: none;
            border: 1px solid #d8c7ba;
            border-radius: 8px;
            font-weight: bold;
            font-size: 14px;
        }
        .nav-btn:hover {
            background: #8c583a;
            color: #ffffff;
            border-color: #8c583a;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        th, td {
            border: 1px solid #eadfd6;
            padding: 9px;
            text-align: left;
        }
        th {
            background: #f6ede6;
        }
        .success { 
            color: #2e7d32; 
            font-weight: bold; 
        }
        .error { 
            color: #c62828; 
            font-weight: bold; 
        }
        .note { 
            color: #7a6256; 
            font-size: 13px; 
        }
        .change {
            display: inline-block;
            background: #f6ede6;
            color: #5c3a28;
            font-weight: bold;
            padding: 4px 10px;
            border-radius: 6px;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="brand-header">
        <img src="finalRolloLogo.png" alt="Rollo logo" class="brand-logo">
        <h1>Rollo</h1>
    </div>
    <p class="note">Rolling sweetness your way! ˚.✦ ⵢ₊˚.₍ᐢ..ᐢ₎⊹ ˓𓄹 ָ࣪ ⸰</p>
    <nav class="nav-bar">
        <a class="nav-btn" href="index.php">Order</a>
        <a class="nav-btn" href="functions.php">Stock Control</a>
    </nav>
    <hr>