# Genesis — local microservices playground

Mutual fund platform demo. **Five Laravel services, one collection each**, MongoDB, Kafka, Redis, KrakenD gateway, single-page frontend. Everything runs in Docker.

## Stack

| Layer | Component | Local URL |
|---|---|---|
| Frontend | Static + Alpine.js | http://localhost:13000 |
| API gateway | KrakenD | http://localhost:18080 |
| amc-service | Laravel 11 — `amcs` | http://localhost:18001 |
| fund-service | Laravel 11 — `funds` | http://localhost:18002 |
| user-service | Laravel 11 — `users` (issues JWTs) | http://localhost:18003 |
| watchlist-service | Laravel 11 — `watchlists` | http://localhost:18004 |
| transaction-service | Laravel 11 — `transactions` | http://localhost:18005 |
| Mongo Express | DB browser | http://localhost:18081 |
| Kafka UI | provectuslabs/kafka-ui | http://localhost:18090 |
| MongoDB / Redis / Kafka | internal-only | — |

## Bring it up

```bash
cd /home/subham/personal/genesis
docker compose up --build
```

First build is slow (composer installs in 5 services). Subsequent runs are fast.

## What's worth seeing

1. **http://localhost:13000** — register, browse funds, click a fund (calls KrakenD's sequential aggregation), invest, watchlist.
2. **http://localhost:18080/api/funds/fund_h1/full** — try in browser. KrakenD calls fund-service first, then uses `amc_id` from that response to call amc-service. Result is `{"fund":{...}, "amc":{...}}`.
3. **http://localhost:18080/api/me/portfolio** (with `Authorization: Bearer <jwt>`) — KrakenD calls transaction-service and fund-service **in parallel**, merges into `{"transactions":[...], "funds":[...]}`.
4. **http://localhost:18090** — Kafka UI for the outbox→event-bus pattern.

## Endpoint surface (through gateway)

```
# Public
POST   /api/auth/register                      → user-service
POST   /api/auth/login                         → user-service

# Authenticated
GET    /api/me                                 → user-service
GET    /api/amcs, GET /api/amcs/{id}           → amc-service
GET    /api/funds, GET /api/funds/{id}         → fund-service
GET    /api/watchlist                          → watchlist-service
POST   /api/watchlist/{fund_id}                → watchlist-service
DELETE /api/watchlist/{fund_id}                → watchlist-service
GET    /api/transactions, POST /api/transactions  → transaction-service

# KrakenD AGGREGATIONS (the interesting ones)
GET    /api/funds/{id}/full     — SEQUENTIAL: fund-service → amc-service
GET    /api/me/portfolio        — PARALLEL:   transaction-service + fund-service
```

## Why 5 services for 5 collections — and the cost you pay

Industry standard would be 2-3 services grouped by bounded context (catalog = AMC + Fund, identity = User + Watchlist). This setup deliberately violates that to demonstrate the trade-offs:

| You get | You pay |
|---|---|
| Maximum service isolation | Cross-service joins are now network calls |
| Scale each collection independently | Fund-with-AMC requires gateway aggregation OR a Kafka projection |
| Smaller blast radius per deploy | More moving parts, more places to fail |
| Different teams can own different services cleanly | Distributed transactions become a real concern (e.g., user delete must cascade to watchlist) |

The two `*/full` endpoints in this repo are exactly where you feel the cost: a fund-with-AMC view that was a single in-memory join in the catalog-service version is now a 2-hop sequential gateway aggregation.

In production this would push you toward **CQRS read models**: fund-service subscribes to `amc.events` and stores a denormalized AMC snapshot in its own DB. Reads become local again. The Kafka outbox + topic plumbing is already in place — the consumer/projection is the next thing to build.

## Patterns demonstrated

- **API gateway** with proxy + sequential aggregation + parallel aggregation routes (KrakenD)
- **Service per collection** — extreme decomposition, useful for understanding what bounded contexts solve
- **Outbox pattern** — events written to a Mongo `outbox` collection in the same write that touches the domain table
- **JWT issued by user-service, verified by every other service** — no shared session store, just a shared HMAC secret over env
- **Per-service database** — separate Mongo dbs (`amc_db`, `fund_db`, `user_db`, `watchlist_db`, `txn_db`) inside one cluster
- **Boundary discipline** — watchlist-service stores `fund_ids` as opaque strings, never reads `fund_db`. transaction-service stores `fund_id` the same way. Cross-service hydration is the gateway's job (or the frontend's, for low-traffic views).

## Reset everything

```bash
docker compose down -v
docker compose up --build
```
