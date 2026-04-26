<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>manga-taku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>manga-taku</h1>
</header>

<section class="banner">
    <div class="banner-content">
        <h2>Boa Noite Punpun</h2>
        <p>Uma história intensa sobre crescimento, sentimentos e as dificuldades da vida.</p>
        <a href="volume1.php">
            <button>▶ Ler Agora</button>
        </a>
    </div>
</section>

<section class="row">
    <h2>Volumes</h2>

    <div class="row-posters">

    <?php
    $mangas = [
        ["img"=>"img/vol1.jpg","titulo"=>"Vol. 1","link"=>"volume1.php"],
        ["img"=>"img/vol2.jpg","titulo"=>"Vol. 2","link"=>"volume2.php"],
        ["img"=>"img/vol3.jpg","titulo"=>"Vol. 3","link"=>"volume3.php"],
        ["img"=>"img/vol4.jpg","titulo"=>"Vol. 4","link"=>"volume4.php"],
        ["img"=>"img/vol5.jpg","titulo"=>"Vol. 5","link"=>"volume5.php"],
        ["img"=>"img/vol6.jpg","titulo"=>"Vol. 6","link"=>"volume6.php"],
        ["img"=>"img/vol7.jpg","titulo"=>"Vol. 7","link"=>"volume7.php"]
    ];

    foreach ($mangas as $manga) {
        echo "
        <a href='{$manga['link']}' class='link'>
            <div class='poster'>
                <img src='{$manga['img']}'>
                <p>{$manga['titulo']}</p>
            </div>
        </a>
        ";
    }
    ?>

    </div>
</section>

<script src="script.js"></script>
</body>
</html>