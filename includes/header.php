<?php
if (!isset($path_prefix)) {
    $path_prefix = '';
}
if (!isset($active_page)) {
    $active_page = '';
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Amigos de Quatro Patas</title>
  <link rel="shortcut icon" href="<?php echo $path_prefix; ?>favicon.ico" type="image/x-icon">
  <link rel="stylesheet" href="<?php echo $path_prefix; ?>Style/adocao.css">
  <style>
    /* Estilos extras específicos para o menu ativo */
    nav a.active {
      text-decoration: underline;
      color: #9cff57 !important;
    }
  </style>
</head>
<body>

  <header>
    <div class="logo">
      <a href="<?php echo $path_prefix; ?>index.php">
        <img src="<?php echo $path_prefix; ?>Assets/logo.jpeg" alt="Logo">
      </a>
    </div>

    <nav>
      <a href="<?php echo $path_prefix; ?>index.php" class="<?php echo $active_page == 'home' ? 'active' : ''; ?>">Início</a>
      <a href="<?php echo $path_prefix; ?>animais/listar.php" class="<?php echo $active_page == 'animais' ? 'active' : ''; ?>">Animais</a>
      <a href="<?php echo $path_prefix; ?>adotantes/listar.php" class="<?php echo $active_page == 'adotantes' ? 'active' : ''; ?>">Adotantes</a>
      <a href="<?php echo $path_prefix; ?>adocoes/listar.php" class="<?php echo $active_page == 'adocoes' ? 'active' : ''; ?>">Adoções</a>
      <a href="<?php echo $path_prefix; ?>suporte.php" class="<?php echo $active_page == 'suporte' ? 'active' : ''; ?>">Fale conosco</a>
    </nav>
  </header>
