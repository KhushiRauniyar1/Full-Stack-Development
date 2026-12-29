
<?php
require 'connect.php';

$name = '';
$price = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $image = null;

  if ($name === '' || strlen($name) > 100) {
        $error = 'Enter a name of up to 100 characters.';
    } elseif (!is_numeric($price) || $price < 0) {
        $error = 'Enter a price of 0 or more.';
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
            $error = 'Upload a JPG, PNG or WEBP image under 2 MB.';
        } else {
            $image = bin2hex(random_bytes(8)) . '.' . $ext;
            $target = __DIR__ . '/uploads/' . $image;

            if (!move_uploaded_file($file['tmp_name'], $target)) {
                $error = 'The image could not be saved.';
            }
        }
    }

    if ($error === '') {
        $stmt = $pdo->prepare(
            'INSERT INTO Products (ProductName, Price, ProductImage)
             VALUES (?, ?, ?)'
        );

        $stmt->execute([$name, $price, $image]);

        header('Location: products.php');
        exit;
    }
}
?>

<h1>Add product</h1>

<?php if ($error !== ''): ?>
    <p><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

    Name:
    <input type="text" name="name"
           value="<?= htmlspecialchars($name) ?>">
    <br><br>

    Price:
    <input type="number" name="price" step="0.01"
           value="<?= htmlspecialchars($price) ?>">
    <br><br>

    Image:
    <input type="file" name="image"
           accept=".jpg,.jpeg,.png,.webp">
    <br><br>

    <button type="submit">Add</button>

</form>

<a href="products.php">Back to products</a>
