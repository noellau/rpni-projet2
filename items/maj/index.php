<?php
$niveau = "../../";

include($niveau . "inc/config.inc.php");

$strFichierTexte = file_get_contents($niveau . 'assets/js/objJSONMessages.json');
$jsonMessagesErreur = json_decode($strFichierTexte);

$strCodeErreur = "00000";
$strMessage = "";
$strCodeOperation = "";
$strEnteteH1 = "";

$arrChampsErreur = array();
$arrMessagesErreur = array();
$arrMessagesErreur["nom"] = "";
$arrMessagesErreur["echeance"] = "";

$arrMois = array('Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre');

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

    default:
        $strCodeOperation = "afficher";
}


$arrItem = array();
$arrListe = array();

$strRequete = "SELECT t_liste.nom_liste, t_couleur.hexadecimale FROM t_liste INNER JOIN t_couleur ON t_couleur.id_couleur = t_liste.id_couleur WHERE t_liste.id_liste = :id_liste";
$pdosResultat = $pdoConnexion->prepare($strRequete);
$pdosResultat->bindParam(":id_liste", $id_liste);
$pdosResultat->execute();

$arrListe = $pdosResultat->fetch();
$pdosResultat->closeCursor();

if ($strCodeOperation == "afficher") {
    $strRequete = 'SELECT id_item, item, echeance, est_complete, DAY (echeance) AS jour, MONTH (echeance) AS mois,  YEAR (echeance) AS annee FROM t_item WHERE id_item = :id_item';

    $pdosResultat = $pdoConnexion->prepare($strRequete);
    $pdosResultat->bindParam(":id_item", $id_item);
    $pdosResultat->execute();

    $arrItem = $pdosResultat->fetch();

    $pdosResultat->closecursor();
}

if ($strCodeOperation == "nouveau") {
    $arrItem["id_item"] = 0;
    $arrItem["est_complete"] = 0;
    $arrItem["item"] = "";
    $arrItem["jour"] = "";
    $arrItem["mois"] = "";
    $arrItem["annee"] = "";
}

if ($strCodeOperation == "modifier" || $strCodeOperation == "ajouter" || $strCodeOperation == "supprimer") {

    $arrItem["id_item"] = $id_item;
    $arrItem["item"] = $_GET["item"];
    $arrItem["jour"] = $_GET["jour"];
    $arrItem["mois"] = $_GET["mois"];
    $arrItem["annee"] = $_GET["annee"];

    $strJour = $arrItem["jour"];
    $strMois = $arrItem["mois"];
    $strAnnee = $arrItem["annee"];

    $strDate = NULL;
    if ($strJour != 0 && $strMois != 0 && $strAnnee != 0) {
        $intJour = intval($strJour);
        $intMois = intval($strMois);
        $intAnnee = intval($strAnnee);

        $blnValidationDate = checkdate($intMois, $intJour, $intAnnee);

        if ($blnValidationDate == true) {
            $strDate = $intAnnee . "-" . $intMois . "-" . $intJour;
        }
    }

    if (preg_match('/^[a-zA-Zà-ÿ0-9 \'\-#]{1,55}$/', $arrItem["item"]) == false) {
        $strCodeErreur = -1;
        array_push($arrChampsErreur, "item");
    }
    if ($arrItem["item"] == "") {
        $strCodeErreur = -1;
        array_push($arrChampsErreur, "item");
    }

    if ($strCodeOperation == "modifier" && $strCodeErreur == "00000") {

        $strRequete = "UPDATE t_item SET item=:item, echeance=:echeance WHERE id_item=:id_item";

        $pdosResultat = $pdoConnexion->prepare($strRequete);
        $pdosResultat->bindParam(":item", $arrItem["item"]);
        $pdosResultat->bindParam(":echeance", $strDate);
        $pdosResultat->bindParam(":id_item", $arrItem["id_item"]);
        $pdosResultat->execute();

        $strCodeErreur = $pdosResultat->errorCode();
    } elseif ($strCodeOperation == "ajouter" && $strCodeErreur == "00000") {
        $strRequete = "INSERT INTO t_item (item, echeance, id_liste) VALUES (:item, :echeance, :id_liste)";

        $pdosResultat = $pdoConnexion->prepare($strRequete);
        $pdosResultat->bindParam(":item", $arrItem["item"]);
        $pdosResultat->bindParam(":echeance", $strDate);
        $pdosResultat->bindParam(":id_liste", $id_liste);
        $pdosResultat->execute();

        $strCodeErreur = $pdosResultat->errorCode();
    } elseif ($strCodeOperation == "supprimer" && $strCodeErreur == "00000") {
        $strRequete = "DELETE FROM t_item WHERE id_item = :id_item";
        $pdosResultat = $pdoConnexion->prepare($strRequete);
        $pdosResultat->bindParam(":id_item", $id_item);
        $pdosResultat->bindParam(":id_liste", $id_liste);
        $pdosResultat->execute();

        $strCodeErreur = $pdosResultat->errorCode();
    } elseif ($blnValidationDate == false) {
        $strCodeErreur = -1;
        array_push($arrChampsErreur, "echeance");
    }
}

if ($strCodeErreur !== "00000") {
    for ($intCpt = 0; $intCpt < count($arrChampsErreur); $intCpt++) {
        $champ = $arrChampsErreur[$intCpt];
        $arrMessagesErreur[$champ] = $jsonMessagesErreur->{$champ};
    }
} else {
    if ($strCodeOperation != "afficher" && $strCodeOperation != "nouveau") {
        header("Location:" . $niveau . "items/index.php?strCodeOperation=" . $strCodeOperation . "&id_liste=" . $id_liste);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifications</title>
    <?php include($niveau . "inc/fragments/navigation.html") ?>
</head>

<body>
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
    <br>
    <?php if ($strCodeErreur != "00000" || $strCodeOperation != "modifier" && $strCodeOperation != "ajouter" && $strCodeOperation != "supprimer") { ?>
        <form action="index.php" method="GET">
            <div>
                <input type="hidden" name="id_item" value="<?= $arrItem['id_item'] ?>">
                <input type="hidden" value="<?= $id_liste ?>" name="id_liste">
            </div>
            <div>
                <label for="item">Nom de l'item </label>
                <input type="text" name="item" id="item" value="<?= $arrItem['item'] ?>">
                <span><?= $arrMessagesErreur["nom"] ?></span>
            </div>
            <br>
            <button type="button">Ajouter une date d'échéance</button>
            <button type="button">Supprimer</button>
            <fieldset>
                <legend>Date d'échéance </legend>
                <label for="jour">Jour</label>
                <select name="jour" id="jour">
                    <option value="0"></option>
                    <?php for ($intCpt = 1; $intCpt < 32; $intCpt++) { ?>
                        <option value="<?= $intCpt ?>" <?php
                          if ($arrItem["jour"] == $intCpt) {
                              echo 'selected="selected"';
                          } ?>><?= $intCpt ?></option>
                    <?php } ?>
                </select>
                <label for="mois">Mois</label>
                <select name="mois" id="mois">
                    <option value="0"></option>
                    <?php for ($intCpt = 1; $intCpt < 13; $intCpt++) { ?>
                        <option value="<?= $intCpt ?>" <?php
                          if ($arrItem["mois"] == $intCpt) {
                              echo 'selected="selected"';
                          } ?>><?= $arrMois[$intCpt - 1] ?></option>
                    <?php } ?>
                </select>
                <label for="annee">Année</label>
                <select name="annee" id="annee">
                    <option value="0"></option>
                    <?php for ($intCpt = 0; $intCpt < 20; $intCpt++) { ?>
                        <option value="<?= date("Y") + $intCpt ?>" <?php
                            if ($arrItem["annee"] == date("Y") + $intCpt) {
                                echo 'selected="selected"';
                            } ?>><?= date("Y") + $intCpt ?></option>
                    <?php } ?>
                </select>
                <span><?= $arrMessagesErreur["echeance"] ?></span>

            </fieldset>
            <br>
            <a href="<?= $niveau ?>items/index.php?id_liste=<?= $id_liste ?>">Annuler</a>
            <?php if ($strCodeOperation == "afficher") { ?>
                <div>
                    <input type="submit" value="Modifier" name="btn_modifier">
                </div>
                <br>
                <div>
                    <input type="submit" value="Supprimer" name="btn_supprimer">
                </div>
            <?php } else { ?>
                <div>
                    <input type="submit" value="Ajouter" name="btn_ajouter">
                </div>
            <?php } ?>
        </form>
    <?php } ?>
</body>

</html>