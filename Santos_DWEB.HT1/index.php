<?php
$username   = "JOHN";
$pagbati    = "Hello, " . $username . "!";  
$offer = ["Dr.Doom Choco Drink", 3, 12,  9];
$reg_price    = $offer[1] * $offer[2];  
$offer_price  = $offer[1] * $offer[3];
$saving = $reg_price - $offer_price;

include 'includes/header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Home – Special Offer</title>
</head>
<body>
   
    <p><?= $pagbati ?></p>


    <p class="saving">SAVE : $<?= $saving ?></p>

   
    <div class="content">
        <div class="offer">
            <p>
                Buy <?= $offer[1] ?> packs of <?= $offer[0] ?> and enjoy the special price!
            </p>
            <p>
                Normal price: $<?= $reg_price ?> <br>
                Discounted price: $<?= $offer_price ?>
            </p>
        </div>
    </div>
    <?php include 'includes/footer.php'; ?>
</body>
</html>