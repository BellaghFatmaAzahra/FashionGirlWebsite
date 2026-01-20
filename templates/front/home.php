<?php


$racine_path = '../';

// Inclure le modèle de catégorie
require($racine_path . 'model/Categorie.php');

use bd\Categorie;

// Création d'un objet Catégorie BD
$categorieBD = new Categorie();
$categories = $categorieBD->listeCategories();

include($racine_path . "templates/front/header.php");
?>
<link rel="stylesheet" href="css/style.css">
<style>
    .girl-image {
        max-width: 24%;
        /* 4 images tiennent sur une ligne */
        height: auto;
    }
</style>

<body>

    <!-- Section avec les images -->
    <section class="text-with-images">
        <div class="row">
            <!-- Colonne gauche -->
            <div class="col-12 col-md-6 d-flex flex-wrap justify-content-between" style="">
                <img src="templates/front/images/Capture_d_écran_20-2-2025_5752_fr.shein.com-removebg-preview.png"
                    alt="Fille à gauche 1" class="girl-image">
                <img src="templates/front/images/Capture_d_écran_20-2-2025_55146_fr.shein.com-removebg-preview.png"
                    alt="Fille à gauche 2" class="girl-image">
                <img src="templates/front/images/Capture_d_écran_20-2-2025_55458_fr.shein.com-removebg-preview.png"
                    alt="Fille à gauche 3" class="girl-image">
                <img src="templates/front/images/Capture_d_écran_20-2-2025_6142_fr.shein.com-removebg-preview.png"
                    alt="Fille à gauche 4" class="girl-image">
            </div>

            <!-- Colonne droite -->
            <div class="col-12 col-md-6 d-flex flex-wrap justify-content-between">
                <img src="templates/front/images/Capture_d_écran_20-2-2025_5324_fr.shein.com-removebg-preview.png"
                    alt="Fille à droite 1" class="girl-image">
                <img src="templates/front/images/pp.png" alt="Fille à droite 2" class="girl-image">
                <img src="templates/front/images/Capture_d_écran_20-2-2025_54639_fr.shein.com-removebg-preview.png"
                    alt="Fille à droite 3" class="girl-image">
                <img src="templates/front/images/Capture_d_écran_20-2-2025_6439_fr.shein.com-removebg-preview.png"
                    alt="Fille à droite 4" class="girl-image">
            </div>
        </div>
    </section>


    <!-- Bannière défilante -->
    <section class="scrolling-banner">
        <div class="scrolling-text">
            Livraison sous 24H, dans tous les départements, tissu d'origine, qualité prix imbatable! 🛍️
        </div>
    </section>

    <!-- Bouton "Shop Now" -->
    <div class="button-container">
        <a href="#categories" class="btn-shop">Shop Now</a>
    </div>

    <!-- Section d'introduction -->
    <section class="welcome-section">
        <div class="welcome-text">
            <h1>Bienvenue chez Sweety Girl Fashion !</h1>
            <p>🌸 Là où la mode rencontre la douceur 🌸</p>
            <p>Hey jolie Sweety ! 💕 Bienvenue dans ton univers girly et tendance, où chaque tenue est pensée pour
                révéler ta beauté naturelle. ✨</p>
            <p>🔥 Trop de love, trop de style, juste pour toi ! 🔥</p>
            <a href="control/FormulaireContact.php" class="shop-btn">Contactez nous</a>
        </div>

        <div class="image-container1">
            <img src="templates/front/images/Capture d’écran_20-2-2025_5522_fr.shein.com.jpeg" alt="Robe">
            <img src="templates/front/images/Capture d’écran_20-2-2025_5553_fr.shein.com.jpeg" alt="Jupe">
            <img src="templates/front/images/v.jpeg" alt="Autre article">
        </div>

    </section>

    <!-- Catégories -->
    <section id="categories" class="categories">
        <h2 class="section-title">Nos Catégories</h2>
        <div class="category-container">
            <!-- Catégorie Pulls -->
            <div class="category">
                <a href="<?= $racine_path ?>contol/Produit.php?categorie=Tops">
                    <img src="templates/front/images/H1.jpeg" alt="Tops" class="category-image">
                    <div class="category-info">
                        <h3>Tops</h3>
                        <p id="pulls-desc">Découvrez notre collection de pulls tendance pour toutes les occasions !</p>
                    </div>
                </a>
            </div>

            <!-- Catégorie Jupes -->
            <div class="category">
                <a href="contol/Produit.php?categorie=Jupes">
                    <img src="templates/front/images/J1.jpeg" alt="Jupes" class="category-image">
                    <div class="category-info">
                        <h3>Jupes</h3>
                        <p id="pulls-desc">Découvrez notre collection de pulls tendance pour toutes les occasions !</p>
                    </div>
                </a>
            </div>

            <!-- Catégorie Robes -->
            <div class="category">
                <a href="contol/Produit.php?categorie=Robes">
                    <img src="templates/front/images/R3.jpeg" alt="Robes" class="category-image">
                    <div class="category-info">
                        <h3>Robes</h3>
                        <p id="pulls-desc">Découvrez notre collection de pulls tendance pour toutes les occasions !</p>
                    </div>
                </a>
            </div>

            <!-- Catégorie Pantalons -->
            <div class="category">
                <a href="contol/Produit.php?categorie=Pantalons">
                    <img src="templates/front/images/P1.jpeg" alt="Pantalons" class="category-image">
                    <div class="category-info">
                        <h3>Pantalons</h3>
                        <p id="pulls-desc">Découvrez notre collection de pulls tendance pour toutes les occasions !</p>
                    </div>
                </a>
            </div>

            <!-- Catégorie Pulls -->
            <div class="category">
                <a href="contol/Produit.php?categorie=Ensembles">
                    <img src="templates/front/images/E3.jpeg" alt="Ensembles" class="category-image">
                    <div class="category-info">
                        <h3>Ensembles</h3>
                        <p id="pulls-desc">Découvrez notre collection de pulls tendance pour toutes les occasions !</p>
                    </div>
                </a>
            </div>

            <!-- Autre catégorie -->
            <div class="category">
                <a href="contol/Produit.php?categorie=Pyjamas">
                    <img src="templates/front/images/PY1.jpeg" alt="Pyjamas" class="category-image">
                    <div class="category-info">
                        <h3>Pyjamas</h3>
                        <p id="pulls-desc">Découvrez notre collection de pulls tendance pour toutes les occasions !</p>
                    </div>
                </a>
            </div>

            <!-- Catégorie Pulls -->
            <div class="category">
                <a href="contol/Produit.php?categorie=Maillots">
                    <img src="templates/front/images/M1.jpeg" alt="Maillots" class="category-image">
                    <div class="category-info">
                        <h3>Maillots</h3>
                        <p id="pulls-desc">Découvrez notre collection de pulls tendance pour toutes les occasions !</p>
                    </div>
                </a>
            </div>
        </div>
    </section>



    <!-- Section "Victime de son succès" sur 3 produits -->
    <section class="best-sellers">
        <h2 class="text-center">Victime de son succès 🚀</h2>
        <div class="best-sellers-container">
            <div class="product">
                <img src="templates/front/images/B2.jpeg" alt="Robe populaire">
                <p>Robe Élégante - Épuisé ❌</p>
            </div>
            <div class="product">
                <img src="templates/front/images/B45.jpeg" alt="Ensemble tendance">
                <p>Maillot - Épuisé ❌</p>
            </div>
            <div class="product">
                <img src="templates/front/images/B44.jpeg" alt="Pantalon stylé">
                <p>Pantalon Mode - Épuisé ❌</p>
            </div>
        </div>

    </section>

    <!-- Section des avis clients -->
    <section class="customer-reviews">
        <h2 class="text-center">Avis de nos clientes 💕</h2>
        <div class="review-container">
            <div class="review">
                <p>"Super qualité ! J'adore ma nouvelle robe, elle est juste parfaite 😍"</p>
                <span>- Clara M.</span>
            </div>
            <div class="review">
                <p>"Livraison rapide et service au top, merci Sweety Girl Fashion !"</p>
                <span>- Sophie L.</span>
            </div>
            <div class="review">
                <p>"Les ensembles sont magnifiques, je recommande à 100% !"</p>
                <span>- Emma R.</span>
            </div>
        </div>
    </section>




</body>

</html>