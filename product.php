<?php
$user = "Caelus";
$greet = "Hello!";

if ($user != '' && $user != ' ') {
    $greet = "Welcome back " . $user . "! It's nice to see you again!";
}

$product = "Hawaiian Pizza";
$cost = 120;

for ($i = 1; $i <= 10; $i++) {
    $subtotal = $i * $cost;
    $discount = ($cost/100) * ($i * 4);
    $value = $subtotal - $discount;
    $totals[$i] = $value;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Good Pizza, Great Pizza</title>
</head>
<body>
    <?php require 'includes/header.php'?>
    <p><?= $greet ?></p>
    <p><?= $product ?></p>
    <table>
        <tr>
            <th>PACKS</th>
            <th>PRICE</th>
        </tr>
    <?php foreach ($totals as $key => $value) { ?>
        <tr>
            <td><?= $key; echo ($key > 1)? "pizzas" : "pizza" ?></td>
            <td><?= $value ?></td>
        </tr>
    <?php } ?> 
    </table>
    <?php require 'includes/footer.php' ?>
</body>
</html>