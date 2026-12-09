# Temple Hero Slider

Install: Plugins → Add New → Upload Plugin → choose `temple-hero-slider.zip` → Install → Activate.

Edit slides: WordPress admin menu → **Temple Hero Slider**.
For each slide: image (Choose image, or paste a URL), title, sub-title, description, caption.
Coloured words: `[t]teal words[/t]` and `[o]orange words[/o]`. An empty line starts a new paragraph.

Several sliders: in the admin screen click **+ New slider**, give it a name, add its slides and save.
Each slider has its own tab and its own shortcode, shown at the top of its tab, e.g. `[temple_hero_slider id="hampi-temple"]`.
Tick "Start with a copy" to begin from the slides of the slider you are viewing.

Shortcode: `[temple_hero_slider]` shows the default slider; `[temple_hero_slider id="..."]` shows another one
- `delay="8"`: seconds between slides (overrides the admin setting)
- `width="full"`: stretch to the full screen width inside a narrow theme column

Theme file: `<?php echo do_shortcode( '[temple_hero_slider]' ); ?>`
