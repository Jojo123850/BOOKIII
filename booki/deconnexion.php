<!-- HEADER -->
<?php include 'header.php';?>

<?php
session_start();
session_destroy();
echo "Vous etes déconnecté.";

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="index.php">Retour à l'accueil</a>
</body>
</html>
<?php include 'footer.php';?>