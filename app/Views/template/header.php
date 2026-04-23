<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f1f1f1;
        }

        .navbar {
            background-color: #007bff;
            padding: 15px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            margin-right: 20px;
            font-weight: bold;
        }

        .container {
            width: 85%;
            margin: 20px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
        }

        .card {
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            background: #fafafa;
        }

        .btn {
            display: inline-block;
            padding: 10px 14px;
            background: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            border: none;
            cursor: pointer;
        }

        .btn-detail {
            background: #007bff;
        }

        .btn-kembali {
            background: #dc3545;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        footer {
            text-align: center;
            background: #222;
            color: white;
            padding: 15px;
            margin-top: 30px;
        }
    </style>
</head>
<body>

<div class="navbar">
    <a href="<?= base_url('/'); ?>">Home</a>
    <a href="<?= base_url('tentang'); ?>">Tentang</a>
    <a href="<?= base_url('artikel/tambah'); ?>">Tambah Artikel</a>
</div>

<div class="container">