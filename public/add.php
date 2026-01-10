<?php
require_once __DIR__ . "/../config/database.php";

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name']);
    $price = trim($_POST['price']);
    $stock = trim($_POST['stock']);
    $category = trim($_POST['category']);

    if (empty($name)) {
        $errors[] = "Name is required";
    }

    if (empty($price) || !is_numeric($price)) {
        $errors[] = "Valid price is required";
    }

    if (!is_numeric($stock)) {
        $errors[] = "Stock must be a number";
    }

    if (empty($errors)) {
        $sql = "INSERT INTO products (name, price, stock, category)
                VALUES (:name, :price, :stock, :category)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':name' => $name,
            ':price' => $price,
            ':stock' => $stock,
            ':category' => $category
        ]);

        // header("Location: index.php");
        exit;
    }
}
?>

<h2>Add Product</h2>

<?php foreach ($errors as $error): ?>
    <p style="color:red;"><?= $error; ?></p>
<?php endforeach; ?>

<form method="POST">
    <input type="text" name="name" placeholder="Name"><br><br>
    <input type="text" name="price" placeholder="Price"><br><br>
    <input type="number" name="stock" placeholder="Stock"><br><br>
    <input type="text" name="category" placeholder="Category"><br><br>
    <button type="submit">Add Product</button>
</form>
