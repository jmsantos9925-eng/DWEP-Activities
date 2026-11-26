<?php
$user   = "JOHN";       
$greet  = "Hello";      
if ($user) { $greet = "Hello, $user!"; }

$product = "Dr.Doom Choco Drink";   
$cost    = 10;                     

$totals = [];                    

for ($i = 1; $i <= 15; $i++) {    
    $subtotal = $cost * $i;                
    $discount = ($cost / 100) * ($i * 4);    
    $totals[$i] = $subtotal - $discount;     
}
?>
<?php require 'includes/header.php'; ?>

<h2><?= $greet ?></h2>
<p>Product: <?= $product ?></p>

<table cellpadding="8" cellspacing="0">
    <tr>
        <th>Quantity</th>
        <th>Price</th>
    </tr>
    <?php foreach ($totals as $quantity => $price): ?>
        <tr>
            <td><?= $quantity ?> <?= $quantity === 1 ? 'pack' : 'packs' ?></td>
            <td>$<?= number_format($price, 2) ?></td>   
        </tr>
    <?php endforeach; ?>
</table>

<?php include 'includes/footer.php'; ?>