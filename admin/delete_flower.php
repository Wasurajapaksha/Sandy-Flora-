<?php
include '../includes/db.php';

$id = $_GET['id'] ?? 0;

if ($id) {
    try {
        // Delete කරන්න කලින් image file එකත් delete කරනවා
        $stmt = $pdo->prepare("SELECT image FROM flower WHERE flower_id = ?");
        $stmt->execute([$id]);
        $flower = $stmt->fetch();
        
        if ($flower && file_exists("../images/flowers/" . $flower['image'])) {
            unlink("../images/flowers/" . $flower['image']);
        }

        // DB එකෙන් delete කරනවා
        $stmt = $pdo->prepare("DELETE FROM flower WHERE flower_id = ?");
        $stmt->execute([$id]);
        
    } catch (\PDOException $e) {
        // if Error come, redirect
    }
}

header("Location: flowers.php?deleted=1");
exit();
?>