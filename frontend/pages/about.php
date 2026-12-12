<?php

use LDAP\Result;

session_start();
include dirname(__DIR__, 2) . '/backend/config/database.php';

$con = connection();
?>

<!DOCTYPE html>
<html lang="en">
    
<head>
    <meta charset="UTF-8"> <!-- FIXED -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage</title>
    <link rel="stylesheet" href="./assets/css/style1.css">
</head>
    <body class="library-home homepage">
       <nav class="navbar">
        <div class="navbar-container">
            <a href="index.php" class="navbar-logo"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 5.5c3.2-1.1 6.2-.7 9 1.1v13c-2.8-1.8-5.8-2.2-9-1.1zM12 6.6c2.8-1.8 5.8-2.2 9-1.1v13c-3.2-1.1-6.2-.7-9 1.1zM12 6.6v13"/></svg><span>Library</span></a>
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
                <li><a href="index.php">Home</a></li>
                <li><a href="#reservation">Reservation</a></li>
                <li><a href="#borrow">Borrowed Books</a></li>
                <li><a href="#about" class="active" aria-current="page">About</a></li>
            </ul>
            <button class="theme-toggle" type="button" aria-label="Switch to dark mode" title="Switch theme"><svg viewBox="0 0 24 24" aria-hidden="true"><g class="theme-icon-sun"><circle cx="12" cy="12" r="3.5"/><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/></g><path class="theme-icon-moon" d="M20.5 15.3A8.5 8.5 0 0 1 8.7 3.5 8.6 8.6 0 1 0 20.5 15.3Z"/></svg></button>
        </div>
       </nav>

       <main class="about-content">
        <header class="about-intro">
            <span class="about-eyebrow">DIGITAL LIBRARY SYSTEM</span>
            <h1>One library, easier access</h1>
            <p>Explore the library online, find books, check availability, and manage borrowing from the devices you already use.</p>
        </header>

        <section class="about-platforms" aria-labelledby="about-platforms-title">
            <div class="about-section-heading">
                <h2 id="about-platforms-title">A flexible library experience</h2>
                <p>Designed to make library resources easier to reach and manage.</p>
            </div>
            <div class="about-platform-grid">
                <article class="about-platform-card">
                    <span class="about-platform-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2.5" y="3.5" width="19" height="17" rx="2"/><path d="M2.5 8h19M6 6h.01M9 6h.01M12 6h.01"/><circle cx="14" cy="14" r="3.25"/><path d="m16.4 16.4 2.1 2.1"/></svg></span>
                    <h3>Web Browser</h3>
                    <p>Open the catalogue and library tools directly in a modern web browser.</p>
                </article>
                <article class="about-platform-card">
                    <span class="about-platform-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="6" y="2" width="12" height="20" rx="2"/><path d="M10 5h4m-2 13.5h.01"/></svg></span>
                    <h3>Mobile Access</h3>
                    <p>Browse books and check their availability on a phone-sized screen.</p>
                </article>
                <article class="about-platform-card">
                    <span class="about-platform-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="3" width="15" height="12" rx="2"/><path d="M7 20h5m-2.5-5V20"/><rect x="17.5" y="7" width="4.5" height="13" rx="1.2"/></svg></span>
                    <h3>Tablet &amp; Desktop</h3>
                    <p>Use a larger screen for comfortable browsing and library management.</p>
                </article>
                <article class="about-platform-card">
                    <span class="about-platform-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 7v14m0-14C10.5 5.7 8.5 5 6 5S2.5 5.7 2 6v13c.5-.3 1.5-1 4-1s4.5.7 6 2m0-13c1.5-1.3 3.5-2 6-2s3.5.7 4 1v13c-.5-.3-1.5-1-4-1s-4.5.7-6 2"/></svg></span>
                    <h3>Book Catalogue</h3>
                    <p>Search the collection and view useful book details in one place.</p>
                </article>
                <article class="about-platform-card">
                    <span class="about-platform-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3h12a2 2 0 0 1 2 2v16l-8-4-8 4V5a2 2 0 0 1 2-2Z"/><path d="m9 11 2 2 4-4"/></svg></span>
                    <h3>Reservations &amp; Borrowing</h3>
                    <p>Check availability, place reservations, and keep track of borrowed books.</p>
                </article>
                <article class="about-platform-card">
                    <span class="about-platform-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h5a3 3 0 0 1 3 3v13a3 3 0 0 0-3-3H4z"/><path d="M20 4h-5a3 3 0 0 0-3 3v13a3 3 0 0 1 3-3h5z"/><path d="M6 8h3m6 0h3"/></svg></span>
                    <h3>Library Management</h3>
                    <p>Library staff can maintain catalogue records and support member services.</p>
                </article>
            </div>
        </section>

        <section class="about-beta-banner" aria-labelledby="about-beta-title">
            <span class="about-beta-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v9l6 3"/><circle cx="12" cy="12" r="9"/></svg></span>
            <div>
                <h2 id="about-beta-title">Currently in beta</h2>
                <p>This system is available for testing and evaluation. We are looking for a client interested in purchasing and adapting it for their organization. Features may continue to change as feedback comes in.</p>
            </div>
        </section>

        <section class="about-contact-card" aria-labelledby="about-contact-title">
            <div>
                <span class="about-eyebrow">DEVELOPED BY</span>
                <h2 id="about-contact-title">Lei Librora</h2>
                <p>Interested in the system or want to discuss a purchase? Get in touch.</p>
            </div>
            <div class="about-contact-links">
                <a href="mailto:Leyooony1@gmail.com"><img src="assets/images/gmail-contact.svg" alt="" aria-hidden="true"><span>Leyooony1@gmail.com</span></a>
                <a href="tel:+639318952628"><svg class="contact-icon--phone" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.79 19.79 0 0 1 2.08 4.18 2 2 0 0 1 4.07 2h3a2 2 0 0 1 2 1.72c.12.96.35 1.9.69 2.79a2 2 0 0 1-.45 2.11L8.04 9.89a16 16 0 0 0 6.07 6.07l1.27-1.27a2 2 0 0 1 2.11-.45c.89.34 1.83.57 2.79.69A2 2 0 0 1 22 16.92Z"/></svg><span>09318952628</span></a>
                <a href="https://www.facebook.com/lei.librora.1" target="_blank" rel="noopener noreferrer"><img src="assets/images/facebook-contact.svg" alt="" aria-hidden="true"><span>Lei Librora</span></a>
            </div>
        </section>

        <?php /* Borrowing policies are intentionally omitted from the About page.

        <section>
            <h2>1. Overdue, Replacement, and Other Charges</h2>
            <p>Books not returned on time are charged PhP2.00/day excluding Sundays, Mondays, and Holidays. Regardless of user status, unreturned overdue books as well as unresolved financial accounts in the library, including fines and lost books, may result in temporary loss of borrowing privileges until items are returned or replacement charges and/or fines are paid. In the case of students, unsettled library accounts at the end of the semester are sent to the Registrar’s office for diploma, transcript, grades, and registration holds.</p>
        </section>

        <section>
            <h2>2. Lost Books</h2>
            <p>Any person who loses or fails to return a book within seven (7) days after the due date or recall shall either replace it with the same title or a good photocopy, or pay its current replacement value, or replace it within thirty (30) days by another title to be selected by the librarian. In all cases, the person shall pay a fine equivalent to 50% of the cost of the book.</p>
        </section>

        <section>
            <h2>3. Mutilation</h2>
            <p>Users will be required to pay for the actual cost of repair and other processing charges, and will be required to render community service in the library for one week.Repeated violations will be reported to the Registrar Office for appropriate disciplinary action.</p>
        </section>

        <section>
            <h2>4. Patron Responsibility</h2>
            <p>All patrons are responsible for the materials borrowed from the Library until all these materials are returned. They are also responsible for any charges incurred for overdue, lost, or damaged library materials.</p>
        </section>

        <section>
            <h2>5. Renewals</h2>
            <p>All loans are renewable if no one else has requested the material. Students are limited to one renewal. No student may hold on to a book for more than four (4) consecutive weeks, whether the book is in demand or not. Renewal is done in person or through email on or before the due date at the Circulation Counter.</p>
        </section>

        <section>
            <h2>6. Requests (Recalls, Reservations, and Searches)</h2>
            <p>Requests for book recalls, reservations, and searches are done at the Circulation Counter. Requests, however, are limited to current faculty, staff members, and students.</p>
            <p><strong>Recalls:</strong> All loans are subject to recall. Any book borrowed after a week can be recalled if another borrower requests the material. Upon recall, the item should be returned promptly. Recalled books not returned within two (2) days following the receipt of the notice will be fined PhP10.00 per day thereafter until these are returned.</p>
            <p><strong>Reservations:</strong> Only books that are currently on loan are qualified for reservation. A request placed for an item that is already charged out will automatically curtail the privilege of the existing borrower for book renewal. The priority to take out the material is given to the requestor. Reserved materials will be held for at least one (1) week for pick-up, after which the book is shelved for general circulation.</p>
        </section>

        <section>
            <h2>7. Lost or Damaged Books</h2>
            <p>Users are responsible for all costs associated with lost or damaged materials including overdue fines, handling, and other processing charges. Damaged or lost books must be reported at once and must be replaced within two (2) weeks from the date it was reported at the Administration Office. Failure to replace or pay for the book within the allotted time means suspension of borrowing privileges. If the book is found and returned within one month from the date of payment, the price paid for it is refunded but the corresponding fines will be charged. Payment for lost/damaged books is done at the Administration office.</p>
        </section>
        */ ?>
       </main>

</body>
<script>
        const themeToggle = document.querySelector('.theme-toggle');
        const syncTheme = () => {
            const isDark = localStorage.getItem('library-theme') === 'dark';
            document.body.classList.toggle('dark-mode', isDark);
            themeToggle.setAttribute('aria-label', isDark ? 'Switch to light mode' : 'Switch to dark mode');
            themeToggle.title = isDark ? 'Switch to light mode' : 'Switch to dark mode';
        };
        syncTheme();
        themeToggle.addEventListener('click', () => {
            localStorage.setItem('library-theme', document.body.classList.contains('dark-mode') ? 'light' : 'dark');
            syncTheme();
        });
        const navbarToggle = document.querySelector('.navbar-toggle');
        const navbarMenu = document.querySelector('.navbar-menu');

        navbarToggle.addEventListener('click', () => {
            navbarToggle.classList.toggle('active');
            navbarMenu.classList.toggle('active');
        });
        //search bar logic
        const searchInput = document.getElementById('srch');
        const resultsBox = document.getElementById('search-results');

        searchInput.addEventListener('keyup', () => {
        let query = searchInput.value.trim();
        if(query.length > 0){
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
    document.addEventListener('click', function(e){
        const searchBox = document.querySelector('.search-boxx');
        const resultBox = document.getElementById('search-results');

        if(!searchBox.contains(e.target)){
            resultBox.style.display = 'none';
        }
    });
    //loginpopup

    function showloginpopup(e){
        e.preventDefault();
        document.getElementById('loginModal').style.display = 'flex';
    }

    //attach sa mga menu links
    document.querySelector('a[href="#reservation"]').addEventListener('click',showloginpopup);
    document.querySelector('a[href="#borrow"]').addEventListener('click',showloginpopup);

    //close modal
    window.addEventListener('click', function(e){
        const modal = document.getElementById('loginModal');
        if(e.target===modal){
            modal.style.display = 'none'
        }
    });
    </script>
</html>
