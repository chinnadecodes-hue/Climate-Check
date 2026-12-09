# Temple Hero Slider

Install: Plugins → Add New → Upload Plugin → choose `temple-hero-slider.zip` → Install → Activate.

Edit slides: WordPress admin menu → **Temple Hero Slider**.
For each slide: image (Choose image, or paste a URL), title, sub-title, description, caption.
Coloured words: `[t]teal words[/t]` and `[o]orange words[/o]`. An empty line starts a new paragraph.

Shortcode: `[temple_hero_slider]`
- `delay="8"`: seconds between slides (overrides the admin setting)
- `width="full"`: stretch to the full screen width inside a narrow theme column

Theme file: `<?php echo do_shortcode( '[temple_hero_slider]' ); ?>`
