<?php
require_once '../db.php';

$active_page = 'adocoes';
$path_prefix = '../';
include '../includes/header.php';

// Buscar todas as solicitações de adoção
try {
    $stmt = $pdo->query("
        SELECT 
            ad.id, 
            ad.data_solicitacao, 
            ad.status, 
            ad.observacoes, 
            an.nome AS animal_nome, 
            an.foto AS animal_foto,
            an.id AS animal_id,
            ado.nome AS adotante_nome, 
            ado.email AS adotante_email
        FROM adocoes ad
        JOIN animais an ON ad.animal_id = an.id
        JOIN adotantes ado ON ad.adotante_id = ado.id
        ORDER BY ad.id DESC
    ");
    $solicitacoes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error_msg = "Erro ao buscar solicitações: " . $e->getMessage();
}
?>

<div class="container">
    <?php if (isset($_GET['success'])): ?>
        <div class="alert-custom alert-success-custom">
            ✓ <?php echo htmlspecialchars($_GET['success']); ?>
        </div>
    <?php endif; ?>
    <?php if (isset($_GET['error'])): ?>
        <div class="alert-custom alert-danger-custom">
            ⚠ <?php echo htmlspecialchars($_GET['error']); ?>
        </div>
    <?php endif; ?>

    <h2 class="titulo-secao">Solicitações de Adoção</h2>
    
    <div class="btn-container">
        <a href="solicitar.php" class="btn-primary-custom">🐾 Iniciar Nova Solicitação de Adoção</a>
    </div>
    
    <div class="table-container">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Animal</th>
                    <th>Adotante</th>
                    <th>Data Solicitação</th>
                    <th>Status</th>
                    <th>Observações</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($solicitacoes)): ?>
                    <tr>
                        <td colspan="7" style="text-align: center;">Nenhuma solicitação de adoção registrada.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($solicitacoes as $sol): ?>
                        <tr>
                            <td><?php echo $sol['id']; ?></td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <img src="<?php echo $path_prefix . htmlspecialchars($sol['animal_foto']); ?>" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                                    <strong><?php echo htmlspecialchars($sol['animal_nome']); ?></strong>
                                </div>
                            </td>
                            <td>
                                <strong><?php echo htmlspecialchars($sol['adotante_name'] ?? $sol['adotante_nome']); ?></strong><br>
                                <small style="color: #666;"><?php echo htmlspecialchars($sol['adotante_email']); ?></small>
                            </td>
                            <td><?php echo date('d/m/Y H:i', strtotime($sol['data_solicitacao'])); ?></td>
                            <td>
                                <span class="badge badge-<?php 
                                    if($sol['status'] == 'pendente') echo 'pendente';
                                    elseif($sol['status'] == 'aprovada') echo 'aprovada';
                                    else echo 'recusada';
                                ?>">
                                    <?php echo htmlspecialchars(ucfirst($sol['status'])); ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($sol['observacoes'] ?: '-'); ?></td>
                            <td style="white-space: nowrap;">
                                <?php if ($sol['status'] === 'pendente'): ?>
                                    <a href="atualizar_status.php?id=<?php echo $sol['id']; ?>&status=aprovada" class="btn-sm btn-info" style="background-color: #2f8f3a; color: white;">Aprovar</a>
                                    <a href="atualizar_status.php?id=<?php echo $sol['id']; ?>&status=recusada" class="btn-sm btn-edit" style="background-color: #d32f2f; color: white;">Recusar</a>
                                <?php endif; ?>
                                <a href="#" onclick="confirmarCancelamento(<?php echo $sol['id']; ?>)" class="btn-sm btn-danger" title="Cancelar e Excluir">Excluir</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function confirmarCancelamento(id) {
    if (confirm("Tem certeza que deseja cancelar/excluir esta solicitação de adoção?")) {
        window.location.href = "cancelar.php?id=" + id;
    }
}
</script>

<?php
include '../includes/footer.php';
?>
