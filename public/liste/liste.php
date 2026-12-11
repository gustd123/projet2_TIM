<?php 
$niveau = '../';

include($niveau . 'assets/inc/config.inc.php');

if (isset($_GET['id_liste'])) {
    $intIdListe = (int)$_GET['id_liste'];
}

$strRequete = "SELECT id_item, item, echeance, est_complete
FROM t_item
WHERE id_liste = " . $intIdListe . "
ORDER BY id_item";

$pdosResultat = $pdoConnexion->query($strRequete);

$arrItems = array();

for ($cpt = 0; $ligne = $pdosResultat->fetch(); $cpt++) {
    $arrItems[$cpt]['id_item'] = $ligne['id_item'];
    $arrItems[$cpt]['item'] = $ligne['item'];
    $arrItems[$cpt]['echeance'] = $ligne['echeance'];
    $arrItems[$cpt]['est_complete'] = $ligne['est_complete'];
}
$pdosResultat->closeCursor();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
</head>
<body>
    <ul>
    <?php for ($cpt = 0; $cpt < count($arrItems); $cpt++) { echo '<li>';
    echo '<input type="checkbox" id="item_' . $arrItems[$cpt]['id_item'] . '"';
    if ($arrItems[$cpt]['est_complete'] == 1) {echo ' checked';}
    echo '><label for="item_' . $arrItems[$cpt]['id_item'] . '">'. $arrItems[$cpt]['item'] .'</label></li>';
    }
    ?>
</ul>
</body>
</html>