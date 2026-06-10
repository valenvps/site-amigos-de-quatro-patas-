<?php
require_once '../db.php';

$active_page = 'animais';
$path_prefix = '../';
include '../includes/header.php';

// Buscar todos os animais
try {
    $stmt = $pdo->query("SELECT * FROM animais ORDER BY id DESC");
    $animais = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error_msg = "Erro ao buscar animais: " . $e->getMessage();
}
?>

<div class="container" style="padding-bottom: 0;">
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

    <h2 class="titulo-secao">Nossos Amigos para Adoção</h2>
</div>

<main class="pets" style="padding-top: 20px;">
  <?php if (empty($animais)): ?>
    <div style="grid-column: 1 / -1; color: white; text-align: center; font-size: 18px;">
      Nenhum animal cadastrado no momento.
    </div>
  <?php else: ?>
    <?php 
    $disponiveis = 0;
    foreach ($animais as $animal): 
      if ($animal['status'] != 'adotado'):
        $disponiveis++;
    ?>
        <div class="card">
          <img src="<?php echo $path_prefix . htmlspecialchars($animal['foto']); ?>" alt="<?php echo htmlspecialchars($animal['nome']); ?>">
          <h3><?php echo htmlspecialchars($animal['nome']); ?></h3>
          <p><?php echo htmlspecialchars($animal['idade']); ?> anos, <?php echo htmlspecialchars(ucfirst($animal['sexo'])); ?></p>
          <p><?php echo htmlspecialchars($animal['raca']); ?> (<?php echo htmlspecialchars($animal['porte']); ?>)</p>
          
          <div style="margin-top: 15px;">
            <?php if ($animal['status'] == 'disponível'): ?>
              <a href="../adocoes/solicitar.php?animal_id=<?php echo $animal['id']; ?>">
                <button type="button">ADOTE JÁ</button>
              </a>
            <?php else: ?>
              <button type="button" style="background-color: #555; color: #ccc; cursor: not-allowed;" disabled>EM PROCESSO</button>
            <?php endif; ?>
          </div>
        </div>
    <?php 
      endif;
    endforeach; 
    
    if ($disponiveis == 0):
    ?>
      <div style="grid-column: 1 / -1; color: white; text-align: center; font-size: 18px;">
        Todos os animais cadastrados já foram adotados!
      </div>
    <?php
    endif;
  endif;
  ?>
</main>

<div class="container">
  <hr style="border: 0; height: 1px; background: rgba(255,255,255,0.2); margin-bottom: 40px;">
  
  <h2 class="titulo-secao">Painel de Gerenciamento de Animais</h2>
  
  <div class="btn-container">
    <a href="cadastrar.php" class="btn-primary-custom">➕ Cadastrar Novo Animal</a>
  </div>
  
  <div class="table-container">
    <table class="custom-table">
      <thead>
        <tr>
          <th>Foto</th>
          <th>Nome</th>
          <th>Espécie</th>
          <th>Raça</th>
          <th>Idade</th>
          <th>Porte</th>
          <th>Sexo</th>
          <th>Status</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($animais)): ?>
          <tr>
            <td colspan="9" style="text-align: center;">Nenhum animal cadastrado.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($animais as $animal): ?>
            <tr>
              <td>
                <img src="<?php echo $path_prefix . htmlspecialchars($animal['foto']); ?>" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;" alt="Miniatura">
              </td>
              <td><strong><?php echo htmlspecialchars($animal['nome']); ?></strong></td>
              <td><?php echo htmlspecialchars(ucfirst($animal['especie'])); ?></td>
              <td><?php echo htmlspecialchars($animal['raca']); ?></td>
              <td><?php echo htmlspecialchars($animal['idade']); ?> anos</td>
              <td><?php echo htmlspecialchars(ucfirst($animal['porte'])); ?></td>
              <td><?php echo htmlspecialchars(ucfirst($animal['sexo'])); ?></td>
              <td>
                <span class="badge badge-<?php 
                  if($animal['status']=='disponível') echo 'disponivel';
                  elseif($animal['status']=='em processo') echo 'processo';
                  else echo 'adotado';
                ?>">
                  <?php echo htmlspecialchars(ucfirst($animal['status'])); ?>
                </span>
              </td>
              <td style="white-space: nowrap;">
                <a href="detalhe.php?id=<?php echo $animal['id']; ?>" class="btn-sm btn-info">Detalhes</a>
                <a href="editar.php?id=<?php echo $animal['id']; ?>" class="btn-sm btn-edit">Editar</a>
                <a href="#" onclick="confirmarExclusao(<?php echo $animal['id']; ?>, '<?php echo htmlspecialchars(addslashes($animal['nome'])); ?>')" class="btn-sm btn-danger">Excluir</a>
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
  if (confirm("Tem certeza que deseja excluir o animal '" + nome + "'?")) {
    window.location.href = "deletar.php?id=" + id;
  }
}
</script>

<?php
include '../includes/footer.php';
?>
