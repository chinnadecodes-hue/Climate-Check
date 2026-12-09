<?php
/**
 * Markup for [temple_slider]. Edit slide text and images here.
 * $delay comes from the shortcode attribute (milliseconds).
 */
defined( 'ABSPATH' ) || exit;
?>
<section class="tslider" data-delay="<?php echo esc_attr( $delay ); ?>" aria-roledescription="carousel" aria-label="Temple highlights">
  <div class="ts-wrap">
    <div class="ts-viewport">
      <div class="ts-track">

        <!-- Slide 1 -->
        <article class="ts-slide" aria-roledescription="slide" aria-label="1 of 2">
          <div class="ts-text">
            <h2 class="ts-title">Side Steps</h2>
            <p class="ts-sub">An approach that changes direction</p>
            <span class="ts-rule"></span>
            <p class="ts-info">
              <span class="t">Flights of steps</span> climb from the courtyard on the <span class="o">north and south</span>.
              You turn towards a <span class="t">side entrance</span>, then ascend between <span class="o">projecting walls</span>
              to reach the <span class="t">raised threshold</span>. From here, the route continues into the <span class="o">hall</span>.
            </p>
            <p class="ts-cap">
              The <span class="t">dvarapalas</span> stand on <span class="o">either side of the doorway</span>. Notice their
              <span class="t">bent knees, heavy ornaments</span> and the way each body <span class="o">turns towards the entrance</span>.
            </p>
          </div>
          <figure class="ts-frame">
            <div class="ts-img"><img src="https://heritejindia.com/wp-content/uploads/2026/11/SIDE-STEPS.jpg" alt="Stone steps rising between carved walls to a temple doorway guarded by dvarapalas"></div>
          </figure>
        </article>

        <!-- Slide 2 -->
        <article class="ts-slide" aria-roledescription="slide" aria-label="2 of 2">
          <div class="ts-text">
            <h2 class="ts-title">The Walls</h2>
            <p class="ts-sub">Each niche becomes a small shrine</p>
            <span class="ts-rule"></span>
            <p class="ts-info">
              The <span class="t">sanctuary walls</span> carry sculptures in <span class="o">two horizontal registers</span>.
              Each large niche has a frame of <span class="t">pilasters and cornices</span>, giving the deity a small
              <span class="o">architectural setting</span> of its own. <span class="t">Dakshinamurti, Shiva as teacher</span>,
              occupies the <span class="o">central southern niche</span>; <span class="t">Brahma</span> appears on the north.
              <span class="o">Smaller figures</span> flank several principal images.
            </p>
            <p class="ts-cap">
              Read one <span class="t">complete frame</span> before <span class="o">moving to the next</span>.
            </p>
          </div>
          <figure class="ts-frame">
            <div class="ts-img"><img src="https://heritejindia.com/wp-content/uploads/2026/11/59.jpeg" alt="Temple wall with sculpted niches framed by pilasters and cornices in two registers"></div>
          </figure>
        </article>

      </div>
    </div>

    <div class="ts-nav">
      <div class="ts-dots"></div>
    </div>
  </div>
</section>
