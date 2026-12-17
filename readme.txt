=== Just Ask Aria Website Pixel Analytics ===
Contributors: justaskaria
Tags: analytics, pixel, threads, website analytics, visitor tracking
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Install your Thread Lytics pixel on WordPress in one paste — page views, button taps and downloads, with a push when someone visits your site.

== Description ==

**Thread Lytics** is built for home business owners who grow on Threads and want their numbers in one place: how your Threads posts are doing, and what happens on your website after people tap through.

This plugin installs your Thread Lytics website pixel on your WordPress site. No code to paste, no theme files to edit, no header/footer plugin needed:

1. Open the Thread Lytics app and copy your pixel ID (Settings → Tracking Pixel).
2. In WordPress, go to **Settings → Thread Lytics** and paste the pixel ID.
3. Add your site's domain to your pixel in the app (up to three domains).
4. Visit your site once and watch for the push: *"Someone just visited your Home page."*

That's the whole install. From then on, Thread Lytics counts:

* **Page views** — every page of your site, with the page name and where the visitor came from.
* **Button taps** — named by the words on the button, so you know which call to action people actually tap.
* **File downloads** — PDFs, lead magnets and other downloads, named by file.
* **Returning visitors** — when someone fills in a form on your site, the name they typed can be attached to their later visits, so a return visit is a person, not just a number.

Your domain is locked to your pixel: visits only count from domains you register in the app, so nobody else can paste your snippet somewhere and pollute your numbers. You can also block your own IP address in the app so your own visits never count.

**Who this is for**

Home business owners, creators and small business owners running their business online — especially anyone posting on Threads to send people to a website, a booking page, a lead magnet or a store, who wants to know whether those taps turn into visits. If you are marketing to everyone, you are marketing to no one; Thread Lytics is about knowing your real numbers instead of guessing.

**What you need**

* The free Thread Lytics app for iPhone, where your pixel ID and your numbers live.
* A Thread Lytics account (created in the app).

The plugin itself is free and does one job: it puts your pixel on every page. Clearing the pixel ID in settings switches the pixel off, and uninstalling removes the stored ID.

== Installation ==

1. Install the plugin from **Plugins → Add New Plugin** (search "Just Ask Aria Website Pixel Analytics"), or upload the plugin zip under **Plugins → Add New Plugin → Upload Plugin**.
2. Activate the plugin.
3. Go to **Settings → Thread Lytics**.
4. Paste your pixel ID from the Thread Lytics app (it starts with `tl_`) and save.
5. In the app, add this site's domain to your pixel.
6. Visit your site and check for the push notification in the app.

== Frequently Asked Questions ==

= Where do I find my pixel ID? =

In the Thread Lytics app: **Settings → Tracking Pixel**. Your pixel ID starts with `tl_` followed by 20 letters or numbers. Copy it exactly.

= Why do I have to register my domain in the app? =

Domain lock. Your pixel only counts visits from domains registered to it (up to three), so nobody can copy your snippet onto another site and inflate or pollute your numbers. If visits are not counting, check that this exact domain is added to your pixel in the app.

= Does this plugin slow my site down? =

No. The pixel is one small async script loaded from the Thread Lytics service; it never blocks your pages from rendering, and it is not loaded in the WordPress admin.

= What is counted? =

Page views, button taps (named by the button's words) and file downloads (named by file). If a visitor submits a form on your site, the name they typed can be attached to that browser's later visits so returning visitors can be recognised by name. See "External services" below for exactly what is sent and where.

= How do I switch the pixel off? =

Clear the pixel ID under **Settings → Thread Lytics** and save. Deactivating or uninstalling the plugin also removes the pixel from your site; uninstalling deletes the stored pixel ID.

= Does the plugin work without the Thread Lytics app? =

No. Your pixel ID, your domain registration and your numbers all live in the Thread Lytics app. This plugin is the WordPress install step for that pixel.

== External services ==

This plugin connects your site to the **Thread Lytics** service, operated by Just Ask Aria LLC. It does nothing until you save a pixel ID in the plugin settings.

When a pixel ID is saved, every front-end page loads one script from the Thread Lytics service:

`https://rqesrbingluxyludjtrh.supabase.co/functions/v1/site-track?js=1&p=YOUR_PIXEL_ID`

That script sends the following to the same service (hosted on Supabase) when a visitor views a page, taps a button or downloads a file:

* your pixel ID;
* the page URL being viewed and the referring page, if any;
* a random visitor ID stored in a first-party cookie/local storage in the visitor's browser;
* the label of a tapped button or the name of a downloaded file;
* if the visitor submits a form on your site, the name (and email address, if the form asks for one) they typed into that form, so their later visits can be recognised.

The service only records visits from domains you have registered to your pixel in the Thread Lytics app, and you can block your own IP address there. No data is sent anywhere else, and the plugin contains no other tracking, advertising or phone-home code.

* Thread Lytics docs: https://community.justaskaria.com/thread-lytics/pixel-install
* Just Ask Aria privacy policy: https://justaskaria.com/privacy
* Terms: https://justaskaria.com/terms

== Screenshots ==

1. Settings → Thread Lytics: paste your pixel ID once and the pixel is live on every page.

== Changelog ==

= 1.0.0 =
* Initial release. Paste your Thread Lytics pixel ID under Settings → Thread Lytics and the pixel is installed sitewide: page views, button taps and downloads, with push notifications in the Thread Lytics app.

== Upgrade Notice ==

= 1.0.0 =
Initial release.
