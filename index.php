<?php
declare(strict_types=1);
$pageTitle = 'Bassey Otu — A Future We Build Together';
$pageDescription = 'The official campaign page of Governor Bassey Otu.';
$pageBodyClass = 'home-page';
require __DIR__ . '/includes/head.php';
?>
    <main>
      <section class="hero" aria-labelledby="hero-title">
        <div class="grain" aria-hidden="true"></div>
        <?php require __DIR__ . '/includes/header.php'; ?>

        <div class="hero-grid">

          <div class="content">
            <div class="eyebrow">Leadership with purpose</div>
            <h1 id="hero-title">A future<br />we build <span>together.</span></h1>
            <p class="intro">
              Strong communities. Opportunity for every generation. A future shaped by the people who call Cross River home.
            </p>
            <div class="actions">
              <a class="primary-action" href="mailto:hello@basseyotu.org">
                Join the movement
                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                  <path d="M3.5 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </a>
              <a class="text-action" href="#film">Discover the vision</a>
            </div>
          </div>

          <article class="film" id="film" aria-label="Campaign film">
            <div class="film-art" aria-hidden="true"></div>
            <div class="film-topline">The campaign film</div>
            <div class="film-meta">A message from Bassey</div>
            <button class="play-button" type="button" aria-label="Play the campaign film">
              <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                <path d="m7 4.5 9 5.5-9 5.5v-11Z" fill="currentColor" />
              </svg>
            </button>
            <div class="film-title">
              <small>Our vision for Cross River</small>
              <h2>Forward, together.</h2>
            </div>
          </article>
          <div class="inner"></div>
        </div>

        <div class="side-note" aria-hidden="true">Cross River State · Nigeria</div>
        <?php require __DIR__ . '/includes/footer.php'; ?>
      </section>

      <section class="story" id="story" aria-labelledby="story-title">
        <div>
          <div class="eyebrow">The work ahead</div>
          <h2 id="story-title">Progress should reach every community.</h2>
        </div>
        <div class="story-copy">
          <p>
            A campaign grounded in listening, local opportunity, and a belief that the next chapter is something we create together.
          </p>
          <a class="text-action story-link" href="mailto:hello@basseyotu.org">Be part of the conversation →</a>
        </div>
        <div class="story-values" aria-label="Campaign values">
          <div class="story-value"><span>01</span><h3>Listen closely</h3></div>
          <div class="story-value"><span>02</span><h3>Invest locally</h3></div>
          <div class="story-value"><span>03</span><h3>Move forward</h3></div>
        </div>
      </section>
    </main>

    <dialog class="video-dialog" aria-label="Campaign film">
      <button class="close-dialog" type="button" aria-label="Close video">×</button>
      <div class="dialog-inner">
        <div class="dialog-message">
          <h2>Coming into focus.</h2>
          <p>Campaign video soon</p>
        </div>
      </div>
    </dialog>

    <script>
      const campaignVideoUrl = "";
      const hero = document.querySelector(".hero");
      const portrait = document.querySelector(".portrait-wrap");
      const content = document.querySelector(".content");
      const film = document.querySelector(".film");
      const playButton = document.querySelector(".play-button");
      const dialog = document.querySelector(".video-dialog");
      const dialogInner = document.querySelector(".dialog-inner");
      const closeButton = document.querySelector(".close-dialog");
      const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");

      function updateParallax() {
        if (reducedMotion.matches || window.innerWidth <= 640) return;

        const bounds = hero.getBoundingClientRect();
        const progress = Math.max(-1, Math.min(1, -bounds.top / window.innerHeight));
        portrait.style.setProperty("--portrait-shift", `${progress * 24}px`);
        content.style.setProperty("--copy-shift", `${progress * -10}px`);
        film.style.setProperty("--film-shift", `${progress * 18}px`);
      }

      window.addEventListener("scroll", updateParallax, { passive: true });
      window.addEventListener("resize", updateParallax);
      updateParallax();

      playButton.addEventListener("click", () => {
        if (campaignVideoUrl) {
          const video = document.createElement("video");
          video.controls = true;
          video.autoplay = true;
          video.playsInline = true;
          video.src = campaignVideoUrl;
          dialogInner.replaceChildren(closeButton, video);
        } else {
          const message = document.createElement("div");
          message.className = "dialog-message";
          message.innerHTML = "<h2>Coming into focus.</h2><p>Add the campaign video URL in the <code>campaignVideoUrl</code> setting in this page to play the film here.</p>";
          dialogInner.replaceChildren(closeButton, message);
        }
        dialog.showModal();
      });

      closeButton.addEventListener("click", () => {
        const video = dialog.querySelector("video");
        if (video) video.pause();
        dialog.close();
      });

      dialog.addEventListener("click", (event) => {
        if (event.target === dialog) {
          const video = dialog.querySelector("video");
          if (video) video.pause();
          dialog.close();
        }
      });

      dialog.addEventListener("close", () => {
        const video = dialog.querySelector("video");
        if (video) video.pause();
      });
    </script>
  </body>
</html>
