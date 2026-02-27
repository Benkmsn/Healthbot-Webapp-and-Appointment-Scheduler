<?php
session_start(); // Add this line
require 'database.php';

$userId = $_SESSION['user_id'];
$db = get_db();

// Fetch the user data
$stmt = $db->prepare("SELECT avatar FROM users WHERE id = :id");
$stmt->bindValue(':id', $userId); // Replace $userId with the actual user ID
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Output the user's avatar
header('Content-Type: application/json');
echo json_encode(array('avatar' => $user['avatar']));
?>