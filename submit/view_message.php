<?php
/* Load the shared database connection */
require_once __DIR__ . '/db_connect.php';

/* Get all saved messages, newest first */
$sql = "SELECT id, username, email, message, created_at FROM messages ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../common.css">
  <link rel="stylesheet" href="../submit.css">
  <title>DearClassmate Messages</title>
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
      <h2>History</h2>
      <?php
      /* Loop through each row and print it as a message entry */
      if ($result && $result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
                echo "<div class='message'>
                     <p><strong>" . htmlspecialchars($row["username"]) . "</strong></p>
                     <p>" . nl2br(htmlspecialchars($row["message"])) . "</p>
                     <p><em>" . htmlspecialchars($row["created_at"]) . "</em></p>
                     <a href='edit_message.php?id=" . $row["id"] . "' class='btn'>Edit</a>
                     <a href='delete_message.php?id=" . $row["id"] . "'
                       class='btn'
                       onclick=\"return confirm('Are you sure you want to delete this message?');\">
                       Delete
                     </a>
                    </div>";
          }
      } else {
          echo "<p style='text-align:center;'>No messages yet.</p>";
      }
      /* Close the connection once the list is rendered */
      $conn->close();
      ?>
    </div>
  </main>
</body>
</html>