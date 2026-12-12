<?php

$niveau = "../../";

include("$niveau" . "inc/config.inc.php");
include("$niveau" . "inc/utils/checkContrast.php");
include("$niveau" . "inc/utils/checkDataBaseReponse.php");
include("$niveau" . "inc/utils/ValidateDate.php");

function checkInput($strType)
{
    $strChecked = "";
    if ($strType == "radio") {
        $strChecked = "checked";
    }
    return $strChecked;
}

$intIdListe = (int) ($_GET["id_liste"] ?? 0) ?: 1;


$arrOperation = ["modifier", "editer", "afficher", "creation", "ajouter"];
$regNom = "/^.{1,54}$/ui";
$strCodeErreur = "00000";
$blnDate = false;

if (isset($_GET["nom__item"])) {
    $strNomItem = $_GET["nom__item"];
}

if (isset($_GET["btn__completer"])) {
    $intCompletion = (int) $_GET["btn__completer"];
}

if (isset($_GET["btn__operation"])) {
    if (in_array($_GET["btn__operation"], $arrOperation, true)) {
        $strCodeOperation = $_GET["btn__operation"];
    } else {
        $strCodeOperation = "afficher";
    }
}
if ($strCodeOperation != "creation" && $strCodeOperation != "ajouter") {
    $intIdItem = (int) ($_GET["id_item"] ?? 0) ?: 1;
}

if ($strCodeOperation == "modifier" || $strCodeOperation == "ajouter") {
    if ($strCodeOperation == "modifier") {
        $intIDItem = $_GET["id_item"];
    }

    if(isset($_GET["date__item"])){
        if (validateDate($_GET["date__item"])){
        $strDateItem = $_GET["date__item"];
        } else {
            $strDateItem = NULL;
        }
    } else {
        $strDateItem = NULL;
    }

    
    if (!preg_match($regNom, $strNomItem)) {
        $strCodeErreur = -1;
    }

    if ($intCompletion < 0 || $intCompletion > 1) {
        $intCompletion = 0;
    }
}

if ($strCodeOperation == "modifier" && $strCodeErreur == "00000") {
    $strRequete = $pdoConnexion->prepare("
                UPDATE t_item
                SET item= :item,
                    echeance= :echeance,
                    est_complete= :est_complete
                WHERE id_item= :id
    ");
    //binding des parametres de la requete sql
    $strRequete->bindValue(':item', $strNomItem);
    $strRequete->bindValue(':echeance', $strDateItem);
    $strRequete->bindValue(':est_complete', $intCompletion);
    $strRequete->bindValue(':id', $intIdItem);
    $pdosResultat = $strRequete->execute();

    checkDataBaseReponse($pdosResultat);
}

if ($strCodeOperation != "creation" && $strCodeOperation != "ajouter") {
    $strRequete = $pdoConnexion->prepare("SELECT id_item, item, echeance, est_complete FROM t_item WHERE id_item = :id");
    $strRequete->execute(["id" => $intIdItem]);
    $arrInfoItem = $strRequete->fetch();
    $strRequete->closeCursor();
} else {
    $arrInfoItem = [
        "id_item" => "",
        "item" => "",
        "echeance" => NULL,
        "est_complete" => 0
    ];
}

if ($strCodeOperation == "ajouter" && $strCodeErreur == "00000") {
    $strRequete = $pdoConnexion->prepare("
                INSERT INTO t_item (item, echeance, est_complete, id_liste)
                VALUES (
                :item,
                :echeance,
                :est_complete,
                :id_liste)");
    //binding des parametres de la requete sql
    $strRequete->bindValue(':item', $strNomItem);
    $strRequete->bindValue(':echeance', $strDateItem);
    $strRequete->bindValue(':est_complete', $intCompletion);
    $strRequete->bindValue(':id_liste', $intIdListe);
    $pdosResultat = $strRequete->execute();

    checkDataBaseReponse($pdosResultat);
}


if ($arrInfoItem["echeance"] != NULL || $arrInfoItem["echeance"] != "") {
    $blnDate = true;
}

if (isset($_GET["btn__date"])) {
    $blnDate = (bool) $_GET["btn__date"];
    $arrInfoItem["echeance"] = NULL;
}

if (isset($strNomItem)) {
    $arrInfoItem["item"] = $strNomItem;
}

if (isset($intCompletion)) {
    $arrInfoItem["est_complete"] = $intCompletion;
}

$strRequete = $pdoConnexion->prepare("SELECT t_liste.id_liste, nom_liste, rgb, hexadecimale
                                      FROM t_liste  
                                      INNER JOIN t_couleur ON t_couleur.id_couleur = t_liste.id_couleur
                                      WHERE t_liste.id_liste = :id");
$strRequete->execute(["id" => $intIdListe]);
$arrListe = $strRequete->fetch();
$strRequete->closeCursor();

if (($strCodeOperation == "modifier" || $strCodeOperation == "ajouter") && $strCodeErreur == "00000") {
    header("Location: $niveau" . "liste/item/index.php?id_liste=$intIdListe&strCodeOperation=$strCodeOperation");
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include($niveau . "inc/fragments/head_links.php") ?>
    <title>Editer l'item "<?php echo htmlspecialchars($arrInfoItem["item"]) ?>"</title>
    <script defer src="<?php echo $niveau ?>assets/js/ajout_item.js"></script>
</head>

<body>
    <?php include($niveau . "inc/fragments/navigation.php") ?>
    <main>
        <div class="conteneur__titre" style="background-color:#<?php echo $arrListe['hexadecimale']?>;">
            <p class="titre__page"> 
                <?php echo $arrListe["nom_liste"]; ?> 
            </p>
        </div>
        <div class="conteneur__lien-retour">
            <a class="lien__retour" href="../item/index.php?id_liste=<?php echo $intIdListe ?>">← Retour vers listes</a>
        </div>
        <div class="conteneur__titre-item">
            <?php if ($strCodeOperation != "creation" && $strCodeOperation != "ajouter" && $strCodeOperation != "afficher") { ?>
                <h1>Editer l'item "<?php echo htmlspecialchars($arrInfoItem["item"]) ?>"</h1>
            <?php } else if ($strCodeOperation == "creation" || $strCodeOperation == "ajouter") { ?>
                <h1> Creation d'un item</h1>
            <?php } ?>
        </div>

        <div class="conteneur__formulaire">
            <form class="formulaire__item" id="formulaire__item">
                <input type="hidden" name="btn__operation" value="<?php echo $strCodeOperation ?>">
                <input type="hidden" name="id_liste" value="<?php echo $arrListe["id_liste"] ?>">
                    <?php if ($strCodeOperation != "creation" && $strCodeOperation != "ajouter") { ?>
                    <input type="hidden" name="id_item" value="<?php echo $arrInfoItem["id_item"] ?>">
                    <?php } ?>
                <label for="nom__item">Nom de l'item: </label>
                <input type="text" class="nom__item" id="nom__item" name="nom__item"
                    value="<?php echo htmlspecialchars($arrInfoItem["item"]) ?>">
                <fieldset class="formulaire__date">
                    <legend>Date d'échéance: </legend>
                    <label class="visually-hidden" for="date__item">Date d'échéance</label>
                    <input type="datetime-local" class="date__input" id="date__item" name="date__item" value="<?php echo ($arrInfoItem["echeance"]) ?>" <?php if($arrInfoItem["echeance"] == null){echo "style='display:none;'" ; } else {echo "style='display:block;'" ;} ?>>
                    <button class="bouton__supprimer btn__supprimer-date" id="supprimer__date" type="button" name="btn__date" value="0" <?php if($arrInfoItem["echeance"] == null){echo "style='display:none;'" ; } else {echo "style='display:flex;'" ;} ?>>
                        <span class="text__bouton-supprimer">
                            supprimer la date
                        </span>
                        <svg class="image__poubelle" width="20px" height="20px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path stroke="darkred" d="M4 6H20M16 6L15.7294 5.18807C15.4671 4.40125 15.3359 4.00784 15.0927 3.71698C14.8779 3.46013 14.6021 3.26132 14.2905 3.13878C13.9376 3 13.523 3 12.6936 3H11.3064C10.477 3 10.0624 3 9.70951 3.13878C9.39792 3.26132 9.12208 3.46013 8.90729 3.71698C8.66405 4.00784 8.53292 4.40125 8.27064 5.18807L8 6M18 6V16.2C18 17.8802 18 18.7202 17.673 19.362C17.3854 19.9265 16.9265 20.3854 16.362 20.673C15.7202 21 14.8802 21 13.2 21H10.8C9.11984 21 8.27976 21 7.63803 20.673C7.07354 20.3854 6.6146 19.9265 6.32698 19.362C6 18.7202 6 17.8802 6 16.2V6M14 10V17M10 10V17" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                        <button class="btn__operation btn__ajouter-date" id="ajouter__date" type="button" name="btn__date" value="1" <?php if($arrInfoItem["echeance"] == null){echo "style='display:flex;'" ; } else {echo "style= 'display:none;'" ;} ?>>
                            ajouter la date
                        </button>
                </fieldset>
                <fieldset class="formulaire__completer">
                    <legend> Compléter:</legend>
                    <div>
                        <label for="pas_complet">Non</label>
                        <input type="radio" name="btn__completer" id="pas_complet" value="0" <?php if ($arrInfoItem["est_complete"] == 0) {
                            echo checkInput("radio");
                        } ?>>
                    </div>
                    <div>
                        <label for="complet">Oui</label>
                        <input type="radio" name="btn__completer" id="complet" value="1" <?php if ($arrInfoItem["est_complete"] == 1) {
                            echo checkInput("radio");
                        } ?>>
                    </div>
                </fieldset>
                <div class="conteneur__btn-operation">
                    <?php if ($strCodeOperation != "afficher" && $strCodeOperation != "creation" && $strCodeOperation != "ajouter") { ?>
                        <button class="btn__operation" type="submit" name="btn__operation" value="modifier" formmethod="GET">
                            Modifier l'item
                        </button>
                    <?php } else if ($strCodeOperation == "creation" || $strCodeOperation == "ajouter") { ?>
                        <button class="btn__operation" type="submit" name="btn__operation" value="ajouter" formmethod="GET">
                            Ajouter l'item
                        </button>
                    <?php } ?>
                </div>
            </form>
        </div>
        <?php include($niveau . "inc/fragments/footer.php") ?>
    </main>
</body>

</html>