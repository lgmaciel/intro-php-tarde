<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titulo ?></title>
</head>
<body>
    <h1><?= $titulo ?></h1>
    <ul>
        <li>última alteração: <?= $data ?></li>
        <li>autor: <?= $nome ?></li>        
    </ul>
    <section>
        <h2>Novidades</h2>
        <?php 
        for ($i=0; $i<3; $i++) {
            echo "<p>$novidades[$i]</p>";
        }
        ?>
        
    </section>
</body>
</html>