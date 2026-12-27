<?php

require_once 'includes/auth.php';
require_once 'config/db.php';

$user_id = $_SESSION['user_id'];

$edit_category = null;

// Check if the user wants to edit a category
if (isset($_GET['edit'])) {

    $sql = "SELECT * FROM categories WHERE id = ? AND user_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_GET['edit'], $user_id]);

    $edit_category = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Delete category
if (isset($_GET['delete'])) {

    $sql = "DELETE FROM categories WHERE id = ? AND user_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_GET['delete'], $user_id]);

    header('Location: categories.php');
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = $_POST['name'];
    $description = $_POST['description'];

    if (!empty($_POST['id'])) {

        $sql = "UPDATE categories SET name = ?, description = ?
                WHERE id = ? AND user_id = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $description, $_POST['id'], $user_id]);

    } else {

        $sql = "INSERT INTO categories (name, description, user_id)
                VALUES (?, ?, ?)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $description, $user_id]);

    }

    header('Location: categories.php');
    exit;
}

// Get available categories
$sql = "SELECT * FROM categories WHERE user_id IS NULL OR user_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);

$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Categories</title>
</head>
<body>

    <h1>My Categories</h1>

    <a href="dashboard.php">Dashboard</a>

    <h2><?php echo $edit_category ? 'Edit Category' : 'Add a Category'; ?></h2>

    <form method="POST">

        <input type="hidden" name="id"
               value="<?php echo $edit_category['id'] ?? ''; ?>">

        <label>Category Name</label>
        <input type="text" name="name"
               value="<?php echo htmlspecialchars($edit_category['name'] ?? ''); ?>"
               required>

        <label>Description</label>
        <input type="text" name="description"
               value="<?php echo htmlspecialchars($edit_category['description'] ?? ''); ?>">

        <button type="submit">
            <?php echo $edit_category ? 'Update Category' : 'Add Category'; ?>
        </button>

    </form>

    <h2>Available Categories</h2>

    <?php foreach ($categories as $category): ?>

        <div>

            <h3><?php echo htmlspecialchars($category['name']); ?></h3>

            <p><?php echo htmlspecialchars($category['description'] ?? ''); ?></p>

            <?php if ($category['user_id'] == $user_id): ?>
                <a href="categories.php?edit=<?php echo $category['id']; ?>">Edit</a>
                <a href="categories.php?delete=<?php echo $category['id']; ?>">Delete</a>
            <?php endif; ?>

        </div>

    <?php endforeach; ?>

</body>
</html>