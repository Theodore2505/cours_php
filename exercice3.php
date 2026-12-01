<?php
    $username = "IIIII";
    $score = "100";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    if ($score < 100) {
        echo "Il faut au moins 100 points pour accéder au niveau bonus";
    } else {
        echo "Bienvenue dans le niveau bonus, $username";
    }
?>
    // methode en mélangeant html et php
    <?php if ($score < 100): ?>
        <h1>echo "Il faut au moins 100 points pour accéder au niveau bonus" </h1>
    <?php else: ?> 
        <h2>echo "Bienvenue dans le niveau bonus, $username"</h2>

</body>
</html>