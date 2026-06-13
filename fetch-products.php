<?php
include 'db.php';

$search = isset($_GET['search']) ? $mysqli->real_escape_string($_GET['search']) : '';
$category = isset($_GET['category']) ? (int)$_GET['category'] : 0;

$query = "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE 1=1";

if ($search !== '') {
    $query .= " AND p.name LIKE '%$search%'";
}

if ($category > 0) {
    $query .= " AND p.category_id = $category";
}

$query .= " ORDER BY p.id DESC";

$result = $mysqli->query($query);
$products = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

header('Content-Type: application/json');
echo json_encode($products);
