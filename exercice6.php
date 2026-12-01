<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        function surface(float $longueur, $largeur): float {
            return $longueur * $largeur;
        }
        $resultat = surface(5, 5);

        echo $resultat;
    ?>
</body>
</html>