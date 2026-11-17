<?php
$isAboutPage = basename($_SERVER['SCRIPT_NAME'] ?? '') === 'about.php';
?>
<header class="topbar">
  <a class="brand" href="/" aria-label="Bassey Otu campaign home">
  <img src="/logo.png" alt="Bassey Otu" width="140" />
  </a>
  <nav class="nav" aria-label="Main navigation">
    <a href="/#story">Our story</a>
  <a href="/#gallery">Gallery</a>
    <a href="/about"<?= $isAboutPage ? ' aria-current="page"' : '' ?>>About the Governor</a>
    <a href="/#film">The vision</a>
    <a class="join-link" href="mailto:hello@basseyotu.org">Get involved</a>
  </nav>
</header>
