<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Log in to your Fox Cities Run Festival account.">
    <title>Log In | Fox Cities Run Festival</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700;800;900&display=swap"
          rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
    <style>
        .login-page {
            min-height: calc(100vh - 140px);
            display: flex;
            align-items: center;
            padding: 80px 0;
            color: #fff;
            background: linear-gradient(90deg, rgba(9, 23, 18, .92) 0%, rgba(9, 23, 18, .75) 50%, rgba(9, 23, 18, .45) 100%), url('https://images.unsplash.com/photo-1552674605-db6ffd4facb5?auto=format&fit=crop&w=2200&q=85') center 43%/cover no-repeat
        }

        .login-page h1 {
            font-weight: 900;
            font-size: clamp(48px, 7vw, 96px);
            line-height: .9;
            letter-spacing: -.06em;
            margin: 20px 0 22px
        }

        .login-page h1 em {
            color: var(--lime);
            font-style: normal
        }

        .login-page .lead-copy {
            color: #c9d4cc;
            max-width: 420px
        }

        .login-page .section-kicker {
            color: var(--lime)
        }

        .login-links {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            font-size: 13px;
            margin-top: 18px
        }

        .login-links a {
            color: var(--lime);
            text-decoration: none
        }

        .login-links a:hover {
            text-decoration: underline
        }

        @media (max-width: 575px) {
            .login-page {
                padding: 56px 0
            }
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark site-nav sticky-top" aria-label="Main navigation">
    <div class="container"><a class="navbar-brand brand" href="index.html"><span class="brand-mark">↗</span><span>FOX CITIES <strong>RUN FEST.</strong></span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#siteMenu"
                aria-controls="siteMenu" aria-expanded="false" aria-label="Toggle navigation"><span
                    class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="siteMenu">
            <ul class="navbar-nav mx-auto gap-lg-4">
                <li class="nav-item"><a class="nav-link" href="index.html#about">THE RACE</a></li>
                <li class="nav-item"><a class="nav-link" href="index.html#distances">DISTANCES</a></li>
                <li class="nav-item"><a class="nav-link" href="index.html#experience">EXPERIENCE</a></li>
                <li class="nav-item"><a class="nav-link" href="index.html#faq">FAQ</a></li>
            </ul>
            <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                <a href="./login" class="btn btn-outline-light">LOG IN</a>
                <a href="./register" class="btn btn-lime nav-register">REGISTER NOW <span
                            aria-hidden="true">↗</span></a></div>
        </div>
    </div>
</nav>
<main class="login-page" aria-labelledby="loginTitle">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <div class="section-kicker">/ WELCOME BACK</div>
                <h1 id="loginTitle">LOG IN.<br>KEEP <em>RUNNING.</em></h1>
                <p class="lead-copy">Check your registration, update your details, and get ready for race day in
                    Appleton.</p>
            </div>
            <div class="col-lg-5 offset-lg-1">
                <?php if(session()->getFlashdata('message')): ?>
                <div class="alert alert-success">
                    <?= esc(session()->getFlashdata('message')) ?>
                </div>
                <?php endif;?>
                <form id="loginForm" action="./auth" method="post" class="register-form" novalidate>
                    <div class="row g-3">
                        <div class="col-12"><label for="email">EMAIL ADDRESS</label><input id="email"
                                                                                           name="email"
                                                                                           type="email"
                                                                                           class="form-control"
                                                                                           autocomplete="username"
                                                                                           required
                                                                                           placeholder="you@example.com"
                                                                                           maxlength="120"></div>
                        <div class="col-12"><label for="loginPassword">PASSWORD</label><input id="loginPassword"
                                                                                              name="password"
                                                                                              type="password"
                                                                                              class="form-control"
                                                                                              autocomplete="current-password"
                                                                                              required
                                                                                              placeholder="Your password">
                        </div>
                        <?php
                        $validation = service('validation');
                        ?>
                        <?php if ($validation->getError()) { ?>
                            <div class="text-danger text-center">
                                <?= validation_list_errors() ?>
                            </div>
                        <?php } ?>
                        <?php if (isset($load_error)) { ?>
                            <div class="text-danger text-center">
                                <?= esc($load_error) ?>
                            </div>
                        <?php } ?>
                        <div class="col-12">
                            <button type="submit" class="btn btn-lime w-100">LOG IN ↗</button>
                        </div>
                    </div>
                    <p id="loginMessage" class="form-message text-warning" role="status" aria-live="polite"></p>
                    <div class="login-links"><a href="register_page.php">New here? Register now</a><a href="index.html">←
                            Back to home</a></div>
                    <p class="small text-white-50 mt-3 mb-0">Demo interface only. A server-side authentication system is
                        needed to enable login.</p>
                </form>
            </div>
        </div>
    </div>
</main>
<footer class="site-footer">
    <div class="container">
        <div class="footer-top"><a class="brand" href="index.html"><span
                        class="brand-mark">↗</span><span>FOX CITIES <strong>RUN FEST.</strong></span></a>
            <p>ONE CITY. ONE COMMUNITY. INFINITE POSSIBILITIES.</p></div>
        <div class="footer-bottom"><span>© 2027 FOX CITIES RUN FEST · FICTIONAL STUDENT DEMO</span><a href="admin.html">ADMIN
                DASHBOARD ↗</a><span>MADE TO MOVE.</span></div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
