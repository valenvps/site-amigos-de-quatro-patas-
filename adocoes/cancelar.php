<?php
require_once '../db.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: listar.php?error=ID de solicitação inválido.");
    exit;
}

$id = intval($_GET['id']);

try {
    // 1. Buscar a solicitação antes de excluir
    $stmt = $pdo->prepare("SELECT * FROM adocoes WHERE id = ?");
    $stmt->execute([$id]);
    $sol = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$sol) {
        header("Location: listar.php?error=Solicitação não encontrada.");
        exit;
    }
    
    $animal_id = $sol['animal_id'];
    $status_sol = $sol['status'];
    
    $pdo->beginTransaction();
    
    // 2. Excluir a solicitação
    $stmt = $pdo->prepare("DELETE FROM adocoes WHERE id = ?");
    $stmt->execute([$id]);
    
    // 3. Atualizar o status do animal se necessário
    if ($status_sol === 'aprovada') {
        // Se a solicitação estava aprovada (animal adotado), ele volta a ficar disponível
        $stmt = $pdo->prepare("UPDATE animais SET status = 'disponível' WHERE id = ?");
        $stmt->execute([$animal_id]);
    } elseif ($status_sol === 'pendente') {
        // Se a solicitação estava pendente (animal em processo), verificar se há OUTRA pendente
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM adocoes WHERE animal_id = ? AND status = 'pendente'");
        $stmt->execute([$animal_id]);
        $outras_pendentes = $stmt->fetchColumn();
        
        if ($outras_pendentes == 0) {
            // Nenhuma outra solicitação pendente, o animal volta a ficar disponível
            $stmt = $pdo->prepare("UPDATE animais SET status = 'disponível' WHERE id = ? AND status = 'em processo'");
            $stmt->execute([$animal_id]);
        }
    }
    
    $pdo->commit();
    
    header("Location: listar.php?success=Solicitação de adoção cancelada e excluída com sucesso!");
    exit;
} catch (PDOException $e) {
    $pdo->rollBack();
    header("Location: listar.php?error=Erro ao cancelar solicitação: " . urlencode($e->getMessage()));
    exit;
}
?>
