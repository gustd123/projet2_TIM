<?php
$strCode = '';
$niveau = '../';
$intIdCouleur = 0;

include($niveau . 'assets/inc/config.inc.php');

switch (true) {
    case (isset($_GET['btn_ajouter'])):
    $strCode = 'ajouter';
    break;

    case (isset($_GET['btn_modifier'])):
    $intIdListe = (int)$_GET['id_liste'];
    $strCode = 'modifier';
    break;

    case (isset($_GET['btn_nouveau'])):
    $strCode = 'nouveau';
    break;

    case (isset($_GET['btn_enregistrer']) && isset($_GET['id_liste'])):
    $intIdListe = (int)$_GET['id_liste'];
    $strCode = 'enregistrer';
    break;
}

if ($strCode == 'modifier') {
    $strRequeteModifier = "SELECT id_liste, nom_liste, id_couleur
    FROM t_liste
    WHERE id_liste = $intIdListe";
    $pdosResultatModifier = $pdoConnexion->query($strRequeteModifier);

    $arrDetailsListe = array();
    for ($cpt = 0; $ligne = $pdosResultatModifier->fetch(); $cpt++) {
        $arrDetailsListe[$cpt]['id_liste'] = $ligne['id_liste'];
        $arrDetailsListe[$cpt]['nom_liste'] = $ligne['nom_liste'];
        $arrDetailsListe[$cpt]['id_couleur'] = $ligne['id_couleur'];
    }
    $pdosResultatModifier->closeCursor();
}

if ($strCode == 'nouveau' || $strCode == 'modifier') {
    $strRequeteNouveau = "SELECT id_couleur, nom_couleur_fr, hexadecimale
    FROM t_couleur
    ORDER BY nom_couleur_fr";
    $pdosResultat = $pdoConnexion->query($strRequeteNouveau);

    $arrNouveau = array();
    for ($cpt = 0; $ligne = $pdosResultat->fetch(); $cpt++) {
        $arrNouveau[$cpt]['id_couleur'] = $ligne['id_couleur'];
        $arrNouveau[$cpt]['nom_couleur_fr'] = $ligne['nom_couleur_fr'];
        $arrNouveau[$cpt]['hexadecimale'] = $ligne['hexadecimale'];
    }
    $pdosResultat->closeCursor();
}

if ($strCode == 'ajouter') {
    $arrDetailsListe = array();
    $arrDetailsListe[0]['nom_liste'] = $_GET['nom_liste'];
    $arrDetailsListe[0]['id_couleur'] = (int)$_GET['id_couleur'];
    $arrDetailsListe[0]['id_utilisateur'] = 1;

    $strRequeteDonneesListe = "INSERT INTO t_liste " .
    "(nom_liste, id_couleur, id_utilisateur) " .
    "VALUES ('" .
    $arrDetailsListe[0]["nom_liste"] . "'," .
    $arrDetailsListe[0]["id_couleur"] . "," .
    $arrDetailsListe[0]["id_utilisateur"] . ")";

    $pdosRequeteDonneesListe = $pdoConnexion->query($strRequeteDonneesListe);
    $pdosRequeteDonneesListe->closeCursor();
}

if ($strCode == 'enregistrer') {
    $arrDetailsListe = array();
    $arrDetailsListe[0]['nom_liste'] = $_GET['nom_liste'];
    $arrDetailsListe[0]['id_couleur'] = (int)$_GET['id_couleur'];

    $strRequeteModificationListe = "UPDATE t_liste SET
    nom_liste = '" .
    $arrDetailsListe[0]['nom_liste'] . "',
    id_couleur = " .
    $arrDetailsListe[0]['id_couleur'] . "
    WHERE id_liste = " . $intIdListe;

    $pdosRequeteModificationListe = $pdoConnexion->query($strRequeteModificationListe);
    $pdosRequeteModificationListe->closeCursor();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if($strCode == 'nouveau') {echo '<title>Ajouter une nouvelle liste</title>';} ?>
    <?php echo '<link rel="stylesheet" href=" ' . $niveau . 'assets/css/styles.css' .' ">'; ?>
</head>
<body>
    <header>
        <nav>
            <ul class="nav_principale">
                <?php echo '<li class="item__nav-principale"><a class="logo" href="' . $niveau . 'index.php">GET IT DONE</a></li>';?>
                <?php echo '<li class="item__nav-principale"><a class="lien_nav" href="' . $niveau . 'index.php">Accueil</a></li>';?>
                <li class="icon_nav"><img style="display: block; width: 1.5rem;" src="../assets/images/bell.png"></li>
                <li class="icon_nav"><img style="display: block; width: 1.5rem;" src="../assets/images/user.png"></li>
            </ul>
        </nav>
    </header>
    <main>
    <?php if ($strCode == 'nouveau') { echo '<form action="tache.php" method="GET">';
        echo '<a href="'. $niveau .'index.php">Annuler</a><h1>Ajouter une nouvelle liste</h1><fieldset><ul><li><label for="nom_liste">Nom de la liste </label><input id="nom_liste" name="nom_liste" type="text" value="" required></li><li><p>Choisissez une couleur</p>';
        for ($cpt = 0; $cpt < count($arrNouveau); $cpt++) {
            echo '<div style="background-color: #' . $arrNouveau[$cpt]['hexadecimale'] . ';padding: 0.4rem; border-radius: 1rem; margin-bottom: 0.2rem;"><input type="radio" name="id_couleur" id="couleur_' . $arrNouveau[$cpt]['id_couleur'] . '"value="' . $arrNouveau[$cpt]['id_couleur'] . '" required>';
            echo '<label for="couleur_' . $arrNouveau[$cpt]['id_couleur'] . '">'. $arrNouveau[$cpt]['nom_couleur_fr'] . '</label></div>';}
              echo '</li><input type="submit" name="btn_ajouter" value="Ajouter"></fieldset></form>';
    }
    if ($strCode == 'ajouter'){ echo '<h1>Liste ajoutée!</h1><a href="'. $niveau .'index.php">Retourner dans la page des listes</a>';}
    if ($strCode == 'modifier') { echo '<a href="' . $niveau . 'index.php">Annuler</a>';
        echo '<h1>Modifier la liste</h1><form action="tache.php" method="GET"><input type="hidden" name="id_liste" value="' . $intIdListe . '"><fieldset>';
        echo '<label for="nom_liste">Nom de la liste</label><input type="text" id="nom_liste" name="nom_liste" value="' . $arrDetailsListe[0]['nom_liste'] .'" required>';
        echo '<p>Choisissez une couleur</p>';
        for ($cpt = 0; $cpt < count($arrNouveau); $cpt++) { echo '<div style="background-color: #' . $arrNouveau[$cpt]['hexadecimale'] .'; padding: 0.4rem; border-radius: 1rem; margin-bottom: 0.2rem;">';echo '<input type="radio" name="id_couleur" id="couleur_' . $arrNouveau[$cpt]['id_couleur'] . '" value="' . $arrNouveau[$cpt]['id_couleur'] . '" required>';
        echo '<label for="couleur_' . $arrNouveau[$cpt]['id_couleur'] . '">' . $arrNouveau[$cpt]['nom_couleur_fr'] . '</label></div>';
    }
    echo '<input type="submit" name="btn_enregistrer"value="Enregistrer"></fieldset></form>';
}
if ($strCode == 'enregistrer') {echo '<h1>Liste modifiée!</h1><a href="' . $niveau . 'index.php">Retourner dans la page des listes</a>';}
?>
    </main>
    <footer>
        <ul>
            <?php echo '<li class="item__nav-principale"><a class="logo" href="' . $niveau . 'index.php">GET IT DONE</a></li>';?>
            <small>Droits d'auteur © 2026 par Gustavo Daniel Zeve.</small>
        </ul>
    </footer>
</body>
</html>