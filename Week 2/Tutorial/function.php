
<?php

// Question 12: Format Price
function formatPrice($price) {
    return "Rs. " . $price;
}

// Question 13: Get Products Under Price
function getProductsUnderPrice($products, $maxPrice) {
    return array_filter($products, function($product) use ($maxPrice) {
        return $product["price"] <= $maxPrice;
    });
}

?>
