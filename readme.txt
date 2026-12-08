=== Mador ===
Contributors: khlumen
Tags: ai, faq, structured data, verification, badge
Requires at least: 6.0
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.3.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Connects your site to Mador: site verification, your questions and answers with FAQ structured data, the measurement badge and certificate.

== Description ==

[Mador](https://mador.ai) measures how often AI assistants (ChatGPT, Gemini, Perplexity, Claude and others) name a business when a customer asks, and writes the pages that help them name it. This plugin brings that work onto the business's own WordPress site.

It does six things, and nothing else:

* **Site verification.** It adds `<meta name="mador-verifica">` to the head of every page, so Mador can confirm the site belongs to your account. Nothing to paste.
* **Questions and answers.** `[mador-faq]` prints the questions and answers written for your business, with `FAQPage` structured data. They update on their own when you correct them in the Mador area.
* **Badge.** `[mador-badge]` shows your latest measurement, linking to the certificate.
* **Certificate.** `[mador-certificato]` embeds the full measurement certificate.
* **Your pages, published here (Growth plan).** The pages Mador writes for your business can be published on this site as regular pages or posts, live or as drafts. Off until you connect the site with a one-time code from your Mador account. A page you edit in WordPress is never overwritten without your say, taking a page down puts it back to draft, and nothing is ever deleted.
* **Visits from AI assistants.** A small script from mador.ai in the head of your pages counts the visits arriving from an AI assistant (ChatGPT, Perplexity, Gemini, Copilot, Claude and others), page by page. Your Mador area shows them next to the measurement: how often the assistants name you, and how many visits then come. No cookies, and Mador does not store the IP address of visitors. On a new install it starts when you save your report code, as the settings page says under the code field; on a site updated from an earlier version it stays off until you turn it on. You can turn it on or off in **Settings → Mador**.

No API key, no account password, no cookies, no stylesheets, no external libraries, and no JavaScript of its own: the only script is the visits line above, which you can turn off. The only setting that identifies anything is your report code, which is already public. Publishing your pages uses a key pair created on your site: the secret half never leaves it, and every page Mador sends is checked against Mador's signature before it is saved.

The plugin adds no links to your public pages on its own. The badge and the certificate appear only where you place their shortcodes. The "Measured and written with Mador" credit link under the questions and answers is off until you turn it on in **Settings → Mador**.

The plugin needs a Mador account: it shows what Mador has measured and written for your business. See the "External services" section below for what it exchanges with mador.ai.

The admin screens are in English, with Italian and Spanish on their way through the language packs of translate.wordpress.org. What visitors see follows the language you choose in the settings (Italian, English or Spanish).

== Installation ==

1. In WordPress: **Plugins → Add New Plugin**, search for "Mador", **Install Now**, then **Activate**. You can also upload the zip from [mador.ai/plugin](https://mador.ai/plugin) with **Upload Plugin**.
2. Go to **Settings → Mador**, paste your report code (the ten characters at the end of your report address, `mador.ai/r/XXXXXXXXXX`; the whole address works too), pick the language and save. Saving the code also turns on the visits line; untick **Visits from assistants** before saving if you do not want it.
3. In the Mador area, under "Connect your site", press **Check the meta tag**: the tag is already on every page.
4. On the page that should carry your questions and answers, add a **Shortcode** block with `[mador-faq]`.
5. Optional: `[mador-badge]` where the badge belongs (the footer is the usual spot), `[mador-certificato]` on the page that should carry the certificate.
6. Optional: tick **Credit link** in the settings if you want the "Measured and written with Mador" link under the questions and answers.

= Shortcode attributes =

Without attributes, the settings apply.

* `[mador-badge larghezza="180"]`: badge width in pixels (60 to 1000).
* `[mador-certificato altezza="1800"]`: certificate height in pixels (300 to 5000).
* `[mador-faq titolo="no"]`: without the section heading.
* `codice="..."` and `lingua="it|en|es"` on any of the three: for a site that shows more than one business or another language.

== Frequently Asked Questions ==

= Do I need a Mador account? =

Yes. The plugin shows on your site what Mador measured and wrote for your business: without a report code it adds nothing to the site.

= Where do I find the report code? =

At the end of the report address Mador sent you: `mador.ai/r/XXXXXXXXXX`. Ten characters. You can paste the whole address: the plugin keeps the code.

= Does the plugin add links to my site? =

Only where you ask for them. The badge links to your certificate, and the certificate has an "Open the certificate" link, but both appear only where you place their shortcodes. The credit link under the questions and answers is off by default; you can turn it on in **Settings → Mador**. When on, it is marked `nofollow`.

= Why does `[mador-faq]` show nothing? =

The questions and answers appear once your article is published on Mador. Until then the shortcode prints nothing: visitors see nothing, administrators see a notice saying why.

= Does the badge stay frozen at the day I installed it? =

No. The badge image is generated by Mador and cached for a day, so it always shows the latest measurement.

= Does it slow the site down? =

No. It adds one `<meta>` tag; the badge and the certificate load lazily, and only where you put them. The questions and answers are fetched from the server and kept for a day.

= What happens when I delete the plugin? =

It removes its settings and its cached questions and answers, on every site of a network.

= My site is not on WordPress. =

You can connect it by hand, or send the instructions to whoever manages it, from the Mador area.

= Where is the source code? =

On GitHub: [github.com/vladIDH/mador-wordpress](https://github.com/vladIDH/mador-wordpress). Issues and pull requests are welcome.

== External services ==

This plugin connects to Mador (https://mador.ai), the service it belongs to and is operated by Khlumen. It does not work without it. The plugin contacts mador.ai only in the cases below, and only once a report code is saved in **Settings → Mador**.

* **Questions and answers** (`[mador-faq]`): when a page with the shortcode is rendered and nothing is cached, your server requests `https://mador.ai/api/pubblicazioni/{report code}.json`. The request carries the report code in the address and the plugin version in the user agent; it sends no personal data, no visitor data and nothing else about your site. The answer is cached for a day (five minutes after a failure).
* **Badge** (`[mador-badge]`) and **certificate** (`[mador-certificato]`): on the pages where you place them, the visitor's browser loads the image `https://mador.ai/r/{report code}/badge.svg` and the page `https://mador.ai/r/{report code}/certificato` (in an iframe). Like any image or embedded page, this sends the visitor's IP address, browser details and the address of the page to mador.ai.
* **Settings page**: **Settings → Mador** shows your real badge, so the administrator's browser loads `https://mador.ai/r/{report code}/badge.svg` while that page is open, with the same details as above.
* **Visits from AI assistants** (`Settings → Mador → Visits from assistants`). When it is on: on a new install, from the moment you save your report code; on a site updated from 1.2.0 or earlier, only after you turn it on from the dashboard notice or the settings. You can turn it off at any time in the same place.
    * Why: so your Mador area can show, next to the measurement, how many visits arrive on your site from an AI assistant.
    * To which address: every public page loads `https://mador.ai/agenti.js` in the visitor's browser. Like any script from another site, loading it lets mador.ai see the visitor's IP address and browser details; Mador does not store them. The script is loaded with `referrerpolicy="no-referrer"`, so loading it does not send the address of the page. Left out: private and password-protected pages (also once unlocked), previews, and every page for logged-in users, so member-only pages stay out. The plugin cannot see access rules that hide a page from visitors who are not logged in; a theme or plugin can leave such pages out with the `mador_visite_pagina` filter (return `false`).
    * Which data: the script reads where the visit comes from (the host of the referring page and the `utm_source` parameter) and, only when that is an AI assistant, sends `https://mador.ai/api/agenti/visita` the report code, the page path (without query string, with anything that looks like an email address, a phone number or a token masked) and the name of the assistant. For any other visit it sends nothing.
    * What it does not do: no cookies, no local storage, no identifiers; it does not recognise anyone between visits. Mador keeps only daily totals per assistant and page, for 13 months.
* **Verification**: the meta tag is read by Mador when you press the verify button in the Mador area; the plugin itself sends nothing.
* **Publishing your pages** (only after you connect the site in **Settings → Mador** with a one-time code): at connection, your server sends `https://mador.ai/api/wp/collega` the code, a public key generated on your site, your site address and the plugin version. Then, once an hour and when you press "Check now", your server sends `https://mador.ai/api/wp/sincronizza` a signed request with, for each page the plugin published, its id, version, WordPress status, address and whether it was edited; the answer contains the pages to publish, update or take down. Mador may also call `/wp-json/mador/v1/campanello` on your site, with no content, to bring the next check forward. Mador also reads each published page, like a visitor, after it goes online and then once a week, to confirm it is still there. No visitor data is sent. Disconnecting stops all of this.

Mador terms of service: https://mador.ai/en/termini
Mador privacy policy: https://mador.ai/en/privacy

== Changelog ==

= 1.3.0 =
* Visits from AI assistants: the plugin can add the Mador visits line to the head of your pages, so your Mador area can show how many visits arrive from ChatGPT, Perplexity, Gemini, Copilot, Claude and other assistants, next to the measurement. No cookies, no personal data.
* On a new install the line starts when you save your report code, with a sentence under the code field saying so. On a site updated from an earlier version it stays off: a notice on the dashboard asks whether to turn it on, and "Not now" hides it for good. **Settings → Mador → Visits from assistants** turns it on or off at any time.
* The measurement badge's alternative text no longer uses a dash.

= 1.2.0 =
* With the Growth plan, the pages Mador writes can be published on your site as pages or posts, live or as drafts. Off until you connect the site with a one-time code from your Mador account.
* Signed exchange with Mador: a key pair is created on your site and Mador only holds the public half; every page Mador sends is checked against Mador's signature.
* Pages you edit in WordPress are never overwritten without your choice in the Mador account; taking a page down puts it back to draft; uninstalling leaves every page in place.
* Posts published by Mador arrive with comments closed; you can open them in WordPress. Pages keep your site's setting.
* `<meta name="mador-pagina">` and the page's structured data in the head of the pages the plugin published.

= 1.1.1 =
* Translations now come only from translate.wordpress.org: the plugin no longer ships its own `languages/` folder.

= 1.1.0 =
* The "Measured and written with Mador" link under `[mador-faq]` is now optional and off by default: turn it on under **Settings → Mador → Credit link**.
* Translations load through WordPress (language packs and the bundled `languages/` folder), without a manual loading call.
* readme: external services, privacy policy and terms of service; code documentation brought to the WordPress coding standards.

= 1.0.0 =
* First public release: site verification tag, `[mador-faq]` with FAQPage structured data, `[mador-badge]`, `[mador-certificato]`, settings page in English, Italian and Spanish, full cleanup on uninstall.

== Upgrade Notice ==

= 1.3.0 =
Adds the Mador visits line (counts visits arriving from AI assistants; no cookies, and Mador does not store the IP address of visitors). Updating does not turn it on: a dashboard notice asks you first.

= 1.2.0 =
Adds publishing of your Mador pages on this site (Growth plan). Nothing changes until you connect the site in Settings → Mador.

= 1.1.0 =
The credit link under the questions and answers is now off by default. Turn it on under Settings → Mador if you want to keep it.
