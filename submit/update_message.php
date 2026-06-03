<?php
require_once __DIR__ . '/db_connect.php';

$success = false;
$errorMessage = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = (int)($_POST['id'] ?? 0);
    $user = htmlspecialchars($_POST['username'] ?? '', ENT_QUOTES, 'UTF-8');
    $email = htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8');
    $msg = htmlspecialchars($_POST['message'] ?? '', ENT_QUOTES, 'UTF-8');

    $stmt = $conn->prepare('UPDATE messages SET username = ?, email = ?, message = ? WHERE id = ?');
    if ($stmt) {
        $stmt->bind_param('sssi', $user, $email, $msg, $id);
        $success = $stmt->execute();
        $errorMessage = $stmt->error;
        $stmt->close();
    } else {
        $errorMessage = $conn->error;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../common.css">
  <link rel="stylesheet" href="../submit.css">
  <title>Update Message</title>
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
    <div class="container">
      <?php if ($success): ?>
        <h2>Message Updated</h2>
        <a class="btn" href="../index.html">Home</a>
        <a class="btn" href="view_message.php">Back to Results</a>
      <?php else: ?>
        <h2 class="error">Error updating message</h2>
        <p><?php echo $errorMessage !== '' ? htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') : 'Please try again.'; ?></p>
        <a class="btn" href="../index.html">Home</a>
        <a class="btn" href="view_message.php">Back to Results</a>
      <?php endif; ?>
    </div>
  </main>
</body>
</html>