<!--  traitement des formulaires   -->
<?php
session_start();
include('models/connection.php');

if(isset($_SESSION['ID_User'])){
  header('Location:index.php');
  exit;
}


/* $title = "Connexion"; */


//Etape 1: traitement formulaire de connexion d'un utilisateur

if (isset($_POST["connexion_envoyer"])){
    $mail = htmlspecialchars($_POST["userMail"]);
    $mdp = htmlspecialchars($_POST["userPassword"]);
   
    $sql = 'SELECT ID_User,userMail, userPassword FROM Users WHERE userMail = :mail';
    
    $connect = $base -> prepare($sql);
    $connect -> execute(array(':mail'=> $mail));
    $resultat = $connect->fetch();

    if(!$resultat OR !password_verify($mdp, $resultat['userPassword'])){
      //traitement en vcas d'echec de connexion : on redirige l'utilisateur vers la page de connexxion avec un message d'erreur
       header('Location: login.php?message=connexion_echec');
        exit;
    }
    else{
        //je recupère l'id de l'utilisateur pour le rattacher à sa session puis je redirige
        $_SESSION["ID_User"] = $resultat['ID_User'];
        header('Location:index.php');
        exit;
    }
}


//Etape 2 : traitement formulaire d'inscription d'un utilisateur 
if (isset($_POST["inscription_envoyer"])){
    $nom = htmlspecialchars($_POST["userName"]);
    $prenom = htmlspecialchars($_POST["userFirstname"]);
    $mail = htmlspecialchars($_POST["userMail"]);
    $mdp = password_hash(htmlspecialchars($_POST["userPassword"]), PASSWORD_DEFAULT);

    //je test si le mail est déja en bdd
    $sql_test= 'SELECT * FROM Users WHERE userMail = :mail';
    $test = $base -> prepare($sql_test);
    $test -> execute([':mail'=> $mail]);

    if ($test -> rowCount() === 0){
        // si le mail n'est pas présent en bdd j'ajoute la personne
        //je mets en place ma requête préparée pour insérer un noouvel utilisateur

    $sql= 'INSERT INTO Users (userName, userFirstname, userMail, userPassword) VALUES (:nom, :prenom, :mail,:mdp)';
    $insert= $base -> prepare($sql);
    $insert->execute([':nom' => $nom, ':prenom' => $prenom, ':mail' => $mail, ':mdp' => $mdp]);

    //redirection vers la page login pour que la personne puisse se connecter maintenant qu'elle est inscrite
    header('Location: login.php?message=inscription_ok');
    exit;

    }
    else{
      //je redirige la paersonne vers la page login avec un message : eamil déjà existant afin que la personne puisse s'inscrire avec un mail valide
        header('Location: login.php?message=mail_existant');
        exit;
    }  

}
?> 
