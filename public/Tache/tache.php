<?php

switch (true) {
    case (isset($_GET['btn_supprimer'])):
    $strCode = 'supprimer';
    break;

    case (isset($_GET['btn_nouveau'])):
    $strCode = 'nouveau';
    break;
}

if ($strCode == 'nouveau') {

}

if ($strCode == 'supprimer') {
    
}


?>