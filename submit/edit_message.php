<?php
require_once __DIR__ . '/db_connect.php';
$id = (int)($_GET['id'] ?? 0);
$sql = "SELECT * FROM messages WHERE id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../common.css">
  <link rel="stylesheet" href="../submit.css">
  <title>Edit Message</title>
</head>
<body>
  <header class="topbar" aria-label="Primary navigation">
    <div class="topbar-inner">
      <div class="brand">
        <a class="brand-link page-name" href="../index.html">DearClassmate</a>
      </div>

      <nav class="nav-links" role="navigation" aria-label="Main links">
        <a class="nav-link" href="message_form.php">Submit</a>
        <a class="nav-link" href="view_message.php">Results</a>
        <a class="nav-link" href="../feedback.php">Feedback</a>
        <a class="nav-link" href="log-in/logout.php">Log Out</a>
      </nav>
    </div>
  </header>

  <main class="page">
    <div class="form-container">
      <h2>Edit Message</h2>
      <form action="update_message.php" method="post">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

        <label for="username">Nickname</label>
        <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($row['username']); ?>" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>" required>

        <label for="message">Message</label>
        <textarea id="message" name="message" required><?php echo htmlspecialchars($row['message']); ?></textarea>

        <button type="submit" class="submit-button btn">Update</button>
      </form>
    </div>
  </main>
</body>
</html>
