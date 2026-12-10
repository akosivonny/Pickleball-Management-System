<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Deploying the frontend on Vercel

The standalone Vue SPA is in `frontend/`. Sign-up creates a user in the Laravel API's database; Vercel only serves the frontend, so deploying the SPA alone will not enable registration. Deploy the Laravel backend with a persistent database separately (for example, on Render with PostgreSQL).

1. Deploy the Laravel application and run its migrations. Set `APP_URL` to the backend URL and set `FRONTEND_URLS` to the exact Vercel production origin (for example, `https://your-app.vercel.app`, without a trailing slash). For preview deployments, include their origins as a comma-separated list.
2. Push the repository to GitHub and import it in Vercel with the repository root as the project root and the framework preset set to **Other**. The checked-in `vercel.json` builds `frontend/` and publishes `frontend/dist`.
3. In the Vercel project settings, add `VITE_API_BASE_URL` with the Laravel backend origin (for example, `https://your-api.example.com`, without `/api`). Set it for the production and preview environments you use, then redeploy. For local development, copy `frontend/.env.example` to `frontend/.env` and set the backend origin if it differs from `http://localhost:8000`.
4. The frontend uses Laravel Sanctum personal access tokens; tokens expire after 30 days. Keep HTTPS enabled on both deployments.

For local development, start Laravel on `http://localhost:8000` and run `npm run dev:frontend` to serve the SPA. It defaults its API URL to `http://localhost:8000`. Use `npm run build:frontend` to verify the production frontend build.

## Deploying the full application on Render

The repository includes a Docker setup for deploying the Laravel API as a Render web service. Vercel hosts the separate Vue frontend, while Render runs Laravel and connects to the database.

1. Create a PostgreSQL database with [Neon](https://neon.tech/) and copy its connection URL.
2. Generate an application key locally with `php artisan key:generate --show`. Keep this key private.
3. Push the repository to GitHub, then create a Render **Web Service** from the repository. Select **Docker**, use the repository root as the Docker context, and choose the **Free** instance for a demo.
4. Add these environment variables in Render:

   | Key | Value |
   | --- | --- |
   | `APP_ENV` | `production` |
   | `APP_DEBUG` | `false` |
   | `APP_KEY` | The key generated in step 2 |
   | `DB_CONNECTION` | `pgsql` |
   | `DB_URL` | The Neon PostgreSQL connection URL |
   | `LOG_CHANNEL` | `stderr` |
   | `SESSION_DRIVER` | `file` |
   | `CACHE_STORE` | `file` |
   | `QUEUE_CONNECTION` | `sync` |
   | `FRONTEND_URLS` | The exact Vercel frontend URL (add preview origins as a comma-separated list) |

   Set `APP_URL` to the Render service's public HTTPS URL after creating the service. Do not commit the local `.env` file or the generated application key. The included `Dockerfile` runs `php artisan migrate --force` when the service starts and configures Apache to use Render's assigned port.
5. Set the Render health check path to `/up`, then deploy. Copy the Render URL into Vercel's `VITE_API_BASE_URL` setting and redeploy the frontend.
6. To give an instructor access to the admin dashboard, register their account at `/register`, then run this in the Neon SQL editor, replacing the email:

   ```sql
   UPDATE users SET is_admin = TRUE WHERE email = 'instructor@example.com';
   ```

   Have them sign out and back in to open the admin dashboard.

Render's free web service can sleep when idle and has an ephemeral filesystem. Use Neon for the persistent database; the free Render PostgreSQL database expires after 30 days. This setup is intended for demos and coursework, not production workloads.
