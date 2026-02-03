document.querySelector(".burger").addEventListener("click", ouvrir);
//document.querySelector(".truc").addEventListener("click", ouvrir);

function ouvrir() {
    document.querySelector("body").classList.toggle("ouvrir");
}


// Sélectionne tous les inputs (checkbox) et ajoute un écouteur d'événement "change" pour chaque case à cocher
document.querySelectorAll("input").forEach(input => {
    input.addEventListener("change", Tri_categories); // Appelle la fonction "Tri_categories" à chaque changement (coché/décoché)
});

function Tri_categories() {
    // Sélectionne tous les produits affichés sur la page
    const produits = document.querySelectorAll(".page-produit .produits");

    // Récupère les catégories cochées (checkbox activées)
    const categoriesActives = Array.from(document.querySelectorAll("input:checked")) // Récupère les checkboxes cochées
        .map(input => input.name); // Stocke leurs "name" (ex: "CD", "DVD", "Vinyle", etc.)

    // Boucle sur chaque produit pour décider s'il doit être affiché ou non
    produits.forEach(produit => {
        // Vérifie si le produit appartient à une des catégories cochées
        if (categoriesActives.length === 0 || categoriesActives.includes(produit.classList[1])) {
            produit.style.display = "block"; // Affiche le produit s'il correspond à une catégorie sélectionnée
        } else {
            produit.style.display = "none"; // Cache les autres produits qui ne sont pas sélectionnés
        }
    });
}

// Fonction qui affiche le formulaire
function Montrer_Form() {
    document.getElementById('formPopup').style.display = 'block';
    document.getElementById('quitter_le_form').style.display = 'block';
}

// Fonction qui cache le formulaire
function quitter_Form() {
    document.getElementById('formPopup').style.display = 'none';
    document.getElementById('quitter_le_form').style.display = 'none';
}

// Attache les événements aux boutons de commentaire
    document.querySelectorAll('.commenter-btn').forEach(button => {
        button.addEventListener('click', () => {
            const ref = button.dataset.reference;
            document.getElementById('refProduit').value = ref;
            Montrer_Form();
        });
    });
