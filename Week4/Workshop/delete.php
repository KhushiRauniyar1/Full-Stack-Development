
<?php
require_once 'connect.php';

$error = '';

// Get resource ID
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    exit('Invalid resource ID.');
}

// Find the resource
$stmt = $pdo->prepare(
    'SELECT resource_id, title
     FROM resources
     WHERE resource_id = ?'
);

$stmt->execute([$id]);

$resource = $stmt->fetch();

if (!$resource) {
    exit('Resource not found.');
}

// Delete after confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        $stmt = $pdo->prepare(
            'DELETE FROM resources WHERE resource_id = ?'
        );

        $stmt->execute([$id]);

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {

        error_log($e->getMessage());

        $error = 'This resource could not be deleted.';
    }
}
?>

<h2>Delete Resource</h2>

<?php if ($error !== ''): ?>
    <p style="color:red;">
        <?= htmlspecialchars($error) ?>
    </p>
<?php endif; ?>

<p>
    Are you sure you want to delete
    <strong>
        <?= htmlspecialchars($resource['title']) ?>
    </strong>?
</p>

<form method="POST">

    <button type="submit">Yes, Delete</button>

    <a href="index.php">Cancel</a>

</form>
