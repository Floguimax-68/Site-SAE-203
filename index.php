<?php

/******************** ACCES AUX DONNEES *****************
  Se connecte à la base de données_produits magasin
  Entrée :
  Retour :
  [object] : Connexion vers la BDD magasin
 *******************************************************/

function connexionBDD() /* try/catch/die connexion a la BDD */
{
    try // Connexion à la base de données_produits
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
    $bdd = connexionBDD(); // Connexion à la base de données_produits
    $reponse = $bdd->query($requete); // Envoi de la requête SQL
    // Lecture de toutes les lignes de la réponse dans un tableau associatif
    $table = $reponse->fetchAll(PDO::FETCH_ASSOC);
    $bdd = null; // Fin de la connexion
    return $table; // Renvoi du tableau associatif
}



/*************Préparation des données_produitss******************
 *******************************************************/
function Données_produits()
{
    $requete = "SELECT types.nom AS types, annee AS Annee, reference, titre AS nom, description AS Description, prix AS Prix FROM produits INNER JOIN types ON produits.id_type=types.id_type";
    $produits = lectureBDD($requete);
    return $produits;
}
$resultat_produits = ''; /* initialisation de la variable resultat_produits */
$table = Données_produits();
foreach ($table as $ligne) { /* mise en page des données_produits dans la variable resultat_produits affiché dans la DIV page produits */
    $resultat_produits .= "<div class='produits " . $ligne['types'] . "'>";
    $resultat_produits .= "<div class=''><img src='img/reference/" . $ligne['reference'] . ".png' alt=''></div>";
    $resultat_produits .= "<div class='radius-produit'>";
    $resultat_produits .= "<div class='bord'>";
    $resultat_produits .= "<div class='nom police'>-- " . $ligne['nom'] . " --</div>";
    $resultat_produits .= "<div class='description police'>" . $ligne['Description'] . "</div>";
    $resultat_produits .= "<div class='annee police'>Année de sortie : " . $ligne['Annee'] . "</div>";
    $resultat_produits .= "</div>";
    $resultat_produits .= "</div>";
    $resultat_produits .= "<div class='grid_types types_mid police'>"; /* a voir ce que c'est ces classes la  */
    $resultat_produits .= "<div class='Prix police'>€" . $ligne['Prix'] . "</div>";
    $resultat_produits .= "<div class='types police'>" . $ligne['types'] . "</div>";
    $resultat_produits .= "</div>";
    $resultat_produits .= "<button class='commenter-btn police' data-reference='" . $ligne['reference'] . "'>Commenter " . $ligne['reference'] . "</button>";
    $resultat_produits .= "<div> <label><a class='none flex center aligne color police' href='commentaires.php?id=" . $ligne['reference'] . "'> Voir les commentaires de l'article</a></label></div>";
    $resultat_produits .= "</div>";
}

//   <!-- -------------------------------------------------------------------------------------------->
//         <!-- ----------------------------------------LE TEST -------------------------------------------->
//         <!-- -------------------------------------------------------------------------------------------->
$bdd = new PDO('mysql:host=localhost;dbname=e2403223;charset=utf8', 'e2403223', '171024'); // Connexion à la base de données_produits

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['envoyer'])) { // Traitement du formulaire si soumis
    $nom = $_POST['nom']; /* récupération dela valeur mise dans le formulaire dans le champs nom */
    $prenom = $_POST['prenom'];/* récupération dela valeur mise dans le formulaire dans le champs prénom */
    $age = $_POST['age'];/* récupération dela valeur mise dans le formulaire dans le champs age */
    $commentaire = $_POST['commentaire'];/* récupération dela valeur mise dans le formulaire dans le champs commentaire */
    $note = $_POST['note'];/* récupération dela valeur mise dans le formulaire dans le champs nnote (0;5)om */
    $reference = $_POST['reference'];/* récupération de la valeur mise dans le formulaire dans le champs reference */
    $verification_doublon_clients = $bdd->prepare("SELECT id_client FROM clients WHERE nom = ? AND prenom = ? AND age = ?");  // Vérifier si le client existe déjà
    $verification_doublon_clients->execute([$nom, $prenom, $age]);
    $client = $verification_doublon_clients->fetch();

    if ($client) {
        $id_client = $client['id_client'];    } else {
        $insertClient = $bdd->prepare("INSERT INTO clients (nom, prenom, age) VALUES (?, ?, ?)");
        $insertClient->execute([$nom, $prenom, $age]);
        $id_client = $bdd->lastInsertId();
    }

    // Insertion du commentaire
    $insertComm = $bdd->prepare("INSERT INTO commentaires (id_client, commentaire, note, reference) VALUES (?, ?, ?, ?)");
    $insertComm->execute([$id_client, $commentaire, $note, $reference]);
}
?>

<!-- -------------------------------------------------------------------------------------------->
<!-- ----------------------------------------LE TEST -------------------------------------------->
<!-- -------------------------------------------------------------------------------------------->



<!DOCTYPE html>
<html lang="fr"> <!-- FRANCAIS -->

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forum Stupermarché</title>
    <link rel="stylesheet" href="styles NFC/style.css">
    <link rel="stylesheet" type="text/css" href="//fonts.googleapis.com/css?family=Rubik+Bubbles" />

</head>

<body>
    <div class="fixe">
        <div><a href="https://www.snapchat.com/add/seiller_f20?share_id=r4_lc7PqvPQ&locale=fr-FR" target="_blank"><img
                    src="/img/chat.png" alt="snap"></a></div>
        <div><a href="https://www.instagram.com/florian6._.8/profilecard/?igsh=MXM5dTlvenI5NGM4eg=="
                target="_blank"><img src="/img/instagram.png" alt="instagram"></a></div>
        <div><a href="https://www.linkedin.com/in/florian-seiller"
                target="_blank"><img src="/img/linkedin.png" alt="linkedin"></a></div>
        <div><a href="https://www.tiktok.com/@frkflorianfrk?_t=8rkKWvGSiYg&_r=1" target="_blank"><img
                    src="/img/tiktok.png" alt="tiktok"></a></div>
    </div>


    <header>
        <div class="menutxt police">
            <div>Menu</div>
        </div>
        <div class="logo flex center">
            <a href="index.php"><img src="img/logostup.png" alt="Logo stupermarché"></a>
        </div>
        <div class="flex head-icon">
            <div class="flex aligne">
                <img class="filtre" src="img/SVG/filter_filters_funnel_list_navigation_sort_sorting_icon_123212.svg"
                    alt="filtrer">
                <div class="police">FILTRER</div>
                <!-- <div class="tri_on">tri PAR ASC</div> -->
                <!-- <div class="tri_off">tri PAR ASC</div> -->
            </div>
        </div>
    </header>

    <main>
        <!-- -------------------------------------------------------------------------------------------->
        <!-- ----------------------------------------LE MENU -------------------------------------------->
        <!-- -------------------------------------------------------------------------------------------->
        <div class="menu police">
            <div class="burger">
                <div></div>
                <div></div>
                <div></div>
            </div>
            <h2><a class="none" href="index.php">Acceuil</a></h2>
            <h2>Musique :</h2>
            <ul class="categories">
                <li><a class="none" href=""> <input type="checkbox" name="CD" id="CD">
                        <label for="CD">CD</label></a></li> <!-- JAVA CD -->
                <li><a class="none" href=""><input type="checkbox" name="DVD" id="DVD">
                        <label for="DVD">DVD</label></a></li> <!-- JAVA DVD -->
                <li><a class="none" href=""><input type="checkbox" name="Vinyle" id="Vinyle">
                        <label for="Vinyles">Vinyles</label></a></li> <!-- JAVA Vinyles -->
                <li><a class="none" href=""><input type="checkbox" name="Pack" id="Pack">
                        <label for="PACKS">PACKS</label></a></li> <!--  JAVA DVD -->
            </ul>
            <h2> <input type="checkbox" name="Goodies" id="Goodies">
                <label for="Goodies">Goodies :<br> Pull / Tshirt / Autres</label>
            </h2>
        </div>
        <!------------------------------------------------------------------------------------------------>
        <!-------------------------------------FIN DU MENU------------------------------------------------>
        <!------------------------------------------------------------------------------------------------>

        <!------------------------------------------------------------------------------------------------>
        <!-------------------------------------Début DU Popup commentaire--------------------------------->
        <!------------------------------------------------------------------------------------------------>

        <div class="quitter_le_form" id="quitter_le_form" onclick="quitter_Form()"></div>

        <div class="popup" id="formPopup">
            <form class='form_commentaire' method="post" action="">
                <div class="form_nom">
                    <label>Nom :</label>
                </div>
                <input type="text" name="nom" required>
                <div class="form_prenom">
                    <label>Prénom :</label>
                </div>
                <input type="text" name="prenom" required>
                <div class="form_age">
                    <label>Âge (16+) :</label>
                </div>
                <input type="number" name="age" min="16" max="99" required>
                <input type="hidden" name="reference" id="refProduit"> <!-- hiden car le client ou le commentateur ne peux pas le mo=difier -->
                <div class="form_commentaire">
                    <label>Commentaire :</label>
                </div>
                <textarea name="commentaire" maxlength="3000" required></textarea>
                <div class="form_note">
                    <label>Note (0 à 5) :</label>
                </div>
                <input type="number" name="note" min="0" max="5" required>
                <br><br> <!-- Je sais c'est pas ouf les balises <br> :( -->
                <button type="submit" name="envoyer">Envoyer</button>
            </form>
        </div>

        <!------------------------------------------------------------------------------------------------>
        <!-------------------------------------FIN DU Popup----------------------------------------------->
        <!------------------------------------------------------------------------------------------------>

        <!-- --------------------------------------------------------------------------------------------->
        <!---------------------------------------La Mainpage---------------------------------------------->
        <!-- ---- ---------------------------------------------------------------------------------------->
        <div class="mainpage">
            <div class="stup">
                <img class="radius-image" src="img/stup-photo.jpg" alt="Stupeflip bleu">
            </div>
            <div class="ESP">
                <p class="police">Le Forum plus bas !!!</p>
            </div>
            <div class="plus"><a href="#page-produit">
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24" fill="none"
                            stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="arcs">
                            <path d="M15 18l-6-6 6-6" />
                        </svg>
                    </div>
                </a>
            </div>
        </div>
        <!------------------------------------------------------------------------------------------------>
        <!----------------------------------FIN DE LA MAINPAGE-------------------------------------------->
        <!------------------------------------------------------------------------------------------------>

        <!------------------------------------------------------------------------------------------------>
        <!---------------------------------page produit--------------------------------------------------->
        <!------------------------------------------------------------------------------------------------>
        <div class="page-produit" id="page-produit">
            <?= $resultat_produits ?>
        </div>
        <!----------------------------------------------------------------------------------------------->
        <!---------------------------------FIN page produit---------------------------------------------->
        <!----------------------------------------------------------------------------------------------->
    </main>

    <footer>

    </footer>

    <!-- -------Liens vers les scripts JS --------->
    <script src="/js_SAE203/script.js"></script>
    <!-- ------------------------------------------>
</body>

</html>