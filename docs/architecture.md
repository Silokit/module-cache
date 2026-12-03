# Cache: architecture

Source: [SK-ARCH-13 v13.0 Rev 3](https://github.com/Silokit/docs/blob/main/spec/sk-arch-13-r3-PROPOSED.md) §10.10, §11.
Rulings that bind this module: [D31](https://github.com/Silokit/docs/blob/main/decisions.md#d31),
[D33](https://github.com/Silokit/docs/blob/main/decisions.md#d33),
[D37](https://github.com/Silokit/docs/blob/main/decisions.md#d37).
Catalogue entry: [module-catalogue.md](https://github.com/Silokit/docs/blob/main/architecture/module-catalogue.md).

## Place in the platform

```
app ──► SiloKit facade (module-core) ──► Registry ──► module-cache
                    │                                   │
                    └── Policy, Audit, Silo context ◄───┘  (every call)
module-cache ──build-time──► module-core-contracts ──pinned──► Silokit/contracts
```

## Boundaries

**Owns:** Cache abstractions and cache policy primitives.

**Does not own:**

- Any authoritative state: balances, ledger, escrow, order and payment state are always read from their owners
- CDN configuration (`module-content-delivery`)

## Design notes

None yet. Record each design decision as an ADR in [decisions/](decisions/).
