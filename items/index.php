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
    <div class="nom_liste">
        <h1><?= $arrListe['nom_liste'] ?></h1>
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

    <a href="maj/index.php?btn_nouveau=Nouveau&id_liste=<?= $id_liste ?>">Ajouter un item</a>

    <?php
    if ($strCodeOperation == "modifier") {
        echo "L'item a été modifié.";
    } elseif ($strCodeOperation == "ajouter") {
        echo "L'item a été ajouter.";
    }

    for ($intCpt = 0; $intCpt < count($arrItem); $intCpt++) { ?>
        <form action="index.php" method="GET">
            <ul>
                <li>
                    <input type="hidden" name="id_liste" value="<?= $id_liste ?>">
                    <input type="hidden" name="id_item" value="<?= $arrItem[$intCpt]['id_item'] ?>">
                    <input type="hidden" name="est_complete" value="<?= $arrItem[$intCpt]['est_complete'] ?>">
                    <input type="submit" name="btn_complete" value="<?php if ($arrItem[$intCpt]['est_complete'] == 0) {
                        echo "À compléter";
                    } else {
                        echo "Compléter";
                    } ?>">
                </li>
                <li><?= $arrItem[$intCpt]['est_complete'] ?></li>
                <li><?= $arrItem[$intCpt]['item'] ?></li>
                <li><?= $arrItem[$intCpt]['echeance'] ?></li>
                <li>
                    <a href="maj/index.php?id_item=<?= $arrItem[$intCpt]["id_item"] ?>&id_liste=<?= $id_liste ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            aria-hidden="true">
                            <mask id="mask0_60_38" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="24"
                                height="24">
                                <rect width="24" height="24" fill="#D9D9D9" />
                            </mask>
                            <g mask="url(#mask0_60_38)">
                                <path
                                    d="M5 19H6.425L16.2 9.225L14.775 7.8L5 17.575V19ZM3 21V16.75L16.2 3.575C16.4 3.39167 16.6208 3.25 16.8625 3.15C17.1042 3.05 17.3583 3 17.625 3C17.8917 3 18.15 3.05 18.4 3.15C18.65 3.25 18.8667 3.4 19.05 3.6L20.425 5C20.625 5.18333 20.7708 5.4 20.8625 5.65C20.9542 5.9 21 6.15 21 6.4C21 6.66667 20.9542 6.92083 20.8625 7.1625C20.7708 7.40417 20.625 7.625 20.425 7.825L7.25 21H3ZM15.475 8.525L14.775 7.8L16.2 9.225L15.475 8.525Z"
                                    fill="#1B1B1B" />
                            </g>
                        </svg>
                        Éditer l'item</a>
                </li>
                <li>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <mask id="mask0_60_47" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="24"
                            height="24">
                            <rect width="24" height="24" fill="#D9D9D9" />
                        </mask>
                        <g mask="url(#mask0_60_47)">
                            <path
                                d="M7 21C6.45 21 5.97917 20.8042 5.5875 20.4125C5.19583 20.0208 5 19.55 5 19V6H4V4H9V3H15V4H20V6H19V19C19 19.55 18.8042 20.0208 18.4125 20.4125C18.0208 20.8042 17.55 21 17 21H7ZM17 6H7V19H17V6ZM9 17H11V8H9V17ZM13 17H15V8H13V17Z"
                                fill="#1B1B1B" />
                        </g>
                    </svg>
                    <input type="hidden" name="id_liste" value="<?= $id_liste ?>">
                    <input type="hidden" name="id_item" value="<?= $arrItem[$intCpt]['id_item'] ?>">
                    <input type="submit" name="btn_supprimer" value="Supprimer l'item">
                </li>
            </ul>
        </form>
        <?php
    }
    ?>

    <?php include($niveau . "inc/fragments/balises_script.html") ?>
</body>

</html>