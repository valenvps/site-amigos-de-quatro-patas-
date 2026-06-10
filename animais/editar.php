<?php
require_once '../db.php';

$active_page = 'animais';
$path_prefix = '../';
$error = '';
$success = '';

// Verificar se o ID foi fornecido
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: listar.php?error=ID de animal inválido.");
    exit;
}

$id = intval($_GET['id']);

// Buscar os dados do animal
try {
    $stmt = $pdo->prepare("SELECT * FROM animais WHERE id = ?");
    $stmt->execute([$id]);
    $animal = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$animal) {
        header("Location: listar.php?error=Animal não encontrado.");
        exit;
    }
} catch (PDOException $e) {
    header("Location: listar.php?error=Erro ao carregar dados do animal: " . urlencode($e->getMessage()));
    exit;
}

// Processamento do Formulário de Edição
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
        $foto_path = $animal['foto']; // Manter a foto atual por padrão

        // Se uma nova imagem foi enviada
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $file_tmp = $_FILES['foto']['tmp_name'];
            $file_name = $_FILES['foto']['name'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            $allowed_exts = ['jpg', 'jpeg', 'png', 'webp'];
            if (in_array($file_ext, $allowed_exts)) {
                $upload_dir = '../uploads/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                
                $new_file_name = uniqid('pet_', true) . '.' . $file_ext;
                $dest_path = $upload_dir . $new_file_name;
                
                if (move_uploaded_file($file_tmp, $dest_path)) {
                    // Se a foto anterior estivesse na pasta de uploads, podemos tentar excluí-la
                    if (strpos($animal['foto'], 'uploads/') === 0 && file_exists('../' . $animal['foto'])) {
                        @unlink('../' . $animal['foto']);
                    }
                    $foto_path = 'uploads/' . $new_file_name;
                } else {
                    $error = "Falha ao salvar a nova imagem.";
                }
            } else {
                $error = "Formato de arquivo inválido. Use JPG, JPEG, PNG ou WEBP.";
            }
        }

        // Se não houver erros, faz o UPDATE no banco
        if (empty($error)) {
            try {
                $stmt = $pdo->prepare("UPDATE animais SET nome = ?, especie = ?, raca = ?, idade = ?, porte = ?, sexo = ?, descricao = ?, status = ?, foto = ? WHERE id = ?");
                $stmt->execute([$nome, $especie, $raca, $idade, $porte, $sexo, $descricao, $status, $foto_path, $id]);
                
                header("Location: listar.php?success=Dados do animal '" . urlencode($nome) . "' atualizados com sucesso!");
                exit;
            } catch (PDOException $e) {
                $error = "Erro ao atualizar registro: " . $e->getMessage();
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
        <h2 style="color: #2f8f3a; margin-bottom: 20px; text-align: center;">Editar Animal: <?php echo htmlspecialchars($animal['nome']); ?></h2>

        <?php if (!empty($error)): ?>
            <div class="alert-custom alert-danger-custom">
                ⚠ <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form action="editar.php?id=<?php echo $id; ?>" method="POST" enctype="multipart/form-data">
            <div class="form-group-custom">
                <label for="nome">Nome do Animal *</label>
                <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($animal['nome']); ?>" required>
            </div>

            <div class="form-group-custom">
                <label for="especie">Espécie *</label>
                <select id="especie" name="especie" required>
                    <option value="cão" <?php echo $animal['especie'] == 'cão' ? 'selected' : ''; ?>>Cão</option>
                    <option value="gato" <?php echo $animal['especie'] == 'gato' ? 'selected' : ''; ?>>Gato</option>
                    <option value="outro" <?php echo $animal['especie'] == 'outro' ? 'selected' : ''; ?>>Outro</option>
                </select>
            </div>

            <div class="form-group-custom">
                <label for="raca">Raça</label>
                <input type="text" id="raca" name="raca" value="<?php echo htmlspecialchars($animal['raca']); ?>">
            </div>

            <div class="form-group-custom">
                <label for="idade">Idade (anos)</label>
                <input type="number" id="idade" name="idade" min="0" max="30" value="<?php echo htmlspecialchars($animal['idade']); ?>">
            </div>

            <div class="form-group-custom">
                <label for="porte">Porte</label>
                <select id="porte" name="porte">
                    <option value="pequeno" <?php echo $animal['porte'] == 'pequeno' ? 'selected' : ''; ?>>Pequeno</option>
                    <option value="médio" <?php echo $animal['porte'] == 'médio' ? 'selected' : ''; ?>>Médio</option>
                    <option value="grande" <?php echo $animal['porte'] == 'grande' ? 'selected' : ''; ?>>Grande</option>
                </select>
            </div>

            <div class="form-group-custom">
                <label for="sexo">Sexo *</label>
                <select id="sexo" name="sexo" required>
                    <option value="macho" <?php echo $animal['sexo'] == 'macho' ? 'selected' : ''; ?>>Macho</option>
                    <option value="fêmea" <?php echo $animal['sexo'] == 'fêmea' ? 'selected' : ''; ?>>Fêmea</option>
                </select>
            </div>

            <div class="form-group-custom">
                <label for="status">Status *</label>
                <select id="status" name="status" required>
                    <option value="disponível" <?php echo $animal['status'] == 'disponível' ? 'selected' : ''; ?>>Disponível</option>
                    <option value="em processo" <?php echo $animal['status'] == 'em processo' ? 'selected' : ''; ?>>Em Processo</option>
                    <option value="adotado" <?php echo $animal['status'] == 'adotado' ? 'selected' : ''; ?>>Adotado</option>
                </select>
            </div>

            <div class="form-group-custom">
                <label>Foto Atual</label>
                <div style="margin: 10px 0;">
                    <img src="<?php echo $path_prefix . htmlspecialchars($animal['foto']); ?>" style="width: 100px; height: 100px; border-radius: 8px; object-fit: cover;">
                </div>
                <label for="foto">Substituir Foto</label>
                <input type="file" id="foto" name="foto" accept="image/*">
                <small style="color: #666; margin-top: 5px;">Deixe em branco para manter a foto atual.</small>
            </div>

            <div class="form-group-custom">
                <label for="descricao">Descrição / Observações</label>
                <textarea id="descricao" name="descricao" rows="4"><?php echo htmlspecialchars($animal['descricao']); ?></textarea>
            </div>

            <button type="submit" class="btn-primary-custom" style="width: 100%; margin-top: 20px; padding: 12px; font-size: 16px;">Atualizar Cadastro</button>
        </form>
    </div>
</div>

<?php
include '../includes/footer.php';
?>
