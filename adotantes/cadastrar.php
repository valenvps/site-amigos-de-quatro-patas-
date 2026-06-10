<?php
require_once '../db.php';

$active_page = 'adotantes';
$path_prefix = '../';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $telefone = trim($_POST['telefone']);
    $endereco = trim($_POST['endereco']);
    
    // Validação básica
    if (empty($nome) || empty($email)) {
        $error = "Nome e E-mail são obrigatórios.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Formato de e-mail inválido.";
    } else {
        try {
            // Verificar se o e-mail já existe
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM adotantes WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetchColumn() > 0) {
                $error = "Este e-mail já está cadastrado por outro adotante.";
            } else {
                // Inserir no banco
                $stmt = $pdo->prepare("INSERT INTO adotantes (nome, email, telefone, endereco) VALUES (?, ?, ?, ?)");
                $stmt->execute([$nome, $email, $telefone, $endereco]);
                
                header("Location: listar.php?success=Adotante cadastrado com sucesso!");
                exit;
            }
        } catch (PDOException $e) {
            $error = "Erro ao cadastrar: " . $e->getMessage();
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
        <h2 style="color: #2f8f3a; margin-bottom: 20px; text-align: center;">Cadastrar Novo Adotante</h2>

        <?php if (!empty($error)): ?>
            <div class="alert-custom alert-danger-custom">
                ⚠ <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form action="cadastrar.php" method="POST">
            <div class="form-group-custom">
                <label for="nome">Nome Completo *</label>
                <input type="text" id="nome" name="nome" required placeholder="Digite o nome completo">
            </div>

            <div class="form-group-custom">
                <label for="email">E-mail *</label>
                <input type="email" id="email" name="email" required placeholder="exemplo@email.com">
            </div>

            <div class="form-group-custom">
                <label for="telefone">Telefone</label>
                <input type="text" id="telefone" name="telefone" placeholder="(11) 99999-9999">
            </div>

            <div class="form-group-custom">
                <label for="endereco">Endereço Completo</label>
                <textarea id="endereco" name="endereco" rows="3" placeholder="Rua, número, bairro, cidade - UF"></textarea>
            </div>

            <button type="submit" class="btn-primary-custom" style="width: 100%; margin-top: 20px; padding: 12px; font-size: 16px;">Salvar Adotante</button>
        </form>
    </div>
</div>

<?php
include '../includes/footer.php';
?>
