<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
    <link rel="stylesheet" href="../common.css">
    <link rel="stylesheet" href="../submit.css">
  <title>Freedom Wall</title>
</head>
<body>
  <!-- Shared navigation bar used on the submit pages -->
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
    <div class="form-container card-shell">
      <h2>Submit Form</h2>
      <!-- Send the form data to the PHP handler using POST -->
      <form action="submit_message.php" method="post">
        <label for="username">Nickname</label>
        <input type="text" id="username" name="username" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>

        <label for="message">Message</label>
        <textarea id="message" name="message" required></textarea>

        <button type="submit" class="submit-button btn">Submit</button>
      </form>
    </div>
  </main>
</body>
</html>


