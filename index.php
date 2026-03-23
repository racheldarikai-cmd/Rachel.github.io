<?php
$responseMessage = '';
$responseClass = 'hidden';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $responseMessage = "Thank you! Your message has been sent.";
    $responseClass = '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Portfolio</title>
    <style>
        * {
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }

        .main {
            width: 100%;
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
            font-family: sans-serif;
        }

        header {
            color: white;
            padding: 20px;
            text-align: center;
        }

        ul {
            margin-top: 20px;
        }

        ul li {
            list-style: none;
            display: inline-block;
            padding: 10px 16px;
        }

        ul li a {
            font-size: 16px;
            font-weight: bold;
            text-decoration: none;
            color: #fff;
            transition: 0.3s ease;
            cursor: pointer;
        }

        ul li a:hover {
            color: #ff6b6b;
        }

        .section {
            display: none;
            padding: 40px;
            background: white;
            margin: 20px auto;
            max-width: 800px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .section.active {
            display: block;
        }

        footer {
            text-align: center;
            padding: 20px;
            background: #333;
            color: white;
            margin-top: 40px;
        }

        .hidden {
            display: none;
        }

        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 5px;
            margin-top: 15px;
            border: 1px solid #c3e6cb;
        }

        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 5px;
            margin-top: 15px;
            border: 1px solid #f5c6cb;
        }

        button {
            background-color: #667eea;
            color: white;
            border: none;
            padding: 12px 30px;
            cursor: pointer;
            border-radius: 5px;
            font-size: 16px;
            transition: 0.3s;
        }

        button:hover {
            background-color: #5a67d8;
            transform: translateY(-2px);
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        textarea {
            height: 150px;
            resize: vertical;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #667eea;
        }

        h2 {
            color: #333;
            margin-bottom: 20px;
        }

        h3 {
            color: #667eea;
            margin-bottom: 10px;
        }

        .project {
            margin-bottom: 25px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
        }

        .project p {
            color: #666;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="main">
        <header>
            <h1>My Portfolio</h1>
            <br><br>
            <nav>
                <ul>
                    <li><a id="homeLink">Home</a></li>
                    <li><a id="aboutLink">About</a></li>
                    <li><a id="projectsLink">Projects</a></li>
                    <li><a id="contactLink">Contact</a></li>
                </ul>
            </nav>
        </header>

        <section id="content">
            <div id="home" class="section">
                <h2>Welcome to My Portfolio</h2>
                <br>
                <p>Explore my projects and learn more about me!</p>
                <br><br><br>
            </div>

            <div id="about" class="section">
                <h2>About Me</h2>
                <br>
                <p>Hello! I'm Rachel Darikai, a web developer with passion for creating beautiful and functional websites.</p>
                <br><br><br>
            </div>

            <div id="projects" class="section">
                <h2>My Projects</h2>
                <br>
                <div class="project">
                    <h3>1. E-commerce Website</h3>
                    <p>A online store where users can browse products and make purchases.</p>
                </div>
                <div class="project">
                    <h3>2. Calculator</h3>
                    <p>A simple web-based calculator built with HTML, CSS, and JavaScript.</p>
                </div>
                <div class="project">
                    <h3>3. Portfolio Website</h3>
                    <p>A personal portfolio that showcases skills, projects, and experiences.</p>
                </div>
                <br><br>
            </div>

            <div id="contact" class="section active">
                <h2>Contact Me</h2>
              <form action="https://formsubmit.co/racheldarikai@gmail.com" method="POST">
    <input type="text" name="name" placeholder="Your Name" required>
    <br><br>
    <input type="email" name="email" placeholder="Your Email" required>
    <br><br>
    <textarea name="message" placeholder="Your Message" required></textarea>
    <br><br>
    <input type="hidden" name="_captcha" value="false">
    <input type="hidden" name="_next" value="http://localhost/see/rachh.php">
    <button type="submit">Send</button>
</form>
                <div id="successMessage" class="<?= $responseClass; ?>">
                    <?= $responseMessage; ?>
                </div>
                <br><br>
            </div>
        </section>

        <footer>
            <p>&copy; <?php echo date("Y"); ?> My Portfolio. All rights reserved.</p>
        </footer>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const sections = document.querySelectorAll(".section");

            function showSection(sectionId) {
                sections.forEach(section => {
                    section.classList.remove("active");
                });
                document.getElementById(sectionId).classList.add("active");
            }

            document.getElementById("homeLink").addEventListener("click", () => showSection("home"));
            document.getElementById("aboutLink").addEventListener("click", () => showSection("about"));
            document.getElementById("projectsLink").addEventListener("click", () => showSection("projects"));
            document.getElementById("contactLink").addEventListener("click", () => showSection("contact"));

            // Show contact section if there's a response message
            <?php if ($responseMessage !== ''): ?>
                showSection('contact');
            <?php else: ?>
                // Default to home if no section is active
                let hasActive = false;
                sections.forEach(section => {
                    if (section.classList.contains('active')) hasActive = true;
                });
                if (!hasActive) showSection("home");
            <?php endif; ?>
        });
    </script>
</body>
</html>
