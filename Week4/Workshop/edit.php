
<?php
require_once 'connect.php';

$error = '';

// Get resource ID from URL
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    exit('Invalid resource ID.');
}

// Fetch existing resource
$stmt = $pdo->prepare(
    'SELECT * FROM resources WHERE resource_id = ?'
);

$stmt->execute([$id]);

$resource = $stmt->fetch();

if (!$resource) {
    exit('Resource not found.');
}

// Get existing values
$title = $resource['title'];
$description = $resource['description'];
$category_id = $resource['category_id'];
$level = $resource['level'];
$duration = $resource['duration_weeks'];
$url = $resource['resource_url'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category_id = filter_var(
        $_POST['category_id'] ?? '',
        FILTER_VALIDATE_INT
    );
    $level = trim($_POST['level'] ?? '');
    $duration = filter_var(
        $_POST['duration_weeks'] ?? '',
        FILTER_VALIDATE_INT
    );
    $url = trim($_POST['resource_url'] ?? '');

    if (
        $title === '' ||
        $category_id === false || $category_id < 1 ||
        $duration === false || $duration < 1
    ) {
        $error = 'Please enter valid required information.';
    } else {

        $sql = "UPDATE resources
                SET category_id = ?,
                    title = ?,
                    description = ?,
                    level = ?,
                    duration_weeks = ?,
                    resource_url = ?
                WHERE resource_id = ?";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $category_id,
            $title,
            $description,
            $level,
            $duration,
            $url,
            $id
        ]);

        header('Location: index.php');
        exit;
    }
}
?>

<h2>Edit Resource</h2>

<p style="color:red;">
    <?= htmlspecialchars($error) ?>
</p>

<form method="POST">

    <label>Resource Title:</label><br>
    <input
        type="text"
        name="title"
        value="<?= htmlspecialchars($title) ?>"
        required
    >

    <br><br>

    <label>Description:</label><br>
    <textarea name="description" required><?= htmlspecialchars($description) ?></textarea>

    <br><br>

    <label>Category:</label><br>
    <select name="category_id" required>

        <option value="">Select Category</option>

        <option value="1" <?= $category_id == 1 ? 'selected' : '' ?>>
            Programming
        </option>

        <option value="2" <?= $category_id == 2 ? 'selected' : '' ?>>
            Mathematics
        </option>

        <option value="3" <?= $category_id == 3 ? 'selected' : '' ?>>
            Science
        </option>

        <option value="4" <?= $category_id == 4 ? 'selected' : '' ?>>
            Literature
        </option>

        <option value="5" <?= $category_id == 5 ? 'selected' : '' ?>>
            History
        </option>

    </select>

    <br><br>

    <label>Level:</label><br>
    <select name="level">

        <option value="Beginner"
            <?= $level === 'Beginner' ? 'selected' : '' ?>>
            Beginner
        </option>

        <option value="Intermediate"
            <?= $level === 'Intermediate' ? 'selected' : '' ?>>
            Intermediate
        </option>

        <option value="Advanced"
            <?= $level === 'Advanced' ? 'selected' : '' ?>>
            Advanced
        </option>

    </select>

    <br><br>

    <label>Duration (Weeks):</label><br>
    <input
        type="number"
        name="duration_weeks"
        min="1"
        value="<?= htmlspecialchars((string) $duration) ?>"
        required
    >

    <br><br>

    <label>Resource URL:</label><br>
    <input
        type="url"
        name="resource_url"
        value="<?= htmlspecialchars($url ?? '') ?>"
    >

    <br><br>

    <button type="submit">Save Changes</button>

</form>

<br>

<a href="index.php">Back to Resources</a>
