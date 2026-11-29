<?php
require_once __DIR__ . '/../../repositories/menu-repository.php';

$menu = ambilMenu();
$kategori = $_GET['kategori'] ?? 'all';

$folder = [
    'food' => 'img makanan',
    'drink' => 'img minuman',
    'snack' => 'img snack',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Menu | Meeple Space</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../styles/base.css">
    <link rel="stylesheet" href="../../styles/components/footer.css">
    <link rel="stylesheet" href="../../styles/components/header.css">

    <style>
        @font-face {
            font-family: 'MagicBalloon';
            src: url('../../assests/fonts/MagicBalloonDemoRegular.ttf');
        }

        body {
            display: block !important;
            font-family: 'Baloo 2', sans-serif;
        }

        .halaman {
            display: block;
            width: 100%;
        }

        .menu-page {
            width: 1000px;
            margin: 0 auto;
            padding: 30px 0 60px;
        }

   
        .menu-hero {
            position: relative;
            min-height: 200px;
            background: #cfe6f7;
            border-radius: 18px;
            overflow: hidden;
        }

        .menu-hero img {
            width: 100%;
            display: block;
        }

        .menu-hero-teks {
            position: absolute;
            top: 50%;
            left: 50px;
            transform: translateY(-50%);
        }

        .menu-hero-teks h1 {
            font-family: 'MagicBalloon', sans-serif;
            font-size: 46px;
            color: #1f3a63;
            margin: 0 0 6px;
        }

        .menu-hero-teks p {
            width: 340px;
            margin: 0;
            color: #1f3a63;
        }

      
        .menu-filter {
            margin: 25px 0;
        }

        .menu-filter a {
            display: inline-block;
            background: #fff1c2;
            color: #1f3a63;
            padding: 7px 22px;
            border-radius: 20px;
            margin-right: 8px;
            font-weight: 600;
            text-decoration: none;
        }

        .menu-filter a.active {
            background: #f5b800;
        }

    
        .menu-judul {
            color: #1f3a63;
            margin: 30px 0 14px;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .menu-item {
            background: #1f3a63;
            border-radius: 12px;
            overflow: hidden;
        }

        .menu-item img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            object-position: center 68%;
            display: block;
            background: #c7d2de;
        }

        .menu-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 14px;
            color: white;
        }

        .menu-info h3 {
            font-size: 14px;
            margin: 0;
        }

        .menu-info p {
            font-size: 12px;
            margin: 0;
        }

        .menu-tombol {
            width: 30px;
            height: 30px;
            background: #f5b800;
            color: #1f3a63;
            border-radius: 50%;
            text-align: center;
            line-height: 29px;
            text-decoration: none;
            font-weight: bold;
            font-size: 20px;
        }
    </style>
</head>
<body>

<div class="halaman">

    <?php include __DIR__ . '/../../components/landing/header.php'; ?>

    <main class="menu-page">

        <div class="menu-hero">
            <img src="../../assests/images/img makanan/banner-menu.jpg" alt="E-Menu">
            <div class="menu-hero-teks">
                <h1>E-Menu</h1>
                <p>Enjoy a wide selection of special food and drinks to accompany your playtime.</p>
            </div>
        </div>

        <div class="menu-filter">
            <a href="?kategori=all" class="<?= $kategori == 'all' ? 'active' : '' ?>">All</a>
            <a href="?kategori=food" class="<?= $kategori == 'food' ? 'active' : '' ?>">Food</a>
            <a href="?kategori=drink" class="<?= $kategori == 'drink' ? 'active' : '' ?>">Drink</a>
            <a href="?kategori=snack" class="<?= $kategori == 'snack' ? 'active' : '' ?>">Snack</a>
        </div>

        <?php foreach ($menu as $nama => $daftar): ?>
            <?php if ($kategori != 'all' && $kategori != $nama) continue; ?>

            <h2 class="menu-judul"><?= ucfirst($nama) ?></h2>
            <div class="menu-grid">
                <?php foreach ($daftar as $m): ?>
                    <div class="menu-item">
                        <img src="../../assests/images/<?= $folder[$nama] ?>/<?= $m[2] ?>" alt="<?= $m[0] ?>">
                        <div class="menu-info">
                            <div>
                                <h3><?= $m[0] ?></h3>
                                <p><?= rupiah($m[1]) ?></p>
                            </div>
                            <a href="#" class="menu-tombol">+</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        <?php endforeach; ?>

    </main>

    <?php include __DIR__ . '/../../components/landing/footer.php'; ?>

</div>

</body>
</html>