# Elementor Map Locator

A free, Google-style store/location locator widget for **Elementor** — powered by **MapLibre GL** and **OpenFreeMap** vector tiles. No Google Maps account, no paid plan, **no API key required**.

Show any number of business addresses as clustered pins on a beautiful vector map, with a fully styleable location list sidebar — all configured visually from the Elementor editor.

![Elementor Map Locator — sidebar with location list and clustered map pins](screenshot.png)

## ✨ Features

- **Zero API keys, zero cost** — vector tiles from [OpenFreeMap](https://openfreemap.org/), rendering by [MapLibre GL JS](https://maplibre.org/). No usage limits, no billing surprises.
- **Location list sidebar** — names and addresses beside the map (left or right, adjustable width). Clicking an item flies the map to that pin and opens its popup.
- **Automatic geocoding** — type a street address once; it's geocoded via Nominatim (OpenStreetMap) and cached for 6 months. Optional manual latitude/longitude override per location for pixel-perfect pins.
- **Google-style teardrop pins** — crisp SVG markers (retina-sharp) with customizable color, size, inner dot and border. A minimal dot style is also available.
- **Smart clustering** — nearby pins group into numbered circles with a soft halo. Two-tone coloring (e.g. blue for small clusters, red for large ones) with a configurable threshold — just like the classic Google Maps look.
- **Popups** — location name, address, optional rich-text description and an optional link, in a clean white card with a corner close button.
- **Always-English map labels** — vector tile labels render in English regardless of the country being shown, with font/size/color/halo overrides.
- **Fully responsive** — on mobile, the sidebar stacks above the map full-width with a visible, softly colored scrollbar.
- **Everything styleable from Elementor** — colors, typography, spacing, dividers, pins, clusters, popup, scrollbar… over 40 controls in the Content and Style tabs. No CSS required.
- **Live in the editor** — the map renders inside the Elementor editor preview while you design.

## 📋 Requirements

| | Minimum |
|---|---|
| WordPress | 6.0+ |
| Elementor | 3.5+ (free version is enough) |
| PHP | 7.4+ |

## 🚀 Installation

**From a release zip:**

1. Download the latest release zip.
2. In WordPress admin, go to **Plugins → Add New → Upload Plugin** and upload the zip.
3. Activate **Map Locator (No-API-Key Map for Elementor)**.

**From source:**

```bash
cd wp-content/plugins
git clone https://github.com/nuxrif/elementor-map-locator.git leaflet-locator
```

Then activate the plugin from the WordPress admin.

## 🗺️ Quick start

1. Edit any page with Elementor and drag in the **Leaflet Locator (Map)** widget — it ships with 20 sample locations so you can see the sidebar, pins and clusters immediately.
2. Open **Content → Locations** and replace the samples with your own:
   - **Name** — shown in the sidebar and the popup title.
   - **Address** — free-form text; line breaks are preserved in the sidebar. Geocoded automatically.
   - **Popup text / Link** — optional extras for the popup.
   - **Latitude / Longitude** — optional override that skips geocoding entirely.
3. Tune the look in the **Style** tab — sidebar, map box, pins, clusters, map labels and popup each have their own section.

## 🎨 Key options

| Section | What you control |
|---|---|
| **Sidebar** | Position (left/right), width, background, padding, divider style/color, name & address colors and typography, hover/active states, scrollbar color |
| **Map settings** | Height, map style (Liberty / Bright / Positron), clustering on/off, single-pin zoom |
| **Markers (pins)** | Teardrop or dot style, color, size, inner dot, border |
| **Clusters** | Small & large cluster colors, size threshold, opacity, base size, count text |
| **Map labels** | Font, size scale, color and halo overrides |
| **Popup** | Background, title & text colors and typography, link color |

## ⚙️ How geocoding works

Addresses are geocoded once via the free [Nominatim](https://nominatim.org/) service and cached in WordPress transients — successful lookups for 6 months, failed lookups for a day. This keeps the plugin comfortably within Nominatim's fair-use policy. For high-traffic production sites, entering coordinates manually (or letting the cache warm up) means zero external geocoding calls on page load.

## 🙏 Credits

- [MapLibre GL JS](https://maplibre.org/) — open-source vector map renderer
- [OpenFreeMap](https://openfreemap.org/) — free vector tile hosting
- [OpenStreetMap](https://www.openstreetmap.org/) contributors — map data
- [Nominatim](https://nominatim.org/) — geocoding

## 📄 License

GPL-2.0-or-later — the same license as WordPress.

---

Built by **[Sharif Ahammed](https://sharif.bd/)** (nuxrif), software engineer from Dhaka, Bangladesh. Project page: [sharif.bd/projects/elementor-map-locator](https://sharif.bd/projects/elementor-map-locator/)
