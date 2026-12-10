<?php
$strCode = '';
$niveau = '../';
include($niveau . 'assets/inc/config.inc.php');

switch (true) {
    case (isset($_GET['btn_supprimer'])):
    $strCode = 'supprimer';
    break;

    case (isset($_GET['btn_nouveau'])):
    $strCode = 'nouveau';
    break;
}

if ($strCode == 'nouveau') {
    echo 'test-nouveau';
$strRequeteNouveau = "SELECT t_liste.nom_liste, t_couleur.nom_couleur_fr,t_couleur.hexadecimale ,t_liste.id_liste, t_liste.id_couleur, t_utilisateur.id_utilisateur 
FROM t_liste
INNER JOIN t_couleur
ON t_liste.id_couleur = t_couleur.id_couleur
INNER JOIN t_utilisateur on t_liste.id_utilisateur = t_utilisateur.id_utilisateur
ORDER BY t_liste.id_liste";

$pdosResultat = $pdoConnexion->query($strRequeteNouveau);

$arrNouveau = array();
for ($cpt = 0; $ligne = $pdosResultat->fetch(); $cpt++) {
	$arrNouveau[$cpt]['nom_liste'] = $ligne['nom_liste'];
    $arrNouveau[$cpt]['id_liste'] = $ligne['id_liste'];
    $arrNouveau[$cpt]['id_couleur'] = $ligne['id_couleur'];
    $arrNouveau[$cpt]['id_utilisateur'] = $ligne['id_utilisateur'];
    $arrNouveau[$cpt]['nom_couleur_fr'] = $ligne['nom_couleur_fr'];
    $arrNouveau[$cpt]['hexadecimale'] = $ligne['hexadecimale'];
}
$pdosResultat->closeCursor();

}

if ($strCode == 'supprimer') {
    echo 'test-suppression';
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if($strCode == 'nouveau') {echo '<title>Ajouter une nouvelle tâche</title>';} ?>
</head>
<body>
    <?php if ($strCode == 'nouveau') {
        echo '<ul><li><label for="nom_liste">Nom de la liste </label><input id="nom_liste" name="nom_liste" type="text" value=""></li>';
        echo '<li><input type="checkbox">'. $arrNouveau[0]['nom_couleur_fr'] .'</li>';
    }?>
</body>
</html>