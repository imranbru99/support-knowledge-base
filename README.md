# Helpwiki

Helpwiki is an article for customers: the title, the body, and the product it covers.

![List of Knowledge Base records in Helpwiki](docs/screenshots/list.svg)

![New Articles form in Helpwiki](docs/screenshots/form.svg)

![Pocket view of Helpwiki](docs/screenshots/pocket.svg)

Helpwiki is the Knowledge Base for a person in Accra. The only working list in the admin is **Articles**. Records live in `help_articles`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Helpwiki when they need title written down before the day moves on. Helpwiki is an article for customers: the title, the body, and the product it covers. The city on the home page is Accra because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Articles, and add a row. Each row is one knowledge base entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Helpwiki screens, not a shared mock. The list shows saved rows. The form shows a new articles entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Title, Body, Product, Published.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Title | `title` | string | free value |
| Body | `body` | text | free value |
| Product | `product` | string | free value |
| Published | `published` | bool | free value |

- **Title** (`title`) is the string a person fills when they are working in Helpwiki. On the Articles screen it is not optional decoration. Example: Title 1.
- **Body** (`body`) is the text a person fills when they are working in Helpwiki. On the Articles screen it is not optional decoration. Example: Notes for body on record 1..
- **Product** (`product`) is the string a person fills when they are working in Helpwiki. On the Articles screen it is not optional decoration. Example: Product 1.
- **Published** (`published`) is the bool a person fills when they are working in Helpwiki. On the Articles screen it is not optional decoration. Example: yes.

## Sample entries

| Title | Body | Product | Published |
| --- | --- | --- | --- |
| Title 1 | Notes for body on record 1. | Product 1 | yes |
| Title 2 | Notes for body on record 2. | Product 2 | no |
| Title 3 | Notes for body on record 3. | Product 3 | yes |

Read the first row as a real entry a person in Accra would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many articles rows exist.
3. Open **Articles**.
4. Create a row. Start with **Title**.
5. Fill Body, Product, Published.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Helpwiki does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on knowledge base.

## Later

- Export the `help_articles` table when a person asks for their own copy.
- Remind Accra users the day before a dated **Body** falls due.
- Let two people share one Helpwiki login without overwriting each other's last edit.
- Add a quiet weekly email that lists open articles rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

