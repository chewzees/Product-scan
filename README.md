# Scan System

A local product barcode console built with PHP for XAMPP. Scan barcodes with a camera or look them up manually, then review recent results in history.

**Live stack:** PHP · CSS · JavaScript · JSON (no SQL database)

## Features

- **Manual barcode search** — enter an EAN/UPC and fetch product details
- **Camera scan** — use the browser webcam to read barcodes
- **Scan history** — recent lookups saved locally in JSON
- **User manual** — setup guide and live tech usage counts on the Manual page
- **Dark editorial UI** — black-and-white layout with display serif typography

## Requirements

- [XAMPP](https://www.apachefriends.org/) (Apache + PHP)
- Modern browser (Chrome/Edge recommended for camera scanning)
- Internet connection for [Open Food Facts](https://world.openfoodfacts.org/) lookups

## Quick start

1. Clone or copy this project into your XAMPP `htdocs` folder:

   ```bash
   git clone https://github.com/chewzees/Product-scan.git
   ```

   Or place it at:

   ```text
   C:\xampp\htdocs\Product_Scan
   ```

2. Start **Apache** in the XAMPP Control Panel.

3. Open:

   ```text
   http://localhost/Product_Scan/
   ```

## Pages

| Page | Path | Purpose |
|------|------|---------|
| Home | `home.php` | Landing page + manual barcode search |
| Scan | `scan.php` | Webcam barcode scanning |
| History | `history.php` | Full scan log |
| Manual | `about.php` | User guide + PHP/CSS/JS usage stats |

## Screenshots

### Home

![Home page](screenshots/home.png)

### Scan

![Scan page](screenshots/scan.png)

### History

![History page](screenshots/history.png)

### Manual

![Manual page](screenshots/manual-full.png)

## Sample barcodes

Use these to test lookups:

- `3017620422003`
- `5449000000996`
- `8901030065402`

## How it works

1. A barcode is submitted from Home or detected on the Scan page.
2. `api/lookup.php` queries Open Food Facts.
3. If the API is unreachable or the product is missing, a local fallback catalog is used.
4. Successful results are appended to `data/history.json`.

No MySQL/SQL setup is required.

## Project structure

```text
Product_Scan/
├── home.php              # Home + manual search
├── scan.php              # Camera scan
├── history.php           # Scan history
├── about.php             # User manual
├── index.php             # Redirects to home
├── api/
│   └── lookup.php        # Barcode lookup endpoint
├── includes/
│   ├── helpers.php       # History + product lookup logic
│   ├── stats.php         # Tech stack line/file counters
│   ├── header.php
│   └── footer.php
├── assets/
│   ├── css/style.css
│   ├── js/app.js
│   ├── js/scan.js
│   └── img/scan-panel.svg
├── screenshots/          # README page previews
└── data/
    └── history.json      # Local scan history
```

## Notes

- Camera scanning needs `localhost` (or HTTPS) and browser permission.
- History is stored on disk as JSON (last 50 scans).
- Open Food Facts coverage varies by product; unknown barcodes may show a local stub.

## License

This project is provided for local/educational use.
