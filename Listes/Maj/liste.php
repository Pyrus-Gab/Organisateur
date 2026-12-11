<?php
$niveau = '../../';
include($niveau . 'inc/config.inc.php');

$strIdListe = "";
if (isset($_GET['idListe'])) {
    $strIdListe = $_GET["idListe"];
}

$strFicherTexte = file_get_contents($niveau . 'js/objJSONMessages.json');
$jsonMessagesErreur = json_decode($strFicherTexte);


$arrChampsErreur = array();

$arrMessagesErreur = array();
$arrMessagesErreur["nom_liste"] = "";;
$arrMessagesErreur["couleurs"] = "";

$strCodeOperation = "";

switch (true) {
    case isset($_GET['btn_modifier']);
        $strCodeOperation = "modifier";
        break;
    case isset($_GET['btn_nouveau']);
        $strCodeOperation = "nouveau";
        break;
    case isset($_GET['btn_ajouter']);
        $strCodeOperation = "ajouter";
        break;

    default:
        $strCodeOperation = "afficher";
}
$arrCouleur = array();
$strCodeErreur = "00000";
$strMessage = "";

if ($strCodeOperation == "nouveau") {
    $arrListes["id_liste"] = "";
    $arrListes["nom_liste"] = "";
}

if ($strCodeOperation == "afficher") {
    $strRequeteListes = 'SELECT id_liste, nom_liste, id_couleur FROM t_liste WHERE id_liste = :id ORDER BY nom_liste';

    $pdosResultat = $pdoConnexion->prepare($strRequeteListes);
    $pdosResultat->bindValue(":id", $strIdListe);
    $pdosResultat->execute();
    $arrListes = $pdosResultat->fetch();
    $pdosResultat->closeCursor();
}
$strRequeteCouleur = 'SELECT id_couleur, nom_couleur_fr, nom_couleur_en, hexadecimale FROM t_couleur';
$pdosResultatCouleur = $pdoConnexion->query($strRequeteCouleur);

for ($cptCouleur = 0; $ligneCouleur = $pdosResultatCouleur->fetch(); $cptCouleur++) {
    $arrCouleur[$cptCouleur]['id_couleur'] = $ligneCouleur['id_couleur'];
    $arrCouleur[$cptCouleur]['nom_couleur_fr'] = $ligneCouleur['nom_couleur_fr'];
    $arrCouleur[$cptCouleur]['nom_couleur_en'] = $ligneCouleur['nom_couleur_en'];
    $arrCouleur[$cptCouleur]['hexadecimale'] = $ligneCouleur['hexadecimale'];
}
$pdosResultatCouleur->closeCursor();


if ($strCodeOperation == "modifier" || $strCodeOperation == "ajouter") {

    $arrListes['nom_liste'] = $_GET['nom'];

    if (isset($_GET['couleur'])) {
        $intCouleurChoisie = $_GET['couleur'];
    } else {
        $intCouleurChoisie = "";
    }


    if ($strCodeOperation == "modifier") {

        if ($strCodeErreur != "-1") {
            $strRequeteUpdate = 'UPDATE t_liste SET nom_liste = :nom, id_couleur = :couleur WHERE id_liste = :id';


            $pdosResultat = $pdoConnexion->prepare($strRequeteUpdate);
            $pdosResultat->bindValue(":nom", $arrListes['nom_liste']);
            $pdosResultat->bindValue(":couleur", $intCouleurChoisie);
            $pdosResultat->bindValue(":id", $strIdListe);
            $pdosResultat->execute();
            $strCodeErreur = $pdosResultat->errorCode();
        }
    } else {

        if ($strCodeOperation == "ajouter") {
            $strRequeteListes = "INSERT INTO t_liste  " .
                "(nom_liste, id_couleur, id_utilisateur)" .
                " VALUES  (:nom, :couleur, :utilisateur)";
            $pdosResultat = $pdoConnexion->prepare($strRequeteListes);

            $pdosResultat->bindValue(':nom', $arrListes['nom_liste']);
            $pdosResultat->bindValue(':couleur', $intCouleurChoisie);
            $pdosResultat->bindValue(':utilisateur', 1);

            $pdosResultat->execute();
            $strCodeErreur = $pdosResultat->errorCode();
        }
    }
    if ($arrListes['nom_liste'] == "") {
        $strCodeErreur = "-1";
        array_push($arrChampsErreur, "nom_liste");
    }
    if ($intCouleurChoisie == '') {
        $strCodeErreur = "-1";
        array_push($arrChampsErreur, "couleurs");
    }
    if ($strCodeErreur == "00000") {
        if ($strCodeOperation == "modifier") {
            $strMessage = $jsonMessagesErreur->{"retroactions"}->{"liste"}->{"modifier"};
            header("Location: " . $niveau . "Listes/accueil.php?message=modifier");
        } else if ($strCodeOperation == "ajouter") {
            $strMessage = $jsonMessagesErreur->{"retroactions"}->{"liste"}->{"ajouter"};
            header("Location: " . $niveau . "Listes/accueil.php?message=ajouter");
        }
    } else {
        for ($cpt = 0; $cpt < count($arrChampsErreur); $cpt++) {
            $champ = $arrChampsErreur[$cpt];
            $arrMessagesErreur[$champ] = $jsonMessagesErreur->{$champ}->{"erreurs"}->{"vide"};
        }
    }
}

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta http-equiv="Content-Type" content="text/html" charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <link rel="stylesheet" href="<?php echo $niveau ?>css/maj.css">
    <title>Organisateur - <?php if ($strCodeOperation == "afficher") { ?> Modification <?php } else if ($strCodeOperation == "nouveau") { ?> Ajouter <?php } ?></title>
    <?php include($niveau . 'inc/fragments/head_links.php'); ?>
</head>

<body>
    <?php include($niveau . 'inc/fragments/navigation.php'); ?>
    <div class="body-champs">
        <h1 class="titre"><?php if ($strCodeOperation == "afficher") { ?> Modifier la liste <?php echo $arrListes['nom_liste'] ?> <?php } else if ($strCodeOperation == "nouveau") { ?> Ajouter une liste <?php } ?></h1>
        <form action="<?php echo $niveau ?>Listes/Maj/liste.php" method="GET">
            <?php if ($strCodeOperation == "afficher" || $strCodeOperation == "modifier" && $strCodeErreur == "-1" || $strCodeOperation == "nouveau" || $strCodeOperation == "ajouter" && $strCodeErreur == "-1") { ?>
                <input type="hidden" name="idListe" value="<?php echo $strIdListe; ?>">
                <label for="nom">Nom</label>
                <input type="text" name="nom" id="nom" value="<?php echo $arrListes['nom_liste']; ?>">
                <span><?php echo $arrMessagesErreur["nom_liste"]; ?></span>
                <br>
                <span><?php echo $arrMessagesErreur["couleurs"]; ?></span>

                <?php for ($intCptCouleur = 0; $intCptCouleur < count($arrCouleur); $intCptCouleur++) { ?>
                    <label for="<?php echo $arrCouleur[$intCptCouleur]['id_couleur']; ?>"><?php echo $arrCouleur[$intCptCouleur]['nom_couleur_fr'] ?></label>
                    <input type="radio" name="couleur" id="<?php echo $arrCouleur[$intCptCouleur]['id_couleur']; ?>" value="<?php echo $arrCouleur[$intCptCouleur]['id_couleur'] ?>">
                    <div class="boite-couleurs">
                        <hr class="ligne-couleur" style="border: 2px solid #<?php echo $arrCouleur[$intCptCouleur]['hexadecimale'] ?>;">
                    </div>
                <?php } ?>

                <?php if ($strCodeOperation == "afficher" || $strCodeOperation == "modifier") { ?>
                    <br>
                    <input class="modification" type="submit" name="btn_modifier" value="Modifier">
                    <br>
                    <a class="annulation" href="<?php echo $niveau ?>Listes/accueil.php">Annuler la modification</a>
                <?php } else { ?>
                    <br>
                    <input class="modification" type="submit" name="btn_ajouter" value="Ajouter">
                    <br>
                    <a class="annulation" href="<?php echo $niveau ?>Listes/accueil.php">Annuler l'ajout</a>
                <?php } ?>
            <?php } ?>
        </form>
    </div>


    <?php include($niveau . 'inc/fragments/balises_script.php'); ?>

</body>

</html>