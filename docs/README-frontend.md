# LittleShield — Front-end structure
Run with a local server (XAMPP `htdocs` or VS Code Live Server). Components load with fetch(), which does not work from file://.

- `index.html, about.html, vaccines.html, hospitals.html, login.html, signup.html` — public pages
- `pages/parent/` dashboard, children, vaccination-dates, book-hospital, my-requests, reports, profile
- `pages/hospital/` dashboard, appointments, profile
- `pages/admin/` dashboard, children, schedule, reports, vaccines, requests, bookings, hospitals
- `components/` navbar, footer, dash-topbar, sidebar-parent/hospital/admin, confirm-modal. Use: `<div data-include="navbar"></div>`
- Forms use method="post" action="". Remove `data-demo` from a form to let it submit to your backend.
- Sample table rows are placeholders; replace them with your own loops.
