<?php
if(isset($_POST['supprimer'])){
    $id = $_POST['id'];
    $stmt = $pdo->prepare("DELETE FROM formations WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: index.php");
    exit;
}
?>