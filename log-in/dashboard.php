<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../common.css">
    <link rel="stylesheet" href="../login.css">
    <title>Dashboard</title>
</head>
<body class="dashboard">
    <main class="page dashboard-wrap">
        <section class="container card-shell">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>

            <div class="dashboardButtonContainer">
                <a href="../index.php" class="btn">Continue to the Freedom Wall</a>
            </div>
        </section>
    </main>
    </div>
</body>
</html>
