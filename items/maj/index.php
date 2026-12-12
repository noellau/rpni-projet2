<?php
$niveau = "../../";

include($niveau . "inc/config.inc.php");

$strFichierTexte = file_get_contents($niveau . 'assets/js/objJSONMessages.json');
$objJSONMessages = json_decode($strFichierTexte);

$strCodeErreur = "00000";
$strMessage = "";
$strCodeOperation = "";
$strEnteteH1 = "";

$arrChampsErreur = array();
$arrMessagesErreur = array();
$arrMessagesErreur["item"] = "";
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
        } elseif ($blnValidationDate == false) {
        $strCodeErreur = -1;
        $arrMessagesErreur["echeance"] = $objJSONMessages->{"echeance"}->{"erreurs"}->{"motif"};
    }
    }

    if (preg_match('/^[a-zA-Zà-ÿ0-9 \'\-#]{1,55}$/', $arrItem["item"]) == false) {
        $strCodeErreur = -1;
        $arrMessagesErreur["item"] = $objJSONMessages->{"echeance"}->{"erreurs"}->{"motif"};
    }
    if ($arrItem["item"] == "") {
        $strCodeErreur = -1;
        $arrMessagesErreur["item"] = $objJSONMessages->{"echeance"}->{"erreurs"}->{"vide"};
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
        $pdosResultat->execute();

        $strCodeErreur = $pdosResultat->errorCode();
    } 
}

if ($strCodeErreur !== "00000") {
    for ($intCpt = 0; $intCpt < count($arrChampsErreur); $intCpt++) {
        $champ = $arrChampsErreur[$intCpt];
        $arrMessagesErreur[$champ] = $objJSONMessages->{$champ};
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

<body class="body">
    <main class="contenu-principal">
        <style>
            @media (width > 56.125rem) {
                .contenu-principal {
                    box-shadow: 0 0 1.5rem 0
                        <?= "#" . $arrListe['hexadecimale'] ?>
                    ;
                }
            }
        </style>
        <div class="contenu-principal__nom_liste">
            <h2><?= $arrListe['nom_liste'] ?></h2>
        </div>
        <style>
            .contenu-principal__nom_liste {
                width: auto;
                background-color:
                    <?= "#" . $arrListe['hexadecimale'] ?>
                ;
                color: contrast-color(<?= "#" . $arrListe['hexadecimale'] ?>);
                border-radius: 8px;
                padding: 12px 16px;
            }
        </style>
        <?php if ($strCodeErreur != "00000" || $strCodeOperation != "modifier" && $strCodeOperation != "ajouter" && $strCodeOperation != "supprimer") { ?>
            <form action="index.php" method="GET" class="contenu-principal__formulaire">
                <input type="hidden" name="id_item" value="<?= $arrItem['id_item'] ?>">
                <input type="hidden" value="<?= $id_liste ?>" name="id_liste">
                <div class="formulaire__champ-nom">
                    <label for="item" class="champ-nom__libelle libelle">Nom de l'item </label>
                    <input type="text" name="item" id="item" value="<?= $arrItem['item'] ?>" class="champ__saisie">
                </div>
                <span class="formulaire__erreur"><?= $arrMessagesErreur["item"] ?></span>
                <details class="formulaire__echeance">
                    <summary class="echeance__btn-ajouter btn-primaire">Ajouter une date d'échéance</summary>
                    <button type="button" class="echeance__btn-supprimer btn-tertiaire">Supprimer</button>
                    <fieldset class="echeance__conteneur">
                        <legend class="conteneur__titre libelle">Date d'échéance </legend>
                        <div class="champs__champ">
                            <label for="jour" class="champs__libelle">Jour</label>
                            <select name="jour" id="jour" class="champ__saisie">
                                <option value="0"></option>
                                <?php for ($intCpt = 1; $intCpt < 32; $intCpt++) { ?>
                                    <option value="<?= $intCpt ?>" <?php
                                      if ($arrItem["jour"] == $intCpt) {
                                          echo 'selected="selected"';
                                      } ?>><?= $intCpt ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="champs__champ">
                            <label for="mois" class="champs__libelle">Mois</label>
                            <select name="mois" id="mois" class="champ__saisie">
                                <option value="0"></option>
                                <?php for ($intCpt = 1; $intCpt < 13; $intCpt++) { ?>
                                    <option value="<?= $intCpt ?>" <?php
                                      if ($arrItem["mois"] == $intCpt) {
                                          echo 'selected="selected"';
                                      } ?>><?= $arrMois[$intCpt - 1] ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="champs__champ">
                            <label for="annee" class="champs__libelle">Année</label>
                            <select name="annee" id="annee" class="champ__saisie">
                                <option value="0"></option>
                                <?php for ($intCpt = 0; $intCpt < 20; $intCpt++) { ?>
                                    <option value="<?= date("Y") + $intCpt ?>" <?php
                                        if ($arrItem["annee"] == date("Y") + $intCpt) {
                                            echo 'selected="selected"';
                                        } ?>><?= date("Y") + $intCpt ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </fieldset>
                </details>
                <span class="formulaire__erreur"><?= $arrMessagesErreur["echeance"] ?></span>
                <?php if ($strCodeOperation == "afficher") { ?>
                    <dialog class="item__modal" id="modal">
                        <h2 class="modal__titre">
                            <svg xmlns="http://www.w3.org/2000/svg" width="45" height="45" viewBox="0 0 45 45" fill="none"
                                aria-hidden="true">
                                <mask id="mask0_86_274" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0"
                                    width="45" height="45">
                                    <rect width="45" height="45" fill="#D9D9D9" />
                                </mask>
                                <g mask="url(#mask0_86_274)">
                                    <path
                                        d="M23.8359 31.3359C24.1953 30.9766 24.375 30.5312 24.375 30C24.375 29.4688 24.1953 29.0234 23.8359 28.6641C23.4766 28.3047 23.0312 28.125 22.5 28.125C21.9688 28.125 21.5234 28.3047 21.1641 28.6641C20.8047 29.0234 20.625 29.4688 20.625 30C20.625 30.5312 20.8047 30.9766 21.1641 31.3359C21.5234 31.6953 21.9688 31.875 22.5 31.875C23.0312 31.875 23.4766 31.6953 23.8359 31.3359ZM20.625 24.375H24.375V13.125H20.625V24.375ZM22.5 41.25C19.9062 41.25 17.4688 40.7578 15.1875 39.7734C12.9062 38.7891 10.9219 37.4531 9.23438 35.7656C7.54687 34.0781 6.21094 32.0938 5.22656 29.8125C4.24219 27.5313 3.75 25.0938 3.75 22.5C3.75 19.9062 4.24219 17.4688 5.22656 15.1875C6.21094 12.9062 7.54687 10.9219 9.23438 9.23438C10.9219 7.54687 12.9062 6.21094 15.1875 5.22656C17.4688 4.24219 19.9062 3.75 22.5 3.75C25.0938 3.75 27.5313 4.24219 29.8125 5.22656C32.0938 6.21094 34.0781 7.54687 35.7656 9.23438C37.4531 10.9219 38.7891 12.9062 39.7734 15.1875C40.7578 17.4688 41.25 19.9062 41.25 22.5C41.25 25.0938 40.7578 27.5313 39.7734 29.8125C38.7891 32.0938 37.4531 34.0781 35.7656 35.7656C34.0781 37.4531 32.0938 38.7891 29.8125 39.7734C27.5313 40.7578 25.0938 41.25 22.5 41.25ZM22.5 37.5C26.6875 37.5 30.2344 36.0469 33.1406 33.1406C36.0469 30.2344 37.5 26.6875 37.5 22.5C37.5 18.3125 36.0469 14.7656 33.1406 11.8594C30.2344 8.95313 26.6875 7.5 22.5 7.5C18.3125 7.5 14.7656 8.95313 11.8594 11.8594C8.95313 14.7656 7.5 18.3125 7.5 22.5C7.5 26.6875 8.95313 30.2344 11.8594 33.1406C14.7656 36.0469 18.3125 37.5 22.5 37.5Z"
                                        fill="#941719" />
                                </g>
                            </svg>
                            Confirmer la suppression
                        </h2>
                        <p class="modal__texte">
                            Êtes-vous sûr de vouloir supprimer « <?= $arrItem['item'] ?> » ? Cette action est
                            irréversible.
                        </p>
                        <div class="modal__section-btn">
                            <button type="button" class="section-btn__btn-annuler btn-secondaire" commandfor="modal"
                                command="close">Annuler</button>
                            <input type="submit" name="btn_supprimer" value="Supprimer"
                                class="section-btn__btn-supprimer btn-supprimer">
                        </div>
                    </dialog>
                    <div class="formulaire__section-btns">
                        <button type="button" class="section-btns__btn-supprimer btn-supprimer" commandfor="modal" command="show-modal">
                            Supprimer
                        </button>
                        <div class="section-btns__btns-droite">
                            <a href="<?= $niveau ?>items/index.php?id_liste=<?= $id_liste ?>"
                            class="formulaire__btn-annuler btn-tertiaire">Annuler</a>
                            <input type="submit" value="Modifier" name="btn_modifier" class="btn-primaire">
                        </div>
                    </div>
                <?php } ?>
                <?php if ($strCodeOperation == "nouveau" || $strCodeOperation == "ajouter") { ?>
                <div class="formulaire__section-btns">
                    <a href="<?= $niveau ?>items/index.php?id_liste=<?= $id_liste ?>"
                    class="formulaire__btn-annuler btn-tertiaire">Annuler</a>
                    <input type="submit" value="Ajouter" name="btn_ajouter" class="btn-primaire">
                </div>
                <?php } ?>
            </form>
        <?php } ?>
    </main>
    <?php include($niveau . "inc/fragments/pied.html") ?>
</body>

</html>