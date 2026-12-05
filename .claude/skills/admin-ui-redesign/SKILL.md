---
name: admin-ui-redesign
description: Redesign and improve the Laravel portfolio admin panel UI/UX using Blade, Bootstrap 5 and Vanilla JavaScript while preserving existing backend functionality.
---

# Admin UI Redesign Skill

## Objective

Create a polished, modern, professional admin panel for the K.M. AL-AMIN personal portfolio.

## 1. Design Direction

Use a modern SaaS dashboard aesthetic.

Preferred design:
- Dark navy sidebar.
- Clean white or light-gray content area.
- Professional typography.
- Carefully designed cards.
- Modern tables.
- Consistent form controls.
- Subtle borders and shadows.
- Clean iconography.
- Responsive layouts.

Avoid:
- Excessive glassmorphism.
- Excessive gradients.
- Unnecessary animations.
- Overly rounded components.
- Generic template-like designs.
- Excessive colors.

## 2. Layout

### Sidebar
- Fixed desktop sidebar.
- Collapsible navigation.
- Mobile off-canvas navigation.
- Active navigation indicators.
- Organized navigation groups.
- Icons with consistent sizing.

### Topbar
- Page title.
- Breadcrumbs.
- Search.
- Notifications.
- Visit Website button.
- Profile dropdown.

### Main Content
- Consistent page container.
- Page header with actions.
- Responsive grid system.
- Proper vertical spacing.
- Consistent card layouts.

## 3. Component Standards

Create reusable Blade components where appropriate:

- Admin sidebar.
- Admin topbar.
- Page header.
- Breadcrumb.
- Statistic card.
- Data table.
- Search and filter controls.
- Form fields.
- Alert messages.
- Confirmation modal.
- Empty state.
- Pagination.

Do not create unnecessary abstractions for simple elements.

## 4. Dashboard Standards

The dashboard should contain:

- Total projects.
- Published projects.
- Draft projects.
- Total messages.
- Unread messages.
- Recent projects.
- Recent messages.
- Recent activities.
- Quick actions.

Use actual database information.

Never display fake statistics.

If a feature is not implemented, display an appropriate empty state or clearly mark it as unavailable.

## 5. CRUD Interface Standards

All management pages should have:

- Clear page titles.
- Descriptive action buttons.
- Search.
- Filtering.
- Pagination.
- Consistent tables.
- Appropriate empty states.
- Create and edit forms.
- Validation feedback.
- Success and error notifications.
- Delete confirmation.
- Responsive behavior.

## 6. Technical Requirements

- Use Bootstrap 5.
- Use Vanilla JavaScript.
- Use existing Phosphor Icons.
- Reuse existing CSS and JavaScript architecture.
- Use unique CSS prefixes for admin-specific styles.
- Avoid CSS conflicts with the public website.
- Avoid unnecessary external dependencies.
- Preserve Laravel Blade rendering.
- Keep existing routes and backend logic functional.

## 7. Responsive Requirements

Test:
- Desktop.
- Laptop.
- Tablet.
- Mobile.

Ensure:
- Sidebar works on mobile.
- Tables remain usable.
- Forms fit smaller screens.
- Modals are responsive.
- Navigation is accessible.
- No horizontal overflow.

## 8. Quality Assurance

Before completing a redesign:

1. Check the page visually.
2. Test all interactive elements.
3. Verify existing CRUD operations.
4. Check form validation.
5. Verify navigation.
6. Check browser console errors.
7. Check responsive layouts.
8. Verify that the public website remains unaffected.

Prioritize usability, consistency, maintainability and visual quality.