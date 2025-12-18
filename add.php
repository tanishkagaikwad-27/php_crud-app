<?php
require "config/db.php";

$error = "";

if($_SERVER["REQUEST_METHOD"]=="POST") {
    $name = trim($_POST["name"]);
    $price = trim($_POST["price"]);
    $category = trim($_POST["category"]);

    //validation
    if($name == "" || $price == ""|| $category == "") {
        $error = "All th fields are required";
    } elseif (!is_numeric($price)) {
        $error = "Price must be a number";
    } else{
        $stmt = $conn->prepare("INSERT INTO PRODUCTS(name, price, category) VALUES(?, ?, ?)");
        $stmt->execute([$name, $price, $category]);
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 600px;">
        <div class="card shadow">
            <div class="card-body">

                <h3 class="text-center mb-4">Add Product</h3>

                <form method="post">

                    <div class="mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="name" class="form-control"
                            placeholder="Enter product name" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Price</label>
                        <input type="number" step="0.01" name="price"
                            class="form-control" placeholder="Enter price" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <input type="text" name="category"
                            class="form-control" placeholder="Enter category" required>
                    </div>

                    <div class="d-flex justify-content-between">
                        <button class="btn btn-success">Save</button>
                        <a href="index.php" class="btn btn-secondary">Back</a>
                    </div>

                </form>

            </div>
        </div>
    </div>
</body>
</html>