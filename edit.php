<?php
require "config/db.php";

$id = $_GET["id"];

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die("Product not found");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $price = $_POST["price"];
    $category = $_POST["category"];

    $stmt = $conn->prepare(
        "UPDATE products SET name=?, price=?, category=? WHERE id=?"
    );
    $stmt->execute([$name, $price, $category, $id]);
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 600px;">
        <div class="card shadow">
            <div class="card-body">

                <h3 class="text-center mb-4">Edit Product</h3>

                <form method="post">

                    <div class="mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="name" class="form-control"
                            value="<?= htmlspecialchars($product['name']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Price</label>
                        <input type="number" step="0.01" name="price"
                            class="form-control"
                            value="<?= $product['price'] ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <input type="text" name="category"
                            class="form-control"
                            value="<?= htmlspecialchars($product['category']) ?>" required>
                    </div>

                    <div class="d-flex justify-content-between">
                        <button class="btn btn-success">Update</button>
                        <a href="index.php" class="btn btn-secondary">Back</a>
                    </div>

                </form>

            </div>
        </div>
    </div>
</body>
</html>
