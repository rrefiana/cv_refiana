<?php 
$page = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar">
    <div class="profile">
        <img src="http://localhost/cv_refiana/assets/images/rrefi.jpg" alt="Foto Profil Refiana">
        <h2>Refiana E.D.S</h2>
        <p>PPLG Student</p>
    </div>

    <ul class="nav-menu">
        <li><a href="index.php" class="<?php echo ($page == 'index.php') ? 'active' : ''; ?>">Home</a></li>
        <li><a href="about.php" class="<?php echo ($page == 'about.php') ? 'active' : ''; ?>">About</a></li>
        <li><a href="skills.php" class="<?php echo ($page == 'skills.php') ? 'active' : ''; ?>">Skills</a></li>
        <li><a href="experience.php" class="<?php echo ($page == 'experience.php') ? 'active' : ''; ?>">Experience</a></li>
        <li><a href="articles.php" class="<?php echo ($page == 'articles.php' || $page == 'article_detail.php') ? 'active' : ''; ?>">Articles</a></li>
        <li><a href="contact.php" class="<?php echo ($page == 'contact.php') ? 'active' : ''; ?>">Contact</a></li>
    </ul>

    <div class="social-media">
        <a href="mailto:Refiana795@gmail.com" target="_blank"><i class="fas fa-envelope"></i></a>
        <a href="https://www.instagram.com/rrfidwis" target="_blank"><i class="fab fa-instagram"></i></a>
        <a href="https://www.tiktok.com/@rrfidwis" target="_blank"><i class="fab fa-tiktok"></i></a>
    </div>
</div>
