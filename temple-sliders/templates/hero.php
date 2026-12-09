<?php
/**
 * Markup for [temple_hero_slider]. Edit slide text and images here.
 * $delay comes from the shortcode attribute (milliseconds).
 */
defined( 'ABSPATH' ) || exit;
?>
<div class="thero-section">
<section class="thero" data-delay="<?php echo esc_attr( $delay ); ?>" aria-roledescription="carousel" aria-label="Temple highlights">

  <!-- Slide data: add more <template> blocks to add slides -->
  <template class="th-slide" data-img="https://upload.wikimedia.org/wikipedia/commons/8/80/11th_century_Gangaikonda_cholapuram_Temple%2C_dedicated_to_Shiva%2C_built_by_the_Chola_king_Rajendra_I_Tamil_Nadu_India_%2867%29.jpg">
    <p class="th-kick">An approach that changes direction</p>
    <h2 class="th-title">Side Steps</h2>
    <p class="th-info">
      <span class="t">Flights of steps</span> climb from the courtyard on the <span class="o">north and south</span>.
      You turn towards a <span class="t">side entrance</span>, then ascend between <span class="o">projecting walls</span>
      to reach the <span class="t">raised threshold</span>. From here, the route continues into the <span class="o">hall</span>.
    </p>
    <p class="th-cap">
      The <span class="t">dvarapalas</span> stand on <span class="o">either side of the doorway</span>. Notice their
      <span class="t">bent knees, heavy ornaments</span> and the way each body <span class="o">turns towards the entrance</span>.
    </p>
  </template>

  <template class="th-slide" data-img="https://heritejindia.com/wp-content/uploads/2026/11/59.jpeg">
    <p class="th-kick">Each niche becomes a small shrine</p>
    <h2 class="th-title">The Walls</h2>
    <p class="th-info">
      The <span class="t">sanctuary walls</span> carry sculptures in <span class="o">two horizontal registers</span>.
      Each large niche has a frame of <span class="t">pilasters and cornices</span>, giving the deity a small
      <span class="o">architectural setting</span> of its own. <span class="t">Dakshinamurti, Shiva as teacher</span>,
      occupies the <span class="o">central southern niche</span>; <span class="t">Brahma</span> appears on the north.
      <span class="o">Smaller figures</span> flank several principal images.
    </p>
    <p class="th-cap">
      Read one <span class="t">complete frame</span> before <span class="o">moving to the next</span>.
    </p>
  </template>

  <div class="th-bgs"></div>
  <div class="th-shade"></div>
  <div class="th-content" aria-live="polite"></div>
  <div class="th-cards"></div>

  <div class="th-bar">
    <button class="th-arrow th-prev" type="button" aria-label="Previous slide">&#8592;</button>
    <button class="th-arrow th-next" type="button" aria-label="Next slide">&#8594;</button>
    <div class="th-progress"><span></span></div>
    <div class="th-num"></div>
  </div>
</section>
</div>
