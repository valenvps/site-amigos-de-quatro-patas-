<?php
require_once '../db.php';

if (!isset($_GET['id']) || empty($_GET['id']) || !isset($_GET['status'])) {
    header("Location: listar.php?error=Parâmetros inválidos.");
    exit;
}

$id = intval($_GET['id']);
$status = $_GET['status'];

if ($status !== 'aprovada' && $status !== 'recusada') {
    header("Location: listar.php?error=Status de alteração inválido.");
    exit;
}

try {
    // 1. Buscar a solicitação correspondente
    $stmt = $pdo->prepare("SELECT * FROM adocoes WHERE id = ?");
    $stmt->execute([$id]);
    $solicitacao = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$solicitacao) {
        header("Location: listar.php?error=Solicitação de adoção não encontrada.");
        exit;
    }
    
    if ($solicitacao['status'] !== 'pendente') {
        header("Location: listar.php?error=Esta solicitação já foi finalizada anteriormente (Status: " . $solicitacao['status'] . ").");
        exit;
    }
    
    $animal_id = $solicitacao['animal_id'];
    
    // Iniciar transação
    $pdo->beginTransaction();
    
    if ($status === 'aprovada') {
        // A) Aprovar esta solicitação
        $stmt = $pdo->prepare("UPDATE adocoes SET status = 'aprovada' WHERE id = ?");
        $stmt->execute([$id]);
        
        // B) Mudar o status do animal para 'adotado'
        $stmt = $pdo->prepare("UPDATE animais SET status = 'adotado' WHERE id = ?");
        $stmt->execute([$animal_id]);
        
        // C) Recusar automaticamente outras solicitações pendentes para o mesmo animal
        $stmt = $pdo->prepare("UPDATE adocoes SET status = 'recusada', observacoes = CONCAT(IFNULL(observacoes, ''), ' [Recusada automaticamente pois outro adotante foi aprovado para este animal]') WHERE animal_id = ? AND id != ? AND status = 'pendente'");
        $stmt->execute([$animal_id, $id]);
        
        $success_msg = "Solicitação aprovada com sucesso! O animal foi marcado como adotado.";
    } else {
        // A) Recusar esta solicitação
        $stmt = $pdo->prepare("UPDATE adocoes SET status = 'recusada' WHERE id = ?");
        $stmt->execute([$id]);
        
        // B) Verificar se há alguma outra solicitação pendente para este animal
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM adocoes WHERE animal_id = ? AND status = 'pendente'");
        $stmt->execute([$animal_id]);
        $outras_pendentes = $stmt->fetchColumn();
        
        if ($outras_pendentes == 0) {
            // Se não houver outras solicitações ativas, o animal volta a ficar 'disponível'
            $stmt = $pdo->prepare("UPDATE animais SET status = 'disponível' WHERE id = ?");
            $stmt->execute([$animal_id]);
        }
        
        $success_msg = "Solicitação recusada com sucesso.";
    }
    
    // Confirmar transação
    $pdo->commit();
    
    header("Location: listar.php?success=" . urlencode($success_msg));
    exit;
} catch (PDOException $e) {
    $pdo->rollBack();
    header("Location: listar.php?error=Erro ao processar alteração de status: " . urlencode($e->getMessage()));
    exit;
}
?>
