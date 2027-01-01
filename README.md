# Extending Drupal

*Writing your own modules for Drupal 11 and 12.* Book 3 of the Drupal Open University series: *Building Websites with Drupal*, *Theming Drupal*, *Extending Drupal* and *Building Online Stores with Drupal*.

An open book, licensed under [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/). The finished books are at <https://github.com/drupalviking/drupal-open-university-books>.

## Layout

| Path | What it is |
|---|---|
| `cover/` | The covers: `cover.pdf` and `back.pdf`, built by `tools/cover.py` (Typst) from `cover.typ` and `back.typ`. `series.typ` has the layout and the texts and colors of all four books; it's a copy of the master in *Theming Drupal*'s `cover/`, so change it there and copy it here. `photos/` has the cover photo (dave souza, CC BY-SA 4.0, via Wikimedia Commons), `fonts/` Bricolage Grotesque (SIL Open Font License). |
| `tools/cover.py` | Builds the covers: `python3 -m pip install -r requirements.txt`, then `python3 tools/cover.py`. |

The manuscript isn't here yet.
