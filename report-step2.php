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
    <title>Report Lost Item - Step 2</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="app-container">

    <header class="page-header">
        <h2>Report Lost Item</h2>
        <p>Step 2 of 4: Location & Time details</p>
    </header>

    <div class="progress-bar">
        <div class="progress" style="width:50%"></div>
    </div>

    <section class="form-section">
        <form action="report-step3.php">

            <div class="form-group">
                <label for="location">Where did you lose it?</label>
                <input type="text" id="location" name="location" placeholder="e.g. Library 2nd floor, Canteen" required>
            </div>

            <div class="form-group">
                <label for="date">Date Lost</label>
                <input type="date" id="date" name="date" required>
            </div>

            <div class="form-group" style="margin-bottom: 24px;">
                <label for="time">Approximate Time</label>
                <input type="time" id="time" name="time" required>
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
        sessionStorage.setItem("location", document.getElementById("location").value);
        sessionStorage.setItem("date", document.getElementById("date").value);
        sessionStorage.setItem("time", document.getElementById("time").value);
    });
</script>
</body>
</html>