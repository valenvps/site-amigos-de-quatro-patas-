<?php
require_once '../db.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: listar.php?error=ID de adotante inválido.");
    exit;
}

$id = intval($_GET['id']);

try {
    // 1. Verificar se o adotante possui solicitações de adoção vinculadas
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM adocoes WHERE adotante_id = ?");
    $stmt->execute([$id]);
    $count = $stmt->fetchColumn();
    
    if ($count > 0) {
        header("Location: listar.php?error=Não é possível excluir este adotante. Existem solicitações de adoção vinculadas a ele.");
        exit;
    }
    
    // 2. Excluir o registro do adotante
    $stmt = $pdo->prepare("DELETE FROM adotantes WHERE id = ?");
    $stmt->execute([$id]);
    
    header("Location: listar.php?success=Adotante excluído com sucesso!");
    exit;
} catch (PDOException $e) {
    header("Location: listar.php?error=Erro ao excluir adotante: " . urlencode($e->getMessage()));
    exit;
}
?>
