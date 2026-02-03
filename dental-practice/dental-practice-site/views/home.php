<?php
// Clean, single-instance home content (main container is rendered by header.php)
?>

<!-- HERO SLIDER -->
<section class="hero-slider" aria-label="Hero Slider">
  <div class="slider-container">
    <!-- Slide 1 -->
    <div class="slide active">
      <div class="slide-content">
        <div class="slide-text">
          <h1 class="slide-title">Let us bring out your dazzling smile</h1>
          <p class="slide-description">At DENTAL ONE, our professionals will give you dental care experience that is guaranteed to make you smile.</p>
          <a href="?p=book" class="btn-slide">BOOK NOW →</a>
        </div>
        <div class="slide-image">
          <img src="public/images/cover.jpg" alt="Happy patient with beautiful smile" />
        </div>
      </div>
    </div>

    <!-- Slide 2 -->
    <div class="slide">
      <div class="slide-content">
        <div class="slide-text">
          <h1 class="slide-title">Your Brightest Smile Starts Here</h1>
          <p class="slide-description">Comprehensive dental care for the whole family. We blend advanced technology with compassionate care to provide a comfortable experience.</p>
          <a href="?p=services" class="btn-slide">LEARN MORE →</a>
        </div>
        <div class="slide-image">
          <img src="public/images/cover2.jpeg" alt="Professional dental care" />
        </div>
      </div>
    </div>

    <!-- Slide 3 -->
    <div class="slide">
      <div class="slide-content">
        <div class="slide-text">
          <h1 class="slide-title">Advanced Dental Care You Can Trust</h1>
          <p class="slide-description">From routine check-ups to cosmetic enhancements, your oral health is our priority. Experience modern dentistry at its finest.</p>
          <a href="?p=register" class="btn-slide">GET STARTED →</a>
        </div>
        <div class="slide-image">
          <img src="public/images/home.jpg" alt="Modern dental technology" onerror="this.style.display='none'" />
        </div>
      </div>
    </div>

    <!-- Navigation Dots -->
    <div class="slider-dots">
      <span class="dot active" data-slide="0"></span>
      <span class="dot" data-slide="1"></span>
      <span class="dot" data-slide="2"></span>
    </div>

    <!-- Navigation Arrows -->
    <button class="slider-arrow prev" aria-label="Previous slide">‹</button>
    <button class="slider-arrow next" aria-label="Next slide">›</button>
  </div>
</section>

<!-- Content Wrapper -->
<div class="content-wrapper">

<!-- WHY CHOOSE -->
<section class="section" aria-labelledby="why-title">
  <header style="text-align:center;margin-bottom:1rem">
    <h2 id="why-title">Why Choose Dental Practice Hub?</h2>
    <p class="hero__sub" style="max-width:720px;margin:0.5rem auto 0;color:var(--muted)">Discover the difference of personalized care and cutting-edge dentistry.</p>
  </header>

  <div class="features grid grid--3" role="list">
    <article class="feature-card" role="listitem">
      <div class="feature-icon" aria-hidden="true">
        <!-- tooth icon -->
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <path d="M12 3c-3.5 0-5 2-5 4.5 0 1.5.5 3 .5 4.5 0 3-1 6-1 8.5 0 1.5 1 2.5 2.5 2.5s2-1.5 2-3.5c0-1 .5-2 1-2s1 1 1 2c0 2 .5 3.5 2 3.5s2.5-1 2.5-2.5c0-2.5-1-5.5-1-8.5 0-1.5.5-3 .5-4.5C17 5 15.5 3 12 3z" stroke="currentColor" stroke-width="1.5" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </div>
      <h3>Experienced Dentists</h3>
      <p>Our team of highly skilled and compassionate dentists ensures you receive the best care possible, with years of expertise in various dental fields.</p>
    </article>

    <article class="feature-card" role="listitem">
      <div class="feature-icon" aria-hidden="true">
        <!-- monitor/technology icon -->
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <rect x="2" y="3" width="20" height="14" rx="2" stroke="currentColor" stroke-width="1.5" fill="none"/>
          <path d="M8 21h8M12 17v4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
        </svg>
      </div>
      <h3>Advanced Technology</h3>
      <p>Leveraging state-of-the-art equipment for precise diagnostics and comfortable treatments, ensuring efficiency and superior results for all procedures.</p>
    </article>

    <article class="feature-card" role="listitem">
      <div class="feature-icon" aria-hidden="true">
        <!-- smile icon -->
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" fill="none"/>
          <path d="M8 14s1.5 2 4 2 4-2 4-2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
          <circle cx="9" cy="9" r="1" fill="currentColor"/>
          <circle cx="15" cy="9" r="1" fill="currentColor"/>
        </svg>
      </div>
      <h3>Affordable & Transparent Care</h3>
      <p>Quality dental services designed to be accessible and affordable for everyone, with clear pricing and flexible payment options.</p>
    </article>
  </div>
</section>

<!-- TESTIMONIALS -->
<section class="section section--muted testimonials" aria-labelledby="testimonials-title">
  <header style="text-align:center;margin-bottom:1rem">
    <h2 id="testimonials-title">Hear From Our Happy Patients</h2>
  </header>

  <div class="panel" style="padding:1rem 0;">
    <div class="grid grid--2" role="list">
      <article class="t-card" role="listitem">
        <div class="t-quote" aria-hidden="true">"</div>
        <p class="quote">"Dental Practice Hub transformed my smile! The team was so friendly and professional, making every visit a pleasant experience. I highly recommend them to everyone seeking top-notch dental care."</p>
        <div class="t-quote t-quote-end" aria-hidden="true">"</div>
        <div class="t-author">
          <img src="public/images/jane.png" alt="Jane Doe" class="avatar" />
          <span>Jane Doe</span>
        </div>
      </article>

      <article class="t-card" role="listitem">
        <div class="t-quote" aria-hidden="true">"</div>
        <p class="quote">"I used to dread dental visits, but the gentle approach and comforting environment here made all the difference. The staff is incredible, and I always feel at ease. Fantastic experience from start to finish!"</p>
        <div class="t-quote t-quote-end" aria-hidden="true">"</div>
        <div class="t-author">
          <img src="public/images/john.png" alt="John Smith" class="avatar" />
          <span>John Smith</span>
        </div>
      </article>

      <article class="t-card" role="listitem">
        <div class="t-quote" aria-hidden="true">"</div>
        <p class="quote">"Truly exceptional care from a dedicated team. They explained every step of my treatment thoroughly and made me feel completely at ease. This is now my go-to dental clinic for all my family's needs."</p>
        <div class="t-quote t-quote-end" aria-hidden="true">"</div>
        <div class="t-author">
          <img src="public/images/emily.png" alt="Emily White" class="avatar" />
          <span>Emily White</span>
        </div>
      </article>

      <article class="t-card" role="listitem">
        <div class="t-quote" aria-hidden="true">"</div>
        <p class="quote">"Efficient, clean, and incredibly caring. From booking my appointment to the treatment itself, everything was seamless and professional. Thank you, Dental Practice Hub, for such a wonderful experience!"</p>
        <div class="t-quote t-quote-end" aria-hidden="true">"</div>
        <div class="t-author">
          <img src="public/images/david.png" alt="David Green" class="avatar" />
          <span>David Green</span>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- BOTTOM CTA BAND -->
<section class="panel panel--cta section" aria-labelledby="cta-title">
  <div style="text-align:center;max-width:960px;margin:0 auto;padding:0 1rem;">
    <h2 id="cta-title">Ready to Experience the Best Dental Care?<br />Book Your Appointment Today!</h2>
    <div class="cta-actions" style="margin-top:1rem">
      <a class="btn btn--primary" href="?p=register">Register Now</a>
      <a class="btn btn--ghost" href="?p=book">Book Appointment</a>
    </div>
  </div>
</section>

</div><!-- End Content Wrapper -->
