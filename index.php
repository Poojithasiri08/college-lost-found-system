<?php
session_start();

$loggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Campus Lost & Found</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Fonts: Poppins (headings) & Inter (body) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- Stylesheet -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <div class="app-container">

        <!-- Hero Section -->
        <header class="hero">
            <div class="hero-content">
                <div class="hero-logo-icon">
                    <i data-lucide="shield-alert" style="width: 48px; height: 48px; stroke-width: 1.5;"></i>
                </div>
                <h1>Campus Recovery</h1>
                <p>Secure. Report. Recover. Your official portal to find and return lost campus belongings.</p>
                <a href="#actions" class="btn-primary">Get Started</a>
                <?php if($loggedIn){ ?>

<br><br>

<a href="logout.php" class="btn-primary"
style="background:#dc3545;">
Logout
</a>

<?php } ?>
            </div>
        </header>

        <!-- Main Actions -->
        <section class="main-actions" id="actions">

            <div class="card lost">
                <i data-lucide="search" style="width: 32px; height: 32px; stroke-width: 1.75;"></i>
                <h2>Report Lost</h2>
                <p>Lost a personal item? File a report with descriptive marks to help search for it.</p>
                <a href="<?php echo $loggedIn ? 'report-step1.php' : 'login.html'; ?>" class="btn-card">Report Now</a>
            </div>

            <div class="card found">
                <i data-lucide="package" style="width: 32px; height: 32px; stroke-width: 1.75;"></i>
                <h2>Report Found</h2>
                <p>Found something on campus? Submit a claim to match and return it to its owner.</p>
                <a href="<?php echo $loggedIn ? 'found-step1.php' : 'login.html'; ?>" class="btn-card">Submit Item</a>
            </div>

        </section>

        <!-- How It Works Section -->
        <section class="how-it-works">

            <h3>How It Works</h3>

            <div class="steps">

                <div class="step">
                    <div class="step-icon">1</div>
                    <div class="step-content">
                        <h4>Report Item</h4>
                        <p>Submit a Lost or Found item report with complete details and image.</p>
                    </div>
                </div>

                <div class="step">
                    <div class="step-icon">2</div>
                    <div class="step-content">
                        <h4>Admin Review</h4>
                        <p>The administrator reviews and verifies every submitted report.</p>
                    </div>
                </div>

                <div class="step">
                    <div class="step-icon">3</div>
                    <div class="step-content">
                        <h4>Find Match</h4>
                        <p>Search active listings and get in touch with owner details.</p>
                    </div>
                </div>

                <div class="step">
                    <div class="step-icon">4</div>
                    <div class="step-content">
                        <h4>Item Returned</h4>
                        <p>Once verified, the item is returned and the report is marked complete.</p>
                    </div>
                </div>

            </div>

        </section>

        <!-- Footer -->
        <footer class="project-footer">
            <strong>Lost & Found Management Portal</strong>
            <p>Version 1.0 &bull; CSE Department, SRGEC</p>
            <p style="margin-top: 8px; opacity: 0.7;">Developed for secure campus recoveries.</p>
        </footer>

        <!-- Bottom Navigation -->
        <nav class="bottom-nav">
            <a href="index.html" class="active">
                <i data-lucide="home" style="width: 18px; height: 18px; stroke-width: 2;"></i>
                <span>Home</span>
            </a>
            <?php if($loggedIn){ ?>

<a href="my-reports.php">
    <i data-lucide="file-text"></i>
    <span>My Reports</span>
</a>

<?php } else { ?>

<a href="login.html">
    <i data-lucide="log-in"></i>
    <span>Login</span>
</a>

<?php } ?>
            <a href="admin-login.html">
    <i data-lucide="shield-check"></i>
    <span>Admin</span>
</a>
        </nav>

    </div>

    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();
    </script>
</body>

</html>