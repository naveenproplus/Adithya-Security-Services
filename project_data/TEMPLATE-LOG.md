# Template Integration Log

## Mode detected
**full (admin at `/admin`)** — staff backend under `/admin/*`; public marketing site stays at [adithyasecurity.com](https://adithyasecurity.com/)

## Routing plan
- **Keep `/admin` prefix** — do **not** switch to home mode in prompt2
- Staff URLs:
  - Login: `https://adithyasecurity.com/admin/login`
  - Dashboard: `https://adithyasecurity.com/admin/dashboard`
  - Modules: `https://adithyasecurity.com/admin/users`, etc.
- Route names stay `admin.*`

## Templates integrated
- **Backend template:** YZEN Bootstrap (`index-8.html` HRM dashboard)
- **User template:** no

## Asset path
- `public/admin_assets/assets/` (YZEN CSS, JS, libs, images)
- **No custom bridge CSS** — template classes only
- Icon fonts load from live Spruko CDN (as in template `icons.css`)
- Google fonts load via `styles.css` `@import` (Plus Jakarta Sans, Lobster)
- Template source: `project_data/new_admin_template/` + live preview assets
- Decoded reference HTML: `storage/app/yzen/index-8-decoded.html`

## Brand logos & theme
- Source: `project_data/Adithya logo.png` (shield), `project_data/Aithya Full logo.png` (wordmark)
- Deployed to `public/admin_assets/assets/images/brand-logos/` (`desktop-*`, `toggle-*`, `full-logo.png`, `favicon`)
- Primary RGB from wordmark yellow: `255, 204, 0` (`--primary-rgb`)
- Dark sidebar (`data-menu-styles="dark"`) keeps yellow wordmark readable

## Required YZEN scripts (layout order)
Head: `choices.min.js` → `main.js` → bootstrap/styles/icons/waves/simplebar/flatpickr/pickr/choices/autoComplete CSS  
Body: popper → bootstrap.bundle → defaultmenu → waves → sticky → simplebar → autoComplete → pickr → flatpickr → custom-switcher → custom.js  
Dashboard: apexcharts → hrm-dashboard.js  
Also includes: `#loader`, `#switcher-canvas`, `#year`, switcher header icon

## Blade files updated
- `resources/views/admin/layout.blade.php`
- `resources/views/admin/auth/login.blade.php`
- `resources/views/admin/dashboard.blade.php`
- `resources/views/admin/partials/yzen-dashboard-content.blade.php`
- All module views under `resources/views/admin/`
- `resources/views/components/admin-sidebar.blade.php`
- `resources/views/components/admin-footer.blade.php`
- `resources/views/components/admin-breadcrumbs.blade.php`
- `resources/views/components/cropper.blade.php`

## YZEN classes used
- Layout: `.page`, `.app-sidebar`, `.app-header`, `.main-content`
- Cards: `.card.custom-card`, `.card-header`, `.card-body`, `.card-title`
- Forms: `.form-control`, `.form-label`, `.form-check-input`
- Buttons: `.btn`, `.btn-primary`, `.btn-wave`
- Dashboard: `.dashboard-main-card`, `.hrm-banner-card`, `#performanceReport`, `#hiring-source`
- Charts: `hrm-dashboard.js` + ApexCharts

## Dashboard data mapping
| Template widget | Project field |
|---|---|
| Total Employees | Security Personnel (`$stats['security_personnel']`) |
| New Employees | Present Today (`$stats['present_today']`) |
| Total Clients | Agents (`$stats['agents']`) |
| Employees On Leave | Absent Today (`$stats['absent_today']`) |
| Charts, lists, tables | Template demo data until PRD modules exist |

## Route renames needed
**None** — keep `admin.*` routes and `/admin` URL prefix.

## Production `.env`
```env
APP_URL=https://adithyasecurity.com
PROJECT_MODE=full
PROJECT_ROUTE_PREFIX=admin
```

## Responsive checks
- [ ] Login — mobile OK
- [ ] Dashboard + sidebar — mobile OK
- [ ] DataTables lists — horizontal scroll on mobile
- [ ] No 404 on CSS/JS/images

## Notes
- Preview HTML was obfuscated; decoded via VM `document.write` capture (`storage/app/yzen/decode-vm.cjs`)
- Essential images downloaded from Spruko preview CDN into `public/admin_assets/assets/images/`
- For full offline asset set, copy complete YZEN `dist/assets` from purchased package

## Next step
Run **prompt2**: PRD setup, `.env`, permissions — **keep `/admin` routes**
