<?php
declare(strict_types=1);
$pageTitle = 'About the Governor | Bassey Otu';
$pageDescription = 'Learn about Prince Bassey Edet Otu, Governor of Cross River State, his background, public service, and career.';
$pageBodyClass = 'about-page';
require __DIR__ . '/includes/head.php';
?>
    <section class="about-hero" aria-labelledby="about-title">
      <?php require __DIR__ . '/includes/header.php'; ?>
      <div class="about-hero-inner">
        <div class="about-copy wow fadeInUp">
          <div class="eyebrow">Meet your Governor</div>
          <h1 id="about-title">Prince Bassey <span>Edet Otu.</span></h1>
          <p class="role">Executive Governor of Cross River State</p>
          <p class="hero-summary">
            A public servant whose journey from Adiabo to the National Assembly and the Government House has been shaped by a commitment to service.
          </p>
        </div>
        <div class="portrait-stage wow fadeInRight" data-wow-delay="0.15s">
          <img
            class="governor-portrait"
            src="/governor.png"
            alt="Governor Prince Bassey Edet Otu"
            fetchpriority="high"
          />
        </div>
      </div>
      <?php require __DIR__ . '/includes/footer.php'; ?>
    </section>

    <main>
      <section class="bio" aria-labelledby="biography-title">
        <div class="bio-grid wow fadeInUp">
          <div>
            <div class="eyebrow">The person behind the office</div>
            <h2 id="biography-title">A life rooted in Cross River.</h2>
          </div>
          <div class="bio-copy">
            <p>
              Known to many as “Sweet Prince,” Bassey Edet Otu is a lawmaker and statesman from Adiabo in Odukpani Local Government Area.
            </p>
            <p>
              Born on October 18, 1959, he spent parts of his childhood in Calabar and Jos. He studied Social Sciences at the University of Calabar, then worked in banking and petroleum before pursuing business interests that included farming.
            </p>
            <p>
              His path through the House of Representatives, the Senate, and state leadership has kept him connected to public service and the people of Cross River.
            </p>
            <div class="bio-facts" aria-label="Governor profile facts">
              <div class="bio-fact">
                <span>From</span>
                <strong>Adiabo, Odukpani<br />Cross River State</strong>
              </div>
              <div class="bio-fact">
                <span>Education</span>
                <strong>Social Sciences<br />University of Calabar</strong>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="quote-band" aria-label="Governor's message">
        <blockquote class="wow fadeInUp">“I joined politics not for power, but for service to humanity.”</blockquote>
        <p>Prince Bassey Edet Otu</p>
      </section>

      <section class="career" aria-labelledby="career-title">
        <div class="career-heading wow fadeInUp">
          <div>
            <div class="eyebrow">Public service</div>
            <h2 id="career-title">A journey of service.</h2>
          </div>
          <p>
            From legislative service to the leadership of Cross River State, these milestones outline a career in public life.
          </p>
        </div>
        <div class="timeline">
          <article class="timeline-item wow fadeInUp">
            <div class="timeline-year">2003—2011</div>
            <div>
              <h3>House of Representatives</h3>
              <p>
                Elected in 2003 and re-elected in 2007 to represent Calabar Municipality/Odukpani Federal Constituency. He chaired the House Committee on Petroleum (Upstream).
              </p>
            </div>
          </article>
          <article class="timeline-item wow fadeInUp" data-wow-delay="0.1s">
            <div class="timeline-year">2011—2015</div>
            <div>
              <h3>Senator for Cross River South</h3>
              <p>
                Served in the Senate, including as Chairman of the Finance Committee and Chairman of the Committee on Banking and Other Financial Institutions.
              </p>
            </div>
          </article>
          <article class="timeline-item wow fadeInUp" data-wow-delay="0.2s">
            <div class="timeline-year">2018</div>
            <div>
              <h3>National Health Insurance Scheme</h3>
              <p>
                Appointed to the Board of the National Health Insurance Scheme.
              </p>
            </div>
          </article>
          <article class="timeline-item wow fadeInUp" data-wow-delay="0.3s">
            <div class="timeline-year">2023—present</div>
            <div>
              <h3>Governor of Cross River State</h3>
              <p>
                Elected Governor in 2023 and sworn into office on May 29. His administration’s People First Agenda focuses on trust in government, infrastructure, and inclusive development across the state.
              </p>
            </div>
          </article>
        </div>
        <p class="source-note wow fadeInUp">
          Biography based on the
          <a href="https://crossriverstate.gov.ng/governor-profile" target="_blank" rel="noopener noreferrer">Cross River State Government’s governor profile</a>.
        </p>
      </section>
    </main>

    <div class="about-footer">
      <?php require __DIR__ . '/includes/footer.php'; ?>
    </div>
  </body>
</html>
