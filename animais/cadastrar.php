<?php
require_once '../db.php';

$active_page = 'animais';
$path_prefix = '../';
$error = '';

// Processamento do Formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);
    $especie = $_POST['especie'];
    $raca = trim($_POST['raca']);
    $idade = !empty($_POST['idade']) ? intval($_POST['idade']) : null;
    $porte = $_POST['porte'];
    $sexo = $_POST['sexo'];
    $descricao = trim($_POST['descricao']);
    $status = $_POST['status'];
    
    // Validação
    if (empty($nome) || empty($especie) || empty($sexo) || empty($status)) {
        $error = "Por favor, preencha todos os campos obrigatórios (*).";
    } else {
        $foto_path = 'Assets/logo.jpeg'; // Foto padrão se nenhuma for enviada

        // Upload da Imagem
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $file_tmp = $_FILES['foto']['tmp_name'];
            $file_name = $_FILES['foto']['name'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            $allowed_exts = ['jpg', 'jpeg', 'png', 'webp'];
            if (in_array($file_ext, $allowed_exts)) {
                // Garantir que a pasta uploads exista
                $upload_dir = '../uploads/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                
                $new_file_name = uniqid('pet_', true) . '.' . $file_ext;
                $dest_path = $upload_dir . $new_file_name;
                
                if (move_uploaded_file($file_tmp, $dest_path)) {
                    $foto_path = 'uploads/' . $new_file_name;
                } else {
                    $error = "Falha ao salvar a imagem enviada.";
                }
            } else {
                $error = "Extensão de arquivo inválida. Apenas JPG, JPEG, PNG e WEBP são permitidos.";
            }
        }

        // Se não houver erros de upload, insere no banco
        if (empty($error)) {
            try {
                $stmt = $pdo->prepare("INSERT INTO animais (nome, especie, raca, idade, porte, sexo, descricao, status, foto) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$nome, $especie, $raca, $idade, $porte, $sexo, $descricao, $status, $foto_path]);
                
                header("Location: listar.php?success=Animal cadastrado com sucesso!");
                exit;
            } catch (PDOException $e) {
                $error = "Erro ao inserir registro: " . $e->getMessage();
            }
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
        <h2 style="color: #2f8f3a; margin-bottom: 20px; text-align: center;">Cadastrar Novo Animal</h2>

        <?php if (!empty($error)): ?>
            <div class="alert-custom alert-danger-custom">
                ⚠ <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form action="cadastrar.php" method="POST" enctype="multipart/form-data">
            <div class="form-group-custom">
                <label for="nome">Nome do Animal *</label>
                <input type="text" id="nome" name="nome" required placeholder="Ex: Rex, Mel, etc.">
            </div>

            <div class="form-group-custom">
                <label for="especie">Espécie *</label>
                <select id="especie" name="especie" required>
                    <option value="">Selecione...</option>
                    <option value="cão">Cão</option>
                    <option value="gato">Gato</option>
                    <option value="outro">Outro</option>
                </select>
            </div>

            <div class="form-group-custom">
                <label for="raca">Raça</label>
                <input type="text" id="raca" name="raca" placeholder="Ex: Poodle, Persa, SRD">
            </div>

            <div class="form-group-custom">
                <label for="idade">Idade (anos)</label>
                <input type="number" id="idade" name="idade" min="0" max="30" placeholder="Ex: 2">
            </div>

            <div class="form-group-custom">
                <label for="porte">Porte</label>
                <select id="porte" name="porte">
                    <option value="pequeno">Pequeno</option>
                    <option value="médio" selected>Médio</option>
                    <option value="grande">Grande</option>
                </select>
            </div>

            <div class="form-group-custom">
                <label for="sexo">Sexo *</label>
                <select id="sexo" name="sexo" required>
                    <option value="">Selecione...</option>
                    <option value="macho">Macho</option>
                    <option value="fêmea">Fêmea</option>
                </select>
            </div>

            <div class="form-group-custom">
                <label for="status">Status *</label>
                <select id="status" name="status" required>
                    <option value="disponível" selected>Disponível</option>
                    <option value="em processo">Em Processo</option>
                    <option value="adotado">Adotado</option>
                </select>
            </div>

            <div class="form-group-custom">
                <label for="foto">Foto do Animal</label>
                <input type="file" id="foto" name="foto" accept="image/*">
                <small style="color: #666; margin-top: 5px;">Formatos aceitos: JPG, JPEG, PNG, WEBP.</small>
            </div>

            <div class="form-group-custom">
                <label for="descricao">Descrição / Observações</label>
                <textarea id="descricao" name="descricao" rows="4" placeholder="Descreva a personalidade, história ou necessidades especiais do animal..."></textarea>
            </div>

            <button type="submit" class="btn-primary-custom" style="width: 100%; margin-top: 20px; padding: 12px; font-size: 16px;">Salvar Animal</button>
        </form>
    </div>
</div>

<?php
include '../includes/footer.php';
?>
