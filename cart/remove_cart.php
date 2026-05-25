<?php

session_start();

include '../config/db.php';

if(!isset($_SESSION['user_id'])){

    header("Location: ../auth/login.php");
    exit();

}

$user_id = $_SESSION['user_id'];

$id = intval($_GET['id']);

$stmt = $conn->prepare("DELETE FROM cart
                        WHERE id=? AND user_id=?");

$stmt->bind_param("ii", $id, $user_id);

$stmt->execute();

header("Location: view_cart.php");

exit();

?>