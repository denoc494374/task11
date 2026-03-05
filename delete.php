<?php
require 'config.php';

// DELETE CUSTOMER
if (isset($_GET['delete_customer'])) {
    $customer_id = $_GET['delete_customer'];
    //delete all orders related to this customer
    $stmt = $pdo->prepare("DELETE FROM orders WHERE customer_id = ?");
    $stmt->execute([$customer_id]);
    //delete the customer
    $stmt = $pdo->prepare("DELETE FROM customers WHERE customer_id = ?");
    $stmt->execute([$customer_id]);
    header("Location: landing.php?tab=customers");
    exit;
}

// DELETE MENU ITEM
if (isset($_GET['delete_menuitem'])) {
    $item_id = $_GET['delete_menuitem'];
    //delete all orders related to this menu item
    $stmt = $pdo->prepare("DELETE FROM orders WHERE item_id = ?");
    $stmt->execute([$item_id]);
    //delete the menu item
    $stmt = $pdo->prepare("DELETE FROM menuitems WHERE item_id = ?");
    $stmt->execute([$item_id]);
    header("Location: landing.php?tab=menuitems");
    exit;
}

// DELETE ORDER
if (isset($_GET['delete_order'])) {
    $order_id = $_GET['delete_order'];
    $stmt = $pdo->prepare("DELETE FROM orders WHERE order_id = ?");
    $stmt->execute([$order_id]);
    header("Location: landing.php?tab=orders");
    exit;
}
?>
