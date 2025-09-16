<?php
require "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];

// Přidání
if (isset($_POST["add"])) {
    $title = $_POST["title"];
    $stmt = $conn->prepare("INSERT INTO tasks (user_id, title) VALUES (?, ?)");
    $stmt->bind_param("is", $user_id, $title);
    $stmt->execute();
}

// Mazání
if (isset($_POST["delete"])) {
    $task_id = $_POST["task_id"];
    $stmt = $conn->prepare("DELETE FROM tasks WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $task_id, $user_id);
    $stmt->execute();
}

// Editace
if (isset($_POST["edit"])) {
    $task_id = $_POST["task_id"];
    $new_title = $_POST["new_title"];
    $stmt = $conn->prepare("UPDATE tasks SET title = ? WHERE id = ? AND user_id = ?");
    $stmt->bind_param("sii", $new_title, $task_id, $user_id);
    $stmt->execute();
}

$result = $conn->query("SELECT * FROM tasks WHERE user_id = $user_id ORDER BY created_at DESC");
?>

<!doctype html>
<html lang="cs">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Moje úkoly - Todo App</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Moje úkoly</h2>
    <a href="logout.php" class="btn btn-outline-danger">Odhlásit se</a>
  </div>

  <!-- Přidání úkolu -->
  <div class="card shadow-sm mb-4">
    <div class="card-body">
      <form method="post" class="d-flex">
        <input type="text" name="title" class="form-control me-2" placeholder="Nový úkol..." required>
        <button type="submit" name="add" class="btn btn-success">➕ Přidat</button>
      </form>
    </div>
  </div>

  <!-- Výpis úkolů -->
  <ul class="list-group">
    <?php while ($task = $result->fetch_assoc()): ?>
      <li class="list-group-item d-flex justify-content-between align-items-center">
        <div>
          <strong><?php echo htmlspecialchars($task["title"]); ?></strong>
          <br><small class="text-muted"><?php echo $task["created_at"]; ?></small>
        </div>
        <div class="d-flex">
          <!-- Editace -->
          <form method="post" class="d-flex me-2">
            <input type="hidden" name="task_id" value="<?php echo $task["id"]; ?>">
            <input type="text" name="new_title" class="form-control form-control-sm me-2" placeholder="Nový text" required>
            <button type="submit" name="edit" class="btn btn-warning btn-sm">✏️</button>
          </form>
          <!-- Mazání -->
          <form method="post">
            <input type="hidden" name="task_id" value="<?php echo $task["id"]; ?>">
            <button type="submit" name="delete" class="btn btn-danger btn-sm">🗑️</button>
          </form>
        </div>
      </li>
    <?php endwhile; ?>
  </ul>
</div>
</body>
</html>
