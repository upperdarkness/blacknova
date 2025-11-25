<h1 align="center">Blacknova Traders Reborn</h1>

> A modern Laravel/PostgreSQL re-imagining of the classic open-source space trading game **BlackNova Traders** featuring real-time ticks, alliances, and a modular API-first architecture.

## Feature Highlights
- Rich galaxy simulation with sectors, wormholes, planets, and player-owned starbases.
- Fleet management, tactical combat resolution, and detailed combat reports.
- Dynamic commodity markets, automated trade routes, and production chains.
- Research tree, ship upgrades, and alliance-level technology sharing.
- Background game ticks processed through Laravel queues for deterministic turns.
- Sanctum-secured JSON:API endpoints plus Pennant feature flags for live ops.

Read the high-level design notes in `docs/architecture.md`.

## Stack
- PHP 8.2+, Laravel 10, Vite, Tailwind (frontend optional).
- PostgreSQL 15 for relational state, Redis for cache/queues/pubsub.
- Docker Compose recipe for local development (app + postgres + redis + mailpit + meilisearch).
- Third-party packages: Sanctum (auth), Spatie Permission (roles/factions), Spatie Activity Log (auditing), Laravel Scout (search), Laravel Pennant (feature flags).

## Getting Started
1. **Install dependencies**
   ```bash
   composer install
   npm install
   ```
2. **Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. **Containers (optional but recommended)**
   ```bash
   docker compose up -d
   ```
   Services: `app` (php-fpm + nginx), `postgres`, `redis`, `mailpit`, `meilisearch`.
4. **Migrate & seed**
   ```bash
   php artisan migrate --seed
   php artisan game:seed-galaxy    # custom command to pre-build sectors
   ```
5. **Run workers + scheduler**
   ```bash
   php artisan queue:work
   php artisan schedule:work
   php artisan serve
   ```

## Core Workflows
- `POST /api/auth/register` → create player + starter ship.
- `GET /api/map/sectors` → browse known sectors, wormholes, and occupants.
- `POST /api/ships/{ship}/travel` → warp to an adjacent sector (fuel constrained).
- `POST /api/ships/{ship}/attack` → queue combat, resolved on next tick.
- `POST /api/markets/orders` → place buy/sell orders, fetched by `GET /api/markets/book`.
- `POST /api/trade-routes` → automated trading script executed by background jobs.
- `POST /api/alliances` → form factions, manage invites, share intel.

More endpoints live under `routes/api.php`; each uses dedicated Form Requests, Resources, and Policies.

## Testing & Quality
- Pest feature tests (`tests/Feature`) cover API contracts and game tick invariants.
- PHPUnit unit tests for services (`tests/Unit`).
- Static analysis & formatting:
  ```bash
  ./vendor/bin/pint
  ./vendor/bin/phpstan analyse
  npm run lint
  npm run test
  ```

## Roadmap
- Integrate real-time updates via Laravel Reverb/websockets.
- Port the classic HTML UI using Inertia + Vue or a standalone Nuxt client.
- Add admin GM panel for balancing events, universe wipes, and leaderboards.

## License
MIT — includes original BlackNova community assets where compatible. See `LICENSE`.
