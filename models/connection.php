<?php
  try {
    $base = new PDO(
        'mysql:host=127.0.0.1;dbname=boutique_de_php;charset=utf8',
        'celia',
        'root',
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    // En développement : afficher l'erreur
    die('Erreur de connexion : ' . $e->getMessage());
    
}

?>