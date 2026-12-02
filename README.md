# Timeline

Timeline is a bar: the name, the start, the end, and whether it slipped.

![List of Project Timeline records in Timeline](docs/screenshots/list.svg)

![New Timeline form in Timeline](docs/screenshots/form.svg)

![Pocket view of Timeline](docs/screenshots/pocket.svg)

Timeline is the Project Timeline for a person in Auckland. The only working list in the admin is **Timeline**. Records live in `timeline_bars`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Timeline when they need bar written down before the day moves on. Timeline is a bar: the name, the start, the end, and whether it slipped. The city on the home page is Auckland because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Timeline, and add a row. Each row is one project timeline entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Timeline screens, not a shared mock. The list shows saved rows. The form shows a new timeline entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Bar, Start, End, Slipped.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Bar | `name` | string | free value |
| Start | `start_on` | date | free value |
| End | `end_on` | date | free value |
| Slipped | `slipped` | bool | free value |

- **Bar** (`name`) is the string a person fills when they are working in Timeline. On the Timeline screen it is not optional decoration. Example: Bar 1.
- **Start** (`start_on`) is the date a person fills when they are working in Timeline. On the Timeline screen it is not optional decoration. Example: 2026-12-02.
- **End** (`end_on`) is the date a person fills when they are working in Timeline. On the Timeline screen it is not optional decoration. Example: 2026-12-02.
- **Slipped** (`slipped`) is the bool a person fills when they are working in Timeline. On the Timeline screen it is not optional decoration. Example: yes.

## Three saved records

| Bar | Start | End | Slipped |
| --- | --- | --- | --- |
| Bar 1 | 2026-12-02 | 2026-12-02 | yes |
| Bar 2 | 2026-12-03 | 2026-12-03 | no |
| Bar 3 | 2026-12-04 | 2026-12-04 | yes |

Read the first row as a real entry a person in Auckland would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## What you do after sign-in

1. Open `/admin` and sign in.
2. The dashboard counts how many timeline rows exist.
3. Open **Timeline**.
4. Create a row. Start with **Bar**.
5. Fill Start, End, Slipped.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Timeline does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on project timeline.

## What ships next

- Export the `timeline_bars` table when a person asks for their own copy.
- Remind Auckland users the day before a dated **Start** falls due.
- Let two people share one Timeline login without overwriting each other's last edit.
- Add a quiet weekly email that lists open timeline rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

