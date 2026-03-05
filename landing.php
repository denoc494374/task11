<?php
require 'insert.php';
require 'update.php';
require 'delete.php';
require 'select.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DineOut</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f8;
            font-family: sans-serif;
        }
        .navbar {
            background-color: #343a40;
        }
        .card {
            border: 1px solid #dee2e6;
            border-radius: 8px;
        }
        .table thead {
            background-color: #343a40;
            color: #fff;
        }
        .nav-tabs .nav-link.active {
            font-weight: 600;
            color: #343a40;
        }
    </style>
</head>
<body>

<!--navbar-->
<nav class="navbar navbar-dark px-4 mb-4">
    <span class="navbar-brand fw-semibold">🍽 Dine out or Take in</span>
</nav>

<div class="container pb-5">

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

$activeTab = $_GET['tab'] ?? 'orders';
if (isset($_GET['edit_customer'])) $activeTab = 'customers';
if (isset($_GET['edit_menuitem'])) $activeTab = 'menuitems';
if (isset($_GET['edit_order']))    $activeTab = 'orders';
?>

<!--tabs-->
<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <button class="nav-link <?= $activeTab === 'orders' ? 'active' : '' ?>" onclick="switchTab('orders', this)">📋 Orders</button>
    </li>
    <li class="nav-item">
        <button class="nav-link <?= $activeTab === 'menuitems' ? 'active' : '' ?>" onclick="switchTab('menuitems', this)">🍜 Menu Items</button>
    </li>
    <li class="nav-item">
        <button class="nav-link <?= $activeTab === 'customers' ? 'active' : '' ?>" onclick="switchTab('customers', this)">👤 Customers</button>
    </li>
</ul>


<!--orders-->
<div id="tab-orders" <?= $activeTab !== 'orders' ? 'style="display:none"' : '' ?>>
    <div class="card p-4 mb-4">
        <h6 class="fw-semibold mb-3"><?= $editOrder ? 'Update Order' : 'Add Order' ?></h6>
        <form method="POST">
            <?php if (!empty($editOrder)): ?>
                <input type="hidden" name="order_id" value="<?= $editOrder['order_id'] ?>">
            <?php endif; ?>
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Customer</label>
                    <select class="form-select" name="customer_id" required>
                        <option value="">-- Select Customer --</option>
                        <?php foreach ($customers as $customer): ?>
                            <option value="<?= $customer['customer_id'] ?>"
                                <?= (!empty($editOrder) && $editOrder['customer_id'] == $customer['customer_id']) ? 'selected' : '' ?>>
                                <?= $customer['first_name'] . ' ' . $customer['last_name'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Menu Item</label>
                    <select class="form-select" name="item_id" required>
                        <option value="">-- Select Item --</option>
                        <?php foreach ($menuitems as $item): ?>
                            <option value="<?= $item['item_id'] ?>"
                                <?= (!empty($editOrder) && $editOrder['item_id'] == $item['item_id']) ? 'selected' : '' ?>>
                                <?= $item['dish_name'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Order Date</label>
                    <input type="datetime-local" class="form-control" name="order_date"
                        value="<?= !empty($editOrder) ? date('Y-m-d\TH:i', strtotime($editOrder['order_date'])) : '' ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Quantity</label>
                    <input type="number" class="form-control" name="quantity" min="1"
                        value="<?= !empty($editOrder) ? $editOrder['quantity'] : '' ?>" required>
                </div>
            </div>
            <div class="mt-3">
                <?php if (!empty($editOrder)): ?>
                    <button type="submit" name="update_order" class="btn btn-sm btn-primary">Update Order</button>
                    <a href="landing.php" class="btn btn-sm btn-outline-secondary ms-2">Cancel</a>
                <?php else: ?>
                    <button type="submit" name="add_order" class="btn btn-sm btn-dark">Add Order</button>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="card p-4">
        <h6 class="fw-semibold mb-3">Orders List</h6>
        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle mb-0">
                <thead>
                    <tr>
                        <th>Order ID</th><th>Customer</th><th>Dish</th><th>Order Date</th><th>Total Price</th><th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?= $order['order_id'] ?></td>
                        <td><?= $order['customer_name'] ?></td>
                        <td><?= $order['dish_name'] . '(' . $order['quantity'] . ')' ?></td>
                        <td><?= $order['order_date'] ?></td>
                        <td>₱<?= number_format($order['total_price'], 2) ?></td>
                        <td>
                            <a href="?edit_order=<?= $order['order_id'] ?>" class="btn btn-sm btn-outline-primary me-1">Edit</a>
                            <a href="?delete_order=<?= $order['order_id'] ?>" class="btn btn-sm btn-outline-danger"
                                onclick="return confirm('Delete this order?')">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($orders)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-3">No orders found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


<!--menu items-->
<div id="tab-menuitems" <?= $activeTab !== 'menuitems' ? 'style="display:none"' : '' ?>>
    <div class="card p-4 mb-4">
        <h6 class="fw-semibold mb-3"><?= $editMenuItem ? 'Update Menu Item' : 'Add Menu Item' ?></h6>
        <form method="POST">
            <?php if (!empty($editMenuItem)): ?>
                <input type="hidden" name="item_id" value="<?= $editMenuItem['item_id'] ?>">
            <?php endif; ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Dish Name</label>
                    <input type="text" class="form-control" name="dish_name"
                        value="<?= !empty($editMenuItem) ? $editMenuItem['dish_name'] : '' ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Price (₱)</label>
                    <input type="number" step="0.01" class="form-control" name="price"
                        value="<?= !empty($editMenuItem) ? $editMenuItem['price'] : '' ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Category <span class="text-muted">(optional)</span></label>
                    <input type="text" class="form-control" name="category"
                        value="<?= !empty($editMenuItem) ? $editMenuItem['category'] : '' ?>">
                </div>
            </div>
            <div class="mt-3">
                <?php if (!empty($editMenuItem)): ?>
                    <button type="submit" name="update_menuitem" class="btn btn-sm btn-primary">Update Item</button>
                    <a href="landing.php" class="btn btn-sm btn-outline-secondary ms-2">Cancel</a>
                <?php else: ?>
                    <button type="submit" name="add_menuitem" class="btn btn-sm btn-dark">Add Menu Item</button>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="card p-4">
        <h6 class="fw-semibold mb-3">Menu Items List</h6>
        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle mb-0">
                <thead>
                    <tr>
                        <th>ID</th><th>Dish Name</th><th>Price</th><th>Category</th><th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($menuitems as $item): ?>
                    <tr>
                        <td><?= $item['item_id'] ?></td>
                        <td><?= $item['dish_name'] ?></td>
                        <td>₱<?= number_format($item['price'], 2) ?></td>
                        <td><?= $item['category'] ?: '<span class="text-muted">—</span>' ?></td>
                        <td>
                            <a href="?edit_menuitem=<?= $item['item_id'] ?>" class="btn btn-sm btn-outline-primary me-1">Edit</a>
                            <a href="?delete_menuitem=<?= $item['item_id'] ?>" class="btn btn-sm btn-outline-danger"
                                onclick="return confirm('Delete this item?')">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($menuitems)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-3">No menu items found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


<!--customers-->
<div id="tab-customers" <?= $activeTab !== 'customers' ? 'style="display:none"' : '' ?>>
    <div class="card p-4 mb-4">
        <h6 class="fw-semibold mb-3"><?= $editCustomer ? 'Update Customer' : 'Add Customer' ?></h6>
        <form method="POST">
            <?php if (!empty($editCustomer)): ?>
                <input type="hidden" name="customer_id" value="<?= $editCustomer['customer_id'] ?>">
            <?php endif; ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">First Name</label>
                    <input type="text" class="form-control" name="first_name"
                        value="<?= !empty($editCustomer) ? $editCustomer['first_name'] : '' ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Last Name</label>
                    <input type="text" class="form-control" name="last_name"
                        value="<?= !empty($editCustomer) ? $editCustomer['last_name'] : '' ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Phone Number <span class="text-muted">(optional)</span></label>
                    <input type="text" class="form-control" name="phone_number"
                        value="<?= !empty($editCustomer) ? $editCustomer['phone_number'] : '' ?>">
                </div>
            </div>
            <div class="mt-3">
                <?php if (!empty($editCustomer)): ?>
                    <button type="submit" name="update_customer" class="btn btn-sm btn-primary">Update Customer</button>
                    <a href="landing.php" class="btn btn-sm btn-outline-secondary ms-2">Cancel</a>
                <?php else: ?>
                    <button type="submit" name="add_customer" class="btn btn-sm btn-dark">Add Customer</button>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="card p-4">
        <h6 class="fw-semibold mb-3">Customer List</h6>
        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle mb-0">
                <thead>
                    <tr>
                        <th>ID</th><th>First Name</th><th>Last Name</th><th>Phone Number</th><th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($customers as $customer): ?>
                    <tr>
                        <td><?= $customer['customer_id'] ?></td>
                        <td><?= $customer['first_name'] ?></td>
                        <td><?= $customer['last_name'] ?></td>
                        <td><?= $customer['phone_number'] ?: '<span class="text-muted">—</span>' ?></td>
                        <td>
                            <a href="?edit_customer=<?= $customer['customer_id'] ?>" class="btn btn-sm btn-outline-primary me-1">Edit</a>
                            <a href="?delete_customer=<?= $customer['customer_id'] ?>" class="btn btn-sm btn-outline-danger"
                                onclick="return confirm('Delete this customer?')">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($customers)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-3">No customers found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function switchTab(tab, el) {
    ['orders', 'menuitems', 'customers'].forEach(t => {
        document.getElementById('tab-' + t).style.display = (t === tab) ? 'block' : 'none';
    });
    document.querySelectorAll('.nav-link').forEach(btn => btn.classList.remove('active'));
    el.classList.add('active');
}
</script>
</body>
</html>
