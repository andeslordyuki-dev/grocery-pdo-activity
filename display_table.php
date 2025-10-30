<?php
require 'dbconfig.php';

$sql = "SELECT * FROM grocery_items";
$stmt = $conn->prepare($sql);
$stmt->execute();
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Grocery Items</title>
  <style>
    table { border-collapse: collapse; width: 80%; margin: 20px auto; }
    th, td { border: 1px solid #333; padding: 8px; text-align: center; }
    th { background: #eee; }
  </style>
</head>
<body>
  <h2 style="text-align:center;">Grocery Items</h2>
  <table>
    <tr>
      <th>ID</th><th>Item Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Date Added</th>
    </tr>
    <?php foreach ($items as $row): ?>
      <tr>
        <td><?= htmlspecialchars($row['item_id']) ?></td>
        <td><?= htmlspecialchars($row['item_name']) ?></td>
        <td><?= htmlspecialchars($row['category']) ?></td>
        <td><?= htmlspecialchars($row['price']) ?></td>
        <td><?= htmlspecialchars($row['stock']) ?></td>
        <td><?= htmlspecialchars($row['date_added']) ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>
