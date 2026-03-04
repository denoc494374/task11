<?php
require 'insert.php';
require 'update.php';
require 'delete.php';
require 'select.php';
?>

<h2>Dine out or Take in</h2>

<?php


$editCustomer = null;
if (isset($_GET['edit_customer'])) {
    $stmt = $pdo->prepare("SELECT * FROM customers WHERE customer_id = ?");
    $stmt->execute([$_GET['edit_customer']]);
    $editCustomer = $stmt->fetch(PDO::FETCH_ASSOC);
}

$editMenuItem = null;
if (isset($_GET['edit_menuitem'])) {
    $stmt = $pdo->prepare("SELECT * FROM menuitems WHERE item_id = ?");
    $stmt->execute([$_GET['edit_menuitem']]);
    $editMenuItem = $stmt->fetch(PDO::FETCH_ASSOC);
}

$editOrder = null;
if (isset($_GET['edit_order'])) {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE order_id = ?");
    $stmt->execute([$_GET['edit_order']]);
    $editOrder = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>


<!-- order section -->
<h3><?= $editOrder ? 'Update Order' : 'Add Order' ?></h3>

<form method="POST">
    <?php if (!empty($editOrder)): ?>
        <input type="hidden" name="order_id" value="<?= $editOrder['order_id'] ?>">
    <?php endif; ?>

    <label>Customer:</label>
    <select name="customer_id" required>
        <option value="">-- Select Customer --</option>
        <?php foreach ($customers as $customer): ?>
            <option value="<?= $customer['customer_id'] ?>"
                <?= (!empty($editOrder) && $editOrder['customer_id'] == $customer['customer_id']) ? 'selected' : '' ?>>
                <?= $customer['first_name'] . ' ' . $customer['last_name'] ?>
            </option>
        <?php endforeach; ?>
    </select><br>

    <label>Menu Item:</label>
    <select name="item_id" required>
        <option value="">-- Select Item --</option>
        <?php foreach ($menuitems as $item): ?>
            <option value="<?= $item['item_id'] ?>"
                <?= (!empty($editOrder) && $editOrder['item_id'] == $item['item_id']) ? 'selected' : '' ?>>
                <?= $item['dish_name'] ?>
            </option>
        <?php endforeach; ?>
    </select><br>

    <label>Order Date:</label>
    <input type="datetime-local" name="order_date" value="<?= !empty($editOrder) ? date('Y-m-d\TH:i', strtotime($editOrder['order_date'])) : '' ?>" required><br>

    <label>Quantity:</label>
    <input type="number" name="quantity" value="<?= !empty($editOrder) ? $editOrder['quantity'] : '' ?>" min="1" required><br>

    <?php if (!empty($editOrder)): ?>
        <button type="submit" name="update_order">Update</button>
        <a href="landing.php">Cancel</a>
    <?php else: ?>
        <button type="submit" name="add_order">Add Order</button>
    <?php endif; ?>
</form>

<hr>

<h3>Orders List</h3>
<table border="1" cellpadding="10">
    <tr>
        <th>Order ID</th>
        <th>Customer</th>
        <th>Dish</th>
        <th>Order Date</th>
        <th>Total Price</th>
        <th>Action</th>
    </tr>
    <?php foreach ($orders as $order): ?>
    <tr>
        <td><?= $order['order_id'] ?></td>
        <td><?= $order['customer_name'] ?></td>
        <td><?= $order['dish_name'] ?></td>
        <td><?= $order['order_date'] ?></td>
        <td>₱<?= number_format($order['total_price'], 2) ?></td>
        <td>
            <a href="?edit_order=<?= $order['order_id'] ?>">Edit</a> |
            <a href="?delete_order=<?= $order['order_id'] ?>">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<!-- customer section -->
<h3><?= $editCustomer ? 'Update Customer' : 'Add Customer' ?></h3>

<form method="POST">
    <?php if (!empty($editCustomer)): ?>
        <input type="hidden" name="customer_id" value="<?= $editCustomer['customer_id'] ?>">
    <?php endif; ?>

    <label>First Name:</label>
    <input type="text" name="first_name" value="<?= !empty($editCustomer) ? $editCustomer['first_name'] : '' ?>" required><br>

    <label>Last Name:</label>
    <input type="text" name="last_name" value="<?= !empty($editCustomer) ? $editCustomer['last_name'] : '' ?>" required><br>

    <label>Phone Number:</label>
    <input type="text" name="phone_number" value="<?= !empty($editCustomer) ? $editCustomer['phone_number'] : '' ?>"><br>

    <?php if (!empty($editCustomer)): ?>
        <button type="submit" name="update_customer">Update</button>
        <a href="landing.php">Cancel</a>
    <?php else: ?>
        <button type="submit" name="add_customer">Add Customer</button>
    <?php endif; ?>
</form>

<hr>

<h3>Customer List</h3>
<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>First Name</th>
        <th>Last Name</th>
        <th>Phone Number</th>
        <th>Action</th>
    </tr>
    <?php foreach ($customers as $customer): ?>
    <tr>
        <td><?= $customer['customer_id'] ?></td>
        <td><?= $customer['first_name'] ?></td>
        <td><?= $customer['last_name'] ?></td>
        <td><?= $customer['phone_number'] ?></td>
        <td>
            <a href="?edit_customer=<?= $customer['customer_id'] ?>">Edit</a> |
            <a href="?delete_customer=<?= $customer['customer_id'] ?>">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>


<!-- menu item section -->

<h3><?= $editMenuItem ? 'Update Menu Item' : 'Add Menu Item' ?></h3>

<form method="POST">
    <?php if (!empty($editMenuItem)): ?>
        <input type="hidden" name="item_id" value="<?= $editMenuItem['item_id'] ?>">
    <?php endif; ?>

    <label>Dish Name:</label>
    <input type="text" name="dish_name" value="<?= !empty($editMenuItem) ? $editMenuItem['dish_name'] : '' ?>" required><br>

    <label>Price:</label>
    <input type="number" step="0.01" name="price" value="<?= !empty($editMenuItem) ? $editMenuItem['price'] : '' ?>" required><br>

    <label>Category:</label>
    <input type="text" name="category" value="<?= !empty($editMenuItem) ? $editMenuItem['category'] : '' ?>"><br>

    <?php if (!empty($editMenuItem)): ?>
        <button type="submit" name="update_menuitem">Update</button>
        <a href="landing.php">Cancel</a>
    <?php else: ?>
        <button type="submit" name="add_menuitem">Add Menu Item</button>
    <?php endif; ?>
</form>

<hr>

<h3>Menu Items List</h3>
<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Dish Name</th>
        <th>Price</th>
        <th>Category</th>
        <th>Action</th>
    </tr>
    <?php foreach ($menuitems as $item): ?>
    <tr>
        <td><?= $item['item_id'] ?></td>
        <td><?= $item['dish_name'] ?></td>
        <td><?= $item['price'] ?></td>
        <td><?= $item['category'] ?></td>
        <td>
            <a href="?edit_menuitem=<?= $item['item_id'] ?>">Edit</a> |
            <a href="?delete_menuitem=<?= $item['item_id'] ?>">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

