<?php
require_once "connect.php";

$result = mysqli_query($conn, "SELECT name, price FROM products LIMIT 5");

while ($row = mysqli_fetch_assoc($result)) {
    echo htmlspecialchars($row["name"]) . " - " . number_format($row["price"]) . "đ<br>";
}