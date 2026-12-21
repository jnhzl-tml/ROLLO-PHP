<?php include 'header.php'; ?>
<?php include 'menu.php'; ?>

<h2>Place Your Order</h2>
<form method="POST" action="process.php">
    <label>Name</label>
    <input name="customer_name" required>

    <label>Customer Type</label>
    <select name="customer_type">
        <option value="student">Student (10% off)</option>
        <option value="employee">Employee (5% off)</option>
        <option value="guest">Guest</option>
    </select>

    <label>Order Option</label>
    <select name="menu_code">
        <option value="CLASSIC_SOLO">Classic Cinnamon Roll - SOLO (₱70.00)</option>
        <option value="CLASSIC_4">Classic Cinnamon Roll - 4PCS (₱260.00)</option>
        <option value="CLASSIC_6">Classic Cinnamon Roll - 6PCS (₱380.00)</option>
        <option value="COOKIE_SOLO">Cookie Dough Roll - SOLO (₱80.00)</option>
        <option value="COOKIE_4">Cookie Dough Roll - 4PCS (₱300.00)</option>
        <option value="COOKIE_6">Cookie Dough Roll - 6PCS (₱430.00)</option>
        <option value="BISCOFF_SOLO">Biscoff Roll - SOLO (₱90.00)</option>
        <option value="BISCOFF_4">Biscoff Roll - 4PCS (₱340.00)</option>
        <option value="BISCOFF_6">Biscoff Roll - 6PCS (₱510.00)</option>
        <option value="OREO_SOLO">Oreo Roll - SOLO (₱85.00)</option>
        <option value="OREO_4">Oreo Roll - 4PCS (₱320.00)</option>
        <option value="OREO_6">Oreo Roll - 6PCS (₱480.00)</option>
        <option value="ASSORTED_4">Assorted Rolls - 4PCS (₱320.00)</option>
        <option value="ASSORTED_6">Assorted Rolls - 6PCS (₱450.00)</option>
    </select>

    <label>Birthday Celebrant?</label>
    <select name="birthday">
        <option value="no">No</option>
        <option value="yes">Yes</option>
    </select>

    <label>Quantity</label>
    <input name="quantity" type="number" min="1" max="10" required>

    <label>Budget (PHP)</label>
    <input name="budget" type="number" min="0" step="0.01" required>

    <button type="submit">Process Order</button>
</form>

<?php include 'footer.php'; ?>