<?php include "../inc/dbinfo.inc"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Employee Directory • 3-Tier App</title>
  <style>
    :root {
      --bg: #eef2f7;
      --card: #ffffff;
      --text: #0f172a;
      --muted: #64748b;
      --border: #e2e8f0;
      --primary: #2563eb;
      --primary-hover: #1d4ed8;
      --danger-bg: #fee2e2;
      --danger-text: #b91c1c;
      --danger-hover: #fecaca;
      --success-bg: #dcfce7;
      --success-text: #166534;
      --error-bg: #fef2f2;
      --error-text: #991b1b;
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      padding: 36px 16px;
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
      background: linear-gradient(180deg, #f8fafc 0%, var(--bg) 100%);
      color: var(--text);
      min-height: 100vh;
    }

    .container {
      max-width: 860px;
      margin: 0 auto;
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 32px;
      box-shadow: 0 12px 32px rgba(15, 23, 42, 0.06);
    }

    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 12px;
      margin-bottom: 24px;
      padding-bottom: 16px;
      border-bottom: 1px solid var(--border);
    }

    h1 {
      margin: 0;
      font-size: 1.65rem;
      font-weight: 700;
      letter-spacing: -0.02em;
    }

    .badge {
      background: #eff6ff;
      color: var(--primary);
      border: 1px solid #bfdbfe;
      padding: 5px 12px;
      border-radius: 999px;
      font-size: 0.78rem;
      font-weight: 600;
    }

    .form-card {
      background: #f8fafc;
      border: 1px solid var(--border);
      border-radius: 12px;
      padding: 18px;
      margin-bottom: 24px;
    }

    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1.6fr auto;
      gap: 12px;
      align-items: end;
    }

    @media (max-width: 680px) {
      .form-grid {
        grid-template-columns: 1fr;
      }
    }

    .field {
      display: flex;
      flex-direction: column;
      gap: 6px;
    }

    label {
      font-size: 0.75rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: var(--muted);
    }

    input[type="text"] {
      width: 100%;
      padding: 10px 13px;
      border: 1px solid #cbd5e1;
      border-radius: 9px;
      font-size: 0.95rem;
      color: var(--text);
      background: #ffffff;
      transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    input[type="text"]:focus {
      outline: none;
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.16);
    }

    button {
      border: none;
      border-radius: 9px;
      font-weight: 600;
      cursor: pointer;
      transition: background-color 0.15s ease, transform 0.05s ease;
    }

    button:active {
      transform: scale(0.99);
    }

    .btn-add {
      background: var(--primary);
      color: #ffffff;
      padding: 11px 18px;
      font-size: 0.92rem;
      white-space: nowrap;
    }

    .btn-add:hover {
      background: var(--primary-hover);
    }

    .btn-del {
      background: var(--danger-bg);
      color: var(--danger-text);
      padding: 6px 12px;
      font-size: 0.8rem;
    }

    .btn-del:hover {
      background: var(--danger-hover);
    }

    .alert {
      padding: 11px 14px;
      border-radius: 10px;
      margin-bottom: 18px;
      font-size: 0.9rem;
      font-weight: 500;
    }

    .alert-success {
      background: var(--success-bg);
      color: var(--success-text);
      border: 1px solid #bbf7d0;
    }

    .alert-error {
      background: var(--error-bg);
      color: var(--error-text);
      border: 1px solid #fecaca;
    }

    .table-wrap {
      overflow-x: auto;
      border: 1px solid var(--border);
      border-radius: 12px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th, td {
      padding: 12px 16px;
      text-align: left;
      border-bottom: 1px solid var(--border);
      font-size: 0.92rem;
    }

    th {
      background: #f8fafc;
      color: var(--muted);
      font-size: 0.75rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }

    tbody tr:last-child td {
      border-bottom: none;
    }

    tbody tr:hover td {
      background: #f8fafc;
    }

    .id-col {
      font-variant-numeric: tabular-nums;
      color: var(--muted);
      font-weight: 600;
      width: 70px;
    }

    .empty-state {
      text-align: center;
      color: var(--muted);
      padding: 24px 16px;
    }

    .inline-form {
      display: inline;
      margin: 0;
    }
  </style>
</head>
<body>
<div class="container">
  <div class="header">
    <h1>Employee Directory</h1>
    <span class="badge">PHP • MySQL • Kubernetes</span>
  </div>

<?php
  $status_message = '';
  $status_type = '';

  /* Connect to MySQL and select the database. */
  $connection = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD);

  if (mysqli_connect_errno()) {
    $status_message = "Failed to connect to MySQL: " . mysqli_connect_error();
    $status_type = 'error';
  } else {
    mysqli_select_db($connection, DB_DATABASE);

    /* Ensure that the EMPLOYEES table exists. */
    VerifyEmployeesTable($connection, DB_DATABASE);

    /* Handle delete request if submitted. */
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
      $delete_id = (int)$_POST['delete_id'];
      if (DeleteEmployee($connection, $delete_id)) {
        $status_message = "Deleted record #" . $delete_id . ".";
        $status_type = 'success';
      } else {
        $status_message = "Error deleting employee data.";
        $status_type = 'error';
      }
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
      /* If input fields are populated, add a row to the EMPLOYEES table. */
      $employee_name = trim($_POST['NAME'] ?? '');
      $employee_address = trim($_POST['ADDRESS'] ?? '');

      if (strlen($employee_name) || strlen($employee_address)) {
        if (AddEmployee($connection, $employee_name, $employee_address)) {
          $status_message = "Added new record to EMPLOYEES.";
          $status_type = 'success';
        } else {
          $status_message = "Error adding employee data.";
          $status_type = 'error';
        }
      }
    }
  }

  if ($status_message !== '') {
    $cls = ($status_type === 'success') ? 'alert-success' : 'alert-error';
    echo "<div class='alert " . $cls . "'>" . htmlspecialchars($status_message, ENT_QUOTES, 'UTF-8') . "</div>";
  }
?>

  <div class="form-card">
    <form class="form-grid" action="<?php echo htmlspecialchars($_SERVER['SCRIPT_NAME'], ENT_QUOTES, 'UTF-8'); ?>" method="POST">
      <div class="field">
        <label for="name">Name</label>
        <input id="name" type="text" name="NAME" maxlength="45" placeholder="e.g. Aflah" />
      </div>
      <div class="field">
        <label for="address">Address</label>
        <input id="address" type="text" name="ADDRESS" maxlength="90" placeholder="e.g. Guruvayur, Kerala" />
      </div>
      <button class="btn-add" type="submit">Add Data</button>
    </form>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Address</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
<?php
$has_rows = false;
if ($connection && !mysqli_connect_errno()) {
  $result = mysqli_query($connection, "SELECT ID, NAME, ADDRESS FROM EMPLOYEES ORDER BY ID ASC");

  if ($result) {
    while ($query_data = mysqli_fetch_row($result)) {
      $has_rows = true;
      $id = (int)$query_data[0];
      $name = htmlspecialchars((string)$query_data[1], ENT_QUOTES, 'UTF-8');
      $address = htmlspecialchars((string)$query_data[2], ENT_QUOTES, 'UTF-8');

      echo "<tr>";
      echo "<td class='id-col'>" . $id . "</td>";
      echo "<td>" . $name . "</td>";
      echo "<td>" . $address . "</td>";
      echo "<td>";
      echo "<form class='inline-form' method='POST' action='" . htmlspecialchars($_SERVER['SCRIPT_NAME'], ENT_QUOTES, 'UTF-8') . "'>";
      echo "<input type='hidden' name='delete_id' value='" . $id . "' />";
      echo "<button class='btn-del' type='submit'>Delete</button>";
      echo "</form>";
      echo "</td>";
      echo "</tr>";
    }
    mysqli_free_result($result);
  }
}

if (!$has_rows) {
  echo "<tr><td colspan='4' class='empty-state'>No employee records found yet.</td></tr>";
}
?>
      </tbody>
    </table>
  </div>

<?php
  /* Clean up. */
  if ($connection && !mysqli_connect_errno()) {
    mysqli_close($connection);
  }
?>
</div>
</body>
</html>

<?php
/* Add an employee to the table. */
function AddEmployee($connection, $name, $address) {
  $n = mysqli_real_escape_string($connection, $name);
  $a = mysqli_real_escape_string($connection, $address);

  $query = "INSERT INTO EMPLOYEES (NAME, ADDRESS) VALUES ('$n', '$a');";
  return (bool)mysqli_query($connection, $query);
}

/* Delete an employee by ID. */
function DeleteEmployee($connection, $id) {
  if ($id <= 0) return false;

  $query = "DELETE FROM EMPLOYEES WHERE ID = " . $id;
  return (bool)mysqli_query($connection, $query);
}

/* Check whether the table exists and, if not, create it. */
function VerifyEmployeesTable($connection, $dbName) {
  if (!TableExists("EMPLOYEES", $connection, $dbName)) {
    $query = "CREATE TABLE EMPLOYEES (
        ID int(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        NAME VARCHAR(45),
        ADDRESS VARCHAR(90)
      )";

    mysqli_query($connection, $query);
  }
}

/* Check for the existence of a table. */
function TableExists($tableName, $connection, $dbName) {
  $t = mysqli_real_escape_string($connection, $tableName);
  $d = mysqli_real_escape_string($connection, $dbName);

  $checktable = mysqli_query($connection,
      "SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_NAME = '$t' AND TABLE_SCHEMA = '$d'");

  if ($checktable && mysqli_num_rows($checktable) > 0) return true;

  return false;
}
?>
