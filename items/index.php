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

    case isset($_GET['strCodeOperation']):
        $strCodeOperation = $_GET['strCodeOperation'];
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
    <title><?= $arrListe['nom_liste'] ?></title>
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
        <div class="contenu-principal__nom-liste">
            <h1 class="nom-liste__titre-principal"><?= $arrListe['nom_liste'] ?></h1>
        </div>
        <style>
            .contenu-principal__nom-liste {
                width: auto;
                background-color:
                    <?= "#" . $arrListe['hexadecimale'] ?>
                ;
                color: contrast-color(<?= "#" . $arrListe['hexadecimale'] ?>);
                border-radius: 1rem;
                padding: 0.75rem 1rem;
            }
        </style>
        <div class="contenu-principal__conteneur">
            <?php if ($strCodeOperation == "modifier" || $strCodeOperation == "ajouter" || $strCodeOperation == "supprimer") { ?>
                <div class="conteneur__notification">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        aria-hidden="true" class="notification__svg">
                        <mask id="mask0_62_292" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="24"
                            height="24">
                            <rect width="24" height="24" fill="#D9D9D9" />
                        </mask>
                        <g mask="url(#mask0_62_292)">
                            <path
                                d="M11 17H13V11H11V17ZM12.7125 8.7125C12.9042 8.52083 13 8.28333 13 8C13 7.71667 12.9042 7.47917 12.7125 7.2875C12.5208 7.09583 12.2833 7 12 7C11.7167 7 11.4792 7.09583 11.2875 7.2875C11.0958 7.47917 11 7.71667 11 8C11 8.28333 11.0958 8.52083 11.2875 8.7125C11.4792 8.90417 11.7167 9 12 9C12.2833 9 12.5208 8.90417 12.7125 8.7125ZM12 22C10.6167 22 9.31667 21.7375 8.1 21.2125C6.88333 20.6875 5.825 19.975 4.925 19.075C4.025 18.175 3.3125 17.1167 2.7875 15.9C2.2625 14.6833 2 13.3833 2 12C2 10.6167 2.2625 9.31667 2.7875 8.1C3.3125 6.88333 4.025 5.825 4.925 4.925C5.825 4.025 6.88333 3.3125 8.1 2.7875C9.31667 2.2625 10.6167 2 12 2C13.3833 2 14.6833 2.2625 15.9 2.7875C17.1167 3.3125 18.175 4.025 19.075 4.925C19.975 5.825 20.6875 6.88333 21.2125 8.1C21.7375 9.31667 22 10.6167 22 12C22 13.3833 21.7375 14.6833 21.2125 15.9C20.6875 17.1167 19.975 18.175 19.075 19.075C18.175 19.975 17.1167 20.6875 15.9 21.2125C14.6833 21.7375 13.3833 22 12 22ZM12 20C14.2333 20 16.125 19.225 17.675 17.675C19.225 16.125 20 14.2333 20 12C20 9.76667 19.225 7.875 17.675 6.325C16.125 4.775 14.2333 4 12 4C9.76667 4 7.875 4.775 6.325 6.325C4.775 7.875 4 9.76667 4 12C4 14.2333 4.775 16.125 6.325 17.675C7.875 19.225 9.76667 20 12 20Z" />
                        </g>
                    </svg>
                    <p class="notification__texte">
                        L'item a été
                        <?php if ($strCodeOperation == "modifier") {
                            echo "modifié.";
                        } elseif ($strCodeOperation == "ajouter") {
                            echo "ajouté.";
                        } elseif ($strCodeOperation == "supprimer") {
                            echo "supprimé.";
                        } ?>
                    </p>
                </div>
            <?php } ?>
            <a href="maj/index.php?btn_nouveau=Nouveau&id_liste=<?= $id_liste ?>"
                class="conteneur__btn-ajouter btn-primaire">Ajouter un item
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    aria-hidden="true" class="btn-ajouter__svg">
                    <mask id="mask0_88_286" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="24"
                        height="24">
                        <rect width="24" height="24" fill="#D9D9D9" />
                    </mask>
                    <g mask="url(#mask0_88_286)">
                        <path d="M11 13H5V11H11V5H13V11H19V13H13V19H11V13Z" fill="currentColor" />
                    </g>
                </svg>
            </a>
        </div>
        <ul class="contenu-principal__list">
            <?php
            for ($intCpt = 0; $intCpt < count($arrItem); $intCpt++) { ?>
                <li class="list__items">
                    <form action="index.php" method="GET" class="items__item <?php if ($arrItem[$intCpt]['est_complete'] == 1) {
                        echo "item-complete";
                    } ?>">
                        <div class="item__infos">
                            <input type="submit" name="btn_complete" class="infos__btn-complete btn-secondaire" value="<?php if ($arrItem[$intCpt]['est_complete'] == 0) {
                                echo "Compléter";
                            } else {
                                echo "Non complété";
                            } ?>">
                            <input type="hidden" name="id_liste" value="<?= $id_liste ?>">
                            <input type="hidden" name="id_item" value="<?= $arrItem[$intCpt]['id_item'] ?>">
                            <input type="hidden" name="est_complete" value="<?= $arrItem[$intCpt]['est_complete'] ?>">
                            <div class="infos__textes">
                                <p class="textes__nom <?php if ($arrItem[$intCpt]['est_complete'] == 1) {
                                    echo "texte-complete";
                                } ?>">
                                    <?= $arrItem[$intCpt]['item'] ?>
                                </p>
                                <p class="textes__echeance <?php if ($arrItem[$intCpt]['est_complete'] == 1) {
                                    echo "texte-complete";
                                } ?>">
                                    <?= $arrItem[$intCpt]['echeance'] ?>
                                </p>
                            </div>
                        </div>
                        <div class="item__section-btn">
                            <a href="maj/index.php?id_item=<?= $arrItem[$intCpt]["id_item"] ?>&id_liste=<?= $id_liste ?>"
                                class="section-btn__btn-modifier">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" aria-hidden="true">
                                    <mask id="mask0_60_38" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0"
                                        width="24" height="24">
                                        <rect width="24" height="24" fill="#D9D9D9" />
                                    </mask>
                                    <g mask="url(#mask0_60_38)">
                                        <path
                                            d="M5 19H6.425L16.2 9.225L14.775 7.8L5 17.575V19ZM3 21V16.75L16.2 3.575C16.4 3.39167 16.6208 3.25 16.8625 3.15C17.1042 3.05 17.3583 3 17.625 3C17.8917 3 18.15 3.05 18.4 3.15C18.65 3.25 18.8667 3.4 19.05 3.6L20.425 5C20.625 5.18333 20.7708 5.4 20.8625 5.65C20.9542 5.9 21 6.15 21 6.4C21 6.66667 20.9542 6.92083 20.8625 7.1625C20.7708 7.40417 20.625 7.625 20.425 7.825L7.25 21H3ZM15.475 8.525L14.775 7.8L16.2 9.225L15.475 8.525Z"
                                            fill="#1B1B1B" />
                                    </g>
                                </svg>
                                Modifier
                            </a>
                            <button type="button" class="section-btn__btn-supprimer"
                                commandfor="modal<?= $arrItem[$intCpt]['id_item'] ?>" command="show-modal">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" aria-hidden="true" class="btn-supprimer__svg">
                                    <mask id="mask0_60_47" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0"
                                        width="24" height="24">
                                        <rect width="24" height="24" fill="#D9D9D9" />
                                    </mask>
                                    <g mask="url(#mask0_60_47)">
                                        <path
                                            d="M7 21C6.45 21 5.97917 20.8042 5.5875 20.4125C5.19583 20.0208 5 19.55 5 19V6H4V4H9V3H15V4H20V6H19V19C19 19.55 18.8042 20.0208 18.4125 20.4125C18.0208 20.8042 17.55 21 17 21H7ZM17 6H7V19H17V6ZM9 17H11V8H9V17ZM13 17H15V8H13V17Z" />
                                    </g>
                                </svg>
                                Supprimer
                            </button>
                        </div>
                        <dialog class="item__modal" id="modal<?= $arrItem[$intCpt]['id_item'] ?>">
                            <h2 class="modal__titre">
                                <svg xmlns="http://www.w3.org/2000/svg" width="45" height="45" viewBox="0 0 45 45"
                                    fill="none" aria-hidden="true">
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
                                Êtes-vous sûr de vouloir supprimer « <?= $arrItem[$intCpt]['item'] ?> » ? Cette action est
                                irréversible.
                            </p>
                            <div class="modal__section-btn">
                                <button type="button" class="section-btn__btn-annuler btn-secondaire"
                                    commandfor="modal<?= $arrItem[$intCpt]['id_item'] ?>" command="close">Annuler</button>
                                <input type="hidden" name="id_liste" value="<?= $id_liste ?>">
                                <input type="hidden" name="id_item" value="<?= $arrItem[$intCpt]['id_item'] ?>">
                                <input type="submit" name="btn_supprimer" value="Supprimer"
                                    class="section-btn__btn-supprimer btn-supprimer">
                            </div>
                        </dialog>
                    </form>
                </li>
                <?php
            }
            ?>
        </ul>
    </main>
    <?php include($niveau . "inc/fragments/pied.html") ?>
</body>

</html>