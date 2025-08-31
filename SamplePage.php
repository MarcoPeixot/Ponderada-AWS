<?php include "../inc/dbinfo.inc"; ?>
<html>
<body>
<h1>Página de Exemplo</h1>

<?php
  /* Conectar ao MySQL e selecionar o banco de dados. */
  $conexao = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD);

  if (mysqli_connect_errno()) echo "Falha ao conectar ao MySQL: " . mysqli_connect_error();

  $banco = mysqli_select_db($conexao, DB_DATABASE);

  /* Garantir que as tabelas existam. */
  VerificarTabelaFuncionarios($conexao, DB_DATABASE);
  VerificarTabelaProjetos($conexao, DB_DATABASE);

  /* Se os campos de entrada estiverem preenchidos, adicionar uma linha na tabela EMPREGADOS. */
  $nome = htmlentities($_POST['NOME']);
  $endereco = htmlentities($_POST['ENDERECO']);

  if (strlen($nome) || strlen($endereco)) {
    AdicionarFuncionario($conexao, $nome, $endereco);
  }

  /* Se os campos de entrada para projetos estiverem preenchidos, adicionar uma linha na tabela PROJETOS. */
  $titulo = htmlentities($_POST['TITULO']);
  $descricao = htmlentities($_POST['DESCRICAO']);
  $data_inicio = htmlentities($_POST['DATA_INICIO']);
  $orcamento = htmlentities($_POST['ORCAMENTO']);

  if (strlen($titulo) || strlen($descricao) || strlen($data_inicio) || strlen($orcamento)) {
    AdicionarProjeto($conexao, $titulo, $descricao, $data_inicio, $orcamento);
  }
?>

<!-- Formulário de entrada para FUNCIONÁRIOS -->
<form action="<?PHP echo $_SERVER['SCRIPT_NAME'] ?>" method="POST">
  <h2>Adicionar Funcionário</h2>
  <table border="0">
    <tr>
      <td>Nome</td>
      <td>Endereço</td>
    </tr>
    <tr>
      <td>
        <input type="text" name="NOME" maxlength="45" size="30" />
      </td>
      <td>
        <input type="text" name="ENDERECO" maxlength="90" size="60" />
      </td>
      <td>
        <input type="submit" value="Adicionar Funcionário" />
      </td>
    </tr>
  </table>
</form>

<!-- Formulário de entrada para PROJETOS -->
<form action="<?PHP echo $_SERVER['SCRIPT_NAME'] ?>" method="POST">
  <h2>Adicionar Projeto</h2>
  <table border="0">
    <tr>
      <td>Título</td>
      <td>Descrição</td>
      <td>Data de Início</td>
      <td>Orçamento</td>
    </tr>
    <tr>
      <td>
        <input type="text" name="TITULO" maxlength="100" size="30" />
      </td>
      <td>
        <textarea name="DESCRICAO" rows="3" cols="50"></textarea>
      </td>
      <td>
        <input type="date" name="DATA_INICIO" />
      </td>
      <td>
        <input type="number" name="ORCAMENTO" step="0.01" />
      </td>
      <td>
        <input type="submit" value="Adicionar Projeto" />
      </td>
    </tr>
  </table>
</form>

<!-- Exibir dados da tabela FUNCIONÁRIOS. -->
<h2>Lista de Funcionários</h2>
<table border="1" cellpadding="2" cellspacing="2">
  <tr>
    <td>ID</td>
    <td>Nome</td>
    <td>Endereço</td>
  </tr>
<?php
$result = mysqli_query($conexao, "SELECT * FROM EMPREGADOS");
while($dados = mysqli_fetch_row($result)) {
  echo "<tr>";
  echo "<td>", $dados[0], "</td>",
       "<td>", $dados[1], "</td>",
       "<td>", $dados[2], "</td>";
  echo "</tr>";
}
?>
</table>

<!-- Exibir dados da tabela PROJETOS. -->
<h2>Lista de Projetos</h2>
<table border="1" cellpadding="2" cellspacing="2">
  <tr>
    <td>ID</td>
    <td>Título</td>
    <td>Descrição</td>
    <td>Data de Início</td>
    <td>Orçamento</td>
  </tr>
<?php
$result_proj = mysqli_query($conexao, "SELECT * FROM PROJETOS");
while($dados_proj = mysqli_fetch_row($result_proj)) {
  echo "<tr>";
  echo "<td>", $dados_proj[0], "</td>",
       "<td>", $dados_proj[1], "</td>",
       "<td>", $dados_proj[2], "</td>",
       "<td>", $dados_proj[3], "</td>",
       "<td>", $dados_proj[4], "</td>";
  echo "</tr>";
}
?>
</table>

<?php
  mysqli_free_result($result);
  mysqli_free_result($result_proj);
  mysqli_close($conexao);
?>

</body>
</html>

<?php
/* Adicionar funcionário à tabela. */
function AdicionarFuncionario($conexao, $nome, $endereco) {
   $n = mysqli_real_escape_string($conexao, $nome);
   $e = mysqli_real_escape_string($conexao, $endereco);
   $query = "INSERT INTO EMPREGADOS (NOME, ENDERECO) VALUES ('$n', '$e');";
   if(!mysqli_query($conexao, $query)) echo("<p>Erro ao adicionar funcionário.</p>");
}

/* Adicionar projeto à tabela. */
function AdicionarProjeto($conexao, $titulo, $descricao, $data_inicio, $orcamento) {
   $t = mysqli_real_escape_string($conexao, $titulo);
   $d = mysqli_real_escape_string($conexao, $descricao);
   $di = mysqli_real_escape_string($conexao, $data_inicio);
   $o = mysqli_real_escape_string($conexao, $orcamento);
   $query = "INSERT INTO PROJETOS (TITULO, DESCRICAO, DATA_INICIO, ORCAMENTO) VALUES ('$t', '$d', '$di', '$o');";
   if(!mysqli_query($conexao, $query)) echo("<p>Erro ao adicionar projeto.</p>");
}

/* Criar tabela de funcionários se não existir. */
function VerificarTabelaFuncionarios($conexao, $dbName) {
  if(!TabelaExiste("EMPREGADOS", $conexao, $dbName)) {
     $query = "CREATE TABLE EMPREGADOS (
         ID int(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
         NOME VARCHAR(45),
         ENDERECO VARCHAR(90)
       )";
     if(!mysqli_query($conexao, $query)) echo("<p>Erro ao criar tabela EMPREGADOS.</p>");
  }
}

/* Criar tabela de projetos se não existir. */
function VerificarTabelaProjetos($conexao, $dbName) {
  if(!TabelaExiste("PROJETOS", $conexao, $dbName)) {
     $query = "CREATE TABLE PROJETOS (
         ID int(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
         TITULO VARCHAR(100),
         DESCRICAO TEXT,
         DATA_INICIO DATE,
         ORCAMENTO DECIMAL(10,2)
       )";
     if(!mysqli_query($conexao, $query)) echo("<p>Erro ao criar tabela PROJETOS.</p>");
  }
}

/* Verificar se uma tabela existe. */
function TabelaExiste($tabela, $conexao, $dbName) {
  $t = mysqli_real_escape_string($conexao, $tabela);
  $d = mysqli_real_escape_string($conexao, $dbName);
  $checktable = mysqli_query($conexao,
      "SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_NAME = '$t' AND TABLE_SCHEMA = '$d'");
  return mysqli_num_rows($checktable) > 0;
}
?>