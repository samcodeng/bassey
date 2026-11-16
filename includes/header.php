<?php
$isAboutPage = basename($_SERVER['SCRIPT_NAME'] ?? '') === 'about.php';
?>
<header class="topbar">
  <a class="brand" href="/index.php" aria-label="Bassey Otu campaign home">
    <img src="/logo.png" alt="Bassey Otu" width="140px"/>
  </a>
  <nav class="nav" aria-label="Main navigation">
    <a href="/index.php#story">Our story</a>
    <a href="/about.php"<?= $isAboutPage ? ' aria-current="page"' : '' ?>>About the Governor</a>
    <a href="/index.php#film">The vision</a>
    <a class="join-link" href="mailto:hello@basseyotu.org">Get involved</a>
  </nav>
</header>
