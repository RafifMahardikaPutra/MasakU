<?php
session_start();


$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';
$from = isset($_GET['from']) ? $_GET['from'] : 'index'; 

// Batasi nilai from agar tidak bisa dipakai untuk menyisipkan kode.
if (!in_array($from, ['index', 'profile'], true)) {
    $from = 'index';
}

$id_user = isset($_SESSION['id_user']) ? intval($_SESSION['id_user']) : 0;


// Bangun URL API berdasarkan host yang sedang dipakai, bukan hardcode localhost.
$skema = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
$folder = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
$apiUrl = $skema . "://" . $host . $folder . "/rest/list_makanan.php";
$queryString = "?kategori=" . urlencode($kategori) . "&search=" . urlencode($search) . "&id_user=" . $id_user;


$resepJson = @file_get_contents($apiUrl . $queryString);

if ($resepJson === FALSE) {
    echo "<p>Gagal mengambil data resep.</p>";
    exit();
}


$resepList = json_decode($resepJson, true);

if (!empty($resepList) && is_array($resepList)) {
    $halamanTujuan = ($from === 'profile') ? 'profile.php' : 'index.php';

    foreach ($resepList as $resep) {
        $postId = intval($resep['id_post']);
        $kategoriResep = htmlspecialchars($resep['kategori'] ?? '', ENT_QUOTES, 'UTF-8');
        $fotoResep = htmlspecialchars($resep['foto'] ?? 'default.png', ENT_QUOTES, 'UTF-8');
        $createdAt = htmlspecialchars($resep['created_at'] ?? '', ENT_QUOTES, 'UTF-8');
        
        echo "<div id='post-container-$postId'>";
            
            echo "<div class='recipe-card' id='post-view-$postId'>";
                echo "<a href='detail_resep.php?id=$postId&from=$from'>";
                echo "<img src='makanan/{$fotoResep}' class='recipe-img' alt='{$resep['nama_makanan']}'>";
                echo "</a>";
                
                echo "<div class='recipe-body'>";
                    echo "<span class='recipe-category'>{$kategoriResep}</span>";
                    echo "<h3><a href='detail_resep.php?id=$postId&from=$from'>{$resep['nama_makanan']}</a></h3>";
                    echo "<p class='recipe-meta'>Oleh {$resep['author_name']} • {$createdAt}</p>";
                    echo "<p>Suka: {$resep['like_count']}</p>";
                    
                    if (!empty($resep['is_own_post'])) {
                        if ($from === 'index') {
                            echo "";
                        } else {
                            echo "<button type='button' onclick='FormEdit($postId)'>Edit Resep</button> ";
                            echo "<button type='button' onclick='hapusResep($postId, \"$halamanTujuan\")'>Hapus Resep</button>";
                        }
                    } else {
                        echo $resep['user_liked'] ? "<button onclick='unlikeResep($postId)'>Unlike</button> " : "<button onclick='likeResep($postId)'>Like</button> ";
                        echo $resep['user_saved'] ? "<button onclick='hapusSimpan($postId)'>Hapus Simpan</button>" : "<button onclick='simpanResep($postId)'>Simpan Resep</button>";
                    }
                echo "</div>";
            echo "</div>";
            
        echo "</div>";
    }
} else {
    echo "<p>Tidak ada resep ditemukan.</p>";
}
?>