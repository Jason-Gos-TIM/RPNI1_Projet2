<?php

$niveau = "../../";
$intNbItems = 0;

include("$niveau" . "inc/config.inc.php");
include("$niveau" . "inc/utils/checkContrast.php");

$arrOperation = ["supprimer_date", "ajouter_date", "modifier", "editer", "afficher", "ajouter_item", "ajout_item"];
$regNom = "/^.{1,54}$/ui";
$strCodeErreur = "00000";

if(isset($_GET["btn__operation"])) {
    if(in_array($_GET["btn__operation"], $arrOperation, true)) {
        $strCodeOperation = $_GET["btn__operation"];
    } else {
        $strCodeOperation = "afficher";
    }
}

$intIdListe = (int)($_GET["id_liste"] ?? 0) ?: 1;
if(!($strCodeOperation == "ajout_item") || !($strCodeErreur === "ajouter_item")){
   $intIdItem = (int)($_GET["id_item"] ?? 0) ?: 1; 
}


function checkDataBaseReponse($blnBD) {
    global $strCodeErreur;
        if(!$blnBD) {
            $strCodeErreur = -1;
        }
}

function validateDate($dateItem):bool{
    $format = 'Y-m-d\TH:i';

    $date = DateTime::createFromFormat($format, $dateItem);

    return $date !== false && $date->format($format) === $dateItem;
}

var_dump($strCodeOperation);

if($strCodeOperation == "modifier" || $strCodeOperation == "supprimer_date" || $strCodeOperation == "ajouter_item" || $strCodeOperation == "ajouter_date") {
    $intIDItem = $_GET["id_item"];
    $strNomItem = $_GET["nom__item"];
    $intCompletion = (int)($_GET["completion"] ?? 0);

    if($intCompletion > 1 || $intCompletion < 0){
        $strCodeErreur = -1;
    }
    if(isset($_GET["date__item"])){
        if(!validateDate($_GET["date__item"])) {
            $strCodeErreur = -1;
        } else {
           $strDateItem = $_GET["date__item"]; 
        }
    } else {
        $strDateItem = NULL;
    }
    if($strCodeOperation == "supprimer_date") {
        $strDateItem = NULL;
    }
    if(!preg_match($regNom, $strNomItem)){
        $strCodeErreur = -1;
    }

}

if($strCodeOperation == "modifier" && $strCodeErreur === "00000") {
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
    $strRequete->bindValue(':id', $intIdItem);
    $strRequete->bindValue(':est_complete', $intCompletion);
    $pdosResultat = $strRequete->execute();

    checkDataBaseReponse($pdosResultat);
}

if($strCodeOperation == "ajout_item") {
    $arrInfoItem = [
        "id_item" => 0,
        "item" => "",
        "echeance" => NULL,
        "est_complete" => 0,
        "id_liste" => $intIdListe,
    ];
} else {
    $strRequete = $pdoConnexion->prepare("SELECT id_item, item, echeance, est_complete FROM t_item WHERE id_item = :id");
    $pdoResultat = $strRequete->execute([ "id" => $intIdItem]);
    $arrInfoItem = $strRequete->fetch();
    $strRequete->closeCursor();
}

$strRequete = $pdoConnexion->prepare("SELECT id_liste, nom_liste, rgb, hexadecimale
                                      FROM t_liste  
                                      INNER JOIN t_couleur ON t_couleur.id_couleur = t_liste.id_couleur
                                      WHERE id_liste = :id");
$strRequete->execute([ "id" => $intIdListe]);
$arrListe = $strRequete->fetch();
$strRequete->closeCursor();

if($strCodeOperation == "supprimer_date") {
        $arrInfoItem["echeance"] = NULL;
        $arrInfoItem["item"] = $strNomItem;
}
if($strCodeOperation == "ajouter_date") {
        $arrInfoItem["echeance"] = NULL;
        $arrInfoItem["item"] = $strNomItem;
}
if($strCodeOperation=="modifier" && $strCodeErreur=="00000"){
    header("Location: $niveau" . "liste/item/index.php?id=$intIdListe&strCodeOperation=$strCodeOperation");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include($niveau . "inc/fragments/head_links.php") ?>
    <?php if($strCodeOperation == "ajout_item" || $strCodeOperation == "ajouter_item"){ ?>
        <title>Ajouter un item</title>
    <?php } else { ?>
    <title>Editer l'item "<?php echo htmlspecialchars($arrInfoItem["item"]) ?>"</title>
    <?php } ?>
</head>
<body>
    <?php if($strCodeOperation == "ajout_item" || $strCodeOperation == "ajouter_item"){ ?>
        <h1>Ajouter un item</h1>
    <?php } else { ?>
        <h1>Editer l'item "<?php echo htmlspecialchars($arrInfoItem["item"]) ?>"</h1>
    <?php } ?>
    <h2 style="background-color: #<?php echo $arrListe["hexadecimale"] ?>; color: <?php echo checkContraste($arrListe["rgb"]) ?>;">Dans la liste <?php echo htmlspecialchars($arrListe["nom_liste"]) ?></h2>

    <form id="formulaire__item" action="">
        <input type="hidden" name="id_item" value="<?php echo $arrInfoItem["id_item"] ?>">
        <input type="hidden" name="id_liste" value="<?php echo $arrListe["id_liste"] ?>">
        <label for="nom__item">Nom de l'item: </label>
        <input type="text" style="field-sizing:content;" id="nom__item" name="nom__item" value="<?php echo htmlspecialchars($arrInfoItem["item"]) ?>">
        <?php
            if(!($arrInfoItem["echeance"] === NULL)) {  
        ?>       
        <label for="date__item">Date d'échéance</label>
        <input type="datetime-local" id="date__item" name="date__item" value="<?php echo ($arrInfoItem["echeance"]) ?>">
        <button style="background: none; border: none; text-decoration: underline; color: blue;" id="supprimer__date" type="submit" name="btn__operation" value="supprimer_date" formmethod="GET">
            supprimer la date
        </button>
        <?php } else if($strCodeOperation != "ajouter_date") { ?>
        <button style="background: none; border: none; text-decoration: underline; color: blue;" id="supprimer__date" type="submit" name="btn__operation" value="ajouter_date" formmethod="GET">
            ajouter la date
        </button>
        <?php } ?>
        <?php
            if($strCodeOperation == "ajouter_date") {  
        ?> 
        <label for="date__item">Date d'échéance</label>
        <input type="datetime-local" id="date__item" name="date__item" value="">
        <?php } ?> 
        <fieldset>
            <legend>
                Compléter:
            </legend>
            <label for="pas_completer">
                Non
            </label>
            <input type="radio" id="pas_completer" name="completion" value="0" <?php  if($arrInfoItem["est_complete"] == 0){ echo "checked"; } ?>>
            <label for="completer">
                oui
            </label>
            <input type="radio" id="completer" name="completion" value="1" <?php  if($arrInfoItem["est_complete"] == 1){ echo "checked"; } ?>>
        </fieldset>   
        <?php  if($strCodeOperation != "afficher" && $strCodeOperation != "ajout_item" && $strCodeOperation != "ajouter_item") {  ?>
        <input type="submit" name="btn__operation" value="modifier">
        <?php } ?>
        <?php  if($strCodeOperation == "ajout_item" || $strCodeOperation == "ajouter_item") {  ?>
        <button id="bouton__ajouter" type="submit" name="btn__operation" value="ajouter_item" formaction="" formmethod="GET">
            Ajouter l'item
        </button>
        <?php } ?>

    </form>  
</body>
</html>