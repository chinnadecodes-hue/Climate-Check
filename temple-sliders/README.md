# Temple Sliders (WordPress plugin)

Two shortcodes:

| Shortcode | What it shows |
|---|---|
| `[temple_slider]` | Light slider: text left, framed image right, dots, auto slide |
| `[temple_hero_slider]` | Dark hero card: full photo, upcoming cards, arrows, auto slide |

Optional: `delay` in milliseconds (default 6000, minimum 1500), e.g. `[temple_slider delay="8000"]`.

## Install
1. Zip the `temple-sliders` folder (or use `temple-sliders.zip`).
2. WordPress admin → Plugins → Add New → Upload Plugin → choose the zip → Install → Activate.

## Use
- In a page/post (block editor): add a **Shortcode** block and type `[temple_slider]`.
- In Elementor: use the **Shortcode** widget.
- In a theme PHP template, one after the other:
  ```php
  <?php echo do_shortcode( '[temple_slider]' ); ?>
  <?php echo do_shortcode( '[temple_hero_slider]' ); ?>
  ```

## Edit slides
- Text and images: `templates/slider.php` and `templates/hero.php`.
- Styles: `assets/temple-sliders.css`. Behaviour: `assets/temple-sliders.js`.
- After editing CSS/JS, raise `TEMPLE_SLIDERS_VERSION` in `temple-sliders.php` so browsers and caches load the new files.
