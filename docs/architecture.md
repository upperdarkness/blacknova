# Blacknova Traders Reborn – Architecture

## Goals
- Recreate the classic BlackNova Traders gameplay loop (explore, trade, fight, colonise) using modern Laravel 10 conventions.
- Keep the backend API-first so a SPA, native client, or CLI bot can all consume the same endpoints.
- Lean on PostgreSQL features (JSONB, generated columns, partial indexes) for simulation-style workloads.
- Ensure horizontal scalability by separating synchronous API calls from the asynchronous game tick processing.

## Stack
- **Framework**: Laravel 10 (API mode), PHP 8.2 features (readonly props, enums).
- **Auth**: Laravel Sanctum for SPA/token auth. Spatie Permission for roles/faction permissions.
- **DB**: PostgreSQL 15 (primary), Redis (caching + pub/sub queues), database queue fallback.
- **Jobs**: Laravel Queues + Horizon (optional) to run ticks, combat resolution, market updates.
- **Observability**: Activity log for auditing, HTTP/queue logging via stack channel.
- **Containers**: `docker-compose.yml` provisions app, PostgreSQL, Redis, Mailpit and Meilisearch.

## Bounded Contexts
| Context | Purpose | Key Models |
| --- | --- | --- |
| Identity | Account lifecycle, player handles, roles, alliances | `User`, `Alliance`, `AllianceMembership`, `Message` |
| Galaxy Map | Persistent topology of sectors, wormholes, planets, starbases | `Sector`, `Wormhole`, `Planet` |
| Fleets & Combat | Ship blueprints, fleets, combat logs, repairs | `ShipBlueprint`, `Ship`, `FleetSnapshot`, `CombatReport` |
| Economy | Commodities, markets, trade routes, cargo | `Commodity`, `MarketOrder`, `TradeRoute`, `CargoManifest` |
| Progression | Research, upgrades, achievements | `ResearchProject`, `PlayerResearch`, `ShipUpgrade` |
| Live Ops | Game ticks, notifications, scheduled events | `GameTick`, `EventLog`, `Notification` |

## Data Model Highlights
- Every spatial element references `sector_id` so queries can scope by location and security level.
- Rich JSONB payloads (`event_logs.payload`, `combat_reports.snapshot`) retain historical state without brittle schema changes.
- Soft deletes on gameplay tables so GMs can restore griefed assets.
- Partial indexes on `market_orders` to accelerate buy/sell book lookups.
- Database enums replaced with PHP backed enums to keep portability while retaining strict typing inside the app.

## Gameplay Loops
1. **Exploration**
   - `TravelService` validates warp distance, consumes fuel, emits `ShipMoved` event.
   - `DiscoveryAction` seeds fog-of-war records per player so scanners and wormholes feel meaningful.
2. **Trading**
   - `TradeRouteController` stores templates that `ProcessTradeRouteJob` replays every tick.
   - Commodity volatility recalculated by `RebalanceMarketsJob` using supply/demand deltas.
3. **Combat**
   - `CombatService` resolves engagements using deterministic seed per tick for replayability.
   - `ResolveCombatJob` fans out for each contested sector, writes `CombatReport` + notifications.
4. **Colonisation**
   - `PlanetController` handles colonist growth, production queues, taxation.
   - `PlanetProductionService` converts production into ship builds or commodity output.

## API Surface (initial)
- `POST /api/auth/register`, `POST /api/auth/login`
- `GET /api/map/sectors`, `GET /api/map/sectors/{sector}`
- `POST /api/ships/{ship}/travel`, `POST /api/ships/{ship}/attack`
- `GET/POST /api/markets/orders`, `POST /api/trade-routes`
- `GET /api/alliances`, `POST /api/alliances/{alliance}/join`
- `GET /api/notifications`
JSON:API compliant responses via dedicated Resources and Pagination.

## Background Processing
- `ProcessGameTickJob` (runs every N seconds) orchestrates the tick pipeline:
  1. Snapshot galaxy state (read-only transaction).
  2. Queue combat + trade jobs per sector.
  3. Apply production/research growth.
  4. Emit summary events for analytics.
- Horizon (optional) + Redis handle queues; `.env` falls back to database queue if Redis unavailable.

## Configuration
- `config/game.php` centralises tuning knobs (tick length, max sectors, credit caps, combat coefficients).
- Feature flags via Laravel Pennant: e.g. enable wormhole instability or events without redeploying.

## Testing Strategy
- Pest feature tests for each gameplay loop.
- Simulation tests run multiple ticks in memory to assert conservation of ships/credits.
- Contract tests for API resources to protect front-end integrators.

## Next Steps
- Implement frontend (Inertia or Nuxt) with dynamic starmap visualisation.
- Add websocket broadcasting via Laravel Reverb for real-time alerts.
- Wire CI (GitHub Actions) to run PHPStan, Pest, Pint, and Laravel Dusk smoke tests.

