<?php 
$niveau = "./"; 
include($niveau . "inc/config.inc.php");

$strRequete = "SELECT nom_liste, id_liste FROM t_liste";

$arrListes = array();
$pdosResultat = $pdoConnexion->query($strRequete);
$arrListes = $pdosResultat->fetchAll();
$pdosResultat->closecursor();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
    <?php include($niveau . "inc/fragments/navigation.html") ?>
</head>

<body>
    <h1>Accueil</h1>

        <form action="index.php" method="GET">
        <ul>
            <?php
            for ($intCpt = 0; $intCpt < count($arrListes); $intCpt++) { ?>
                <li>
                    <a href="items/index.php?id_liste=<?= $arrListes[$intCpt]['id_liste'] ?>">
                        <?php echo $arrListes[$intCpt]['nom_liste']; ?>
                    </a>
                </li>
            <?php } ?>
        </ul>
    </form>
    <?php include($niveau . "inc/fragments/pied.html") ?>
</body>

</html>