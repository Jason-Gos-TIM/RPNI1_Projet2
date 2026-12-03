<?php

$niveau = "../../";
$intNbItems = 0;

include("$niveau" . "inc/config.inc.php");
include("$niveau" . "inc/utils/checkContrast.php");

$intIdListe = (int)($_GET["id_liste"] ?? 0) ?: 1;
$intIdItem = (int)($_GET["id_item"] ?? 0) ?: 1;

$strCodeOperation = ($_GET["btn__operation"] ?? "") ?: "afficher";


$strRequete = $pdoConnexion->prepare("SELECT id_item, item, echeance, est_complete FROM t_item WHERE id_item = :id");
$strRequete->execute([ "id" => $intIdItem]);
$arrInfoItem = $strRequete->fetch();
$strRequete->closeCursor();

$strRequete = $pdoConnexion->prepare("SELECT id_liste, nom_liste, rgb, hexadecimale
                                      FROM t_liste  
                                      INNER JOIN t_couleur ON t_couleur.id_couleur = t_liste.id_couleur
                                      WHERE id_liste = :id");
$strRequete->execute([ "id" => $intIdListe]);
$arrListe = $strRequete->fetch();
$strRequete->closeCursor();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include($niveau . "inc/fragments/head_links.php") ?>
    <title>Editer l'item "<?php echo htmlspecialchars($arrInfoItem["item"]) ?>"</title>
</head>
<body>
    <h1>Editer l'item "<?php echo htmlspecialchars($arrInfoItem["item"]) ?>"</h1>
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
        <?php  if($strCodeOperation != "afficher") {  ?>
        <input type="submit" name="btn__operation" value="modifier">
        <?php } ?>
    </form>  
</body>
</html>