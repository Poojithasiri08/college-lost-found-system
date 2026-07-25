<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Report Lost Item - Step 3</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="app-container">

    <header class="page-header">
        <h2>Report Lost Item</h2>
        <p>Step 3 of 4: Identification details</p>
    </header>

    <div class="progress-bar">
        <div class="progress" style="width:75%"></div>
    </div>

    <section class="form-section">
        <form action="report-step4.php">
            
            <div class="form-group" style="margin-bottom: 24px;">
                <label for="extra_details">Identification Marks / Special Details</label>
                <textarea id="extra_details" name="extra_details" rows="5" placeholder="Any specific details like scratches, custom stickers, keychains, lockscreen wallpaper details etc."></textarea>
            </div>

            <button type="submit" class="primary-btn">
                Continue <i data-lucide="arrow-right" style="width: 16px; height: 16px;"></i>
            </button>

        </form>
    </section>

</div>

<!-- Lucide Icons CDN -->
<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();

    document.querySelector("form").addEventListener("submit", function () {
        sessionStorage.setItem("extra_details", document.getElementById("extra_details").value);
    });
</script>

</body>
</html>