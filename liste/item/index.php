<?php

$niveau = "../../";
$intNbItems = 0;

include("$niveau" . "inc/config.inc.php");
include("$niveau" . "inc/utils/checkContrast.php");
include("$niveau" . "inc/utils/checkDataBaseReponse.php");

$intIdListe = (int)($_GET["id_liste"] ?? 0) ?: 1;
$strCodeOperation = ($_GET["btn__operation"]) ?? "afficher";
if(isset($_GET['id_item'])) {
    $intIdItem = $_GET['id_item'];
}
if(isset($_GET["statut"])){
    $strStatut = $_GET["statut"];
    if($strStatut == "complet"){
        $intCompletion = 1;
    } elseif($strStatut == "incomplet"){
        $intCompletion = 0;
    }
}

if($strCodeOperation == "supprimer") {
    $strRequete = $pdoConnexion->prepare("DELETE FROM t_item WHERE id_item = :id");
    $strRequete->execute([ "id" => $intIdItem]);
}
if(isset($strStatut) && ($strStatut != NULL || $strStatut != "")) {
    $strRequete = $pdoConnexion->prepare("
                UPDATE t_item
                SET est_complete= :est_complete
                WHERE id_item= :id
    ");
    //binding des parametres de la requete sql
    $strRequete->bindValue(':est_complete', $intCompletion);
    $strRequete->bindValue(':id', $intIdItem);
    $pdosResultat = $strRequete->execute();

    checkDataBaseReponse($pdosResultat);
}

$strRequete = $pdoConnexion->prepare("SELECT id_item, item, echeance, est_complete FROM t_item WHERE id_liste = :id");
$strRequete->execute([ "id" => $intIdListe]);
$arrItems = $strRequete->fetchAll();

$strRequete = $pdoConnexion->prepare("SELECT t_liste.id_liste, nom_liste, hexadecimale, rgb 
                                      FROM t_liste 
                                      INNER JOIN t_couleur ON t_couleur.id_couleur = t_liste.id_couleur
                                      WHERE t_liste.id_liste = :id");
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
    <script defer src="<?php echo $niveau ?>assets/js/item_liste.js"></script> 
    <title>Items de la liste <?php $arrliste["nom_liste"] ?></title>

</head>
<body> 
    <?php include($niveau . "inc/fragments/navigation.php") ?>
    <main>
        <div class="conteneur__titre" style="background-color:#<?php echo $arrliste['hexadecimale']?>;">
            <h1 class="titre__page"> 
                <?php echo $arrliste["nom_liste"]; ?> 
            </h1>
        </div>
        <div class="conteneur__lien-retour">
            <a class="lien__retour" href="../index.php">← Retour vers listes</a>
        </div>
        <div class="conteneur__items">
            <?php foreach ($arrItems as $arrItem) { ?>
                <form class="formulaire__item_<?php echo $intNbItems; ?>" id="formulaire__item_<?php echo $intNbItems; ?>">
                    <input type="hidden" name="statut" id="statut_<?php echo $intNbItems; ?>">
                    <input id="id_item_<?php echo $intNbItems; ?>" name="id_item" type="hidden" value="<?php echo $arrItem["id_item"] ?>">
                    <input id="id_liste_<?php echo $intNbItems; ?>" name="id_liste" type="hidden" value="<?php echo $arrliste["id_liste"] ?>">
                    <table id="<?php echo 'item_' .  $intNbItems ?>" class="tableau__formulaire"> 
                        <tr class="items__caracteristique">
                            <td>Nom:</td>
                            <td><?php echo $arrItem["item"] ?></td>
                        </tr>
                        <?php  if($arrItem['echeance'] != NULL) { ?>
                        <tr>
                            <td>Échéance:</td>
                            <td><?php echo $arrItem['echeance'] ?></td>
                        </tr>
                        <?php } ?>
                        <tr class="items__caracteristique">
                            <td><label for="complet_<?php echo $intNbItems; ?>">Compléter:</label></td>
                            <td><input name="btn__operation" id="complet_<?php echo $intNbItems; ?>" type="checkbox" value="complet" <?php if($arrItem["est_complete"] == 1){echo "checked";} ?>></td>
                        </tr>
                        <tr class="items__caracteristique">
                            <td>
                                <a class="lien__editer" href="option_Item.php?id_item=<?php echo $arrItem["id_item"]?>&id_liste=<?php echo $arrliste["id_liste"]?>&btn__operation=editer">Éditer l'item</a>
                            </td>
                            <td>
                                <button class="bouton__supprimer" id="bouton__supprimer_<?php echo $intNbItems; ?>" type="submit" name="btn__operation" value="supprimer" formaction="" formmethod="GET">
                                    <span class="text__bouton-supprimer">Supprimer l'item </span>
                                        <svg class="image__poubelle" width="20px" height="20px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke="darkred" d="M4 6H20M16 6L15.7294 5.18807C15.4671 4.40125 15.3359 4.00784 15.0927 3.71698C14.8779 3.46013 14.6021 3.26132 14.2905 3.13878C13.9376 3 13.523 3 12.6936 3H11.3064C10.477 3 10.0624 3 9.70951 3.13878C9.39792 3.26132 9.12208 3.46013 8.90729 3.71698C8.66405 4.00784 8.53292 4.40125 8.27064 5.18807L8 6M18 6V16.2C18 17.8802 18 18.7202 17.673 19.362C17.3854 19.9265 16.9265 20.3854 16.362 20.673C15.7202 21 14.8802 21 13.2 21H10.8C9.11984 21 8.27976 21 7.63803 20.673C7.07354 20.3854 6.6146 19.9265 6.32698 19.362C6 18.7202 6 17.8802 6 16.2V6M14 10V17M10 10V17" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                </button>
                            </td>
                            
                        </tr>
                    </table>
                </form>
                <?php $intNbItems++;
            } ?>
            <a href="option_Item.php?id_liste=<?php echo $intIdListe; ?>&btn__operation=creation">Ajouter un item</a>
        </div>
    </main>
    <dialog id="avertissement" class="avertissement">
        <p> Êtes-vous sûr de vouloir supprimer cet élément</p>
        <div class="btn__avertissement">
            <button id="cancel-supprimer" class="cancel-supprimer" value="Non">Annuler</button>
            <button id="accepter-supprimer" class="bouton__supprimer" Value="Oui">Confirmer</button>
        </div>
    </dialog>
    <?php include($niveau . "inc/fragments/footer.php") ?>
</body>
</html>