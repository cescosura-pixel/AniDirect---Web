# AniDirect — Final Laravel UI Package

This package updates the existing AniDirect Laravel Blade UI using the supplied Figma/PDF screen references for all three portals:

- Cooperative Manager
- Institutional Buyer
- System Admin / MAO Oversight

## What was updated

- Reworked the shared portal shell, header, role-specific navigation and account menu.
- Rebuilt the responsive design system: typography, colors, buttons, cards, tables, badges, forms and modal dialogs.
- Redesigned the sign-in and registration screens.
- Updated all role dashboards and key role-specific pages.
- Added a harvest calendar view, profile settings layouts and produce marketplace cards.
- Improved mobile navigation, table filtering, category filtering, modal behavior and chart rendering.
- Kept the existing route names, controller structure, middleware approach and Blade view organization.

## Important: this is a UI overlay, not a complete Laravel installation

The source ZIP supplied for this task contained the AniDirect application/UI files only. It did **not** include the Laravel framework project files such as `composer.json`, `artisan`, `bootstrap/`, `config/`, `.env.example`, migrations or `vendor/`.

Copy these folders and files into the Laravel project you already created. Do not replace your Laravel framework installation with this package.

## Installation into your existing Laravel project

1. Make a backup or commit your current project first.
2. Extract this package.
3. Copy/merge these paths into the root of your Laravel project:
   - `app/Http/Controllers/`
   - `app/Http/Middleware/`
   - `public/css/`
   - `public/js/`
   - `resources/views/`
   - `routes/web.php`
4. If your `routes/web.php` already contains routes you need, merge the AniDirect routes rather than blindly overwriting your existing routes.
5. Register the `role` middleware alias in `bootstrap/app.php` if it is not already registered:

```php
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Foundation\Configuration\Middleware;

->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'role' => RoleMiddleware::class,
    ]);
})
```

If your `bootstrap/app.php` already has a `withMiddleware` callback, add the alias inside that callback instead of creating a second callback.

6. Ensure sessions are enabled in `.env`:

```env
SESSION_DRIVER=file
```

7. Clear cached routes/views and start Laravel:

```bash
php artisan optimize:clear
php artisan serve
```

8. Visit `http://127.0.0.1:8000/login`.

## Demo login behavior

The supplied `AuthController` is explicitly a UI-preview/demo controller. It accepts any email and password and stores the logged-in user in the session. Select a portal role to preview the corresponding pages.

- `coop` — Cooperative Manager
- `buyer` — Institutional Buyer
- `admin` — System Admin

The forms and dashboard figures are sample/demo content. Some buttons and form submissions provide front-end demo feedback only. This package does not implement production database persistence, real procurement transactions, payment processing, or real role-based user authentication. Replace the demo authentication and mock actions with your application's actual backend before production use.

## Responsive behavior

The layouts adapt for desktop, tablet and mobile widths. On smaller screens, the left navigation becomes a slide-in menu, dashboard grids stack vertically, forms collapse to one column and wide data tables remain horizontally scrollable.

## Design reference note

The provided reference archive contained PDF exports for each role and the authentication flows. The updated views follow the shared design language and page structures visible in those references. Exact pixel parity can vary with browser rendering, font availability, and the final backend data.
"# AniDirect---Web" 
