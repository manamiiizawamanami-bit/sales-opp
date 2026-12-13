<?php

require_once "../classes/Product.php";

$product = new Product();

$id = $_POST['id'];
$buy_quantity = $_POST['buy_quantity'];
$total_price = $_POST['total_price'];
$payment = $_POST['payment'];

if($payment < $total_price) {
    die('Payment is not enough');
}

$product->buyProduct($id, $buy_quantity);

header('location: ../views/dashboard.php');
exit;

?>