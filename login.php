<?php
 session_start();
  require_once 'registration.php';

  //je vérifie si l'utilisateur est déjà connecté si c'est le cas jelui affiche qu'il est connecté et je le redirige
  if(isset($_SESSION['ID_User'])){
  header('Location:index.php');
  exit;
 
}

  //la variable $message me permet de récuppérer le message passé dans l'URL puis je l'affiche. Cela permet à l'utilisateur de savoir si sont inscription a bien fonctionné. 
$message= " ";
if (isset($_GET['message'])) {
    if ($_GET['message'] === 'inscription_ok') {
        $message = "Inscription réussie ! Vous pouvez vous connecter.";
    } elseif ($_GET['message'] === 'mail_existant') {
        $message = "Cet email est déjà utilisé.";
    } elseif ($_GET['message'] === 'connexion_echec') {
        $message = "Email ou mot de passe incorrect.";
    }
}

include("templates/header.phtml");
?>

<section id="formLogin">
  <h1>La boutique de PHP : Connectez-vous !</h1>

  <h2>Connexion</h2>
  <form action="registration.php" method="post" class="formLoginRegist">
    <dl>
      <div class="userInfos">
        <div class="label"><dt><label for='userMail'>Mail : </label></dt></div>
        <dd><input type='mail' name='userMail' required></dd>
      </div>

      <div class="userInfos">
        <div class="label"><dt><label for='userPassword'>Mot de passe : </label></dt></div>
        <dd><input type='password' name='userPassword' value="" required></dd>
      </div>
    </dl>

    <button type='submit' id="connexion_envoyer" name="connexion_envoyer" value="Se connecter">Se connecter</button>
  </form>

  <h2>Inscription</h2>
  <form id="inscription_form" action="registration.php" method="post" class="formLoginRegist">

    <dl>
      <div class="userInfos">
        <div class="label">
          <dt><label for='userFirstname'>Prénom : </label></dt>
        </div>
        <dd><input type='text' name='userFirstname' required></dd>
      </div>


      <div class="userInfos">
        <div class="label">
          <dt><label for='userName'>Nom : </label></dt>
        </div>
        <dd><input id="userName" type='text' name='userName' required></dd>
      </div>


      <div class="userInfos">
        <div class="label">
          <dt><label for='userMail'>Mail : </label></dt>
        </div>

        <dd><input type='mail' name='userMail' required></dd>
      </div>

      <div class="userInfos">
        <div class="label">
          <dt><label for='userPassword'>Mot de passe : </label></dt>
        </div>

        <dd><input type='password' name='userPassword' required></dd>
      </div>
    </dl>

    <button id="inscription_envoyer" type="submit" class="buttonRegis" value="S'inscrire" name="inscription_envoyer" >S'inscrire</button>
    <p id="champs_obligatoires">Tous les champs sont obligatoires</p>

  </form>
</section>

<footer><?php include("templates/footer.phtml"); ?></footer>