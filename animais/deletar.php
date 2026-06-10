<?php
require_once '../db.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: listar.php?error=ID de animal inválido.");
    exit;
}

$id = intval($_GET['id']);

try {
    // 1. Verificar se o animal possui solicitações de adoção vinculadas
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM adocoes WHERE animal_id = ?");
    $stmt->execute([$id]);
    $count = $stmt->fetchColumn();
    
    if ($count > 0) {
        header("Location: listar.php?error=Não é possível excluir este animal. Existem solicitações de adoção vinculadas a ele.");
        exit;
    }
    
    // 2. Buscar a foto para exclusão física do arquivo se estiver na pasta uploads
    $stmt = $pdo->prepare("SELECT foto FROM animais WHERE id = ?");
    $stmt->execute([$id]);
    $foto = $stmt->fetchColumn();
    
    // 3. Excluir o registro do animal
    $stmt = $pdo->prepare("DELETE FROM animais WHERE id = ?");
    $stmt->execute([$id]);
    
    // 4. Se a exclusão no banco funcionar, remover o arquivo fisicamente
    if ($foto && strpos($foto, 'uploads/') === 0 && file_exists('../' . $foto)) {
        @unlink('../' . $foto);
    }
    
    header("Location: listar.php?success=Animal excluído com sucesso!");
    exit;
} catch (PDOException $e) {
    header("Location: listar.php?error=Erro ao excluir animal: " . urlencode($e->getMessage()));
    exit;
}
?>
