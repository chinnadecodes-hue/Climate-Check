# Pop-ups for the Gangaikonda Chola page

Each `*-elementor.html` file is one pop-up. Paste the whole file into an Elementor HTML widget.
They are CSS only (no script), so Elementor keeps them working.

| File | Pop-up |
|---|---|
| `trivia-ticket-elementor.html` | Trivia (cinema ticket card) |
| `trivia-stamp-elementor.html` | Trivia on a stamp |
| `trivia-banknote-elementor.html` | Trivia on a banknote |
| `did-you-know-crown-elementor.html` | Did you know? The Crown |
| `dont-miss-elementor.html` | Don't Miss |
| `touch-me-not-elementor.html` | Touch Me Not |
| `know-the-historian-elementor.html` | Know the Historian |
| `know-the-archaeologist-elementor.html` | Know the Archaeologist |
| `know-the-conservator-elementor.html` | Know the Conservator (big C; portrait laid brick by brick; [bracketed] details and photo still to add) |
| `school-style-elementor.html` | School & Style |

`popup-shapes-preview.html` is the review page with all of them.

Two colour versions:
- this folder: entrance titles in orange only; cards in the Touch Me Not teal (#196B76) with soft-orange titles and light text
- `light/`: the same pop-ups with a soft light-teal background inside the cards

## Rebuilding

```
python3 src/school/build.py   # writes src/scratchpad/school-style-elementor.html
python3 src/textify.py        # dark teal version, written here
python3 src/textify.py light  # light teal version, written to light/
```

`src/page.html` is the review page before the text-only entrances were added. `src/school/relief.png` is a temporary relief photo cut from a screenshot; swap it for the full-size upload.
