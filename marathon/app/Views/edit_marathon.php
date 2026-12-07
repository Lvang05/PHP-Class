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
                    <h1>Add Marathon <span class="wave">✳</span></h1>
                </div>
            </div>
            <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success fade show">
                <?= esc(session()->getFlashdata('success'))?>
            </div>
            <?php endif; ?>
            <form action="<?= base_url('admin/race/update/' . $race['raceID']) ?>" method="post">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="raceName" class="form-label">Race Name</label>
                        <input type="text" value="<?= esc($race['raceName']) ?>" id="raceName" name="raceName" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="raceLocation" class="form-label">Race Location</label>
                        <input type="text" value="<?= esc($race['raceLocation']) ?>" id="raceLocation" name="raceLocation" class="form-control" placeholder="Appleton, WI">
                    </div>
                    <div class="col-md-6">
                        <label for="raceDateTime" class="form-label">Race Date & Time</label>
                        <input type="datetime-local" value="<?= esc($race['raceDatetime']) ?>" id="raceDateTime" name="raceDateTime" class="form-control">
                    </div>
                    <div class="col-md-12">
                        <label for="raceDescription" class="form-label">Race Description</label>
                        <textarea name="raceDescription" rows="3" id="raceDescription" class="form-control">
                            <?= esc($race['raceDescription']) ?>
                        </textarea>
                    </div>
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary"> Update Race</button>
                        <button type="reset" class="btn btn-outline-secondary"> Clear</button>
                    </div>
                </div>
            </form>
            <div class="admin-footnote">FOX CITIES RUN FEST © 2027 · STUDENT DEMONSTRATION PROJECT</div>
        </main>
    </div>
</div>
<script src="assets/js/app.js"></script>
</body>
</html>
