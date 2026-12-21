<?php
declare(strict_types=1);

$rollo_products = [
    "Classic Cinnamon Roll (SOLO)" => [70, 24],
    "Cookie Dough Roll (SOLO)"       => [80, 8],
    "Biscoff Roll (SOLO)"            => [90, 5],
    "Oreo Roll (SOLO)"               => [85, 15],
    "Assorted Rolls (4PCS)"          => [320, 9],
    "Classic Cinnamon Roll (6PCS)"   => [380, 12],
];

if (!isset($_SESSION["rollo_products"])) {
    $_SESSION["rollo_products"] = $rollo_products;
} else {
    $rollo_products = $_SESSION["rollo_products"];
}

$tax_rate = 12;

function get_reorder_message(int $stock): string {
    return ($stock < 10) ? "Yes" : "No";
}

function get_total_value(float $price, int $stock): float {
    return $price * $stock;
}

function get_tax_due(float $price, int $stock, int $tax_rate = 0): float {
    $total = $price * $stock;
    return $total * ($tax_rate / 100);
}

include "header.php";
?>

<style>
    body {
        background-color: #f5efe9;
        background-image: linear-gradient(rgba(245, 239, 233, 0.88), rgba(245, 239, 233, 0.88)), url("RolloBG.png");
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
    }
    .bg-soft {
        background: rgba(250, 245, 240, 0.92);
    }
</style>

<div class="bg-soft">
    <h2>Stock Monitoring</h2>
    <p class="note">Tax rate: <?php echo $tax_rate; ?>% | Currency: PHP</p>

    <table>
        <tr>
            <th>Product</th>
            <th>Stock</th>
            <th>Reorder?</th>
            <th>Total Value (PHP)</th>
            <th>Tax Due (PHP)</th>
        </tr>

        <?php
        foreach ($rollo_products as $product_name => $data) {
            $price = (float) $data[0];
            $stock = (int) $data[1];

            $reorder = get_reorder_message($stock);
            $total_value = get_total_value($price, $stock);
            $tax_due = get_tax_due($price, $stock, $tax_rate);

            echo "<tr>";
            echo "<td>" . htmlspecialchars($product_name) . "</td>";
            echo "<td>" . $stock . "</td>";
            echo "<td>" . $reorder . "</td>";
            echo "<td>PHP " . number_format($total_value, 2) . "</td>";
            echo "<td>PHP " . number_format($tax_due, 2) . "</td>";
            echo "</tr>";
        }
        ?>
    </table>

    <p><a href="index.php">Back to Order Page</a></p>
</div>

<?php include "footer.php"; ?>