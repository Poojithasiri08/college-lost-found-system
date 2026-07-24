<?php
session_start();

$isAdmin = isset($_SESSION['admin']);
?>
<script>
const isAdmin = <?php echo $isAdmin ? "true" : "false"; ?>;
</script>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="app-container">
    <div id="toast" class="toast"></div>

    <!-- Header -->
    <header class="page-header" style="display:flex; justify-content:space-between; align-items:center;">
        <div style="text-align: left;">
            <h2>Admin Dashboard</h2>
            <p style="margin: 0; text-align: left;">Manage and update all campus reports</p>
        </div>
        <?php if($isAdmin){ ?>
        <a href="logout.php" 
           class="filter-btn" 
           style="text-decoration:none; display: flex; align-items: center; gap: 6px; padding: 8px 14px; border-radius: 12px; background: rgba(249, 115, 22, 0.08); color: var(--accent-coral-dark); border-color: rgba(249, 115, 22, 0.2);">
            <i data-lucide="log-out" style="width: 14px; height: 14px;"></i> Logout
        </a>
        <?php } else { ?>
        <a href="admin-login.html" 
           class="filter-btn" 
           style="text-decoration:none; display: flex; align-items: center; gap: 6px; padding: 8px 14px; border-radius: 12px; background: rgba(14, 165, 160, 0.08); color: var(--accent-teal-dark); border-color: rgba(14, 165, 160, 0.2);">
            <i data-lucide="log-in" style="width: 14px; height: 14px;"></i> Login
        </a>
        <?php } ?>
    </header>

    <section class="admin-section" style="padding: 20px;">

        <div class="stats-container">
            <div class="stat-card">
                <h3>Total</h3>
                <p id="totalReports">0</p>
            </div>
            <div class="stat-card">
                <h3>Lost</h3>
                <p id="lostReports">0</p>
            </div>
            <div class="stat-card">
                <h3>Found</h3>
                <p id="foundReports">0</p>
            </div>
            <div class="stat-card">
                <h3>Returned</h3>
                <p id="returnedReports">0</p>
            </div>
        </div>

        <div class="search-container" style="margin-bottom: 16px;">
            <input
                type="text"
                id="searchInput"
                placeholder="Search by item name, student, or roll..."
                onkeyup="searchReports()">
        </div>

        <div class="sort-container" style="margin-bottom: 16px;">
            <label><b>Sort By:</b></label>
            <select id="sortSelect" onchange="sortReports()">
                <option value="newest">Newest First</option>
                <option value="oldest">Oldest First</option>
                <option value="az">Item Name (A-Z)</option>
                <option value="za">Item Name (Z-A)</option>
            </select>
        </div>

        <div class="filter-buttons" style="margin-bottom: 20px;">
            <button onclick="filterReports('all', this)" class="filter-btn active">All</button>
            <button onclick="filterReports('lost', this)" class="filter-btn">Lost</button>
            <button onclick="filterReports('found', this)" class="filter-btn">Found</button>
            <button onclick="filterReports('returned', this)" class="filter-btn">Returned</button>
        </div>

        <div id="reportsContainer"></div>

    </section>

    <!-- Bottom Navigation -->
    <nav class="bottom-nav">
        <a href="index.html">
            <i data-lucide="home" style="width: 18px; height: 18px; stroke-width: 2;"></i>
            <span>Home</span>
        </a>
        <a href="my-reports.html">
            <i data-lucide="file-text" style="width: 18px; height: 18px; stroke-width: 2;"></i>
            <span>My Reports</span>
        </a>
        <a href="admin.php" class="active">
            <i data-lucide="shield-check" style="width: 18px; height: 18px; stroke-width: 2;"></i>
            <span>Admin</span>
        </a>
    </nav>

</div>

<!-- Lucide Icons CDN -->
<script src="https://unpkg.com/lucide@latest"></script>
<script>
let allReports = [];
let currentFilter = "all";

loadReports();

function loadReports(){
    fetch("get-all-reports.php")
    .then(response => response.json())
    .then(data => {
        allReports = data;
        let total = data.length;
        let lost = data.filter(r=>r.status=="lost").length;
        let found = data.filter(r=>r.status=="found").length;
        let returned = data.filter(r=>r.status=="returned").length;

        document.getElementById("totalReports").innerHTML = total;
        document.getElementById("lostReports").innerHTML = lost;
        document.getElementById("foundReports").innerHTML = found;
        document.getElementById("returnedReports").innerHTML = returned;

        applyFilterSearchSort();
    });
}

function applyFilterSearchSort() {
    let keyword = document.getElementById("searchInput").value.toLowerCase();
    
    // Filter
    let filtered = allReports;
    if (currentFilter !== "all") {
        filtered = filtered.filter(report => report.status === currentFilter);
    }
    
    // Search
    if (keyword) {
        filtered = filtered.filter(report =>
            String(report.item_name).toLowerCase().includes(keyword) ||
            String(report.name).toLowerCase().includes(keyword) ||
            String(report.roll_no).toLowerCase().includes(keyword)
        );
    }
    
    // Sort
    let sortValue = document.getElementById("sortSelect").value;
    if (sortValue === "newest") {
        filtered.sort((a,b)=>b.id-a.id);
    } else if (sortValue === "oldest") {
        filtered.sort((a,b)=>a.id-b.id);
    } else if (sortValue === "az") {
        filtered.sort((a,b)=>a.item_name.localeCompare(b.item_name));
    } else if (sortValue === "za") {
        filtered.sort((a,b)=>b.item_name.localeCompare(a.item_name));
    }
    
    displayReports(filtered);
}

function searchReports(){
    applyFilterSearchSort();
}

function sortReports(){
    applyFilterSearchSort();
}

function filterReports(status, btn){
    document.querySelectorAll('.filter-buttons .filter-btn').forEach(b => b.classList.remove('active'));
    if (btn) {
        btn.classList.add('active');
    }
    currentFilter = status;
    applyFilterSearchSort();
}

function showToast(message) {
    let toast = document.getElementById("toast");
    toast.innerHTML = message;
    toast.classList.add("show");
    setTimeout(function(){
        toast.classList.remove("show");
    }, 3000);
}

function updateStatus(id, status){
    let confirmUpdate = confirm("Are you sure you want to change this report status to '" + status.toUpperCase() + "'?");
    if(!confirmUpdate){
        loadReports(); // restore original dropdown value
        return;
    }

    fetch("update-status.php",{
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "id="+id+"&status="+status
    })
    .then(response => response.text())
    .then(msg => {
        showToast("✅ Status updated to " + status.toUpperCase());
        loadReports();
    });
}

function displayReports(data){
    let output = "";
    if(data.length === 0){
        output = `
        <div class="empty-state">
            <i data-lucide="inbox" style="width: 48px; height: 48px; stroke-width: 1.5; color: var(--text-muted);"></i>
            <h3>No Reports Found</h3>
            <p>We couldn't find any reports matching your search or filters.</p>
        </div>
        `;
    } else {
        data.forEach(report => {
            let typeClass = report.type.toLowerCase();
            let badgeLabel = report.type.toUpperCase();
            
            // For status select (only for admins)
            let statusControl = "";
            if (isAdmin) {
                statusControl = `
                    <select onchange="updateStatus(${report.id}, this.value)" style="margin-top: 4px;">
                        <option value="lost" ${report.status=="lost"?"selected":""}>Lost</option>
                        <option value="found" ${report.status=="found"?"selected":""}>Found</option>
                        <option value="returned" ${report.status=="returned"?"selected":""}>Returned</option>
                    </select>
                `;
            } else {
                statusControl = `
                    <span class="status-badge ${report.status.toLowerCase()}">${report.status.toUpperCase()}</span>
                `;
            }

            output += `
            <div class="report-card">
                <div class="top-section">
                    <div class="report-image">
                        <img src="${report.image}"
     alt="Report Image"
     class="clickable-image"
     onclick="openImage(this.src)">
                    </div>
                    <div class="top-details">
                        <div class="report-header">
                            <h3>${report.item_name}</h3>
                            <span class="status-badge ${typeClass}">${badgeLabel}</span>
                        </div>
                        <p><i data-lucide="user" style="width:12px; height:12px;"></i> ${report.name}</p>
                        <p><i data-lucide="graduation-cap" style="width:12px; height:12px;"></i> ${report.roll_no}</p>
                        ${isAdmin
    ? `<p><i data-lucide="phone" style="width:12px; height:12px;"></i> ${report.phone}</p>`
    : ``
}
                    </div>
                </div>
                <div class="bottom-section">
                    <p>📍 <strong>Location:</strong> ${report.location}</p>
                    <p>📅 <strong>Date:</strong> ${report.date} &nbsp;&bull;&nbsp; ⏰ <strong>Time:</strong> ${report.time}</p>
                    <p>📝 <strong>Description:</strong> ${report.description}</p>
                    <div style="margin-top: 12px; display: flex; align-items: center; gap: 8px;">
                        <strong>Status:</strong>
                        ${statusControl}
                    </div>
                </div>
            </div>
            `;
        });
    }
    document.getElementById("reportsContainer").innerHTML = output;
    lucide.createIcons();
}
function openImage(src){
    document.getElementById("previewImage").src = src;
    document.getElementById("imageModal").style.display = "flex";
}

function closeImage(){
    document.getElementById("imageModal").style.display = "none";
}
</script>
<div id="imageModal" class="image-modal" onclick="closeImage()">
    <span class="close-image">&times;</span>

    <img id="previewImage">
</div>
</body>
</html>