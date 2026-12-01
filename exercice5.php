<?php 
    $big3 = [
        ["nom" => "Naruto", "MC" => "Naruto"],
        ["nom" => "One piece", "MC" => "Luffy"],
        ["nom" => "Bleach", "MC" => "Ichigo"],
    ];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <ul>
        <?php foreach ($big3 as $anime): ?>
            <li> <?= $anime["nom"] ?></li>
            <li> <?= $anime["MC"] ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>