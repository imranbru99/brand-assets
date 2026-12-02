# Brandbox

Brandbox lists an asset, the format, where the file lives, and if it is current.

![List of Brand Assets records in Brandbox](docs/screenshots/list.svg)

![New Brand form in Brandbox](docs/screenshots/form.svg)

![Pocket view of Brandbox](docs/screenshots/pocket.svg)

Brandbox is the Brand Assets for a person in Lisbon. The only working list in the admin is **Brand**. Records live in `brand_assets`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Brandbox when they need asset written down before the day moves on. Brandbox lists an asset, the format, where the file lives, and if it is current. The city on the home page is Lisbon because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Brand, and add a row. Each row is one brand assets entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Brandbox screens, not a shared mock. The list shows saved rows. The form shows a new brand entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Asset, Format, Where, Current.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Asset | `asset` | string | free value |
| Format | `format` | string | free value |
| Where | `path` | string | free value |
| Current | `current` | bool | free value |

- **Asset** (`asset`) is the string a person fills when they are working in Brandbox. On the Brand screen it is not optional decoration. Example: Asset 1.
- **Format** (`format`) is the string a person fills when they are working in Brandbox. On the Brand screen it is not optional decoration. Example: Format 1.
- **Where** (`path`) is the string a person fills when they are working in Brandbox. On the Brand screen it is not optional decoration. Example: Where 1.
- **Current** (`current`) is the bool a person fills when they are working in Brandbox. On the Brand screen it is not optional decoration. Example: yes.

## Sample entries

| Asset | Format | Where | Current |
| --- | --- | --- | --- |
| Asset 1 | Format 1 | Where 1 | yes |
| Asset 2 | Format 2 | Where 2 | no |
| Asset 3 | Format 3 | Where 3 | yes |

Read the first row as a real entry a person in Lisbon would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many brand rows exist.
3. Open **Brand**.
4. Create a row. Start with **Asset**.
5. Fill Format, Where, Current.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Brandbox does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on brand assets.

## Later

- Export the `brand_assets` table when a person asks for their own copy.
- Remind Lisbon users the day before a dated **Format** falls due.
- Let two people share one Brandbox login without overwriting each other's last edit.
- Add a quiet weekly email that lists open brand rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

