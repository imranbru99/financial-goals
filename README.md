# Aimoney

Aimoney names a money aim, the amount, the date, and the habit that funds it.

![List of Financial Goals records in Aimoney](docs/screenshots/list.svg)

![New Aims form in Aimoney](docs/screenshots/form.svg)

![Pocket view of Aimoney](docs/screenshots/pocket.svg)

Aimoney is the Financial Goals for a person in Nairobi. The only working list in the admin is **Aims**. Records live in `money_aims`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Aimoney when they need aim written down before the day moves on. Aimoney names a money aim, the amount, the date, and the habit that funds it. The city on the home page is Nairobi because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Aims, and add a row. Each row is one financial goals entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Aimoney screens, not a shared mock. The list shows saved rows. The form shows a new aims entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Aim, Amount, By, Habit that funds it.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Aim | `aim` | string | free value |
| Amount | `amount` | decimal | free value |
| By | `by_date` | date | free value |
| Habit that funds it | `habit` | string | free value |
| On track | `on_track` | bool | free value |

- **Aim** (`aim`) is the string a person fills when they are working in Aimoney. On the Aims screen it is not optional decoration. Example: Aim 1.
- **Amount** (`amount`) is the decimal a person fills when they are working in Aimoney. On the Aims screen it is not optional decoration. Example: 18.50.
- **By** (`by_date`) is the date a person fills when they are working in Aimoney. On the Aims screen it is not optional decoration. Example: 2026-12-02.
- **Habit that funds it** (`habit`) is the string a person fills when they are working in Aimoney. On the Aims screen it is not optional decoration. Example: Habit that funds it 1.
- **On track** (`on_track`) is the bool a person fills when they are working in Aimoney. On the Aims screen it is not optional decoration. Example: yes.

## Three saved records

| Aim | Amount | By | Habit that funds it | On track |
| --- | --- | --- | --- | --- |
| Aim 1 | 18.50 | 2026-12-02 | Habit that funds it 1 | yes |
| Aim 2 | 36.50 | 2026-12-03 | Habit that funds it 2 | no |
| Aim 3 | 54.50 | 2026-12-04 | Habit that funds it 3 | yes |

Read the first row as a real entry a person in Nairobi would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many aims rows exist.
3. Open **Aims**.
4. Create a row. Start with **Aim**.
5. Fill Amount, By, Habit that funds it, On track.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Aimoney does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on financial goals.

## What ships next

- Export the `money_aims` table when a person asks for their own copy.
- Remind Nairobi users the day before a dated **Amount** falls due.
- Let two people share one Aimoney login without overwriting each other's last edit.
- Add a quiet weekly email that lists open aims rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

