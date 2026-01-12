<?php
require_once __DIR__ . "/../config/database.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid product ID");
}

$id = (int) $_GET['id'];

$sql = "SELECT * FROM products WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die("Product not found");
}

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
        $sql = "UPDATE products 
                SET name = :name, price = :price, stock = :stock, category = :category
                WHERE id = :id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':name' => $name,
            ':price' => $price,
            ':stock' => $stock,
            ':category' => $category,
            ':id' => $id
        ]);

        header("Location: index.php");
        exit;
    }
}
?>

<h2>Edit Product</h2>

<?php foreach ($errors as $error): ?>
    <p style="color:red;"><?= $error; ?></p>
<?php endforeach; ?>

<form method="POST">
    <input type="text" name="name" value="<?= htmlspecialchars($product['name']); ?>"><br><br>
    <input type="text" name="price" value="<?= $product['price']; ?>"><br><br>
    <input type="number" name="stock" value="<?= $product['stock']; ?>"><br><br>
    <input type="text" name="category" value="<?= htmlspecialchars($product['category']); ?>"><br><br>
    <button type="submit">Update Product</button>
</form>
