# Production deployment

This project uses Laravel Vite assets. Production HTML reads `public/build/manifest.json`, and that manifest points to hashed CSS, JavaScript and font files under `public/build/assets`. The generated directory is intentionally versioned in this repository because the current production workflow deploys code with Git and does not build frontend assets on the server. Keep the manifest and every referenced asset in the same commit.

## Before pushing a release

From the project root, install the exact locked frontend dependencies, compile production assets, and run the tests:

```powershell
npm ci
npm run build
php artisan test
```

Review the status and make sure the changed `public/build/manifest.json` and all files referenced by it are included. Then commit the application changes and generated assets together, and push normally:

```powershell
git status --short
git add .
git commit -m "Describe the release"
git push origin main
```

Do not use `git push --force` to resolve build-asset problems. The `/public/build` ignore exception in `.gitignore` is deliberate; it lets Git detect new hashed bundles rather than silently leaving the production manifest pointing at files that were never pushed. Do not commit `.env`, `vendor/`, or `node_modules/`.

## On the production server

The web server document root should point to Laravel's `public/` directory. After pulling the commit, install/update PHP dependencies and clear/rebuild Laravel caches using the deployment method provided by the host:

```sh
composer install --no-dev --prefer-dist --optimize-autoloader
php artisan migrate --force
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Because the compiled frontend assets are included in the Git commit, the production host does not need Node.js for this workflow. If the hosting provider instead has a reliable frontend build stage, switch to a build-artifact deployment strategy and make that stage run `npm ci && npm run build`; do not mix server-built bundles with a stale committed manifest.

## Contact Us behavior

The header and free-trial buttons use internal `/contact` URLs as their ordinary link destinations. When the Vite JavaScript bundle is present, the click handler prevents navigation and opens the right-side drawer. If JavaScript is blocked or a deployment misses its bundle, the link opens the full contact form page instead of launching a `mailto:` application prompt. Trial buttons carry `?type=trial` so the fallback form still submits a free-trial request.
