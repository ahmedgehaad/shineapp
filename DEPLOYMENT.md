# Shine Shop cPanel Deployment

## Recommended Setup

Use GitHub as the source of truth, then pull/deploy from cPanel.

1. Create a private GitHub repository.
2. Push this project to GitHub.
3. In cPanel, open **Git Version Control** and clone the repository into:

```text
/home/CPANEL_USER/shine-app
```

4. Set the subdomain `shine.getech-eg.com` Document Root to:

```text
/home/CPANEL_USER/shine-app/public
```

5. Create a production `.env` file on the server.

6. In cPanel Terminal, from the project root, run:

```bash
bash deploy.sh
```

After that, every update can be:

```bash
git pull
bash deploy.sh
```

## Required `.env` Values

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://shine.getech-eg.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cpaneluser_database
DB_USERNAME=cpaneluser_user
DB_PASSWORD=your_password
```

Run once if `APP_KEY` is empty:

```bash
php artisan key:generate
```

## Writable Folders

Make sure these folders are writable by PHP:

```text
storage
bootstrap/cache
```
