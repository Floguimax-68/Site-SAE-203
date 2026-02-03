<?php

/******************** ACCES AUX DONNEES *****************
  Se connecte à la base de données_comm magasin
  Entrée :
  Retour :
  [object] : Connexion vers la BDD magasin
 *******************************************************/

function connexionBDD() /* try/catch/die connexion a la BDD */
{
    try // Connexion à la base de données_comm MySql avec gestion des erreurs
    {
        $options = array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8");
        $database = new PDO('mysql:host=localhost;dbname=e2403223', 'e2403223', '171024', $options);
    } catch (Exception $err) {
        die('Erreur connexion MySQL : ' . $err->getMessage());
    }
    return $database;
}


/**************Lecture de la BDD*************************
  Exécute une requête de type SELECT et retourne la réponse dans un tableau associatif
  Entrée :
  requete [string] : Requête SELECT à exécuter
  Retour :
  [array] : Tableau associatif contenant la réponse
 *******************************************************/
function lectureBDD($requete)
{
    $bdd = connexionBDD(); // Connexion à la base de données_comm
    $reponse = $bdd->query($requete); // Envoi de la requête SQL
    // Lecture de toutes les lignes de la réponse dans un tableau associatif
    $table = $reponse->fetchAll(PDO::FETCH_ASSOC);
    $bdd = null; // Fin de la connexion
    return $table; // Renvoi du tableau associatif
}



/*************Préparation des données_comms******************
 *******************************************************/



function Données_comm()
{
    if (isset($_GET['id'])) {
        $id_reference = $_GET['id'];
    } else {
        $id_reference = "";
    }
    $requete = "SELECT clients.nom, clients.prenom, produits.reference, age, commentaire 
            FROM clients 
            INNER JOIN commentaires ON commentaires.id_client = clients.id_client 
            INNER JOIN produits ON commentaires.reference = produits.reference 
            WHERE produits.reference = '$id_reference'";
    $produits = lectureBDD($requete);
    return $produits;
}
$resultat_commentaires = ''; /* initialisation de la variable resultat_commentaires */
$indications = ''; /* initialisation de la variable indications */
$table = Données_comm();
foreach ($table as $ligne) { /* mise en page des données_comm dans la variable resultat_commentaires affiché dans la DIV page produits */
    $resultat_commentaires .= "<div class='police Affichage_comm'>";
    $resultat_commentaires .= "<div class='police Commentaires'><div class='large'>Commentaire de : " . $ligne['nom'] . " " . $ligne['prenom'] . " " . "(" . $ligne['age'] . " ans)</div><br>";
    $resultat_commentaires .= "Article n°" . $ligne['reference'] . "<br>";
    $resultat_commentaires .= $ligne['commentaire'];
    $resultat_commentaires .= "</div>";
    $resultat_commentaires .= "</div>";
}

function Données_produits()
{
    if (isset($_GET['id'])) {
        $id_reference = $_GET['id'];
    } else {
        $id_reference = "";
    }
    $requete = "SELECT types.nom AS types, annee AS Annee, reference, titre AS nom, description AS Description, prix AS Prix 
    FROM produits 
    INNER JOIN types ON produits.id_type=types.id_type
    WHERE produits.reference = '$id_reference'";
    $produits = lectureBDD($requete);
    return $produits;
}
$indications = ''; /* initialisation de la variable indications$indications */
$table = Données_produits();
foreach ($table as $ligne) { /* mise en page des données_produits dans la variable indications$indications affiché dans la DIV page produits */
    $indications .= "<div class='police '><H1>Voici les commentaires de l'article " . $ligne['reference'] . "</H1></div>";
    $indications .= "<div class='view_comm " . $ligne['types'] . "'>";
    $indications .= "<div class='img_comm'><img src='img/reference/" . $ligne['reference'] . ".png' alt=''></div>";
    $indications .= "<div class='radius-produit'>";
    $indications .= "<div class='nom police'>-- " . $ligne['nom'] . " --</div>";
    $indications .= "<div class='description police'>" . $ligne['Description'] . "</div>";
    $indications .= "<div class='annee police'>Année de sortie : " . $ligne['Annee'] . "</div>";
    $indications .= "</div>";
    $indications .= "</div>";
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vue commentaires</title>
    <link rel="stylesheet" href="styles NFC/style.css">
    <link rel="stylesheet" type="text/css" href="//fonts.googleapis.com/css?family=Rubik+Bubbles" />
</head>

<body>
    <header>
        <div>

        </div>
        <div class="logo">
            <a href="index.php"><img src="img/logostup.png" alt="Logo stupermarché"></a>
        </div>
        <div class="flex head-icon">
            <div>

                <div></div>
            </div>
        </div>
    </header>
    <main>
        <div class="resultat_Commentaires">
            <?php echo $indications ?>
            <br>
           <div class='gap_comm'> <?php echo $resultat_commentaires ?> </div>
        </div>
    </main>
    <footer>

    </footer>
</body>

</html>