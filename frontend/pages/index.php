<?php

use LDAP\Result;

session_start();
include dirname(__DIR__, 2) . '/backend/config/database.php';

$con = connection();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var meta = document.createElement('meta');
            meta.name = "viewport";
            if (/Mobi|Android|iPhone|iPad/i.test(navigator.userAgent)) {
                // mobile or tablet
                meta.content = "width=device-width, initial-scale=1.0, maximum-scale=1, user-scalable=no";
            } else {
                // desktop
                meta.content = "width=device-width, initial-scale=1.0";
            }
            document.getElementsByTagName('head')[0].appendChild(meta);
        });
    </script>

    <meta charset="UTF-8"> <!-- FIXED -->
    <title>Homepage</title>
    <link rel="stylesheet" href="assets/css/style1.css">
</head>

<body class="library-home homepage">
    <nav class="navbar">
        <div class="navbar-container">
            <a href="index.php" class="navbar-logo"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 5.5c3.2-1.1 6.2-.7 9 1.1 2.8-1.8 5.8-2.2 9-1.1v13c-3.2-1.1-6.2-.7-9 1.1-2.8-1.8-5.8-2.2-9-1.1zM12 6.6v13"/></svg><span>Library</span></a>
            <div class="search-boxx">
                <input type="text" name="search" id="srch" placeholder="Search a Book">
                <button type="submit" aria-label="Search"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg></button>
                <div id="search-results"></div>
            </div>
            <button class="navbar-toggle">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </button>
            <ul class="navbar-menu">
                <li><a href="#" class="active">Home</a></li>
                <li><a href="#reservation">Reservation</a></li>
                <li><a href="#borrow">Borrowed Books</a></li>
                <li><a href="about.php">About</a></li>
            </ul>
            <button class="theme-toggle" type="button" aria-label="Switch to dark mode" title="Switch theme"><svg viewBox="0 0 24 24" aria-hidden="true"><g class="theme-icon-sun"><circle cx="12" cy="12" r="3.5"/><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/></g><path class="theme-icon-moon" d="M20.5 15.3A8.5 8.5 0 0 1 8.7 3.5 8.6 8.6 0 1 0 20.5 15.3Z"/></svg></button>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="home-hero">
        <div class="hero-decoration" aria-hidden="true"><span class="dot-grid"></span><svg class="hero-book" viewBox="0 0 64 64"><path d="M32 18c-8-6-17-6-25-3v34c9-3 17-2 25 4 8-6 16-7 25-4V15c-8-3-17-3-25 3Zm0 0v35"/></svg></div>
        <svg class="hero-waves" viewBox="0 0 1440 220" preserveAspectRatio="none" aria-hidden="true" focusable="false">
            <path class="hero-wave hero-wave--one" d="M-30 92C170 10 250 185 450 105S730 32 910 113s270 94 560-17" />
            <path class="hero-wave hero-wave--two" d="M-30 112C170 40 250 195 450 125S730 52 910 133s270 74 560-7" />
            <path class="hero-wave hero-wave--three" d="M-30 132C170 70 250 205 450 145S730 72 910 153s270 54 560 3" />
            <path class="hero-wave hero-wave--four" d="M-30 152C170 100 250 215 450 165S730 92 910 173s270 34 560 13" />
        </svg>
        <div class="hero-falling-books" aria-hidden="true">
            <svg class="falling-book falling-book--one" viewBox="0 0 32 32"><path d="M4 7.5c4.4-1.5 8.5-.9 12 1.6 3.5-2.5 7.6-3.1 12-1.6v18c-4.4-1.5-8.5-.9-12 1.6-3.5-2.5-7.6-3.1-12-1.6zM16 9.1v18"/></svg>
            <svg class="falling-book falling-book--two" viewBox="0 0 32 32"><path d="M4 7.5c4.4-1.5 8.5-.9 12 1.6 3.5-2.5 7.6-3.1 12-1.6v18c-4.4-1.5-8.5-.9-12 1.6-3.5-2.5-7.6-3.1-12-1.6zM16 9.1v18"/></svg>
            <svg class="falling-book falling-book--three" viewBox="0 0 32 32"><path d="M4 7.5c4.4-1.5 8.5-.9 12 1.6 3.5-2.5 7.6-3.1 12-1.6v18c-4.4-1.5-8.5-.9-12 1.6-3.5-2.5-7.6-3.1-12-1.6zM16 9.1v18"/></svg>
            <svg class="falling-book falling-book--four" viewBox="0 0 32 32"><path d="M4 7.5c4.4-1.5 8.5-.9 12 1.6 3.5-2.5 7.6-3.1 12-1.6v18c-4.4-1.5-8.5-.9-12 1.6-3.5-2.5-7.6-3.1-12-1.6zM16 9.1v18"/></svg>
            <svg class="falling-book falling-book--five" viewBox="0 0 32 32"><path d="M4 7.5c4.4-1.5 8.5-.9 12 1.6 3.5-2.5 7.6-3.1 12-1.6v18c-4.4-1.5-8.5-.9-12 1.6-3.5-2.5-7.6-3.1-12-1.6zM16 9.1v18"/></svg>
            <svg class="falling-book falling-book--six" viewBox="0 0 32 32"><path d="M4 7.5c4.4-1.5 8.5-.9 12 1.6 3.5-2.5 7.6-3.1 12-1.6v18c-4.4-1.5-8.5-.9-12 1.6-3.5-2.5-7.6-3.1-12-1.6zM16 9.1v18"/></svg>
            <svg class="falling-book falling-book--seven" viewBox="0 0 32 32"><path d="M4 7.5c4.4-1.5 8.5-.9 12 1.6 3.5-2.5 7.6-3.1 12-1.6v18c-4.4-1.5-8.5-.9-12 1.6-3.5-2.5-7.6-3.1-12-1.6zM16 9.1v18"/></svg>
        </div>
        <div class="hero-content">
        <h1>Explore Books Anytime, Anywhere</h1>
        <p>Search, reserve, and access library resources online.</p>

        <a href="DigitalLibrary.php">
            <button name="login" class="login">
                Get Started
            </button>
        </a>
        </div>
    </section>

    <!-- BOOK PREVIEW -->
    <section class="library">
        <div class="library-background" aria-hidden="true"></div>
        <h2>Available Books</h2>

        <div class="books">
            <?php
            $query = "SELECT * FROM books ";
            $result = mysqli_query($con, $query);

            while ($row = mysqli_fetch_assoc($result)) {
            ?>

                <div class="book-card">
                    <img src="uploads/<?php echo rawurlencode($row['image']); ?>" alt="Cover of <?php echo htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8'); ?>">
                    <h3><?php echo $row['title']; ?></h3>
                    <p>Author: <?php echo $row['author']; ?></p>
                    <p class="book-availability"><span class="availability-dot"></span><?php echo $row['status']; ?></p>

                    <a href="DigitalLibrary.php">
                        <button>Login to Reserve</button>
                    </a>
                </div>
            <?php } ?>
        </div>
    </section>

    <div id="loginModal" class="modal">
        <div class="modal-content">
            <h3>Please Login First</h3>
            <p>You need to Login to Access this feature</p>
            <a href="DigitalLibrary.php"><button class="login-btn">Go to Login </button></a>
        </div>
    </div>
</body>
<script>
    const navbarToggle = document.querySelector('.navbar-toggle');
    const navbarMenu = document.querySelector('.navbar-menu');

    navbarToggle.addEventListener('click', () => {
        navbarToggle.classList.toggle('active');
        navbarMenu.classList.toggle('active');
    });
    const themeToggle = document.querySelector('.theme-toggle');
    const savedTheme = localStorage.getItem('library-theme');
    if (savedTheme === 'dark') document.body.classList.add('dark-mode');
    themeToggle.addEventListener('click', () => {
        const isDark = document.body.classList.toggle('dark-mode');
        localStorage.setItem('library-theme', isDark ? 'dark' : 'light');
        themeToggle.setAttribute('aria-label', isDark ? 'Switch to light mode' : 'Switch to dark mode');
        themeToggle.title = isDark ? 'Switch to light mode' : 'Switch to dark mode';
    });
    //search bar logic
    const searchInput = document.getElementById('srch');
    const resultsBox = document.getElementById('search-results');

    searchInput.addEventListener('keyup', () => {
        let query = searchInput.value.trim();
        if (query.length > 0) {
            fetch('searchbarlogic.php?q=' + query)
                .then(res => res.text())
                .then(data => {
                    resultsBox.style.display = 'block';
                    resultsBox.innerHTML = data;
                });
        } else {
            resultsBox.style.display = 'none';
        }
    });

    //close search results kapag nag click sa iba 
    document.addEventListener('click', function(e) {
        const searchBox = document.querySelector('.search-boxx');
        const resultBox = document.getElementById('search-results');

        if (!searchBox.contains(e.target)) {
            resultBox.style.display = 'none';
        }
    });
    //loginpopup

    function showloginpopup(e) {
        e.preventDefault();
        document.getElementById('loginModal').style.display = 'flex';
    }

    //attach sa mga menu links
    document.querySelector('a[href="#reservation"]').addEventListener('click', showloginpopup);
    document.querySelector('a[href="#borrow"]').addEventListener('click', showloginpopup);

    //close modal
    window.addEventListener('click', function(e) {
        const modal = document.getElementById('loginModal');
        if (e.target === modal) {
            modal.style.display = 'none'
        }
    });
</script>

</html>
