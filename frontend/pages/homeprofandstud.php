<?php

use LDAP\Result;

session_start();
include dirname(__DIR__, 2) . '/backend/config/database.php';

$con = connection();

if(isset($_SESSION['userid'])){
    $user_id = $_SESSION['userid'];
    $queryUser = "SELECT profile_img, fname FROM profile WHERE account_id='$user_id'";
    $resultUser = mysqli_query($con,$queryUser);
    $userData = mysqli_fetch_assoc($resultUser);
}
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
    <link rel="stylesheet" href="assets/css/homeprofandstud.css?v=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
    <body class="library-home logged-library">
       <nav class="navbar" aria-label="Main navigation">
        <div class="navbar-container">
            <a href="homeprofandstud.php" class="navbar-logo"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 5.5c3.2-1.1 6.2-.7 9 1.1 2.8-1.8 5.8-2.2 9-1.1v13c-3.2-1.1-6.2-.7-9 1.1-2.8-1.8-5.8-2.2-9-1.1zM12 6.6v13"/></svg><span>Library</span></a>
            <div class="search-boxx">
                <input type="search" name="search" id="srch" placeholder="Search a Book" aria-label="Search a book">
                <button type="submit" aria-label="Search"><i class="fa fa-search"></i></button>
                <div id="search-results"></div>
            </div>
            <button class="navbar-toggle">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </button>
            <ul class="navbar-menu">
                <li><a href="homeprofandstud.php" class="active">Home</a></li>
                <li><a href="reservation.php">Reservation</a></li>
                <li><a href="borrowedbooksform.php">Borrowed Books</a></li>
                <li><a href="profile.php">Profile</a></li>
            </ul>
            <button class="theme-toggle" type="button" aria-label="Switch to dark mode" title="Switch theme"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.5 15.3A8.5 8.5 0 0 1 8.7 3.5 8.6 8.6 0 1 0 20.5 15.3Z"/></svg></button>
            <div class="profile-dropdown">
                <button class="profile-btn">
                    <img src="<?php echo !empty($userData['profile_img']) ? 'uploads/' . $userData['profile_img'] : 'assets/images/people.png' ?>"  alt="Profile" class="profile-img">
                    <span class="profile-name"><?php echo isset($userData['fname']) ? $userData['fname'] : 'Guest' ; ?></span>
                </button>
                <div class="dropdown-menu">
                <a href="profile.php"><i class="fa fa-user"></i> Profile <span class="arrow">&rsaquo;</span></a>
                <a href="#"><i class="fa fa-cog"></i> Settings & Privacy <span class="arrow">&rsaquo;</span></a>
                <a href="#"><i class="fa fa-question-circle"></i> Help & Support <span class="arrow">&rsaquo;</span></a>
                <div class="divider"></div>
                <a href="index.php"><i class="fa fa-sign-out"></i> Logout <span class="arrow">&rsaquo;</span></a>
            </div>
            </div>
        </div>
       </nav>

<!-- BOOK PREVIEW -->
<main>
<section class="library" aria-labelledby="available-books-heading">
    <h2 id="available-books-heading">Available Books</h2>

    <div class="books">
    <?php
    $query = "SELECT * FROM books ";
    $result = mysqli_query($con, $query);

    while($row = mysqli_fetch_assoc($result)){
        ?>

        <div class="book-card" data-id="<?php echo $row['id']; ?>">
            <img src="uploads/<?php echo rawurlencode($row['image']); ?>" alt="Cover of <?php echo htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8'); ?>">
            <h3><?php echo htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
            <p class="book-author">By <?php echo htmlspecialchars($row['author'], ENT_QUOTES, 'UTF-8'); ?></p>
            <div class="book-badges">
                <span class="availability-badge <?php echo strtolower($row['status']) === 'available' ? 'is-available' : 'is-unavailable'; ?>"><?php echo htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8'); ?></span>
                <span class="format-badge"><?php echo htmlspecialchars($row['bookstat'], ENT_QUOTES, 'UTF-8'); ?></span>
            </div>

           <?php 
           // kung may hardcopy lalabas yung reserve nbutton
           if(stripos($row['bookstat'],'hardcopy') !== false){
            echo '<a href="reservation.php?book_id='.$row['id'].'"><button>Reserve</button></a>';
           }

           //kung may softcopy start readbutton
           if(stripos($row['bookstat'], 'softcopy')!== false){
            echo'<a href="read.php?id='.$row['id'].'"><button>Read</button></a>';
           }
           ?>
        </div>
   <?php } ?>
</section>
</main>
<div id="bookModal" class="modal">
    <div class="modal-content1">
        <span id="closeModal" style="cursor: pointer; float:right">&times;</span>
        <img id="modalImage" src="" alt="book Image" style="width: 120px; height:160px; object-fit:cover; border-radius:8px; ">
        <h2 id="modalTitle"></h2>
        <p id="modalbooksid"></p>
        <p id="modalAuthor"></p>
        <p id="modalStatus"></p>
        <p id="modalBookstat"></p>
        <p id="modalActions"></p>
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
        if (localStorage.getItem('library-theme') === 'dark') document.body.classList.add('dark-mode');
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

    const profileBtn = document.querySelector('.profile-btn');
    const dropdownMenu = document.querySelector('.dropdown-menu');

    profileBtn.addEventListener('click', (e)=> {
        e.stopPropagation();//para hindi masara agad
        dropdownMenu.classList.toggle('active');
        if(dropdownMenu.classList.contains('active')){
            dropdownMenu.style.display = 'block';
        }else{
            dropdownMenu.style.display = 'none';
        }
    });

    //book modal
    const bookcards = document.querySelectorAll('.book-card');
    const modal = document.getElementById('bookModal');
    const closeModal = document.getElementById('closeModal');
    const modalImage = document.getElementById('modalImage');
    const modalTitle = document.getElementById('modalTitle');
    const modalAuthor = document.getElementById('modalAuthor');
    const modalStatus = document.getElementById('modalStatus');
    const modalBookstat = document.getElementById('modalBookstat');
    const modalActions = document.getElementById('modalActions');
    const modalBooksId = document.getElementById('modalbooksid');

    bookcards.forEach(card => {
        card.addEventListener('click', (e) => {
            // kung button ang na click, huwag bubuksan ang modal
            if(e.target.tagName.toLowerCase() === 'button'){
                return;
            }
            const bookId = card.getAttribute('data-id');
           fetch(`getBookDetails.php?id=${bookId}`)
           .then(res => res.json())
           .then(book => {
            modalImage.src = `uploads/${book.image}`;
            modalTitle.textContent = book.title;
            modalAuthor.textContent = `Author: ${book.author}`;
            modalStatus.textContent = `Status: ${book.status}`;
            modalBookstat.textContent = `Book Status: ${book.bookstat}`;
            modalBooksId.textContent = `Book Id: ${book.id}`;
    // clear old buttons
    modalActions.innerHTML = "";

    // kung may hardcopy → Reserve button
    if(book.bookstat.toLowerCase().includes("hardcopy")){
        const reserveBtn = document.createElement('button');
        reserveBtn.textContent = "Reserve";
        reserveBtn.className = "login-btn";
        modalActions.appendChild(reserveBtn);
    }

    // kung may softcopy → Start Read button
    if(book.bookstat.toLowerCase().includes("softcopy")){
        const readBtn = document.createElement('button');
        readBtn.textContent = "Start Read";
        readBtn.className = "login-btn";
        modalActions.appendChild(readBtn);
    }

            modal.style.display = "flex";
            });
        });
    });
    closeModal.addEventListener('click',() => modal.style.display = "none");
    window.addEventListener('click', e => {if (e.target === modal) modal.style.display = "none";})

    // handle click sa search results
resultsBox.addEventListener('click', function(e) {
    const target = e.target.closest('.search-item'); 
    // siguraduhin na may class="search-item" sa bawat result na binabalik ng searchbarlogic.php
    if(target){
        const bookId = target.getAttribute('data-id');
        fetch(`getBookDetails.php?id=${bookId}`)
        .then(res => res.json())
        .then(book => {
            modalImage.src = `uploads/${book.image}`;
            modalTitle.textContent = book.title;
            modalAuthor.textContent = `Author: ${book.author}`;
            modalStatus.textContent = `Status: ${book.status}`;
            modalBookstat.textContent = `Book Status: ${book.bookstat}`;
            modalBooksId.textContent = `Book Id: ${book.id}`;

            // clear old buttons
            modalActions.innerHTML = "";

            if(book.bookstat.toLowerCase().includes("hardcopy")){
                const reserveBtn = document.createElement('button');
                reserveBtn.textContent = "Reserve";
                reserveBtn.className = "login-btn";
                modalActions.appendChild(reserveBtn);
            }

            if(book.bookstat.toLowerCase().includes("softcopy")){
                const readBtn = document.createElement('button');
                readBtn.textContent = "Start Read";
                readBtn.className = "login-btn";
                modalActions.appendChild(readBtn);
            }

            modal.style.display = "flex";
        });
    }
});

    </script>
</html>
