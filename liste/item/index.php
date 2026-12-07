<?php

$niveau = "../../";
$intNbItems = 0;

include("$niveau" . "inc/config.inc.php");
include("$niveau" . "inc/utils/checkContrast.php");

$intIdListe = (int)($_GET["id"] ?? 0) ?: 1;

$strRequete = $pdoConnexion->prepare("SELECT id_item, item, echeance, est_complete FROM t_item WHERE id_liste = :id");
$strRequete->execute([ "id" => $intIdListe]);
$arrItems = $strRequete->fetchAll();

$strRequete = $pdoConnexion->prepare("SELECT id_liste, nom_liste, hexadecimale, rgb
                                      FROM t_liste  
                                      INNER JOIN t_couleur ON t_couleur.id_couleur = t_liste.id_couleur
                                      WHERE id_liste = :id");
$strRequete->execute([ "id" => $intIdListe]);
$arrliste = $strRequete->fetch();
$strRequete->closeCursor();

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include($niveau . "inc/fragments/head_links.php") ?>
    <title>Items de la liste <?php $arrliste["item"] ?></title>

</head>
<body>
    <h1><?php echo $arrliste['nom_liste'] ?></h1>
    <h2>Infos de liste</h2>
        <p style="background-color:#<?php echo $arrliste['hexadecimale']?>; color: <?php echo checkContraste($arrliste['rgb'])?>;"> 
            <?php echo $arrliste['nom_liste'] . " " . $arrliste['hexadecimale']; ?> 
        </p>
    <h2>Items de la liste</h2>
    <?php include($niveau . "inc/fragments/navigation.php") ?>
    <?php foreach ($arrItems as $arrItem) { ?>
        <form>
            <input id="id_item" name="id_item" type="hidden" value="<?php echo $arrItem["id_item"] ?>">
            <input id="id_liste" name="id_liste" type="hidden" value="<?php echo $arrliste["id_liste"] ?>">
            <table id="<?php echo 'item_' .  $intNbItems ?>"> 
                <tr>
                    <td>Nom:</td>
                    <td><?php echo $arrItem['item'] ?></td>
                </tr>
                <?php  if($arrItem['echeance'] != NULL) { ?>
                <tr>
                    <td>Échéance:</td>
                    <td><?php echo $arrItem['echeance'] ?></td>
                </tr>
                <?php } else {
                echo " ";
                } ?>
                <tr>
                    <td>Completer:</td>
                    <td><?php if($arrItem["est_complete"] == 1){echo "oui"; } else {echo "non";} ?></td>
                </tr>
                <tr>
                    <td>
                        <button id="bouton__complete" type="submit" name="btn__operation" value="complet" formaction="" formmethod="GET">
                            Compléter
                        </button>
                    </td>
                    <td>
                        <button id="bouton__supprimer" type="submit" name="btn__operation" value="supprimer" formaction="" formmethod="GET">
                            Supprimer l'item
                        </button>
                    </td>
                    <td>
                        <button style="background: none; border: none; text-decoration: underline; color: blue;" id="bouton__editer" type="submit" name="btn__operation" value="editer" formaction="option_Item.php" formmethod="GET">
                            Éditer l'item
                        </button>
                    </td>
                </tr>
            </table>
        </form>
        <?php $intNbItems++;
    } ?> 
    <a href="option_Item.php?id_liste=<?php echo $intIdListe; ?>&btn__operation=ajout_item">Ajouter un item</a>
    <a href="../index.php">Retour vers liste</a>
</body>
</html>