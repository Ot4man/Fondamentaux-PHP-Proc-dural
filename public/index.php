<?php
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../includes/functions.php";


$sql = "SELECT * FROM products";
$stmt = $pdo->query($sql);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Products List</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }
        th {
            background: #f4f4f4;
        }
        a {
            text-decoration: none;
            margin-right: 5px;
        }
    </style>
</head>
<body>

<h2>Products</h2>

<p>
    <a href="add.php"> Add New Product</a>
</p>

<?php if (empty($products)): ?>
    <p><strong>No products found.</strong></p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Category</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($products as $product): ?>
            <tr>
                <td><?= $product['id']; ?></td>

                <td><?= htmlspecialchars($product['name']); ?></td>

                <td><?= formatPrice($product['price']); ?></td>

                <td><?= $product['stock']; ?></td>

                <td style="color: <?= getCategoryColor($product['category']); ?>">
                    <?= htmlspecialchars($product['category']); ?>
                </td>

                <td><?= $product['created_at']; ?></td>

                <td>
                    <a href="edit.php?id=<?= $product['id']; ?>"> Edit</a>
                    |
                    <a href="delete.php?id=<?= $product['id']; ?>"
                       onclick="return confirm('Are you sure you want to delete this product?');">
                       Delete
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

</body>
</html>
