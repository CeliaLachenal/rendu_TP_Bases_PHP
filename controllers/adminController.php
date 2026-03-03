<?php 
 /*  session_start();

  //je vérifie si l'utilisateur est connecté : si il ne l'est pas  je le redirige sur la page login.php
  //Après la redirection j'ajoute exit afin de stopper le reste du script
  if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
  }

  //require_once me permet d'inclure les fonctions de mon CRUD
  require_once 'models/articlesModel.php';

  
  //Traitement du formulaire :
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
      //je dois convertir mon image en données binaires avec file_get_contents pour qu'elle soit comprise et traitées comme il faut
      $image = file_get_contents($_FILES['name']['tmp_name']);
      $title = $_POST['title'];
      $description = $_POST['description'];
      $price = $_POST['price'];

      //j'appelle ma fonction addProduct définie dans le fichier articlesModel.php
      addProduct($image, $title, $description, $price);

      //je redirige pour eviter de soumettre de nouveau le formulaire si on refresh la page
      header('Location: admin.php');
      exit;
    }
   */
  ?>

