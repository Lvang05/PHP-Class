<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description"
          content="Register for the Fox Cities Run Festival marathon, half marathon, or 5K in Appleton, Wisconsin.">
    <title>Register | Fox Cities Run Festival</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700;800;900&display=swap"
          rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
    <style>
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
<main class="register-section" aria-labelledby="registerTitle">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <div class="section-kicker">/ JOIN THE 2027 FESTIVAL</div>
                <h2 id="registerTitle">REGISTER<br>NOW. <em>RUN.</em></h2>
                <p>Secure your spot in Appleton, Wisconsin. No payment is required for this demo.</p>
            </div>
            <div class="col-lg-5 offset-lg-1">
                <form id="registerForm" class="register-form" method="post" action="./create">
                    <div class="row g-3">
                        <div class="col-sm-6"><label for="firstName">FIRST NAME</label><input id="firstName"
                                                                                              class="form-control"
                                                                                              name="firstName"
                                                                                              autocomplete="given-name"
                                                                                              required
                                                                                              placeholder="Alex"
                                                                                              maxlength="60"></div>
                        <div class="col-sm-6"><label for="lastName">LAST NAME</label><input id="lastName"
                                                                                            class="form-control"
                                                                                            name="lastName"
                                                                                            autocomplete="family-name"
                                                                                            required
                                                                                            placeholder="Rivera"
                                                                                            maxlength="60"></div>
                        <div class="col-12"><label for="email">EMAIL ADDRESS</label><input id="email" type="email"
                                                                                           class="form-control"
                                                                                           name="email"
                                                                                           autocomplete="email" required
                                                                                           placeholder="alex@example.com"
                                                                                           maxlength="120"></div>
                        <div class="col-12"><label for="password">PASSWORD</label><input id="password" type="password"
                                                                                         class="form-control"
                                                                                         name="password"
                                                                                         autocomplete="password"
                                                                                         required
                                                                                         placeholder="Not 'password123', please"
                                                                                         minlength="4"
                                                                                         maxlength="120"></div>
                        <input type="hidden" name="race" id="race" value="General Registration">
                        <div class="col-12">
                            <button class="btn btn-lime w-100" type="submit">COMPLETE DEMO REGISTRATION ↗</button>
                        </div>
                    </div>
                    <p id="registerMessage" class="form-message mt-3" role="status" aria-live="polite"></p>
                    <div class="login-links"><a href="login_page.php">Already registered? Log in</a><a
                                href="index.html">← Back to home</a></div>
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
</content>
