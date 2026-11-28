<?php
header("Content-Type: application/json; charset=UTF-8");
include '../connection.php';
session_start();

$id_user = isset($_GET['id_user']) ? intval($_GET['id_user']) : 0;
$kondisi = [];

if (isset($_GET['kategori']) && $_GET['kategori'] !== '') {
    $kategori = mysqli_real_escape_string($conn, $_GET['kategori']);
    $kondisi[] = "posts.kategori = '$kategori'";
}
if (isset($_GET['search']) && $_GET['search'] !== '') {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $kondisi[] = "(posts.nama_makanan LIKE '%$search%' OR posts.bahan_bahan LIKE '%$search%')";
}

$where = count($kondisi) > 0 ? "WHERE " . implode(" AND ", $kondisi) : "";

$sql = "SELECT posts.id_post, posts.nama_makanan, posts.bahan_bahan, posts.langkah_langkah, posts.foto, posts.created_at, posts.kategori, users.name, users.id_user AS post_owner_id,
    (SELECT COUNT(*) FROM likes WHERE likes.id_post = posts.id_post) AS like_count,
    (SELECT COUNT(*) FROM likes WHERE likes.id_post = posts.id_post AND likes.id_user = $id_user) AS user_liked,
    (SELECT COUNT(*) FROM simpan_resep WHERE simpan_resep.id_post = posts.id_post AND simpan_resep.id_user = $id_user) AS user_saved
    FROM posts JOIN users ON posts.id_user = users.id_user $where ORDER BY posts.id_post DESC";
    
$result = mysqli_query($conn, $sql);
$resep_list = [];

while ($row = mysqli_fetch_assoc($result)) {
    $resep_list[] = [
        "id_post" => intval($row['id_post']),
        "nama_makanan" => htmlspecialchars($row['nama_makanan'], ENT_QUOTES, 'UTF-8'),
        "bahan_bahan" => htmlspecialchars($row['bahan_bahan'], ENT_QUOTES, 'UTF-8'),
        "langkah_langkah" => htmlspecialchars($row['langkah_langkah'], ENT_QUOTES, 'UTF-8'),
        "foto" => $row['foto'],
        "kategori" => $row['kategori'],
        "author_name" => htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'),
        "created_at" => $row['created_at'],
        "like_count" => intval($row['like_count']),
        "is_own_post" => ($row['post_owner_id'] == $id_user),
        "user_liked" => (intval($row['user_liked']) > 0),
        "user_saved" => (intval($row['user_saved']) > 0)
    ];
}
echo json_encode($resep_list);
?>