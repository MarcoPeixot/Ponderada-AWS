# Ponderada-EC2-RDS

Este repositório contém uma aplicação web integrada a uma base de dados MariaDB hospedada no Amazon RDS. A aplicação permite a criação e listagem de funcionários e projetos.

## Estrutura do Repositório

- `.gitignore`: Arquivo para ignorar arquivos desnecessários no controle de versão.
- `dbinfo.inc`: Arquivo de configuração com as credenciais do banco de dados.
- `marco_ponderada.pem`: Chave SSH para acesso à instância EC2.
- `README.md`: Este arquivo, contendo a documentação do projeto.
- `SamplePage.php`: Página web principal que interage com o banco de dados.

## Requisitos

1. Siga o tutorial do link deste autoestudo para fazer uma aplicação web integrada a uma base de dados.
2. Crie mais uma tabela com pelo menos 4 campos e 3 tipos de dados diferentes.
3. Crie uma página web para fazer as operações de criação e listagem dos registros desta tabela.
4. Crie um repositório no GitHub com o código desenvolvido, e descreva no arquivo README o conteúdo do repositório.
5. Prepare um vídeo de até 5 minutos demonstrando as máquinas/serviços em execução no console da AWS, com narração descrevendo como o deploy foi realizado e o que cada máquina/serviço faz.
6. Lembre-se de colocar a URL do vídeo no arquivo README do repositório no GitHub.

## Configuração

1. **Banco de Dados**: Configure as credenciais do banco de dados no arquivo `dbinfo.inc`.
2. **EC2**: Use a chave `marco_ponderada.pem` para acessar a instância EC2.
3. **RDS**: Certifique-se de que o banco de dados RDS esteja configurado e acessível a partir da instância EC2.

## Funcionalidades

- **Adicionar Funcionário**: Formulário para adicionar novos funcionários à tabela `EMPREGADOS`.
- **Adicionar Projeto**: Formulário para adicionar novos projetos à tabela `PROJETOS`.
- **Listar Funcionários**: Exibe todos os funcionários cadastrados.
- **Listar Projetos**: Exibe todos os projetos cadastrados.

## Novos tipos de dados
Foi criado 4 novos campos com tipos de dados diferentes:
- **Título**: Foi criado com o tipo de dado `Varchar` com 100 caracteres.
- **Descrição**: Foi criado com o tipo de dado `Text` para um maior número de caracteres.
- **Data de início**: Foi criado com o tipo de dado `Date` para salvar em formato de data.
- **Orçamento**: Foi criado com o tipo de dado `Decimal` para aceitar valores decimais.


## Documentação do Código PHP (`SamplePage.php`)

O arquivo `SamplePage.php` é responsável pela interface web e pela lógica de integração com o banco de dados MariaDB hospedado no Amazon RDS. Ele permite a criação e listagem de funcionários e projetos.

### Principais Funcionalidades

- **Conexão com o Banco de Dados:** Utiliza as credenciais definidas em `dbinfo.inc` para conectar ao banco MariaDB.
- **Criação das Tabelas:** As funções `VerificarTabelaFuncionarios` e `VerificarTabelaProjetos` garantem que as tabelas `EMPREGADOS` e `PROJETOS` existam, criando-as caso não existam.
- **Formulários de Cadastro:** Disponibiliza dois formulários HTML para cadastro de funcionários e projetos.
- **Inserção de Dados:** As funções `AdicionarFuncionario` e `AdicionarProjeto` realizam a inserção dos dados recebidos via POST nas respectivas tabelas.
- **Listagem de Dados:** Exibe tabelas HTML com todos os registros de funcionários e projetos cadastrados.
- **Validação e Segurança:** Utiliza `mysqli_real_escape_string` para evitar SQL Injection nos dados recebidos dos formulários.

### Estrutura das Tabelas

- **EMPREGADOS**
  - `ID`: int(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY
  - `NOME`: VARCHAR(45)
  - `ENDERECO`: VARCHAR(90)

- **PROJETOS**
  - `ID`: int(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY
  - `TITULO`: VARCHAR(100)
  - `DESCRICAO`: TEXT
  - `DATA_INICIO`: DATE
  - `ORCAMENTO`: DECIMAL(10,2)

### Fluxo do Código

1. Conecta ao banco de dados usando as constantes de configuração.
2. Garante a existência das tabelas necessárias.
3. Recebe dados dos formulários via POST e insere nas tabelas.
4. Exibe todos os registros das tabelas em formato de tabela HTML.
5. Fecha a conexão ao final da execução.

### Funções Principais

- `AdicionarFuncionario($conexao, $nome, $endereco)`: Insere um novo funcionário.
- `AdicionarProjeto($conexao, $titulo, $descricao, $data_inicio, $orcamento)`: Insere um novo projeto.
- `VerificarTabelaFuncionarios($conexao, $dbName)`: Cria a tabela de funcionários se não existir.
- `VerificarTabelaProjetos($conexao, $dbName)`: Cria a tabela de projetos se não existir.
- `TabelaExiste($tabela, $conexao, $dbName)`: Verifica se uma tabela existe no banco.

### Exemplo de Uso

Acesse a página `SamplePage.php` via navegador. Preencha os formulários para adicionar funcionários ou projetos e visualize os dados cadastrados nas tabelas exibidas.

## Vídeo Demonstrativo

Assista ao vídeo demonstrativo [aqui](https://youtu.be/pp8k9ClEu6I) para ver como o deploy foi realizado e como cada máquina/serviço funciona.