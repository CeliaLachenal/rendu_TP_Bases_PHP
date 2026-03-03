<?php
session_start();

//require_once me permet d'inclure les fonctions de mon CRUD
require_once 'models/articlesModel.php';

//Etape 1 : traitement du bouton supprimer : permet de supprimer un produit
if (isset($_POST['id_to_delete'])) {
  $id = $_POST['id_to_delete'];
  deleteProduct($id);
  header('Location: admin.php');
  exit;
}


//Etape 2 :traitement du boutton modifier afin que les modifications soient enregistrées en BDD

if (isset($_POST['id_to_update'])) {
  $id = $_POST['id_to_update'];
  $title = $_POST['productTitle'];
  $description = $_POST['ProductDescription'];
  $price = $_POST['productPrice'];
  $image = file_get_contents($_FILES['productImg']['tmp_name']);

  updateProduct($id, $image, $title, $description, $price);
  header('Location: admin.php');
  exit;
}


//Etape 3 : Traitement du formulaire d'ajout de produits
if (isset($_POST['ProductDescription'])) {
  //pour m'aider à debug :
  ini_set('display_errors', 1);
  error_reporting(E_ALL);
  var_dump($_POST);
  var_dump($_FILES);
  //je dois convertir mon image en données binaires avec file_get_contents pour qu'elle soit comprise et traitées comme il faut
  $image = file_get_contents($_FILES['productImg']['tmp_name']);
  $title = $_POST['productTitle'];
  $description = $_POST['ProductDescription'];
  $price = $_POST['productPrice'];

  //j'appelle ma fonction addProduct définie dans le fichier articlesModel.php
  addProduct($image, $title, $description, $price);

  //je redirige pour eviter de soumettre de nouveau le formulaire si on refresh la page
  header('Location: admin.php');
  exit;
}

//Etape 4 : ajout du formulaire de modification si on a cliqué sur modifier 
$productToEdit = null;
if (isset($_POST['id_to_edit'])) {
    $productToEdit = getProductById($_POST['id_to_edit']);
}

//Etape 5 :traitement du bouton modifier 
if (isset($_POST['id_to_edit'])) {
  $id = $_POST['id_to_edit'];
  $productToEdit = getProductById($id);
}

include("templates/header.phtml");
?>

<section>
  <h1>Gestion de la boutique de PHP</h1>
  <div class="formUpdate">

  <!-- formulaire de modifications prérempli si un produit est en cours de modification : -->
  <?php if (isset($productToEdit)) : ?>
    <form class="updateForm" method="POST" action="admin.php" enctype="multipart/form-data">
      <input type="hidden" name="id_to_update" value="<?= $productToEdit['ID_Product'] ?>">
      <input type="text" name="productTitle" value="<?= htmlspecialchars($productToEdit['productTitle']) ?>">
      <textarea name="ProductDescription"><?= htmlspecialchars($productToEdit['ProductDescription']) ?></textarea>
      <input type="text" name="productPrice" value="<?= htmlspecialchars($productToEdit['productPrice']) ?>">
      <input type="file" name="productImg">
      <button type="submit">Enregistrer</button>
    </form>
  <?php endif; ?>

</div>
  <h2>Ajouter un article</h2>
  <form class="addForm" action="admin.php" method="post" enctype="multipart/form-data">

    <dl>
      <div class="infosArticle">
        <dt><label for='productImg'>Sélectionnez l'image de l'article :</label></dt>
        <dd><input type='file' name="productImg" required></dd>

        <dt><label for='productTitle'>Titre de l'article :</label></dt>
        <dd><input type='text' name='productTitle' required></dd>

        <dt><label for='ProductDescription'>Description de l'article :</label></dt>
        <dd><textarea name='ProductDescription' required></textarea></dd>

        <dt><label for='productPrice'>Prix de l'article : </label></dt>
        <dd><input type='text' name='productPrice' required></dd>
      </div>
    </dl>

    <button type="submit" class="buttonAddProduct">Ajouter</button>

  </form>

  <h2>Liste des articles</h2>
</section>


<div class="updateOrDeleteProducts">

  <?php
  $products = getAllProduct();

  foreach ($products as $product) {

    echo '<div class="gestion card">';
    echo '<img src="data:image/jpeg;base64,' . base64_encode($product['productImg']) . '" width="200">';
    echo '<h3>' . htmlspecialchars($product['productTitle']) . '</h3>';
    echo '<p>' . htmlspecialchars($product['ProductDescription']) . '</p>';
    echo '<p>' . htmlspecialchars($product['productPrice']) . ' €</p>';

    //bouton modifier
    echo '<form id="buttonUpdateForm" method="POST" action="admin.php">
    <input type="hidden" name="id_to_edit" value="' . $product['ID_Product'] . '">
    <button type="submit" class="updateButton">Modifier</button>
    </form>';

    //bouton supprimer : l'input type hidden permet d'envoyer l'ID sans que l'utilisateur puisse le voir
    echo '<form id="buttonDeleteForm" method="POST" action="admin.php">
    <input type="hidden" name="id_to_delete" value="' . $product['ID_Product'] . '">
    <button type="submit" class="deleteButton">Supprimer</button>
    </form>';
    echo '</div>';
  }

  ?>

  <?php include("templates/footer.phtml"); ?>

  