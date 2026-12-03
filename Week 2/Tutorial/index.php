<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>
    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>
    

<?php

require_once "function.php";

echo "<h3>Question 1</h3>";

$categories = ["Laptops", "Phones", "Accessories", "Audio"];

foreach ($categories as $category) {
    echo $category . "<br>";
}

echo "<h3>Question 2</h3>";

$product = [
    "name" => "Wireless Mouse",
    "price" => 850,
    "stock" => 12
];

echo "Product Name: " . $product["name"] . "<br>";
echo "Price: " . $product["price"] . "<br>";
echo "Stock: " . $product["stock"] . "<br>";


echo "<h3>Question 3</h3>";

$products = [
    ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
    ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
    ["id"=>103, "name"=>"Laptop", "category"=>"Electronics", "price"=>65000, "stock"=>8],
    ["id"=>104, "name"=>"Headphones", "category"=>"Audio", "price"=>1500, "stock"=>15],
    ["id"=>105, "name"=>"Smartphone", "category"=>"Phones", "price"=>35000, "stock"=>10]
];

foreach ($products as $product) {
    echo "ID: " . $product["id"] . "<br>";
    echo "Name: " . $product["name"] . "<br>";
    echo "Category: " . $product["category"] . "<br>";
    echo "Price: " . $product["price"] . "<br>";
    echo "Stock: " . $product["stock"] . "<br><br>";
}


echo "<h3>Question 4</h3>";

foreach ($products as $product) {
    echo "Name: " . $product["name"] . "<br>";
    echo "Category: " . $product["category"] . "<br>";
    echo "Price: " . $product["price"] . "<br>";
    echo "Stock: " . $product["stock"] . "<br><br>";
}


echo "<h3>Question 5</h3>";

$expensiveProducts = array_filter($products, function($product) {
    return $product["price"] > 500;
});

foreach ($expensiveProducts as $product) {
    echo $product["name"] . " - Rs. " . $product["price"] . "<br>";
}


// ======================================
// QUESTION 6: Stock Below 10
// ======================================

echo "<h3>Question 6</h3>";

$lowStock = array_filter($products, function($product) {
    return $product["stock"] < 10;
});

foreach ($lowStock as $product) {
    echo $product["name"] . " - Stock: " . $product["stock"] . "<br>";
}

echo "<h3>Question 7</h3>";

$productNames = array_map(function($product) {
    return $product["name"];
}, $products);

foreach ($productNames as $name) {
    echo $name . "<br>";
}

echo "<h3>Question 8</h3>";

$productDisplay = array_map(function($product) {
    return $product["name"] . " - Rs. " . $product["price"];
}, $products);

foreach ($productDisplay as $item) {
    echo $item . "<br>";
}

echo "<h3>Question 9</h3>";

$totalValue = array_reduce($products, function($total, $product) {
    return $total + ($product["price"] * $product["stock"]);
}, 0);

echo "Total Stock Value: Rs. " . $totalValue . "<br>";


// ======================================
// QUESTION 10: Count Available Products
// ======================================

echo "<h3>Question 10</h3>";

$availableCount = array_reduce($products, function($count, $product) {
    return $count + ($product["stock"] > 0 ? 1 : 0);
}, 0);

echo "Products with available stock: " . $availableCount . "<br>";


echo "<h3>Question 11</h3>";

$reversedProducts = array_reverse($products);

foreach ($reversedProducts as $product) {
    echo $product["name"] . "<br>";
}


echo "<h3>Question 12</h3>";

foreach ($products as $product) {
    echo $product["name"] . " - " . formatPrice($product["price"]) . "<br>";
}

echo "<h3>Question 13</h3>";

$filteredProducts = getProductsUnderPrice($products, 1000);

foreach ($filteredProducts as $product) {
    echo $product["name"] . " - " . formatPrice($product["price"]) . "<br>";
}

echo "<h3>Question 14</h3>";

echo "<b>All Products:</b><br>";

foreach ($products as $product) {
    echo $product["name"] . " - " . formatPrice($product["price"]) . "<br>";
}

echo "<br><b>Products Under Rs. 1000:</b><br>";

$filteredProducts = getProductsUnderPrice($products, 1000);

foreach ($filteredProducts as $product) {
    echo $product["name"] . " - " . formatPrice($product["price"]) . "<br>";
}

?>

</body>
</html>
