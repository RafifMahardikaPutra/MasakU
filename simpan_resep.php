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
    // Cegah data simpan ganda jika tombol diklik lebih dari sekali.
    $sql = "INSERT INTO simpan_resep (id_user, id_post)
            SELECT $id_user, $id_post FROM DUAL
            WHERE NOT EXISTS (
                SELECT 1 FROM simpan_resep WHERE id_user = $id_user AND id_post = $id_post
            )
            AND EXISTS (
                SELECT 1 FROM posts WHERE id_post = $id_post
            )";
    mysqli_query($conn, $sql);
}
?>