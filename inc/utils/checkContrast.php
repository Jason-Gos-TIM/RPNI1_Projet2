<?php
    function checkContraste($strCouleurRGB){
        $strCouleurHexa = "";
        $intLuminosite = 0;
        $arrCouleurLineaire = [0, 0, 0];
        $strCouleurRGB = explode(', ', $strCouleurRGB);
        $arrCouleurLineaire[0] = intval($strCouleurRGB[0]) / 255;
        $arrCouleurLineaire[1] = intval($strCouleurRGB[1]) / 255;
        $arrCouleurLineaire[2] = intval($strCouleurRGB[2]) / 255;

        foreach($arrCouleurLineaire as &$arrCouleur) {
            if($arrCouleur <= 0.03928) {
                $arrCouleur = $arrCouleur/12.92;
            } else {
                $arrCouleur = (($arrCouleur + 0.055)/1.055) ** 2.4;
            }
        }
        unset($arrCouleur);
        $intLuminosite = $arrCouleurLineaire[0] * 0.2126 + $arrCouleurLineaire[1] * 0.7152 + $arrCouleurLineaire[2] * 0.0722;

        if ($intLuminosite <= 0.179) {
            $strCouleurHexa = "#FFFFFF";
        } else {
            $strCouleurHexa = "#000000";
        }
        return $strCouleurHexa;
    }
?>