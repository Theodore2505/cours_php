<?php
    $user = ["first_name" => "Theodore", "last_name" => "Thionnet", "email" => "theodorethionnetauteroche@gmail.com"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Je m'appelle <?= $user["first_name"]?> <?= $user["last_name"] ?></h1>
    <p>email : <?= $user["email"]?></p>
</body>
</html>