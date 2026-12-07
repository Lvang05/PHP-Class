<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard | Fox Cities Run Fest</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700;800;900&display=swap"
          rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/styles.css')?>">
</head>
<body class="admin-body">
<div class="admin-layout">
    <?php
    include "includes/admin_nav.php"
    ?>
    <div class="admin-main">
        <header class="admin-topbar">
            <div class="mobile-admin-brand">FOX CITIES <strong>RUN FEST.</strong></div>
            <span class="admin-breadcrumb">WORKSPACE <span>/</span> OVERVIEW</span>
            <div class="admin-user"><span class="status-dot"></span> ADMIN <span class="avatar">AD</span></div>
        </header>
        <main class="admin-content">
            <div class="admin-title-row">
                <div>
                    <div class="section-kicker">/ RACE MANAGEMENT</div>
                    <h1>Manage Runners <span class="wave">✳</span></h1>
                </div>
            </div>
            <div class="admin-footnote">FOX CITIES RUN FEST © 2027 · STUDENT DEMONSTRATION PROJECT</div>
        </main>
    </div>
</div>
<script src="assets/js/app.js"></script>
</body>
</html>
