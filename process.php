<?php
session_start(); 

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$default_rollo_products = [
    "Classic Cinnamon Roll (SOLO)" => [70, 24],
    "Cookie Dough Roll (SOLO)"       => [80, 8],
    "Biscoff Roll (SOLO)"            => [90, 5],
    "Oreo Roll (SOLO)"               => [85, 15],
    "Assorted Rolls (4PCS)"          => [320, 9],
    "Classic Cinnamon Roll (6PCS)"   => [380, 12],
];

$menu_to_stock_key = [
    "CLASSIC_SOLO" => "Classic Cinnamon Roll (SOLO)",
    "CLASSIC_4"    => "Assorted Rolls (4PCS)",
    "CLASSIC_6"    => "Classic Cinnamon Roll (6PCS)",
    "COOKIE_SOLO"  => "Cookie Dough Roll (SOLO)",
    "COOKIE_4"     => "Assorted Rolls (4PCS)",
    "COOKIE_6"     => "Classic Cinnamon Roll (6PCS)",
    "BISCOFF_SOLO" => "Biscoff Roll (SOLO)",
    "BISCOFF_4"    => "Assorted Rolls (4PCS)",
    "BISCOFF_6"    => "Classic Cinnamon Roll (6PCS)",
    "OREO_SOLO"    => "Oreo Roll (SOLO)",
    "OREO_4"       => "Assorted Rolls (4PCS)",
    "OREO_6"       => "Classic Cinnamon Roll (6PCS)",
    "ASSORTED_4"   => "Assorted Rolls (4PCS)",
    "ASSORTED_6"   => "Classic Cinnamon Roll (6PCS)",
];

if (!isset($_SESSION["rollo_products"])) {
    $_SESSION["rollo_products"] = $default_rollo_products;
}

$name = isset($_POST["customer_name"]) ? trim($_POST["customer_name"]) : "";
$type = isset($_POST["customer_type"]) ? $_POST["customer_type"] : "";
$code = isset($_POST["menu_code"]) ? $_POST["menu_code"] : "";
$birthday = isset($_POST["birthday"]) ? $_POST["birthday"] : "no";
$quantity = isset($_POST["quantity"]) ? (int) $_POST["quantity"] : 0;
$budget = isset($_POST["budget"]) ? (float) $_POST["budget"] : -1;

$menu = [
    "CLASSIC_SOLO" => ["Classic Cinnamon Roll (SOLO)", 70, false],
    "CLASSIC_4"    => ["Classic Cinnamon Roll (4PCS)", 260, false],
    "CLASSIC_6"    => ["Classic Cinnamon Roll (6PCS)", 380, true],
    "COOKIE_SOLO"  => ["Cookie Dough Roll (SOLO)", 80, false],
    "COOKIE_4"     => ["Cookie Dough Roll (4PCS)", 300, false],
    "COOKIE_6"     => ["Cookie Dough Roll (6PCS)", 430, true],
    "BISCOFF_SOLO" => ["Biscoff Roll (SOLO)", 90, false],
    "BISCOFF_4"    => ["Biscoff Roll (4PCS)", 340, false],
    "BISCOFF_6"    => ["Biscoff Roll (6PCS)", 510, true],
    "OREO_SOLO"    => ["Oreo Roll (SOLO)", 85, false],
    "OREO_4"       => ["Oreo Roll (4PCS)", 320, false],
    "OREO_6"       => ["Oreo Roll (6PCS)", 480, true],
    "ASSORTED_4"   => ["Assorted Rolls (4PCS)", 320, false],
    "ASSORTED_6"   => ["Assorted Rolls (6PCS)", 450, true],
];

$allowedTypes = ["student", "employee", "guest"];

if (
    $name === "" ||
    !in_array($type, $allowedTypes) ||
    !isset($menu[$code]) ||
    $quantity < 1 ||
    $quantity > 10 ||
    $budget < 0
) {
    require "header.php";
    echo '<p class="error">Invalid order. Please check your input.</p>';
    echo '<a href="index.php">Return to form</a>';
    require "footer.php";
    exit;
}

$selectedItem = $menu[$code];
$itemName = $selectedItem[0];
$price = $selectedItem[1];
$is6Box = $selectedItem[2];

$subtotal = $price * $quantity;

$rate = 0;
if ($type === "student") {
    $rate = 0.10;
} elseif ($type === "employee") {
    $rate = 0.05;
}

$discount = $subtotal * $rate;
$total = $subtotal - $discount;

require "header.php";

echo "<h2>Order Receipt</h2>";
echo "<p>Customer: " . htmlspecialchars($name, ENT_QUOTES, "UTF-8") . "</p>";
echo "<p>Customer Type: " . htmlspecialchars(ucfirst($type), ENT_QUOTES, "UTF-8") . "</p>";

echo "<h3>Items Ordered</h3>";
for ($i = 1; $i <= $quantity; $i++) {
    echo "<p>" . $i . ". " . htmlspecialchars($itemName, ENT_QUOTES, "UTF-8") . " - PHP " . number_format($price, 2) . "</p>";
}

if ($birthday === "yes" && $is6Box) {
    echo '<p class="success">Freebie: ' . $quantity . "x Birthday Cinnamon Roll (FREE)</p>";
}

echo "<p>Subtotal: PHP " . number_format($subtotal, 2) . "</p>";
echo "<p>Discount: PHP " . number_format($discount, 2) . "</p>";
echo "<h2>Final Bill: PHP " . number_format($total, 2) . "</h2>";
echo "<p>Budget: PHP " . number_format($budget, 2) . "</p>";

if ($budget >= $total) {
    echo '<p class="success">Budget is sufficient!</p>';
    echo '<p class="change">Change: PHP ' . number_format($budget - $total, 2) . "</p>";

    $stockKey = $menu_to_stock_key[$code] ?? null;
    if ($stockKey !== null && isset($_SESSION["rollo_products"][$stockKey])) {
        $currentStock = (int) $_SESSION["rollo_products"][$stockKey][1];
        $newStock = $currentStock - $quantity;
        if ($newStock < 0) {
            $newStock = 0;
        }
        $_SESSION["rollo_products"][$stockKey][1] = $newStock;
        echo '<p class="note">Updated stock for ' . htmlspecialchars($stockKey, ENT_QUOTES, "UTF-8") . ': ' . $newStock . ' left.</p>';
    }
} else {
    echo '<p class="error">Insufficient budget!</p>';
    echo '<p class="error">Shortage: PHP ' . number_format($total - $budget, 2) . "</p>";
}

echo "<h3>Preparation Progress</h3>";
$counter = 1;
while ($counter <= $quantity) {
    echo "<p>Packing order " . $counter . " of " . $quantity . "...</p>";
    $counter++;
}

echo '<p><a class="nav-btn" href="index.php">Place another order</a> <a class="nav-btn" href="functions.php">View Stock Control</a></p>';

require "footer.php";
?>