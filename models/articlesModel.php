<?php
//j'inclue la connexion à la base de donnée (l'objet pdo est stocké dans ma variable $base)
require_once 'connection.php';


function getAllProduct()
{
  //le mot global permet au programme d'aller chercher la variable $base en dehors du contexte de la function dans le contexte global. 
  global $base;
  $stmt = $base->query("SELECT * FROM Produits");
  $products = $stmt->fetchAll();
  return $products;
}


function getProductById($ID_Product)
{
  global $base;
  $stmt = $base->prepare("SELECT * FROM Produits WHERE ID_Product=:id");
  $stmt->execute([':id' => $ID_Product]);

  $product = $stmt->fetch();
  return $product;
}

function addProduct($productImg, $productTitle, $ProductDescription, $productPrice)
{
  global $base;
  $stmt = $base->prepare("INSERT INTO Produits (productImg, productTitle, ProductDescription, productPrice) 
                            VALUES (:productImg, :productTitle, :ProductDescription, :productPrice)");
    $stmt->execute([
        ':productImg'         => $productImg,
        ':productTitle'       => $productTitle,
        ':ProductDescription' => $ProductDescription,
        ':productPrice'       => $productPrice,
    ]);
}

function updateProduct($ID_Product, $productImg, $productTitle, $ProductDescription, $productPrice)
{
  global $base;
  $stmt = $base->prepare("UPDATE Produits 
                            SET productImg = :productImg,
                                productTitle = :title,
                                ProductDescription = :ProductDescription,
                                productPrice = :productPrice
                            WHERE ID_Product = :id");

  $stmt->execute([
    ':id'          => $ID_Product,
    ':productImg'         => $productImg,
    ':title'       => $productTitle,
    ':ProductDescription' => $ProductDescription,
    ':productPrice'       => $productPrice,
    
  ]);
}

function deleteProduct($ID_Product)
{
  global $base;
  $stmt = $base->prepare("DELETE FROM Produits WHERE ID_Product = :id");
  $stmt->execute([':id' => $ID_Product]);
}


?>