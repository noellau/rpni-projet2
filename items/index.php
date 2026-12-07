<?php
$niveau = "../";

include($niveau . "inc/config.inc.php");

$strCodeOperation = "";
$strFichierTexte = file_get_contents($niveau . 'assets/js/objJSONMessages.json');
$jsonMessagesErreur = json_decode($strFichierTexte);

switch (true) {
    case isset($_GET['btn_modifier']):
        $strCodeOperation = "modifier";
        break;

    case isset($_GET['btn_ajouter']):
        $strCodeOperation = "ajouter";
        break;

    case isset($_GET['btn_nouveau']):
        $strCodeOperation = "nouveau";
        break;

    case isset($_GET['btn_supprimer']):
        $strCodeOperation = "supprimer";
        break;

    case isset($_GET['btn_complete']):
        $strCodeOperation = "completer";
        break;

    default:
        $strCodeOperation = "afficher";
}

if (isset($_GET['id_liste'])) {
    $id_liste = $_GET['id_liste'];
} else {
    $id_liste = 0;
}

if (isset($_GET['id_item'])) {
    $id_item = $_GET['id_item'];

} else {
    $id_item = 0;
}

if (isset($_GET['est_complete'])) {
    $est_complete = $_GET['est_complete'];
} else {
    $est_complete = 0;
}
if ($strCodeOperation == "supprimer") {
    $strRequete = "DELETE FROM t_item WHERE id_item = :id_item";
    $pdosResultat = $pdoConnexion->prepare($strRequete);
    $pdosResultat->bindParam(":id_item", $id_item);
    $pdosResultat->execute();
}

if ($strCodeOperation == "completer") {
    $strRequete = "UPDATE t_item SET est_complete = 1 WHERE id_item = :id_item";
    $pdosResultat = $pdoConnexion->prepare($strRequete);
    $pdosResultat->bindParam(":id_item", $id_item);
    $pdosResultat->execute();
}

$strRequete = "SELECT t_liste.nom_liste, t_couleur.hexadecimale FROM t_liste INNER JOIN t_couleur ON t_couleur.id_couleur = t_liste.id_couleur WHERE t_liste.id_liste = :id_liste";
$pdosResultat = $pdoConnexion->prepare($strRequete);
$pdosResultat->bindParam(":id_liste", $id_liste);
$pdosResultat->execute();

$arrListe = $pdosResultat->fetch();
$pdosResultat->closeCursor();

$strRequete = "SELECT id_item, item, echeance, est_complete FROM t_item WHERE id_liste = :id_liste";
$pdosResultat = $pdoConnexion->prepare($strRequete);
$pdosResultat->bindParam(":id_liste", $id_liste);
$pdosResultat->execute();

$arrItem = array();
for ($intCpt = 0; $ligne = $pdosResultat->fetch(); $intCpt++) {
    $arrItem[$intCpt]['id_item'] = $ligne['id_item'];
    $arrItem[$intCpt]['item'] = $ligne['item'];
    $arrItem[$intCpt]['echeance'] = $ligne['echeance'];
    $arrItem[$intCpt]['est_complete'] = $ligne['est_complete'];
}
$pdosResultat->closeCursor();
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Items</title>
    <?php include($niveau . "inc/fragments/head_links.html") ?>
</head>

<body>
    <?php include($niveau . "inc/fragments/navigation.html") ?>

    <h1>N'oublie pas le tofu!</h1>
    <div class="nom_liste">
        <h2><?= $arrListe['nom_liste'] ?></h2>
    </div>
    <style>
        .nom_liste {
            width: auto;
            background-color:
                <?= "#" . $arrListe['hexadecimale'] ?>
            ;
            color: contrast-color(<?= "#" . $arrListe['hexadecimale'] ?>);
            border-radius: 8px;
            padding: 12px 16px;
        }
    </style>
    <p><?= $arrListe['hexadecimale'] ?></p>
    <?php 
    if ($strCodeOperation == "modifier") {
        echo "L'item a été modifié.";
    }elseif ($strCodeOperation == "ajouter") {
        echo "L'item a été ajouter.";
    }
    
    for ($intCpt = 0; $intCpt < count($arrItem); $intCpt++) { ?>
        <ul>
            <li><?= $arrItem[$intCpt]['item'] ?></li>
            <li><?= $arrItem[$intCpt]['echeance'] ?></li>
            <li><?= $arrItem[$intCpt]['est_complete'] ?></li>
            <a href="maj/index.php?id_item=<?= $arrItem[$intCpt]["id_item"] ?>&id_liste=<?= $id_liste ?>">Éditer l'item</a>
            <form action="index.php" method="GET">
                <input type="hidden" name="id_liste" value="<?= $id_liste ?>">
                <input type="hidden" name="id_item" value="<?= $arrItem[$intCpt]['id_item'] ?>">
                <input type="submit" name="btn_supprimer" value="Supprimer l'item">
                <input type="hidden" name="id_liste" value="<?= $id_liste ?>">
                <input type="hidden" name="id_item" value="<?= $arrItem[$intCpt]['id_item'] ?>">
                <input type="hidden" name="est_complete" value="<?= $arrItem[$intCpt]['est_complete'] ?>">
                <input type="submit" name="btn_complete" value="<?php if ($arrItem[$intCpt]['est_complete'] == 0) {
                    echo "À compléter";
                } else {
                    echo "Compléter";
                } ?>">
            </form>
        </ul>
        <?php
    }
    ?>
    <a href="maj/index.php?btn_nouveau=Nouveau&id_liste=<?= $id_liste ?>">Ajouter un item</a>

    <?php include($niveau . "inc/fragments/balises_script.html") ?>
</body>

</html>