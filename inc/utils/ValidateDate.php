<?php 
function validateDate($dateItem):bool{
    $format = 'Y-m-d\TH:i';

    $date = DateTime::createFromFormat($format, $dateItem);

    return $date !== false && $date->format($format) === $dateItem;
}
?>