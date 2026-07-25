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
    <title>Report Lost Item - Step 4</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="app-container">

    <header class="page-header">
        <h2>Report Lost Item</h2>
        <p>Step 4 of 4: Contact details & upload</p>
    </header>

    <div class="progress-bar">
        <div class="progress" style="width:100%"></div>
    </div>

    <section class="form-section">
        <form action="add-report.php" method="POST" enctype="multipart/form-data">

            <input type="hidden" id="type" name="type">
            <input type="hidden" id="item_name" name="item_name">
            <input type="hidden" id="description" name="description">
            <input type="hidden" id="location" name="location">
            <input type="hidden" id="date" name="date">
            <input type="hidden" id="time" name="time">
            <input type="hidden" id="extra_details" name="extra_details">

            <div class="form-group">
    <label for="name">Full Name</label>
    <input type="text"
           id="name"
           name="name"
           value="<?php echo htmlspecialchars($_SESSION['name']); ?>"
           readonly>
</div>

            <div class="form-group">
    <label for="roll_no">Roll Number</label>
    <input type="text"
           id="roll_no"
           name="roll_no"
           value="<?php echo htmlspecialchars($_SESSION['roll_no']); ?>"
           readonly>
</div>

            <div class="form-group">
    <label for="phone">Phone Number</label>
    <input type="tel"
           id="phone"
           name="phone"
           value="<?php echo htmlspecialchars($_SESSION['phone']); ?>"
           readonly>
</div>
<div class="form-group">
    <label for="email">College Email</label>
    <input type="email"
           id="email"
           value="<?php echo htmlspecialchars($_SESSION['email']); ?>"
           readonly>
</div>

            <div class="form-group" style="margin-bottom: 24px;">
                <label for="image">Upload Reference/Item Image</label>
                <input type="file" id="image" name="image" accept="image/*" required>
            </div>

            <button type="submit" class="primary-btn">
                <i data-lucide="check-circle" style="width: 16px; height: 16px;"></i> Submit Report
            </button>

        </form>
    </section>

</div>

<!-- Lucide Icons CDN -->
<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();

    document.getElementById("type").value = sessionStorage.getItem("type");
    document.getElementById("item_name").value = sessionStorage.getItem("item_name");
    document.getElementById("description").value = sessionStorage.getItem("description");
    document.getElementById("location").value = sessionStorage.getItem("location");
    document.getElementById("date").value = sessionStorage.getItem("date");
    document.getElementById("time").value = sessionStorage.getItem("time");
    document.getElementById("extra_details").value = sessionStorage.getItem("extra_details");
</script>

</body>
</html>