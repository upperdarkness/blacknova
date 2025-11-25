# Next Steps & Testing Checklist

## Immediate Follow-ups
- **Install toolchain**: `php 8.2`, `composer`, `node 20`, `docker`.
- **Composer install**: run `composer install` to pull Laravel + Spatie packages.
- **NPM install** even though no UI yet; keeps Vite ready for a future client.
- **Environment**: copy `.env.example`, set secure Sanctum keys, configure mail + queue hostnames if not using docker defaults.

## Database & Seeds
- `php artisan migrate --seed` creates baseline galaxy, blueprints, commodities, demo player.
- Run `php artisan tinker --execute="(new Database\\Seeders\\GalaxySeeder)->run();"` if you add additional sectors/planets.

## Queues & Scheduler
- Start a queue worker: `php artisan queue:work --queue=default`.
- Start scheduler loop: `php artisan schedule:work` so `game:tick` fires every minute.
- Verify the jobs table to ensure ticks enqueue correctly.

## Testing
1. `php artisan test` (or `./vendor/bin/pest`) for HTTP + unit suites.
2. Add feature tests for:
   - Trade route creation/execution.
   - Combat resolution happy-path & edge cases (no defenders).
   - Alliance lifecycle (create/join/invite).
3. Consider smoke tests that simulate multiple ticks via `ProcessGameTick` to assert credits/ships conservation.

## Observability & Hardening
- Enable Laravel Telescope/Horizon for queue insight in non-prod.
- Add rate limiting for auth endpoints.
- Configure Scout driver (e.g., Meilisearch) once the galaxy search UI is scoped.

## Gameplay Enhancements
- Implement fog-of-war tables and share intel per alliance.
- Add wormhole stability decay + events triggered via Pennant flags.
- Build admin tooling to wipe universes, tweak config, or pause ticks.

