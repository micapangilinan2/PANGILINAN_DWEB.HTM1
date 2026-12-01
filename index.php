<?php
$username = "Caelus";
$pagbati = "Hello " . $username . "!";

$offer = array("Hawaiian Pizza", 2, 120, 90);
$reg_price = $offer[1] * $offer[2];
$offer_price = $offer[1] * $offer[3];
$saving =  $reg_price - $offer_price;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Good Pizza, Great Pizza</title>
    <link rel="stylesheet" href="css/styles.css"/>
</head>
<body>
    <?php require 'includes/header.php'?>
    <h1>Welcome to Good Pizza, Great Pizza!</h1>
    <p><?= $pagbati ?></p>
    <div class="button">
        <p>Save: Php<?= $saving ?></p>
    </div>
    <p>for as long as you buy <?= $offer[1] ?> boxes for Php<?= $offer_price ?> !</p>
    <p>The usual price being: Php <?= $reg_price ?>! So get yours now!</p>
    <?php require 'includes/footer.php' ?>
</body>
</html>