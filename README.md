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
