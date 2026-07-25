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
    <title>Report Found Item - Step 1</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <div class="app-container">

        <header class="page-header">
            <h2>Report Found Item</h2>
            <p>Step 1 of 3: Describe the item found</p>
        </header>

        <div class="progress-bar">
            <div class="progress" style="width:33%"></div>
        </div>

        <section class="form-section">
            <form action="found-step2.html">

                <div class="form-group">
                    <label for="itemName">Item Name</label>
                    <input type="text" id="itemName" placeholder="e.g. Water Bottle, Keys" required>
                </div>

                <div class="form-group">
                    <label for="itemColor">Color</label>
                    <input type="text" id="itemColor" placeholder="e.g. Blue, Silver" required>
                </div>

                <div class="form-group" style="margin-bottom: 24px;">
                    <label for="description">Item Description</label>
                    <textarea id="description" rows="4" placeholder="Briefly describe the brand, markings, where it is currently placed, etc." required></textarea>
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
            sessionStorage.setItem("type", "found");
            sessionStorage.setItem("item_name", document.getElementById("itemName").value);
            
            let color = document.getElementById("itemColor").value;
            let desc = document.getElementById("description").value;
            sessionStorage.setItem("description", desc + (color ? " [Color: " + color + "]" : ""));
        });
    </script>
</body>

</html>