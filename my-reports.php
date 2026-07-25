<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$name = $_SESSION['name'];
$roll = $_SESSION['roll_no'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Reports</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <div class="app-container">

        <!-- Header -->
        <header class="page-header">
            <h2>My Reports</h2>
            <p>Track the status of items you have reported</p>
        </header>

        <div style="padding:20px;">

    <h3>Welcome,
        <?php echo htmlspecialchars($name); ?>
    </h3>

    <p>
        Roll Number :
        <strong><?php echo htmlspecialchars($roll); ?></strong>
    </p>

</div>
        <div id="reportsContainer" style="padding: 0 20px 20px;">
            <!-- Empty state is loaded by default or when search is empty -->
            <div class="empty-state">
                <i data-lucide="folder-open" style="width: 48px; height: 48px; stroke-width: 1.5; color: var(--text-muted);"></i>
                <h3>No Active Reports</h3>
                <p>Enter your student Roll Number above to fetch and track your reported items.</p>
            </div>
        </div>

        <!-- Bottom Navigation -->
        <nav class="bottom-nav">
            <a href="index.html">
                <i data-lucide="home" style="width: 18px; height: 18px; stroke-width: 2;"></i>
                <span>Home</span>
            </a>
            <a href="my-reports.php" class="active">
                <i data-lucide="file-text" style="width: 18px; height: 18px; stroke-width: 2;"></i>
                <span>My Reports</span>
            </a>
            <a href="admin.php">
                <i data-lucide="shield-check" style="width: 18px; height: 18px; stroke-width: 2;"></i>
                <span>Admin</span>
            </a>
        </nav>

    </div>

    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();

        function loadReports() {
            let roll = "<?php echo $roll; ?>";

                        fetch("get-my-reports.php?roll_no=" + encodeURIComponent(roll))
                .then(response => response.json())
                .then(data => {
                    let output = "";

                    if (data.length == 0) {
                        output = `
                            <div class="empty-state">
                                <i data-lucide="folder-open" style="width: 48px; height: 48px; stroke-width: 1.5; color: var(--text-muted);"></i>
                                <h3>No Reports Found</h3>
                                <p>We couldn't find any reports associated with Roll Number "${roll}".</p>
                            </div>
                        `;
                    } else {
                        data.forEach(report => {
                            let typeClass = report.type.toLowerCase();
                            let badgeLabel = report.type.toUpperCase();
                            let statusClass = report.status.toLowerCase() + "-status";
                            
                            output += `
                            <div class="report-card">
                                <div class="top-section">
                                    <div class="report-image">
                                        <img src="${report.image}" alt="Item Image">
                                    </div>
                                    <div class="top-details">
                                        <div class="report-header">
                                            <h3>${report.item_name}</h3>
                                            <span class="status-badge ${typeClass}">${badgeLabel}</span>
                                        </div>
                                        <p><i data-lucide="map-pin" style="width:12px; height:12px;"></i> ${report.location}</p>
                                        <p><i data-lucide="calendar" style="width:12px; height:12px;"></i> ${report.date}</p>
                                        <p><i data-lucide="clock" style="width:12px; height:12px;"></i> ${report.time}</p>
                                    </div>
                                </div>
                                <div class="bottom-section">
                                    <p><strong>Description:</strong> ${report.description}</p>
                                    <p style="margin-top: 8px; display: flex; align-items: center; gap: 6px;">
                                        <strong>Status:</strong> 
                                        <span class="status-badge ${report.status.toLowerCase()}">${report.status.toUpperCase()}</span>
                                    </p>
                                </div>
                            </div>
                            `;
                        });
                    }

                    document.getElementById("reportsContainer").innerHTML = output;
                    lucide.createIcons();
                });
        }
        window.onload = function () {

    lucide.createIcons();

    loadReports();

};
    </script>
</body>

</html>