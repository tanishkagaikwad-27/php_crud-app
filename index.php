<?php

require "config/db.php";

$stmt = $conn->query("SELECT * FROM products ORDER BY id ASC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

$chartStmt = $conn->query("
    SELECT category, COUNT(*) AS total
    FROM products
    GROUP BY category
");
$chartData = $chartStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Product List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-body">

                <div class="d-flex justify-content-between mb-3">
                    <h3>Product List</h3>
                    <a href="add.php" class="btn btn-primary">+ Add Product</a>
                </div>

                <table class="table table-bordered table-hover text-center align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Category</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if (count($products) > 0): ?>
                        <?php $i = 1; foreach ($products as $p): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= htmlspecialchars($p['name']) ?></td>
                                <td>₹ <?= $p['price'] ?></td>
                                <td>
                                    <span class="badge bg-info">
                                        <?= htmlspecialchars($p['category']) ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="edit.php?id=<?= $p['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="delete.php?id=<?= $p['id'] ?>"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Are you sure?')">
                                    Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5">No products found</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>

            </div>
        </div>

        <div class="card shadow-sm mt-5">
        <div class="card-body" style="height: 320px;">
            <h4 class="text-center mb-3">Products per Category</h4>
            <canvas id="categoryChart" style="max-height: 250px;"></canvas>
        </div>
    </div>

</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const categories = <?= json_encode(array_column($chartData, 'category')) ?>;
    const totals = <?= json_encode(array_column($chartData, 'total')) ?>;

    const ctx = document.getElementById('categoryChart');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: categories,
            datasets: [{
                label: 'Number of Products',
                data: totals,
                barThickness: 25
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            indexAxis: 'y',
            scales: {
                x: {
                    beginAtZero: true
                }
            }
        }
    });
</script>

</body>
</html>
