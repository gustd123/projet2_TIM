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
            <ul class="nav_principale">
                <?php echo '<li class="item__nav-principale"><a class="logo" href="' . $niveau . 'index.php">GET IT DONE</a></li>';?>
                <?php echo '<li class="item__nav-principale"><a class="lien_nav" href="' . $niveau . 'index.php">Accueil</a></li>';?>
                <li class="icon_nav"><img style="display: block; width: 1.5rem;" src="assets/images/bell.png"></li>
                <li class="icon_nav"><img style="display: block; width: 1.5rem;" src="assets/images/user.png"></li>
            </ul>
        </nav>
    </header>
    <main>
        <h1>Accueil</h1>
    <form action="Tache/tache.php" method="GET">
        <input class="btn-nouveau" type="submit" name="btn_nouveau" value=" + Ajouter une nouvelle liste">
        <?php echo '<link rel="stylesheet" href=" ' . $niveau . 'assets/css/styles.css' .' ">'; ?>
    </form>
    <ul class="liste">
        <?php for ($cpt = 0; $cpt < count($arrListes); $cpt++) { echo '<form action="index.php" method="GET"><input type="hidden" name="id_liste" value="' .$arrListes[$cpt]['id_liste'] . '">';
           echo '<li class="liste-liste" style="border-left: 10px solid #' . $arrListes[$cpt]['hexadecimale'] .';"><a href="liste/liste.php?id_liste=' . $arrListes[$cpt]['id_liste'] . '">' . $arrListes[$cpt]['nom_liste'] .
            '</a> <br> <input type="submit" name="btn_modifier" value="Modifier" formaction="Tache/tache.php"> <br> <input name="btn_supprimer" type="submit" value="Supprimer"></li>'; 
            echo'<br></form>';
        } ?>
    </ul>
    <?php if ($strCode == 'supprimer') { echo $strMessageNotif; } ?>
    </main>
    <footer>
        <ul>
            <?php echo '<li class="item__nav-principale"><a class="logo" href="' . $niveau . 'index.php">GET IT DONE</a></li>';?>
            <small>Droits d'auteur © 2026 par Gustavo Daniel Zeve.</small>
        </ul>
    </footer>
</body>
</html>