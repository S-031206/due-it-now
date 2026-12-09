# Due It Now

**Plan. Organize. Achieve.**

Due It Now is a mobile-first academic planner for students. It keeps assignments, deadlines, and exams in one place, with priorities, a calendar view, and automatic deadline reminders.

## Features

- **Accounts**: sign up, log in, and log out, with hashed passwords and session-based auth
- **Dashboard**: greeting, Total / Pending / Completed counts, a this-week strip, the next 3 upcoming deadlines, and a progress ring
- **Task management**: add, edit, delete, and tick off tasks (title, subject, description, due date, priority)
- **Subjects**: type a subject while adding a task; existing subjects are suggested and new ones are created automatically
- **Search and filter**: search tasks by title or subject and filter by priority (High / Medium / Low)
- **Calendar**: monthly grid with dots on days that have tasks, plus the task list for the selected day
- **Completed list**: finished tasks, with the option to mark them pending again
- **Notifications**: a reminder is scheduled for 8:00 AM the day before each due date (or immediately if that time has already passed), with mark-as-read and mark-all-as-read
- **Profile, Settings, About Us** pages

## Tech Stack

- PHP 7.4+ (uses `[$a, $b] = ...` destructuring and PDO)
- MySQL / MariaDB (accessed through PDO prepared statements)
- HTML and CSS, with [Remix Icon](https://remixicon.com/) (`ri-*`) icons

## Project Structure

```
.
├── auth.php            # Shared helpers: session, DB, require_login(), e(), flash(), due_label(), etc.
├── configu.php         # Database connection (PDO)
├── datab.sql           # Database schema
├── landingpage.php     # Public landing page
├── register.php        # Sign up
├── login.php           # Log in
├── logout.php          # Log out
├── dashboard.php       # Home / overview
├── tasks.php           # Pending tasks + toggle/delete actions
├── add_task.php        # Add / edit a task (?edit=ID)
├── completed.php       # Completed tasks
├── calendar.php        # Monthly calendar (?month=YYYY-MM&date=YYYY-MM-DD)
├── notifications.php   # Deadline reminders
├── profile.php         # User profile
├── settings.php        # Settings menu
├── about.php           # Mission, vision, team
├── partials/           # head.php, header.php, footer.php (layout)
└── assetsproj/         # Images, e.g. logoDIN.png and dashboard previews
```

> `partials/` and `assetsproj/` are referenced by the pages and must be present for the app to render.

## Database

Four tables, defined in `datab.sql`:

| Table | Purpose |
|---|---|
| `users` | Student accounts (name, email, password hash) |
| `subjects` | Subjects, each owned by one user |
| `tasks` | Tasks owned by a user, optionally linked to a subject; status is `Pending` or `Completed` |
| `notifications` | Scheduled reminders linked to a task and a user |

## Getting Started

### Requirements

- PHP 7.4 or newer
- MySQL or MariaDB
- A local server stack such as XAMPP, WAMP, or MAMP (or PHP's built-in server)

### Installation

1. **Clone or copy** the project into your web root (for XAMPP, `htdocs/due-it-now`).

2. **Create the database** by importing the schema:
   ```bash
   mysql -u root -p < datab.sql
   ```
   Or paste the contents of `datab.sql` into phpMyAdmin's SQL tab.

3. **Configure the connection** in `configu.php`:
   ```php
   $servername = "127.0.0.1";
   $username   = "root";
   $password   = "";
   $dbname     = "due_it_now";
   ```

4. **Run the app.** With a local stack, open `http://localhost/due-it-now/landingpage.php`. Or use PHP's built-in server:
   ```bash
   php -S localhost:8000
   ```
   then visit `http://localhost:8000/landingpage.php`.

5. **Sign up** for an account and start adding tasks.

## How It Works

- **Auth**: every protected page starts with `require 'auth.php'; require_login();`, which redirects visitors who aren't logged in to `login.php`.
- **Output safety**: user-supplied text is escaped with `e()` (`htmlspecialchars`), and all queries use prepared statements.
- **Ownership checks**: every task and notification query is scoped by `user_id`, so users only see and modify their own data.
- **Flash messages**: `flash('Message')` stores a one-time notice, and `flash()` prints it on the next page.
- **Safe redirects**: `safe_back()` limits post-action redirects to `dashboard.php`, `tasks.php`, and `completed.php`.
- **Reminders**: `schedule_notification()` creates the reminder when a task is added. When a task is edited, unread reminders are cleared and rescheduled if the task is still pending.
- **Error display**: PHP errors are shown only on `localhost` / `127.0.0.1` and logged elsewhere.

## Security Notes

Before deploying outside a local environment:

- Replace the default `root` / empty-password database credentials in `configu.php` with a dedicated MySQL user.
- Serve the site over HTTPS.
- Consider adding CSRF tokens to the POST forms.

## Roadmap

- Password reset (the "Forgot Password?" link currently shows a placeholder message)
- Editable profile and language settings
- Email or push delivery for reminders

## Team

- Ejercito, Jacob Joseph C.
- Lewis, Xavier G.
- Madrid, Ichiro Donn L.
- Sison, Sweet Rhizzawelle M.
