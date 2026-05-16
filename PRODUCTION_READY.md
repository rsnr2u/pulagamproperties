# Production Deployment Guide

Follow these steps to deploy the **Pulagam Properties** website to your live server.

## 1. Environment Configuration
- Locate the `production.env` file in the root directory.
- Rename it to `.env` once uploaded to the server.
- Update the following settings in `.env`:
  - `CI_ENVIRONMENT = production` (This hides debug info and errors from users).
  - `app.baseURL`: Set this to your live domain (e.g., `https://pulagamproperties.com/`).
  - `database.default.*`: Enter your production database credentials.

## 2. Database Setup
- Export your local database to a `.sql` file.
- Import the `.sql` file into your production database using phpMyAdmin or the command line.

## 3. Folder Permissions
Ensure the following directories have **write permissions** (CHMOD 775 or 777 depending on server):
- `writable/cache/`
- `writable/logs/`
- `writable/session/`
- `writable/debugbar/`
- `public/uploads/media/` (For the media library and images)

## 4. URL Optimization (Optional)
If you want to remove `/public/` from your URL so users can access the site at `yourdomain.com`:
1. Move all files from the `public/` folder to the root directory.
2. Open the `index.php` (now in the root) and update line 51:
   ```php
   require FCPATH . 'app/Config/Paths.php'; // Removed '../'
   ```
3. Update `app/Config/App.php` or your `.env` `app.baseURL` to remove `/public/`.

## 5. Security
- Run `php spark key:generate` to set a unique encryption key for your production site.
- Ensure the `.env` file is NOT accessible via the browser (usually handled by the `.htaccess` in the root).

---
**Pulagam Properties** - Production Ready 🚀
