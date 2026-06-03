<?php
/* Turn on errors while developing so PHP problems are easier to see */
error_reporting(E_ALL);
ini_set('display_errors', 1);

/* Load the shared database connection */
require_once __DIR__ . '/db_connect.php';

$success = null;

/* If accessed directly (GET), redirect back to the form */
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  header('Location: message_form.php');
  exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  /* Read the submitted values and escape them for safe output */
  $user = htmlspecialchars($_POST['username'] ?? '', ENT_QUOTES, 'UTF-8');
  $email = htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8');
  $msg = htmlspecialchars($_POST['message'] ?? '', ENT_QUOTES, 'UTF-8');

  /* Insert the new message into the database using a prepared statement */
  $stmt = $conn->prepare('INSERT INTO messages (username, email, message) VALUES (?, ?, ?)');
  $stmt->bind_param('sss', $user, $email, $msg);
  $success = $stmt->execute();
  $stmt->close();
}
/* Close the database connection after the insert attempt */
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../common.css">
  <link rel="stylesheet" href="../submit.css">
  <title>Message Submitted</title>
</head>
<body>
  <!-- Navigation bar shown on the result page -->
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
        <h2>Message Submitted</h2>
        <p>Thank you, <strong><?php echo $user; ?></strong>. Your message has been saved.</p>
        <a class="btn" href="../index.html">Home</a>
        <a class="btn" href="message_form.php">Post Another</a>
        <a class="btn" href="view_message.php">View Messages</a>
      <?php else: ?>
        <h2 class="error">Error</h2>
        <p>There was a problem saving your message. Please try again.</p>
        <a class="btn" href="../index.html">Home</a>
        <a class="btn" href="message_form.php">Back to Form</a>
      <?php endif; ?>
    </div>
  </main>
</body>
</html>