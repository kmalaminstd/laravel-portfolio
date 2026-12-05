# K.M. AL-AMIN — Portfolio Project

## Project Overview

This is my personal developer portfolio built with Laravel. I want to maintain and improve it as a professional portfolio website and personal Portfolio CMS.

## Technology Stack

- Backend: Laravel 12
- Language: PHP
- Frontend: Laravel Blade
- CSS Framework: Bootstrap 5
- JavaScript: Vanilla JavaScript
- Database: MySQL
- Icons: Phosphor Icons
- Charts: Chart.js
- Rich Text Editor: Jodit

Preserve the existing technology stack.

Do not migrate to React, Vue, Inertia or Tailwind CSS.

## Architecture Rules

1. Follow Laravel MVC architecture.
2. Use reusable Blade components.
3. Keep controllers clean and maintainable.
4. Use Eloquent relationships.
5. Follow Laravel naming conventions.
6. Use named routes.
7. Use proper request validation.
8. Protect all administrative routes.
9. Avoid unnecessary dependencies.
10. Keep public-facing and administrative functionality properly separated.

## UI/UX Standards

The admin panel should follow a modern SaaS dashboard design.

Design preferences:
- Clean and professional.
- Light main content area.
- Dark sidebar.
- Consistent typography.
- Professional spacing.
- Subtle shadows.
- Consistent border radius.
- Responsive layouts.
- Accessible color contrast.
- Smooth interactions.

Avoid excessive glassmorphism, gradients and animations.

Use Bootstrap 5 effectively.

## Development Rules

- Inspect existing code before modifying it.
- Never assume functionality exists.
- Preserve existing working features.
- Never delete existing routes without permission.
- Never delete database tables without permission.
- Never introduce fake data.
- Never modify the public website unnecessarily.
- Do not rewrite working business logic just to improve UI.
- Avoid unrelated code modifications.

## Security

- Keep CSRF protection.
- Validate all incoming data.
- Validate file uploads.
- Use authorization checks.
- Prevent mass assignment vulnerabilities.
- Escape dynamic content.
- Never expose credentials or environment variables.

## Development Workflow

For every major task:

1. Analyze the existing implementation.
2. Identify relevant files.
3. Create an implementation plan.
4. Explain potential risks.
5. Implement incrementally.
6. Test the changes.
7. Report modified files.
8. Report incomplete functionality.

Ask for permission before destructive operations or major architecture changes.

## Current Development Plan

Phase 1: Admin Panel UI/UX Redesign.

Phase 2: Backend Expansion and Portfolio CMS Features.

Complete and test Phase 1 before starting Phase 2.