# Zalabia House theme

WordPress theme for Zalabia House Tea and Coffee, built by Fera Solution.
Staging: https://zh.ferasolution.com

## How deploy works
Every push to `main` runs `.github/workflows/deploy.yml`, which checks PHP syntax and uploads the theme over FTP to
`wp-content/themes/zalabia-house/`. It needs three repository secrets: `FTP_SERVER`, `FTP_USERNAME`, `FTP_PASSWORD`.
You can also run it by hand from the Actions tab (Run workflow).

## What the client edits in WP Admin
- **Menu items**: name, short description (Excerpt), price, category, badge, photo (Featured image), order.
- **Appearance > Customize > Zalabia House**: WhatsApp number, Instagram, address and map link, opening hours,
  party trays, pair discount, hero video and still image.

## Files
- `front-page.php` the one-page site; `header.php`, `footer.php` shared parts
- `inc/` settings, menu items, Customizer, logo
- `assets/css/main.css`, `assets/js/main.js` (loader, WebGL beans, menu, pair builder, tray calculator)
- `assets/media/` demo photos and videos from Pexels
