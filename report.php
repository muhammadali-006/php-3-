<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daily Sales Report</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>End-of-Day Sales Report</h2>

    <!-- Table start -->
    <table class="table table-dark">
        <thead>
            <tr>
                <th>Food Item</th>
                <th>Quantity Sold</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Step 1: PHP associative array define karte hain
            $dailySales = [
                "Chicken Pulao" => 450,
                "Zinger Burger" => 200,
                "Fries" => 150
            ];

            // Step 2: foreach loop se table rows generate karte hain
            foreach($dailySales as $food => $quantity) {
                echo "<tr>";
                echo "<td>$food</td>";
                echo "<td>$quantity</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>
</body>
</html>