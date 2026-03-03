
  <?php
  /* session_start();
  require_once 'connection.php';

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mail     = $_POST['mail'];
    $password = $_POST['password'];

    $stmt = $base->prepare("SELECT * FROM Users WHERE userMail = :mail");
    $stmt->execute([':mail' => $mail]);
    $user = $stmt->fetch();

    if ($user && $user['userPassword'] === $password) {
      $_SESSION['user'] = $user;
      header('Location: admin.php');
      exit;
    } else {
      $error = "Email ou mot de passe incorrect.";
    }
  } */
  ?>


