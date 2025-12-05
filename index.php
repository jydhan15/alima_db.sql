<?php
require 'database.php';
// Include the CSS in the <head>
echo '<link rel="stylesheet" href="style.css">';

// SQL with JOIN: fetches product data along with its category name
$products = $pdo->query("
    SELECT 
        p.product_id, 
        p.name AS product_name, 
        p.price, 
        c.category_name
    FROM 
        products p
    JOIN 
        categories c ON p.category_id = c.category_id
")->fetchAll();
?>

<h3>Product List</h3>
<table>
    <thead>
        <tr>
            <th>Product Name</th>
            <th>Price</th>
            <th>Category</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($products as $product): ?>
            <tr>
                <td><?= htmlspecialchars($product['product_name']) ?></td>
                <td>$<?= number_format($product['price'], 2) ?></td>
                <td><?= htmlspecialchars($product['category_name']) ?></td>
                <td>
                    <a href="edit_product.php?id=<?= $product['product_id'] ?>">Edit</a> |
                    <a href="delete_product.php?id=<?= $product['product_id'] ?>"
                        onclick="return confirm('Are you sure you want to delete this product?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<p>
    <a href="add_product.php">Add New Product</a> |
    <a href="view_orders.php">View Orders</a>
</p>