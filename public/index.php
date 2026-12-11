<?php

$niveau = '';
$intIdListe = 0;
$strCode = '';

include($niveau . 'assets/inc/config.inc.php');

switch (true) {
    case (isset($_GET['id_liste']) && isset($_GET['btn_supprimer'])):
    $intIdListe = $_GET['id_liste'];
    $strCode = 'supprimer';
    break;

    case (isset($_GET['btn_modifier'])):
    $strCode = 'modifier';
    break;
}

if ($strCode == 'supprimer') {
    $strRequeteSuppressionListe = "DELETE FROM t_liste
    WHERE id_liste = $intIdListe";

    $pdosRequeteSuppressionListe = $pdoConnexion->query($strRequeteSuppressionListe);
    $pdosRequeteSuppressionListe->closeCursor();
    $strMessageNotif = 'Liste supprimée!';
}

$strRequete = "SELECT t_liste.nom_liste, t_couleur.nom_couleur_fr,t_couleur.hexadecimale ,t_liste.id_liste, t_liste.id_couleur, t_utilisateur.id_utilisateur 
FROM t_liste
INNER JOIN t_couleur
ON t_liste.id_couleur = t_couleur.id_couleur
INNER JOIN t_utilisateur on t_liste.id_utilisateur = t_utilisateur.id_utilisateur
ORDER BY t_liste.id_liste";

$pdosResultat = $pdoConnexion->query($strRequete);

$arrListes = array();
for ($cpt = 0; $ligne = $pdosResultat->fetch(); $cpt++) {
	$arrListes[$cpt]['nom_liste'] = $ligne['nom_liste'];
    $arrListes[$cpt]['id_liste'] = $ligne['id_liste'];
    $arrListes[$cpt]['id_couleur'] = $ligne['id_couleur'];
    $arrListes[$cpt]['id_utilisateur'] = $ligne['id_utilisateur'];
    $arrListes[$cpt]['nom_couleur_fr'] = $ligne['nom_couleur_fr'];
    $arrListes[$cpt]['hexadecimale'] = $ligne['hexadecimale'];
}
$pdosResultat->closeCursor();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <header>
        <nav>
            <ul>
                <li><a href="#">Accueil</a></li>
                <li><a href="#">Liste</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <h1>Accueil</h1>
    <form action="Tache/tache.php" method="GET">
        <input type="submit" name="btn_nouveau" value="Ajouter une nouvelle liste">
    </form>
    <ul class="liste">
        <? for ($cpt = 0; $cpt < count($arrListes); $cpt++) { echo '<form action="index.php" method="GET"><input type="hidden" name="id_liste" value="' .$arrListes[$cpt]['id_liste'] . '">';
           echo '<li style="border-left: 10px solid #' . $arrListes[$cpt]['hexadecimale'] .';"><a href="liste/liste.php?id_liste=' . $arrListes[$cpt]['id_liste'] . '">' . $arrListes[$cpt]['nom_liste'] .
            '</a> <br> <input type="submit" value="Modifier"> <br> <input name="btn_supprimer" type="submit" value="Supprimer"> </li><br></form>';
        } ?>
    </ul>
    <?php if ($strCode == 'supprimer') { echo $strMessageNotif; } ?>
    </main>
</body>
</html>