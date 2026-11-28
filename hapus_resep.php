<?php  
include 'connection.php';
session_start();

if (!isset($_SESSION['id_user'])) {
    echo "unauthorized";
    exit();
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "missing_id";
    exit();
}

$id_user = intval($_SESSION['id_user']);
$id_post = intval($_GET['id']);

$sql = "SELECT id_user, foto FROM posts WHERE id_post = $id_post";
$result = mysqli_query($conn, $sql);
$row = $result ? mysqli_fetch_assoc($result) : null;

if ($row && $row['id_user'] == $id_user) {
    
    $sql_likes = "DELETE FROM likes WHERE id_post = $id_post";
    mysqli_query($conn, $sql_likes);

    $sql_simpan = "DELETE FROM simpan_resep WHERE id_post = $id_post";
    mysqli_query($conn, $sql_simpan);

    $sql_post = "DELETE FROM posts WHERE id_post = $id_post";
    $delete_success = mysqli_query($conn, $sql_post);

    if ($delete_success) {
        // Hapus file foto milik resep, tetapi jangan hapus foto default bersama.
        $foto = basename($row['foto']);
        if ($foto !== "" && strpos($foto, 'default') !== 0 && file_exists('makanan/' . $foto)) {
            unlink('makanan/' . $foto);
        }
        echo "success";
        exit();
    } else {
        echo "failed_delete";
    }
} else {
    echo "not_authorized";
}
?>