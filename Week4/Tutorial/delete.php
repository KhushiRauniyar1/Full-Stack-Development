<?php
require 'connect.php';
$id = $_GET['id'];
$stmt = $pdo->prepare(
    'DELETE FROM Products WHERE ProductID = :id'
);
$stmt->execute(['id' => $id]);
header('Location: products.php');
exit;
?>