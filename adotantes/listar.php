<?php
require_once '../db.php';

$active_page = 'adotantes';
$path_prefix = '../';
include '../includes/header.php';

// Buscar todos os adotantes
try {
    $stmt = $pdo->query("SELECT * FROM adotantes ORDER BY id DESC");
    $adotantes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error_msg = "Erro ao buscar adotantes: " . $e->getMessage();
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

    <h2 class="titulo-secao">Gerenciamento de Adotantes</h2>
    
    <div class="btn-container">
        <a href="cadastrar.php" class="btn-primary-custom">➕ Cadastrar Novo Adotante</a>
    </div>
    
    <div class="table-container">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Telefone</th>
                    <th>Endereço</th>
                    <th>Data de Cadastro</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($adotantes)): ?>
                    <tr>
                        <td colspan="7" style="text-align: center;">Nenhum adotante cadastrado.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($adotantes as $adotante): ?>
                        <tr>
                            <td><?php echo $adotante['id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($adotante['nome']); ?></strong></td>
                            <td><?php echo htmlspecialchars($adotante['email']); ?></td>
                            <td><?php echo htmlspecialchars($adotante['telefone'] ?: 'Não informado'); ?></td>
                            <td><?php echo htmlspecialchars($adotante['endereco'] ?: 'Não informado'); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($adotante['data_cadastro'])); ?></td>
                            <td style="white-space: nowrap;">
                                <a href="editar.php?id=<?php echo $adotante['id']; ?>" class="btn-sm btn-edit">Editar</a>
                                <a href="#" onclick="confirmarExclusao(<?php echo $adotante['id']; ?>, '<?php echo htmlspecialchars(addslashes($adotante['nome'])); ?>')" class="btn-sm btn-danger">Excluir</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function confirmarExclusao(id, nome) {
    if (confirm("Tem certeza que deseja excluir o(a) adotante '" + nome + "'?")) {
        window.location.href = "deletar.php?id=" + id;
    }
}
</script>

<?php
include '../includes/footer.php';
?>
