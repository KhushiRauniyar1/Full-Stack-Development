
<?php
require 'connect.php';

// Get search keyword
$q = trim($_GET['q'] ?? '');
$search = '%' . $q . '%';

// Products per page
$perPage = 10;

// Count total matching products
$count = $pdo->prepare(
    'SELECT COUNT(*) FROM Products WHERE ProductName LIKE ?'
);
$count->execute([$search]);

$totalPages = max(
    1,
    (int) ceil($count->fetchColumn() / $perPage)
);

// Get current page
$page = (int) ($_GET['page'] ?? 1);
$page = min(max(1, $page), $totalPages);

$offset = ($page - 1) * $perPage;

// Get products for current page
$stmt = $pdo->prepare(
    'SELECT * FROM Products
     WHERE ProductName LIKE ?
     ORDER BY ProductID
     LIMIT ? OFFSET ?'
);

$stmt->bindValue(1, $search);
$stmt->bindValue(2, $perPage, PDO::PARAM_INT);
$stmt->bindValue(3, $offset, PDO::PARAM_INT);

$stmt->execute();
$products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
</head>
<body>

<h1>Products</h1>

<a href="add.php">Add Product</a>

<br><br>

<!-- Search Form -->
<form method="GET">

    <input
        type="text"
        name="q"
        placeholder="Search products"
        value="<?= htmlspecialchars($q) ?>"
    >

    <button type="submit">Search</button>

</form>

<br>

<?php if (!$products): ?>

    <p>No products found.</p>

<?php else: ?>

<table border="1" cellpadding="10">

    <tr>
        <th>Image</th>
        <th>Name</th>
        <th>Price</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($products as $product): ?>

    <tr>

        <td>
            <?php if ($product['ProductImage']): ?>
                <img
                    src="uploads/<?= htmlspecialchars($product['ProductImage']) ?>"
                    alt="<?= htmlspecialchars($product['ProductName']) ?>"
                    width="80"
                >
            <?php endif; ?>
        </td>

        <td>
            <?= htmlspecialchars($product['ProductName']) ?>
        </td>

        <td>
            <?= htmlspecialchars($product['Price']) ?>
        </td>

        <td>
            <a href="edit.php?id=<?= $product['ProductID'] ?>">
                Edit
            </a>

            |

            <a href="delete.php?id=<?= $product['ProductID'] ?>">
                Delete
            </a>
        </td>

    </tr>

    <?php endforeach; ?>

</table>

<?php endif; ?>

<br>

<!-- Pagination -->
Page:

<?php for ($i = 1; $i <= $totalPages; $i++): ?>

    <a href="?<?= http_build_query(['q' => $q, 'page' => $i]) ?>">
        <?= $i ?>
    </a>

<?php endfor; ?>

</body>
</html>
