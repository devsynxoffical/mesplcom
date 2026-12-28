# mespl.com.pk

WordPress site for MESPL (Islamabad). Code is deployed to the live server over FTPS with GitHub Actions.

## Deployment

- Workflow: `.github/workflows/deploy-ftp.yml`
- Server: `ftp.mespl.com.pk`, port 21 (explicit FTPS)
- FTP user: `devsynx@mespl.com.pk`
- Password: stored as the GitHub secret **`FTP_PASSWORD`** (never commit it)

### First-time setup
1. Repo → **Settings → Secrets and variables → Actions → New repository secret**: name `FTP_PASSWORD`, value = FTP account password.
2. Repo → **Actions → Deploy to mespl.com.pk (FTP) → Run workflow** with **dry run** ticked. Check the log: it lists the files it would upload.
3. If the file paths look right, run it again with dry run unticked.

### Notes
- Only changed files are uploaded. The action keeps a `.ftp-deploy-sync-state.json` file on the server to track this; don't delete it.
- `wp-config.php`, `.htaccess`, `wp-content/uploads/`, caches and backups are never uploaded or deleted (see the `exclude` list).
- `SERVER_DIR` in the workflow is relative to the folder the FTP account opens in. If that is not the WordPress root (`public_html`), change it.
- Content (pages, posts, SEO settings) lives in the WordPress database, not in this repo.

## On-page SEO plugin

`wp-content/mu-plugins/mespl-onpage-seo.php` applies the on-page SEO, AEO and GEO fixes to each page as it is served: company name spelling, top bar links, schema author, H1 on blog and category pages, category titles, default share image, question headings and related links.

- It loads by itself (must-use plugin); there is nothing to activate in wp-admin.
- Wording is in `wp-content/mu-plugins/mespl-onpage-seo/content.php`.
- City page sections are in `wp-content/mu-plugins/mespl-onpage-seo/cities.php`.
- Net metering corrections are in `wp-content/mu-plugins/mespl-onpage-seo/net-billing.php`; check NEPRA rules and the export rate there from time to time.
- New content for single pages (waterproofing, Faisalabad, Rawalpindi, Sargodha, Peshawar, UPS, HVAC system types) is in `wp-content/mu-plugins/mespl-onpage-seo/pages.php`.
- The WhatsApp number in texts (0339, the same as the buttons and the footer) and the Poppins font on blog pages are fixed at the end of `wp-content/mu-plugins/mespl-onpage-seo/transform.php`.
- After changing anything, raise `MESPL_SEO_VERSION` so the LiteSpeed cache is cleared once.
- `/team-members/` and `/our-products/` redirect (302) until they have real content; see `mespl_seo_redirects()` in `content.php`.
- It never edits pages in the database. To undo everything, delete the file from the server.
