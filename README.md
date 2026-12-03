# silokit/module-cache: Cache

> **Status: SCAFFOLD. Interfaces and implementation are not yet complete. Read the architecture and open decisions before contributing.**

| | |
| --- | --- |
| **Module ID** | `cache` (`$kit->extension('cache')`) |
| **Composer** | `silokit/module-cache` |
| **Platform** | Infrastructure Platform |
| **Scheduled** | Gate 4 ([D33](https://github.com/Silokit/docs/blob/main/decisions.md#d33)) |
| **Status** | SCAFFOLDED, 0.1.0-dev, not released |
| **Owner** | TBD (`silokit-cache`) |
| **Architecture** | [SK-ARCH-13 v13.0 Rev 3](https://github.com/Silokit/docs/blob/main/spec/sk-arch-13-r3-PROPOSED.md) §10.10, §11; this module approved by the BDFL on 3 Dec 2026 ([D36](https://github.com/Silokit/docs/blob/main/decisions.md#d36)) |

## 1. Purpose

Provide a provider-neutral cache with explicit public/private classification and invalidation. Cache is disposable and never authoritative.

## 2. What this module must achieve

- Get, set, delete and invalidate contracts
- TTL and expiration policies
- Silo-aware key construction
- Tags and grouped invalidation
- Versioned keys
- Stampede protection and stale-while-revalidate where allowed
- Metrics and diagnostics
- Adapter selection (Redis, Valkey, in-process)

## 3. Scope and ownership

Cache abstractions and cache policy primitives.

## 4. Non-responsibilities

- Any authoritative state: balances, ledger, escrow, order and payment state are always read from their owners
- CDN configuration (`module-content-delivery`)

## 5. Consumers

`module-ecommerce` (catalogue reads), `module-content-delivery`, `module-gateway`. Applications never import this module's classes: they reach it through Core
(`$kit->extension('cache')`), and `silokit module install cache` adds it to their `composer.json`.

## 6. Dependencies

- `silokit/module-core-contracts` (the only build-time dependency, D27)
- Cache adapters

Dependencies between modules go through declared contracts, never another module's classes or
tables (SK-ARCH-13 §20). The manifest declares no module dependencies yet.

## 7. Public contracts and capabilities

| Capability | Contract | Status |
| --- | --- | --- |
| `cache.extension` | `SiloKit\Contracts\Module\Extension` (Registry entry: `CacheExtension`) | Implemented (placeholder) |
| The responsibilities in §2 | To be drafted in `Silokit/contracts`, then `module-core-contracts` | Proposed |

## 8. Events

Consumes domain events from the Outbox to invalidate tags. Every event is versioned, carries Silo and correlation context, goes through the
Outbox and never carries secrets (SK-ARCH-13 §13).

## 9. Security and isolation

Unknown classification means not cacheable. Keys always include the Silo and authorization scope. Private values never go into a shared cache without explicit policy and encryption.

Deny by default: every action passes Core Policy and is audited. Never Raw: no raw database, HTTP,
shell or environment access outside approved adapters; Sniffer Dog's install scan enforces this.
The manifest grants **no** database, network, secret or Policy-action permissions yet; widen it only
together with the code and tests that need it.

## 10. Persistence and lifecycle

None authoritative; everything is disposable. Migrations only add; Core runs them (D31 C5). Every business table carries
`silo_id` and is protected with `silokit_protect_table()`.

## 11. Testing and conformance

All of SK-ARCH-13 §22.3: Silo A never served to Silo B, a cache outage never affects financial correctness, unknown means not cacheable.

Each module needs unit, integration (PostgreSQL), contract/conformance, failure-mode and
Silo-isolation tests (SK-ARCH-13 §22.2). Adapters must pass the canonical conformance suite (§22.6).

## 12. Development status

- **Exists:** the Registry entry (`src/Cache/CacheExtension.php`), a least-privilege manifest
  (`silokit-module.json`), a unit test that the extension and manifest names match, a conformance
  test that validates the manifest against contracts 0.2.0, and CI.
- **Missing:** everything in §2. Nothing in §2 is built.
- **Verified:** `composer test` passes; Core's Registry accepts the module.

## 13. Where to start

1. Read this README, `docs/architecture.md` and SK-ARCH-13 §10.10, §11.
2. Define the cache contract and classification enum
3. Write the cross-Silo and unknown-classification tests first
4. Add Silo-isolation and Policy tests before any feature code.
5. Open an ADR in `docs/decisions/` before changing a boundary above.

```bash
COMPOSER=composer.local.json composer install   # path repos to ../module-core-contracts and ../module-core
git clone https://github.com/Silokit/contracts .contracts && git -C .contracts checkout v0.2.0
composer test
```

## 14. Open decisions

- First adapter (Redis or Valkey)
- Every interface below is proposed until it is approved in `Silokit/contracts`.
