# Spider ITS Fun Zone

56 small browser games (plus one 404-page game) from the Fun Zone on spiderits.com, built by Spider Infotech Services in Dhaka, Bangladesh. Original builds in plain JavaScript: no game libraries, nothing is sent anywhere, and best scores stay in the visitor's own browser (localStorage).

## What is inside

| File | What it holds | Games |
| --- | --- | --- |
| fun-zone__1324 | Base engine | 8 |
| fun-zone__1329 | Engine 2 | 12 more |
| fun-zone__1356 | Engine 3 | 8 more |
| fun-zone__1358 | Engine 4 (layout, fun facts, includes a spot-the-phishing game that uses made-up sample links) | 8 more |
| fun-zone__1359 | Engine 5 | 20 more |
| fun-zone__1263 | 404 page mini-game: catch the bugs | 1 |

## How it is used

Each file is a WordPress snippet for the WPCode plugin. The PHP engines hook into wp_head and wp_footer and only run on a top-level page whose slug is `fun` (for example yoursite.com/fun/). The 404 game is an HTML snippet loaded in the site footer.

1. Install WPCode (or a similar snippet plugin).
2. Create a page with the slug `fun`.
3. Add each PHP file as a new PHP snippet, location Run Everywhere, then activate.
4. Add the 404 file as an HTML snippet in the site footer.

Built and tested on WordPress with the Webique Personal theme and LiteSpeed Cache. Other themes may need small style tweaks. The class and function prefix is `sits_`, which keeps it clear of other plugins.

## License

MIT. See LICENSE. Use and change it freely, keep the copyright notice.

---
Made by [Spider Infotech Services](https://spiderits.com) · [MdnibiR99](https://github.com/MdnibiR99)
