<?php
require_once '../db.php';

$active_page = 'animais';
$path_prefix = '../';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: listar.php?error=ID de animal inválido.");
    exit;
}

$id = intval($_GET['id']);

try {
    $stmt = $pdo->prepare("SELECT * FROM animais WHERE id = ?");
    $stmt->execute([$id]);
    $animal = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$animal) {
        header("Location: listar.php?error=Animal não encontrado.");
        exit;
    }
} catch (PDOException $e) {
    header("Location: listar.php?error=Erro ao buscar detalhes do animal: " . urlencode($e->getMessage()));
    exit;
}

include '../includes/header.php';
?>

<div class="container">
    <div class="btn-container">
        <a href="listar.php" class="btn-secondary-custom">⬅ Voltar para Listagem</a>
        <a href="editar.php?id=<?php echo $animal['id']; ?>" class="btn-warning-custom">✏ Editar Animal</a>
    </div>

    <div class="detail-card">
        <img class="detail-img" src="<?php echo $path_prefix . htmlspecialchars($animal['foto']); ?>" alt="<?php echo htmlspecialchars($animal['nome']); ?>">
        
        <div class="detail-info">
            <h2><?php echo htmlspecialchars($animal['nome']); ?></h2>
            
            <p><strong>Espécie:</strong> <?php echo htmlspecialchars(ucfirst($animal['especie'])); ?></p>
            <p><strong>Raça:</strong> <?php echo htmlspecialchars($animal['raca'] ?: 'Não especificada'); ?></p>
            <p><strong>Idade:</strong> <?php echo htmlspecialchars($animal['idade'] !== null ? $animal['idade'] . ' anos' : 'Não informada'); ?></p>
            <p><strong>Porte:</strong> <?php echo htmlspecialchars(ucfirst($animal['porte'])); ?></p>
            <p><strong>Sexo:</strong> <?php echo htmlspecialchars(ucfirst($animal['sexo'])); ?></p>
            <p><strong>Data de Cadastro:</strong> <?php echo date('d/m/Y H:i', strtotime($animal['data_cadastro'])); ?></p>
            
            <p><strong>Status:</strong> 
                <span class="badge badge-<?php 
                  if($animal['status']=='disponível') echo 'disponivel';
                  elseif($animal['status']=='em processo') echo 'processo';
                  else echo 'adotado';
                ?>">
                  <?php echo htmlspecialchars(ucfirst($animal['status'])); ?>
                </span>
            </p>

            <p style="margin-top: 20px;">
                <strong>Descrição:</strong><br>
                <?php echo nl2br(htmlspecialchars($animal['descricao'] ?: 'Sem descrição registrada.')); ?>
            </p>

            <?php if ($animal['status'] == 'disponível'): ?>
                <div style="margin-top: 30px;">
                    <a href="../adocoes/solicitar.php?animal_id=<?php echo $animal['id']; ?>" class="btn-primary-custom" style="padding: 12px 30px; font-size: 16px; text-align: center;">
                        🐾 Quero Adotar o <?php echo htmlspecialchars($animal['nome']); ?>!
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
include '../includes/footer.php';
?>
