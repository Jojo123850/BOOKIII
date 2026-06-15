<!-- HEADER -->
<?php include 'header.php';?>

<!-- PAGE DE BIENVENUE -->
<?php
session_start();
if (!isset ($_SESSION["nom"])){
     header("Location: index.php");
     exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<h2>Bienvenue sur booki</h2>
<a href="deconnexion.php">Se deconnecter</a>
</body>
</html>


    <!-- FOOTER -->
<?php include 'footer.php';?>

