<?php
require_once '../db.php';

$active_page = 'adotantes';
$path_prefix = '../';
$error = '';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: listar.php?error=ID de adotante inválido.");
    exit;
}

$id = intval($_GET['id']);

// Buscar dados atuais do adotante
try {
    $stmt = $pdo->prepare("SELECT * FROM adotantes WHERE id = ?");
    $stmt->execute([$id]);
    $adotante = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$adotante) {
        header("Location: listar.php?error=Adotante não encontrado.");
        exit;
    }
} catch (PDOException $e) {
    header("Location: listar.php?error=Erro ao carregar adotante: " . urlencode($e->getMessage()));
    exit;
}

// Processamento da Edição
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $telefone = trim($_POST['telefone']);
    $endereco = trim($_POST['endereco']);
    
    if (empty($nome) || empty($email)) {
        $error = "Nome e E-mail são obrigatórios.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Formato de e-mail inválido.";
    } else {
        try {
            // Verificar se o e-mail já existe em outro registro
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM adotantes WHERE email = ? AND id != ?");
            $stmt->execute([$email, $id]);
            if ($stmt->fetchColumn() > 0) {
                $error = "Este e-mail já está em uso por outro adotante.";
            } else {
                // Atualizar no banco
                $stmt = $pdo->prepare("UPDATE adotantes SET nome = ?, email = ?, telefone = ?, endereco = ? WHERE id = ?");
                $stmt->execute([$nome, $email, $telefone, $endereco, $id]);
                
                header("Location: listar.php?success=Dados de '" . urlencode($nome) . "' atualizados com sucesso!");
                exit;
            }
        } catch (PDOException $e) {
            $error = "Erro ao atualizar cadastro: " . $e->getMessage();
        }
    }
}

include '../includes/header.php';
?>

<div class="container">
    <div class="btn-container">
        <a href="listar.php" class="btn-secondary-custom">⬅ Voltar para Listagem</a>
    </div>

    <div class="form-card">
        <h2 style="color: #2f8f3a; margin-bottom: 20px; text-align: center;">Editar Adotante: <?php echo htmlspecialchars($adotante['nome']); ?></h2>

        <?php if (!empty($error)): ?>
            <div class="alert-custom alert-danger-custom">
                ⚠ <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form action="editar.php?id=<?php echo $id; ?>" method="POST">
            <div class="form-group-custom">
                <label for="nome">Nome Completo *</label>
                <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($adotante['nome']); ?>" required>
            </div>

            <div class="form-group-custom">
                <label for="email">E-mail *</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($adotante['email']); ?>" required>
            </div>

            <div class="form-group-custom">
                <label for="telefone">Telefone</label>
                <input type="text" id="telefone" name="telefone" value="<?php echo htmlspecialchars($adotante['telefone']); ?>">
            </div>

            <div class="form-group-custom">
                <label for="endereco">Endereço Completo</label>
                <textarea id="endereco" name="endereco" rows="3"><?php echo htmlspecialchars($adotante['endereco']); ?></textarea>
            </div>

            <button type="submit" class="btn-primary-custom" style="width: 100%; margin-top: 20px; padding: 12px; font-size: 16px;">Atualizar Adotante</button>
        </form>
    </div>
</div>

<?php
include '../includes/footer.php';
?>
