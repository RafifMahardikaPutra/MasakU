<?php  
include 'connection.php';
session_start();

if (!isset($_SESSION['id_user'])) {
    header('Location: login.php');
    exit();
}

$id_user = intval($_SESSION['id_user']);
$id_post = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_post > 0) {
    $sql = "DELETE FROM simpan_resep WHERE id_user = $id_user AND id_post = $id_post";
    mysqli_query($conn, $sql);
}
?>
