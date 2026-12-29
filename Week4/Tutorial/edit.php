
<?php
require 'connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: products.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT * FROM Products WHERE ProductID = ?'
);
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    exit('Product not found.');
}

$name = $product['ProductName'];
$price = $product['Price'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $image = $product['ProductImage'];

    if ($name === '' || strlen($name) > 100) {
        $error = 'Enter a name of up to 100 characters.';
    } elseif (!is_numeric($price) || $price < 0) {
        $error = 'Enter a valid price.';
    } elseif (!empty($_FILES['image']['name'])) {

        $file = $_FILES['image'];

        $ext = strtolower(
            pathinfo($file['name'], PATHINFO_EXTENSION)
        );

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (
            $file['error'] !== UPLOAD_ERR_OK ||
            !in_array($ext, $allowed) ||
            $file['size'] > 2 * 1024 * 1024
        ) {
            $error = 'Upload JPG, PNG or WEBP under 2 MB.';
        } else {
            $newImage = bin2hex(random_bytes(8)) . '.' . $ext;

            $target = __DIR__ . '/uploads/' . $newImage;

            if (move_uploaded_file($file['tmp_name'], $target)) {
                $image = $newImage;
            } else {
                $error = 'Image could not be saved.';
            }
        }
    }

    if ($error === '') {
        $stmt = $pdo->prepare(
            'UPDATE Products
             SET ProductName = ?, Price = ?, ProductImage = ?
             WHERE ProductID = ?'
        );

        $stmt->execute([$name, $price, $image, $id]);

        header('Location: products.php');
        exit;
    }
}
?>

<h1>Edit Product</h1>

<?php if ($error !== ''): ?>
    <p><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

    Product Name:
    <input type="text" name="name"
           value="<?= htmlspecialchars($name) ?>" required>

    <br><br>

    Price:
    <input type="number" name="price" step="0.01"
           value="<?= htmlspecialchars($price) ?>" required>

    <br><br>

    Current Image:
    <?php if ($product['ProductImage']): ?>
        <img src="uploads/<?= htmlspecialchars($product['ProductImage']) ?>"
             width="100" alt="Current product image">
    <?php else: ?>
        No image uploaded.
    <?php endif; ?>

    <br><br>

    Upload New Image:
    <input type="file" name="image"
           accept=".jpg,.jpeg,.png,.webp">

    <br><br>

    <button type="submit">Update Product</button>

</form>
