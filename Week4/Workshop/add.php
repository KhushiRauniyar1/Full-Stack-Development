
<?php
require_once 'connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category_id = filter_var($_POST['category_id'] ?? '', FILTER_VALIDATE_INT);
    $level = trim($_POST['level'] ?? '');
    $duration = filter_var($_POST['duration_weeks'] ?? '', FILTER_VALIDATE_INT);
    $url = trim($_POST['resource_url'] ?? '');

    if (
        $title === '' ||
        $category_id === false || $category_id < 1 ||
        $duration === false || $duration < 1
    ) {
        $error = 'Please enter valid required information.';
    } else {

        $sql = "INSERT INTO resources
                (category_id, title, description, level, duration_weeks, resource_url)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $category_id,
            $title,
            $description,
            $level,
            $duration,
            $url
        ]);

        header('Location: index.php');
        exit;
    }
}
?>


<h2>Add New Resource</h2>

<p style="color:red;">
    <?= htmlspecialchars($error) ?>
</p>

<form method="POST">

    <label>Resource Title:</label><br>
    <input type="text" name="title" required>
    <br><br>

    <label>Description:</label><br>
    <textarea name="description" required></textarea>
    <br><br>

    <label>Category:</label><br>
    <select name="category_id" required>
        <option value="">Select Category</option>
        <option value="1">Programming</option>
        <option value="2">Mathematics</option>
        <option value="3">Science</option>
        <option value="4">Literature</option>
        <option value="5">History</option>
    </select>
    <br><br>

    <label>Level:</label><br>
    <select name="level">
        <option value="Beginner">Beginner</option>
        <option value="Intermediate">Intermediate</option>
        <option value="Advanced">Advanced</option>
    </select>
    <br><br>

    <label>Duration (Weeks):</label><br>
    <input type="number" name="duration_weeks" min="1">
    <br><br>

    <label>Resource URL:</label><br>
    <input type="url" name="resource_url">
    <br><br>

    <button type="submit">Save Resource</button>

</form>

<br>
<a href="index.php">Back to Resources</a>

