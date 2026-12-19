<?php

$price = 9.99;
$quantity = 3;

function calculateTotal(float $price, int  $quantity) : float {
    return $price * $quantity;
}

echo calculateTotal($price, $quantity);