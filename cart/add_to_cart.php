<?php

session_start();

include '../config/db.php';

if(!isset($_SESSION['user_id'])){

    header("Location: ../auth/login.php");
    exit();

}

$user_id = $_SESSION['user_id'];

if(!isset($_GET['id'])){

    header("Location: menu.php");
    exit();

}

$item_id = intval($_GET['id']);



$check = $conn->prepare("SELECT * FROM cart
                         WHERE user_id=? AND item_id=?");

$check->bind_param("ii", $user_id, $item_id);

$check->execute();

$result = $check->get_result();



if($result->num_rows > 0){

    $update = $conn->prepare("UPDATE cart
                              SET quantity = quantity + 1
                              WHERE user_id=? AND item_id=?");

    $update->bind_param("ii", $user_id, $item_id);

    $update->execute();

}



else{

    $insert = $conn->prepare("INSERT INTO cart(user_id, item_id, quantity)
                              VALUES(?,?,1)");

    $insert->bind_param("ii", $user_id, $item_id);

    $insert->execute();

}

header("Location: menu.php?success=1");

exit();

?>