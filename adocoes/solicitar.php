<?php
require_once '../db.php';

$active_page = 'adocoes';
$path_prefix = '../';
$error = '';

$pre_selected_animal_id = isset($_GET['animal_id']) ? intval($_GET['animal_id']) : 0;

// Buscar animais disponíveis para adoção (e também o pré-selecionado se ele não estiver disponível para garantir que apareça)
try {
    if ($pre_selected_animal_id > 0) {
        $stmt = $pdo->prepare("SELECT * FROM animais WHERE status = 'disponível' OR id = ? ORDER BY nome ASC");
        $stmt->execute([$pre_selected_animal_id]);
    } else {
        $stmt = $pdo->query("SELECT * FROM animais WHERE status = 'disponível' ORDER BY nome ASC");
    }
    $animais = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Buscar adotantes cadastrados
    $stmt = $pdo->query("SELECT * FROM adotantes ORDER BY nome ASC");
    $adotantes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Erro ao carregar dados: " . $e->getMessage();
}

// Processamento do Envio
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $animal_id = intval($_POST['animal_id']);
    $adotante_id = intval($_POST['adotante_id']);
    $observacoes = trim($_POST['observacoes']);
    
    if ($animal_id <= 0 || $adotante_id <= 0) {
        $error = "Por favor, selecione um animal e um adotante.";
    } else {
        try {
            // Iniciar transação
            $pdo->beginTransaction();
            
            // 1. Criar a solicitação de adoção
            $stmt = $pdo->prepare("INSERT INTO adocoes (animal_id, adotante_id, status, observacoes) VALUES (?, ?, 'pendente', ?)");
            $stmt->execute([$animal_id, $adotante_id, $observacoes]);
            
            // 2. Atualizar status do animal para 'em processo'
            $stmt = $pdo->prepare("UPDATE animais SET status = 'em processo' WHERE id = ?");
            $stmt->execute([$animal_id]);
            
            // Confirmar transação
            $pdo->commit();
            
            header("Location: listar.php?success=Solicitação de adoção registrada com sucesso!");
            exit;
        } catch (PDOException $e) {
            $pdo->rollBack();
            $error = "Erro ao registrar solicitação: " . $e->getMessage();
        }
    }
}

include '../includes/header.php';
?>

<div class="container">
    <div class="btn-container">
        <a href="listar.php" class="btn-secondary-custom">⬅ Voltar para Solicitações</a>
    </div>

    <div class="form-card">
        <h2 style="color: #2f8f3a; margin-bottom: 20px; text-align: center;">Iniciar Solicitação de Adoção</h2>

        <?php if (!empty($error)): ?>
            <div class="alert-custom alert-danger-custom">
                ⚠ <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if (empty($adotantes)): ?>
            <div class="alert-custom alert-danger-custom" style="margin-bottom: 20px;">
                ⚠ Não há adotantes cadastrados no sistema. Para solicitar uma adoção, você deve primeiro <a href="../adotantes/cadastrar.php" style="color: inherit; font-weight: bold; text-decoration: underline;">cadastrar um adotante</a>.
            </div>
        <?php endif; ?>

        <form action="solicitar.php" method="POST">
            <div class="form-group-custom">
                <label for="animal_id">Selecionar Animal *</label>
                <select id="animal_id" name="animal_id" required>
                    <option value="">Selecione um animal disponível...</option>
                    <?php foreach ($animais as $animal): ?>
                        <option value="<?php echo $animal['id']; ?>" <?php echo $animal['id'] == $pre_selected_animal_id ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($animal['nome']); ?> (<?php echo htmlspecialchars($animal['especie']); ?> - <?php echo htmlspecialchars($animal['raca']); ?>, <?php echo htmlspecialchars($animal['sexo']); ?>) [<?php echo htmlspecialchars($animal['status']); ?>]
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group-custom">
                <label for="adotante_id">Selecionar Adotante *</label>
                <select id="adotante_id" name="adotante_id" required <?php echo empty($adotantes) ? 'disabled' : ''; ?>>
                    <option value="">Selecione o adotante solicitante...</option>
                    <?php foreach ($adotantes as $adotante): ?>
                        <option value="<?php echo $adotante['id']; ?>">
                            <?php echo htmlspecialchars($adotante['nome']); ?> (<?php echo htmlspecialchars($adotante['email']); ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group-custom">
                <label for="observacoes">Observações / Condições</label>
                <textarea id="observacoes" name="observacoes" rows="4" placeholder="Descreva as condições da residência, experiência prévia com animais, motivos para a adoção, etc."></textarea>
            </div>

            <button type="submit" class="btn-primary-custom" style="width: 100%; margin-top: 20px; padding: 12px; font-size: 16px;" <?php echo empty($adotantes) ? 'disabled' : ''; ?>>Enviar Solicitação de Adoção</button>
        </form>
    </div>
</div>

<?php
include '../includes/footer.php';
?>
