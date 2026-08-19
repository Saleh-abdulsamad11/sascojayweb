# Sasco Jay Ltd Website

This Laravel application now serves as the public website for Sasco Jay Ltd, with a modern, responsive layout and content for the main business pages.

## What is included

- A reusable site layout and responsive navigation
- Home, About, Services, Portfolio, Training, Blog, and Contact pages
- A contact form with validation and flash feedback
- Basic feature tests for the public pages and contact flow

## Main files

- [app/Http/Controllers/PageController.php](app/Http/Controllers/PageController.php)
- [resources/views/layouts/app.blade.php](resources/views/layouts/app.blade.php)
- [resources/views/pages](resources/views/pages)
- [routes/web.php](routes/web.php)

## Local development

```bash
php artisan serve
npm install
npm run dev
```

## Testing

```bash
php artisan test
```

## Next steps

- Connect the contact form to email delivery or a CRM workflow
- Add a real blog model and admin CMS
- Expand the portfolio and training sections with dynamic content
