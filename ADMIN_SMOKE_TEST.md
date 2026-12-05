# Admin Panel Smoke-Test Checklist

Run after deploy / `php artisan migrate`.

## Setup
- [ ] `composer install`
- [ ] `php artisan migrate` (adds `contacts.is_read`)
- [ ] `php artisan storage:link`
- [ ] Log in as admin (`role = admin`)

## Layout
- [ ] Desktop: dark sidebar + light content
- [ ] Mobile: hamburger opens sidebar; overlay closes it
- [ ] Topbar title/breadcrumbs change per page
- [ ] Visit Website + Logout work

## Dashboard
- [ ] Stat counts match DB (projects published/draft, messages, categories, tech)
- [ ] Recent projects / messages list real rows or empty states
- [ ] Quick actions navigate correctly

## Projects
- [ ] List shows pagination
- [ ] Filter by search, status, category (and Clear)
- [ ] Create via modal saves and appears in list
- [ ] Edit: update fields, featured image, gallery upload/delete
- [ ] Features / process steps / challenges add & delete
- [ ] Delete project with confirm

## Categories & Tech Stack
- [ ] Create, edit, delete category
- [ ] Create, edit, delete tech stack (icon preview)

## Messages
- [ ] List loads contacts
- [ ] Filter unread/read + search
- [ ] Mark read / unread / mark all read
- [ ] Delete message
- [ ] Sidebar badge shows unread count

## Settings
- [ ] General: save email, social links, image, resume
- [ ] SEO: save meta fields (and OG image if used)

## Public site
- [ ] Homepage and project pages still load
- [ ] Contact form still submits
