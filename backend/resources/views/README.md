# Blade Views — Frozen (Legacy SSR UI)

**Status:** Frozen as of the Vue 3 SPA migration (`frontend/src/views/` + `backend/routes/api.php`).

## Freeze Policy

1. **No new Blade views or features:** Do not create new `.blade.php` files or port new product features back into `backend/resources/views/`. Build all UI changes in `frontend/src/`.
2. **No structural Blade refactors:** Do not invest in layout/component rewrites or visual restyling of these legacy templates.
3. **Hotfixes only:** Limit edits in this directory to critical security or production fixes if SSR routes in [routes/web.php](../../routes/web.php) are still temporarily exposed.
4. **Automated guard:** [BladeFreezeTest](../../tests/Feature/BladeFreezeTest.php) fails if new `.blade.php` files are added under `resources/views/` (deletions remain allowed so views can be retired incrementally).

## Sunset Checklist (Before Removing `resources/views/`)

1. Update [.github/workflows/main_expedient.yml](../../../.github/workflows/main_expedient.yml) (and production hosting) to build `frontend/` (`npm run build`) and serve the SPA bundle.
2. Verify end-to-end parity across auth, trainee, coach, and admin flows against `routes/api.php`.
3. Replace SSR page routes in [routes/web.php](../../routes/web.php) with an SPA catch-all shell route.
4. Delete the retired Blade views and legacy non-API web controllers, keeping only any mail/error templates if needed.
