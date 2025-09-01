<?php include "../inc/dbinfo.inc"; ?>
<?php
  /* Conexão e seleção do DB */
  $connection = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD);
  if (mysqli_connect_errno()) {
    die("Falha ao conectar ao MySQL: " . mysqli_connect_error());
  }
  if (!mysqli_select_db($connection, DB_DATABASE)) {
    die("Não foi possível selecionar o banco: " . mysqli_error($connection));
  }

  VerifyProjectsTable($connection, DB_DATABASE);

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name       = isset($_POST['NAME']) ? trim($_POST['NAME']) : '';
    $budget     = isset($_POST['BUDGET']) ? $_POST['BUDGET'] : null;
    $start_date = isset($_POST['START_DATE']) ? $_POST['START_DATE'] : null; // formato YYYY-MM-DD
    $active     = isset($_POST['ACTIVE']) ? 1 : 0;

    if ($name !== '' && $budget !== null) {
      $stmt = mysqli_prepare($connection,
        "INSERT INTO PROJECTS (NAME, BUDGET, START_DATE, ACTIVE) VALUES (?, ?, ?, ?)"
      );
      if ($stmt) {
        /* s = string, d = double, s = string, i = integer */
        mysqli_stmt_bind_param($stmt, "sdsi", $name, $budget, $start_date, $active);
        if (!mysqli_stmt_execute($stmt)) {
          echo "<p style='color:red'>Erro ao inserir: " . htmlspecialchars(mysqli_stmt_error($stmt)) . "</p>";
        } else {
          echo "<p style='color:green'>Projeto inserido com sucesso!</p>";
        }
        mysqli_stmt_close($stmt);
      } else {
        echo "<p style='color:red'>Erro ao preparar statement: " . htmlspecialchars(mysqli_error($connection)) . "</p>";
      }
    } else {
      echo "<p style='color:orangered'>Preencha ao menos Nome e Budget.</p>";
    }
  }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <title>Projects</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style>
    body { font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; margin: 32px; }
    h1 { margin-bottom: 8px; }
    form, table { width: 100%; max-width: 900px; }
    .card { border: 1px solid #ddd; border-radius: 12px; padding: 20px; margin-bottom: 24px; }
    .grid { display: grid; grid-template-columns: repeat(2, minmax(0,1fr)); gap: 16px; }
    label { font-size: 14px; color: #333; display:block; margin-bottom: 6px; }
    input[type="text"], input[type="number"], input[type="date"] {
      width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 8px;
    }
    .row { display:flex; align-items:center; gap:10px; }
    button {
      padding: 10px 16px; border: 0; border-radius: 10px; background:#111; color:#fff; cursor:pointer;
    }
    table { border-collapse: collapse; }
    th, td { border: 1px solid #e6e6e6; padding: 10px; text-align: left; }
    th { background: #fafafa; }
    .badge { padding: 4px 8px; border-radius: 999px; background:#eee; display:inline-block; }
  </style>
</head>
<body>
  <h1>Projects</h1>
  <p>Criação e listagem de projetos (tabela <code>PROJECTS</code>).</p>

  <div class="card">
    <h2>Novo projeto</h2>
    <form method="POST" action="<?php echo htmlspecialchars($_SERVER['SCRIPT_NAME']); ?>">
      <div class="grid">
        <div>
          <label for="name">Nome *</label>
          <input id="name" name="NAME" type="text" maxlength="100" required />
        </div>
        <div>
          <label for="budget">Budget (R$) *</label>
          <input id="budget" name="BUDGET" type="number" step="0.01" min="0" required />
        </div>
        <div>
          <label for="start_date">Data de início</label>
          <input id="start_date" name="START_DATE" type="date" />
        </div>
        <div class="row" style="margin-top: 28px;">
          <input id="active" name="ACTIVE" type="checkbox" checked />
          <label for="active" style="margin:0;">Ativo?</label>
        </div>
      </div>
      <div style="margin-top:16px;">
        <button type="submit">Salvar</button>
      </div>
    </form>
  </div>

  <div class="card">
    <h2>Lista de projetos</h2>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Nome</th>
          <th>Budget (R$)</th>
          <th>Data de início</th>
          <th>Ativo</th>
          <th>Criado em</th>
        </tr>
      </thead>
      <tbody>
        <?php
          $result = mysqli_query($connection, "SELECT ID, NAME, BUDGET, START_DATE, ACTIVE, CREATED_AT FROM PROJECTS ORDER BY ID DESC");
          if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
              echo "<tr>";
              echo "<td>".htmlspecialchars($row['ID'])."</td>";
              echo "<td>".htmlspecialchars($row['NAME'])."</td>";
              echo "<td>".htmlspecialchars(number_format((float)$row['BUDGET'], 2, ',', '.'))."</td>";
              echo "<td>".htmlspecialchars($row['START_DATE'] ?? '')."</td>";
              echo "<td><span class='badge'>".($row['ACTIVE'] ? "Sim" : "Não")."</span></td>";
              echo "<td>".htmlspecialchars($row['CREATED_AT'])."</td>";
              echo "</tr>";
            }
            mysqli_free_result($result);
          } else {
            echo "<tr><td colspan='6' style='color:red'>Erro ao consultar: ".htmlspecialchars(mysqli_error($connection))."</td></tr>";
          }
        ?>
      </tbody>
    </table>
  </div>
</body>
</html>

<?php

function VerifyProjectsTable($connection, $dbName) {
  if (!TableExists("PROJECTS", $connection, $dbName)) {
    $query = "CREATE TABLE PROJECTS (
        ID INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        NAME VARCHAR(100) NOT NULL,
        BUDGET DECIMAL(12,2) NOT NULL DEFAULT 0.00,
        START_DATE DATE DEFAULT NULL,
        ACTIVE TINYINT(1) NOT NULL DEFAULT 1,
        CREATED_AT TIMESTAMP DEFAULT CURRENT_TIMESTAMP
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    if (!mysqli_query($connection, $query)) {
      echo "<p style='color:red'>Erro criando a tabela PROJECTS: ".htmlspecialchars(mysqli_error($connection))."</p>";
    }
  }
}

function TableExists($tableName, $connection, $dbName) {
  $t = mysqli_real_escape_string($connection, $tableName);
  $d = mysqli_real_escape_string($connection, $dbName);

  $check = mysqli_query(
    $connection,
    "SELECT TABLE_NAME
       FROM information_schema.TABLES
      WHERE TABLE_NAME = '$t'
        AND TABLE_SCHEMA = '$d'"
  );

  if ($check && mysqli_num_rows($check) > 0) return true;
  return false;
}
?>


