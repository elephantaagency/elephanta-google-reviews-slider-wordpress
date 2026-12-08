# Elephanta Review Slider for Google Reviews – Free WordPress Plugin

**Show your Google Reviews on your WordPress website in a fast, responsive review slider.**
A lightweight Google reviews widget with a Gutenberg block, a shortcode, smart caching and full style controls. Works with Elementor, Divi, Beaver Builder, WPBakery and any theme.

[![License: GPL v2](https://img.shields.io/badge/License-GPLv2%2B-blue.svg)](LICENSE)
![WordPress](https://img.shields.io/badge/WordPress-6.3%2B-21759b.svg)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-777bb4.svg)

🌐 **Website:** [elephantaagency.com](https://elephantaagency.com/digital-products/elephanta-review-slider-for-google-reviews)
⬇️ **Download:** [Latest release](../../releases) · [Gumroad](https://elephantaagency.gumroad.com/l/viexx)

![Google Reviews slider for WordPress – rating summary and review cards](screenshots/elephanta-review-slider-6.jpg)

---

## ✨ Features

- **Google reviews slider / carousel** with arrows, dots, swipe and autoplay
- **Rating summary** with business name, average star rating and total review count
- **Responsive:** set cards per view for desktop, tablet and mobile
- **Sort reviews** by newest, oldest, highest rating, lowest rating or random
- **Filter by minimum star rating** (e.g. show only 4★ and 5★ reviews)
- Hide reviews without text
- Show or hide reviewer photo, name, date, rating and text
- Exact or relative dates ("2 weeks ago")
- "Read more" for long reviews
- Three card layouts, with colors, borders, radius, padding and shadow controls (no CSS needed)
- **Multiple locations:** `[elephanta_reviews place_id="..."]`
- Optional review language (en, de, fr, pt-BR …)
- Theme template overrides and developer filters

## 📸 Screenshots

**Connected to Google** – business name, average rating and total reviews shown in the connection status. The API key is masked.

![Connected to Google Places API](screenshots/elephanta-review-slider-5.jpg)

**Settings: Google connection** – add your Places API key and Place ID, choose language and cache time.

![Google connection settings](screenshots/elephanta-review-slider-1.png)

**Settings: Reviews and rating summary** – minimum rating, show/hide fields, date format, "Read more" and card layout.

![Review and rating summary settings](screenshots/elephanta-review-slider-2.jpg)

**Settings: Slider and card style** – cards per view for desktop, tablet and mobile, autoplay, loop, arrows, dots, colors, border and shadow.

![Slider and card style settings](screenshots/elephanta-review-slider-3.jpg)

**Settings: Section heading** – custom title with SEO heading level (H1–H6) and description.

![Section heading settings](screenshots/elephanta-review-slider-4.jpg)

## 🚀 Why this plugin?

| | |
|---|---|
| ⚡ **Lightweight** | Vanilla JS, no jQuery or slider library on the frontend. Assets load only on pages that use the slider. |
| 🗄️ **Smart caching** | Reviews are cached on your server. Visitors never wait for Google, and API usage stays low. |
| 🔒 **Secure** | All Google requests are server-side. Your API key is never exposed to visitors. |
| ♿ **Accessible** | Keyboard navigation, screen-reader labels, autoplay pause button, reduced-motion support. |
| 🔍 **SEO friendly** | Clean semantic HTML; choose the heading tag for the section title. |
| 🌍 **Translation ready** | RTL compatible. |

## 📦 Installation

1. Download the latest ZIP from [Releases](../../releases), or clone this repository into `wp-content/plugins/`.
2. In WordPress, go to **Plugins → Add New → Upload Plugin**, upload the ZIP and activate it.
3. Go to **Settings → Review Slider**.
4. Create a Google API key with **Places API (New)** enabled → [Get an API key](https://developers.google.com/maps/documentation/places/web-service/get-api-key)
5. Find your Place ID → [Place ID Finder](https://developers.google.com/maps/documentation/javascript/examples/places-placeid-finder)
6. Save, then click **Fetch reviews now** to test the connection.

## 🧩 Usage

**Block editor:** add the **Review Slider for Google Reviews** block.

**Shortcode** (Classic Editor, Elementor, Divi, etc.):

```
[elephanta_reviews]
```

**Another location:**

```
[elephanta_reviews place_id="YOUR_PLACE_ID"]
```

## 👩‍💻 For Developers

```php
// Change, filter or reorder reviews before they are displayed.
add_filter( 'elrs_reviews', function ( $reviews ) {
    return $reviews;
} );

// Load a custom template file.
add_filter( 'elrs_template_path', function ( $path ) {
    return $path;
} );
```

**Template override:** copy `templates/reviews.php` to `your-theme/elephanta-review-slider/reviews.php`.

## ❓ FAQ

**Why are only 5 reviews shown?**
The Google Places API returns a maximum of 5 reviews per location. This is a Google limit.

**Is it free?**
Yes, 100% free. Google's Places API needs a Google Cloud account with billing enabled, but Google gives a monthly free allowance, and caching keeps requests minimal.

**Is my API key safe?**
Yes. It is stored in your WordPress database and only used in server-to-server requests.

**Does it work with Elementor / Divi / page builders?**
Yes. Use the `[elephanta_reviews]` shortcode.

## 🔌 External Services

This plugin connects to the **Google Places API (New)** (`places.googleapis.com`) to fetch your business details and reviews. Reviewer photos load from `googleusercontent.com`.
See the [Google Maps Platform Terms](https://cloud.google.com/maps-platform/terms) and the [Google Privacy Policy](https://policies.google.com/privacy).

## 🤝 Contributing

Bug reports and feature requests are welcome. Please [open an issue](../../issues). Pull requests are appreciated.

## 📄 License

GPLv2 or later. See [LICENSE](LICENSE).

---

Made with ❤️ by [Elephanta Agency](https://elephantaagency.com/)

*This plugin is not affiliated with, endorsed by or sponsored by Google LLC. Google and Google Maps are trademarks of Google LLC.*
