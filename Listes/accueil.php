<?php
$niveau = '../';
if (isset($_GET['id_utilisateur'])) {
    $strIDUtilisateur = $_GET["id_utilisateur"];
} else {
    $strIDUtilisateur = "1";
}

$strFicherTexte = file_get_contents($niveau . 'js/objJSONMessages.json');
$jsonMessagesErreur = json_decode($strFicherTexte);

$strMessage = "";

if (isset($_GET["message"])) {
    if ($_GET["message"] == "modifier") {
        $strMessage = $jsonMessagesErreur->{"retroactions"}->{"liste"}->{"modifier"};
    }

    if ($_GET["message"] == "ajouter") {
        $strMessage = $jsonMessagesErreur->{"retroactions"}->{"liste"}->{"ajouter"};
    }

    if ($_GET["message"] == "suppression") {
        $strMessage = $jsonMessagesErreur->{"retroactions"}->{"liste"}->{"supprimer"};
    }
}

include($niveau . 'inc/config.inc.php');

$strCodeOperation = "";

if (isset($_GET['btn_suppression'])) {
    $strCodeOperation = "suppression";
    $idListe = $_GET['id_liste'];
}

if ($strCodeOperation == "suppression") {
    $strRequete = "DELETE FROM t_liste WHERE id_liste = :id";
    $pdosResultat = $pdoConnexion->prepare($strRequete);
    $pdosResultat->bindValue(":id", $idListe);
    $pdosResultat->execute();
    header("Location: " . $niveau . "Listes/accueil.php?message=suppression");
    exit();
}

$strRequeteListes = 'SELECT (SELECT COUNT(*) FROM t_item WHERE id_liste = t_liste.id_liste) AS nbItems, t_liste.id_liste, nom_liste, hexadecimale FROM t_liste INNER JOIN t_couleur ON t_liste.id_couleur = t_couleur.id_couleur WHERE id_utilisateur = :id ORDER BY id_liste';

$pdosResultat = $pdoConnexion->prepare($strRequeteListes);
$pdosResultat->bindValue(":id", $strIDUtilisateur);
$pdosResultat->execute();

$arrListes = array();
for ($cptListe = 0; $ligneListes = $pdosResultat->fetch(); $cptListe++) {
    $arrListes[$cptListe]['id_liste'] = $ligneListes['id_liste'];
    $arrListes[$cptListe]['nom_liste'] = $ligneListes['nom_liste'];
    $arrListes[$cptListe]['hexadecimale'] = $ligneListes['hexadecimale'];
    $arrListes[$cptListe]['nbItems'] = $ligneListes['nbItems'];
}

$pdosResultat->closeCursor();

$strRequeteItems = 'SELECT t_item.*, hexadecimale FROM t_item INNER JOIN t_liste ON t_item.id_liste = t_liste.id_liste INNER JOIN t_couleur ON t_liste.id_couleur = t_couleur.id_couleur WHERE t_item.echeance IS NOT NULL AND t_item.est_complete = 0 ORDER BY t_item.echeance LIMIT 3';
$pdosResultatItems = $pdoConnexion->query($strRequeteItems);

$arrItemsUrgent = array();
for ($cptItems = 0; $ligneItems = $pdosResultatItems->fetch(); $cptItems++) {
    $arrItemsUrgent[$cptItems]['item'] = $ligneItems['item'];
    $arrItemsUrgent[$cptItems]['echeance'] = $ligneItems['echeance'];
    $arrItemsUrgent[$cptItems]['hexadecimale'] = $ligneItems['hexadecimale'];
}

$pdosResultatItems->closeCursor();

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta http-equiv="Content-Type" content="text/html" charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <link rel="stylesheet" href="<?php echo $niveau ?>css/style.css">
    <link rel="stylesheet" href="<?php echo $niveau ?>css/accueil.css">
    <script defer src="<?php echo $niveau ?>js/app.js"></script>
    <title>Organisateur - Accueil</title>
    <?php include($niveau . 'inc/fragments/head_links.php'); ?>
</head>

<body>
    <?php include($niveau . 'inc/fragments/navigation.php'); ?>
    <div class="body-liste">
        <h2 class="titre-urgent">Urgent!</h2>
        <ul class="liste_urgent">
            <?php for ($intCptUrgent = 0; $intCptUrgent < count($arrItemsUrgent); $intCptUrgent++) { ?>
                <li class="liste_urgent-item">
                    <?php echo $arrItemsUrgent[$intCptUrgent]['item'] . " " . $arrItemsUrgent[$intCptUrgent]['echeance'] . " " . $arrItemsUrgent[$intCptUrgent]['hexadecimale']; ?>
                </li>
            <?php } ?>
        </ul>

        <h2 class="titre-liste">Listes</h2>

        <p class="message"><?php echo $strMessage ?></p>
        <dialog id="confirmDialog" class="modal-confirm" aria-labelledby="dialogTitle" aria-describedby="dialogDesc">
            <div class="modal-content">
                <div class="modal-header">
                    <span aria-hidden="true" style="font-size: 1.5rem;">⚠️</span>
                    <h2 id="dialogTitle">Confirmer la suppression</h2>
                </div>

                <p id="dialogDesc" class="modal-body">
                    Êtes-vous sûr de vouloir supprimer cet élément ? Cette action est irréversible.
                </p>

                <div class="modal-footer">
                    <button type="button" class="annuler" id="cancelBtn" class="btn">Annuler</button>
                    <form action="" method="GET">
                        <input type="hidden" name="id_liste" id="idListeSuppression" value="">
                        <button type="submit" class="supprimer" id="confirmBtn" class="btn btn-danger" name="btn_suppression" value="">Supprimer définitivement</button>
                    </form>
                </div>
            </div>
        </dialog>

        <a href="Maj/liste.php?btn_nouveau=Nouveau" class="lien-ajout">Ajouter une liste</a>
        <?php for ($intCpt = 0; $intCpt < count($arrListes); $intCpt++) { ?>
            <div class="grid-liste">
                <ul class="liste">
                    <li class="liste-item">
                        <a class="nom_liste" href="liste/liste.php?idListe=<?php echo $arrListes[$intCpt]['id_liste']; ?>"><?php echo $arrListes[$intCpt]['nom_liste'] ?></a>
                        <p class="nbitem"> Nombre d'item(s) dans la liste: <?php echo $arrListes[$intCpt]['nbItems']; ?></p>
                    </li>
                    <li class="liste-item">
                        <a class="editer" href="Maj/liste.php?idListe=<?php echo $arrListes[$intCpt]['id_liste']; ?>">Éditer la liste</a>
                            <button type="button" class="btn btn-danger btn-open-modal" name="btn_danger" data-item-name="<?php echo $arrListes[$intCpt]['nom_liste']; ?>" data-id="<?php echo $arrListes[$intCpt]['id_liste'] ?>" value="">Supprimer</button>
                    </li>
                </ul>
                <hr class="ligne-couleur" style="border: 2px solid #<?php echo $arrListes[$intCpt]['hexadecimale'] ?>;">
            </div>
        <?php } ?>
    </div>
    <?php include($niveau . 'inc/fragments/balises_script.php'); ?>
    <footer class="footer">
        <p>Copyright ©</p>
        <p>Gabriel Lavictoire 2026</p>
    </footer>
</body>

</html>