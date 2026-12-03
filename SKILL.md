---
name: silokit-module-cache
description: Use when an app needs: Cache contracts, classification (unknown = not cacheable) and Silo-scoped keys. Not yet built (skeleton).
---

1. Reach this module only through Core: `$kit->extension('cache')`. Never import its classes.
2. It is a skeleton. Don't call anything beyond the Registry entry until its contracts exist.
3. It does not own: Any authoritative state.
