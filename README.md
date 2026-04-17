# acresal — Laravel + Livewire Application

## Overview

This repository contains the `acresal` Laravel application built with Livewire 4, Tailwind CSS, TypeScript, and Flux UI components. The sections below explain how to download the project and deploy it locally, to cPanel, to AWS, or to Laravel-managed hosting.

## Requirements

- PHP 8.1+ (project requires PHP 8.5.1 in this workspace)
- Composer
- Node.js + npm (or pnpm)
- MySQL / PostgreSQL (or other supported DB)
- Git

## Quick local setup

1. Clone the repository:

    git clone https://github.com/<owner>/acresalfct.git
    cd acresalfct

2. Install PHP dependencies:

    composer install --no-interaction --prefer-dist

3. Install frontend dependencies and build assets (for development):

    npm install
    npm run dev

4. Copy the environment file and set variables:

    cp .env.example .env
    php artisan key:generate
    - Update `.env` with your database and mail credentials.

5. Run database migrations and (optionally) seeders:

    php artisan migrate --seed

6. Create the storage symlink (if required):

    php artisan storage:link

7. Serve locally:

    php artisan serve --host=127.0.0.1 --port=8000

    The app will be available at http://127.0.0.1:8000

Notes:

- For local development with Vite hot reload: run `npm run dev`.
- If you're using Laravel Herd, your local URL will be `https://<project-dir>.test`.

## Deployment: cPanel

1. Prepare a production build locally:

    npm run build

2. Create a compressed archive (zip) of the project root and upload it to your cPanel account (or push via Git if cPanel's Git integration is enabled).

3. Extract the archive outside of `public_html` and move the `public` contents into the `public_html` folder. Alternatively, set the domain's document root to the `project_root/public` folder.

4. Install Composer dependencies on the server (SSH recommended):

    cd /home/username/path/to/project
    composer install --no-dev --optimize-autoloader

5. Configure the `.env` file on the server with production credentials and set `APP_ENV=production`, `APP_DEBUG=false`.

6. Set file permissions for `storage` and `bootstrap/cache`:

    chown -R user:user storage bootstrap/cache
    chmod -R 775 storage bootstrap/cache

7. Generate the application key and run migrations (via SSH):

    php artisan key:generate
    php artisan migrate --force

8. Scheduler and queues:
    - Add a cron job to run the scheduler every minute:
        -   -   -   -   - php /home/username/path/to/project/artisan schedule:run >> /dev/null 2>&1

    - For queues, cPanel typically lacks Supervisor. Use a hosted queue service (Redis/Beanstalkd on a VPS) or run a long-running worker via a custom process manager if available.

9. SSL: enable via cPanel's Let's Encrypt / AutoSSL or through your provider.

## Deployment: AWS

Two common AWS options are Elastic Beanstalk and EC2 + RDS.

Elastic Beanstalk (recommended for simpler deployments):

1. Configure a `Procfile` and `.ebextensions` if needed. Ensure `public/` is the document root.
2. Create an RDS database and add its credentials to the environment configuration in the Elastic Beanstalk console.
3. Deploy your code via the AWS console or `eb` CLI.
4. Run migrations via SSH (`eb ssh`) or via a deploy hook.

EC2 + RDS (more control):

1. Provision an EC2 instance (Amazon Linux 2 / Ubuntu) and install PHP, Composer, Nginx/Apache, and Node.js.
2. Provision an RDS instance and configure security groups.
3. Clone your repo to the EC2 instance, install Composer and npm dependencies, build assets, and configure Nginx to serve `project_root/public`.
4. Set up Supervisor to run queue workers and keep `php artisan queue:work` running.
5. Configure cron for scheduler and set environment variables securely (e.g., via AWS Systems Manager Parameter Store or instance environment).

Notes:

- Use AWS S3 for user-uploaded assets and configure `FILESYSTEM_DRIVER=s3` and appropriate credentials.
- Consider using Elasticache (Redis) for queues and cache.

## Deployment: Laravel Cloud (Forge / Vapor / Managed)

- If you're using Laravel's managed offerings (Forge/Vapor) or other Laravel cloud hosts, the process is typically:
    1. Connect your repository (GitHub/GitLab/Bitbucket).
    2. Configure environment variables and deployment hooks in the provider UI.
    3. Provide build commands (`composer install --no-dev`, `npm ci && npm run build`), and post-deploy commands (`php artisan migrate --force`, `php artisan horizon:terminate` if needed).
    4. Deploy from the UI or via the provider's CLI.

Vapor (serverless) specific notes:

- Vapor requires packaging for serverless; follow Vapor docs for queues, storage (S3), and database (RDS) migrations.

## Environment variables (common)

- `APP_NAME`, `APP_ENV`, `APP_KEY`, `APP_URL`
- `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
- Mail: `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`
- `REDIS_*` if using Redis
- `FILESYSTEM_*` for S3

## Common commands

- Run migrations: `php artisan migrate`
- Run seeders: `php artisan db:seed`
- Generate key: `php artisan key:generate`
- Storage symlink: `php artisan storage:link`
- Queue worker (Supervisor): `php artisan queue:work --sleep=3 --tries=3`

## Troubleshooting

- Vite manifest errors: run `npm run build` or `npm run dev` as appropriate.
- Permissions errors: ensure `storage` and `bootstrap/cache` are writable by the web server user.
- If assets don't compile, confirm Node version and run `npm ci` then `npm run build`.

## Contributing

- Please open issues or pull requests against this repository. Follow the existing code style and run tests before submitting.

---

If you'd like, I can:

- Add a one-click deploy config for Elastic Beanstalk or a `vapor.yml` sample for Vapor
- Add specific cPanel SSH/Composer helper commands

See the project root: [README.md](README.md)
