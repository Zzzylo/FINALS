<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="common.css">
    <link rel="stylesheet" href="feedback.css">
    <title>Feedback Form</title>
</head>
<body>
    <header class="topbar" aria-label="Primary navigation">
        <div class="topbar-inner">
            <div class="brand">
                <div>
                    <a class="brand-link page-name" href="index.html">DearClassmate</a>
                </div>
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
        <div class="mainBox">
            <div class="contacts-box">
                <div class="sub-box">
                <div class="jeboy-contacts">
                    <img class="jeboy-pic" src="assets/images/pictureKo.png" alt="Elbert Picture">
                    <h2>Jorge Elbert M. Pangilinan</h2>
                    <p>Feel free to reach out to me through the following channels:</p>
                    <ul class="contact-list">
                        <li><a href="https://github.com/jorgeelbertpangilinan-hue"><i class="fa-brands fa-square-github"></i><strong>Github: jorgeelbertpangilinan-hue</strong></a></li>
                        <li><a href="https://www.facebook.com/elbert.pangilinan.2024"><i class="fa-brands fa-square-facebook"></i><strong>Facebook: Elbert Pangilinan</strong></a></li>
                        <li><i class="fa-brands fa-square-instagram"></i><strong>Instagram: elbertpnglnn</strong></li>
                    </ul>
                </div>
                <div class="jeboy-contacts">
                    <img class="jeboy-pic" src="assets/images/kianPicEdited.png" alt="Kian Picture">
                    <h2>Kian Matthew D. Dimayuga</h2>
                    <p>Feel free to reach out to me through the following channels:</p>
                    <ul class="contact-list">
                        <li><a href="https://github.com/jorgeelbertpangilinan-hue"><i class="fa-brands fa-square-github"></i><strong>Github: kianmatthewdimayuga-crypto</strong></a></li>
                        <li><a href="https://www.facebook.com/elbert.pangilinan.2024"><i class="fa-brands fa-square-facebook"></i><strong>Facebook: Kian Matthew D. Dimayugaa</strong></a></li>
                        <li><i class="fa-brands fa-square-instagram"></i><strong>Instagram: kianmtthew</strong></li>
                    </ul>
                </div>
                </div>
                <div class="sub-box">
                <div class="jeboy-contacts">
                    <img class="jeboy-pic" src="assets/images/verPicEdited.png" alt="John Rheyver Picture">
                    <h2>John Rheyver L. Gatchalian</h2>
                    <p>Feel free to reach out to me through the following channels:</p>
                    <ul class="contact-list">
                        <li><a href="https://github.com/jorgeelbertpangilinan-hue"><i class="fa-brands fa-square-github"></i><strong>Github: johnrheyvergatchalian-debug</strong></a></li>
                        <li><a href="https://www.facebook.com/elbert.pangilinan.2024"><i class="fa-brands fa-square-facebook"></i><strong>Facebook: John Rheyver Gatchalian</strong></a></li>
                        <li><i class="fa-brands fa-square-instagram"></i><strong>Instagram: jhn_rhyvr</strong></li>
                    </ul>
                </div>
                <div class="jeboy-contacts">
                    <img class="jeboy-pic" src="assets/images/zylo.jpg" alt="Zylo Picture">
                    <h2>Zylo Lanard B. Vilarde</h2>
                    <p>Feel free to reach out to me through the following channels:</p>
                    <ul class="contact-list">
                        <li><a href="https://github.com/jorgeelbertpangilinan-hue"><i class="fa-brands fa-square-github"></i><strong>Github: Zzzylo</strong></a></li>
                        <li><a href="https://www.facebook.com/elbert.pangilinan.2024"><i class="fa-brands fa-square-facebook"></i><strong>Facebook: Zylo Vilarde</strong></a></li>
                        <li><i class="fa-brands fa-square-instagram"></i><strong>Instagram: mahalero_ng_taon</strong></li>
                    </ul>
                </div>
                </div>
            </div>
            <div class="form-box card-shell">
                
                <h2>Send us a Message</h2>
                <form method="POST" action="process_feedback.php">
                    <label for="full-name">Your Name: </label>
                    <br>
                    <input type="text" id="full-name" name="name" placeholder="eg. Juan Dela Cruz" required >
                    <br>
                    <label for="email">Your Email:</label>
                    <input type="text" id="email" name="email" placeholder="eg. juandelacruz@gmail.com" required>
                    <br>
                    <label for="age">Age (optional): </label>
                    <input type="number" id="age" name="age" placeholder="eg. 18">
                    <br>
                    <label for="subject">Subject: </label>
                    <input type="text" id="subject" name="subject">
                    <br>
                    <label for="message">What is your Message?</label>
                    <textarea cols="40" rows="10" name="message" id="message"></textarea>
                    <div class="button-container">
                    <button type="submit" class="btn">Send</button>
                    <!-- <p><a href="view_feedback.php">View Feedbacks</a></p> -->
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>
</html>