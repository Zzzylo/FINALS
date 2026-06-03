<?php 
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: log-in/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="BSIT 1-2 Freedom Wall">
    <title>Freedom Wall</title>
    <link rel="stylesheet" href="common.css">
    <link rel="stylesheet" href="homepage.css">
</head>
<body>
    <header class="topbar" aria-label="Primary navigation">
        <div class="topbar-inner">
            <div class="brand">
                <a class="brand-link page-name" href="index.php">DearClassmate</a>
            </div>

            <nav class="nav-links" role="navigation" aria-label="Main links">
                <a class="nav-link" href="submit/message_form.php">Submit</a>
                <a class="nav-link" href="submit/view_message.php">Results</a>
                <a class="nav-link" href="feedback.php">Feedback</a>
                <a class="nav-link" href="log-in/logout.php">Log Out</a>
            </nav>
        </div>
    </header>

    <main class="page">
        <section class="hero" id="hero" aria-label="Hero section">
            <div class="hero-copy" id="subject">
                <p class="eyebrow">BSIT 1-2</p>
                <h1>Dear Classmate</h1>
                <p class="hero-text">A website dedicated to anonymous expression among the students of BSIT 1-2.</p>
                <div class="hero-buttons">
                    <a class="submit-button" href="submit/message_form.php">Submit a response</a>
                    <a class="results-button" href="submit/view_message.php">See Results</a>
                </div>
            </div>

            <div class="hero-visual" id="visual" aria-hidden="true">
                <div class="visual-container">
                    <div class="visual-message">Tignan mo to pre mukhang ******.</div>
                    <div class="visual-frame">
                        <div class="visual-image"></div>
                    </div>
                    <div class="visual-caption">
                        <strong>Submit your thoughts.</strong>
                        <span>Let your classmates hear your voice!</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="feature-section" aria-labelledby="feature-heading">
            <div class="feature-header">
                <p class="eyebrow">What you can do here</p>
                <h2 id="feature-heading">Express your thoughts and be free!</h2>
                <p class="feature-intro">Think of these as the kinds of notes people can leave when they want to speak freely and anonymously.</p>
            </div>

            <div class="feature-grid">
                <article class="paper-card paper-card--tilt-left">
                    <p class="paper-label">Rant</p>
                    <h3>Let it all out</h3>
                    <p class="visual-message">bwesit c kian haha tinadyakan ako sa fes😡😡😡.</p>
                </article>

                <article class="paper-card">
                    <p class="paper-label">Yap</p>
                    <h3>Share your thoughts</h3>
                    <p class="visual-message">katamad na maglakad sa CvSu.Ang jinet huhu😭🤧✨</p>
                </article>

                <article class="paper-card paper-card--tilt-right">
                    <p class="paper-label">Confess</p>
                    <h3>Say the quiet part</h3>
                    <p class="visual-message">NAKITA MO BA SI ANO KANINA? ANG GANDA LE IS CHE IS IT. 😩❤️</p>
                </article>
            </div>
        </section>
    </main>
</body>
</html>
