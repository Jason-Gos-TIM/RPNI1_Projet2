<?php 
function checkDataBaseReponse($blnBD) {
    global $strCodeErreur;
        if(!$blnBD) {
            $strCodeErreur = -1;
        }
}
?>