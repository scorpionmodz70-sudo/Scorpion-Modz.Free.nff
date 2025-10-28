<?php
session_start(); // Start the session to manage admin authentication

require_once __DIR__ . '/../../includes/db.php'; // Include the database connection file

// Check if the admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../../index.php'); // Redirect to login page if not authenticated
    exit;
}

// Get the 'id' parameter from the URL
$id = $_GET['id'] ?? null;

// If no ID is provided, redirect back to the dashboard
if (!$id) {
    header("Location: ../dashboard.php");
    exit;
}

// Prepare and execute the SQL DELETE statement
$stmt = $pdo->prepare("DELETE FROM `keys` WHERE id = ?");
$stmt->execute([$id]);

// Redirect back to the dashboard after deletion
header("Location: ../dashboard.php");
exit;

//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh
//________CREDITS_____https://t.me/Newbotprexh