<?php
    $prenom = "John";
    $age = 16;
?>

<h1>Le prenom est : <?= $prenom ?></h1>

<?php
    if ($age >= 18) {
        echo "vous pouvez jouer à GTA VI";
    } else {
        echo "vous ne pouvez pas jouer à GTA VI";
    }
?>