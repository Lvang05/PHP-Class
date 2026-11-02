<nav class="navlinks">
    <a href="/index.php" class="navlink <?= $currentPage === 'dashboard' ? 'active' : '' ?>" data-target="dashboard">
        <svg viewBox="0 0 24 24" class="icon"><path d="M3 13h4v8H3v-8zm7-9h4v17h-4V4zm7 5h4v12h-4V9z"/></svg>
        <span>Dashboard</span>
    </a>
    <a href="/loops/index.php" class="navlink <?= $currentPage === 'loops' ? 'active' : '' ?>" data-target="loops">
        <svg viewBox="0 0 24 24" class="icon"><path d="M12 4V1L8 5l4 4V6a6 6 0 1 1-6 6H4a8 8 0 1 0 8-8z"/></svg>
        <span>Loops</span>
    </a>
    <a href="/magic8ball/index.php" class="navlink <?= $currentPage === 'magic8ball' ? 'active' : '' ?>" data-target="magic8ball">
        <svg viewBox="0 0 24 24" class="icon"><path d="M12 2a10 10 0 1 0 .01 20.01A10 10 0 0 0 12 2zm-1.2 11.4 3.6 2.2.9-1.5-2.3-1.4V8.2h-2.2v5.2z"/></svg>
        <span>Magic 8 Ball</span>
    </a>
    <a href="/diceroller/index.php" class="navlink <?= $currentPage === 'diceroller' ? 'active' : '' ?>" data-target="diceroller">
        <svg viewBox="0 0 24 24" class="icon"><path d="M4 4h16v16H4V4zm4 3a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3zm8 0a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3zm-4 4.5a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3zm-4 4.5a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3zm8 0a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3z"/></svg>
        <span>DiceRoller</span>
    </a>
    <a href="/countdown/index.php" class="navlink <?= $currentPage === 'countdown' ? 'active' : '' ?>" data-target="countdown">
        <svg viewBox="0 0 24 24" class="icon"><path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2zm1 10.6 4.2 2.5-.8 1.3-5-3V7h1.6z"/></svg>
        <span>Countdown</span>
    </a>
    <a href="/movieList/index.php" class="navlink <?= $currentPage === 'movielist' ? 'active' : '' ?>" data-target="movielist">
        <svg viewBox="0 0 24 24" class="icon"><path d="M4 4h16v16H4V4zm2 2v2h2V6H6zm4 0v2h2V6h-2zm4 0v2h2V6h-2zm4 0v2h2V6h-2zM6 10v2h2v-2H6zm4 0v2h2v-2h-2zm4 0v2h2v-2h-2zm4 0v2h2v-2h-2zM6 14v4h12v-4H6z"/></svg>
        <span>Movie List</span>
    </a>
    <a href="/customers/index.php" class="navlink <?= $currentPage === 'customers' ? 'active' : '' ?>" data-target="customers">
        <svg viewBox="0 0 24 24" class="icon"><path d="M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4zm0 2c-4.4 0-8 2.2-8 5v1h16v-1c0-2.8-3.6-5-8-5z"/></svg>
        <span>Customers</span>
    </a>
    <a href="/login/index.php" class="navlink <?= $currentPage === 'login' ? 'active' : '' ?>" data-target="login">
        <svg viewBox="0 0 24 24" class="icon"><path d="M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4zm-1 2H5v2h6v-2zm9.6-1.2-1.4-1.4-2.2 2.2-1.1-1.1-1.4 1.4 2.5 2.5 3.6-3.6z"/></svg>
        <span>Login</span>
    </a>
    <a href="/marathon/public" class="navlink <?= $currentPage === 'marathon' ? 'active' : '' ?>" data-target="marathon">
        <svg viewBox="0 0 24 24" class="icon"><path d="M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4zm-1 2H5v2h6v-2zm9.6-1.2-1.4-1.4-2.2 2.2-1.1-1.1-1.4 1.4 2.5 2.5 3.6-3.6z"/></svg>
        <span>Marathon</span>
    </a>
</nav>