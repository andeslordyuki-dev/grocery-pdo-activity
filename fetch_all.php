<?php
require 'dbconfig.php';

$sql = "SELECT * FROM grocery_items";
$stmt = $conn->prepare($sql);
$stmt->execute();

$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<pre>";
print_r($items);
echo "</pre>";
?>
