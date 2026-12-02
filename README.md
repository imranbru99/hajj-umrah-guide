# Manasik

Manasik lists one rite of Hajj or Umrah, the day it belongs to, and whether your group has completed it.

![List in Manasik](docs/screenshots/list.svg)

![Form in Manasik](docs/screenshots/form.svg)

![Pocket view of Manasik](docs/screenshots/pocket.svg)

Manasik is a Islam desk for **Hajj and Umrah Guide**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Manasik** and **Households**.

## December 2026

3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.

In Manasik, that week is not a banner. You open **Manasik** and write **Rite** while the date is still true. Manasik lists one rite of Hajj or Umrah, the day it belongs to, and whether your group has completed it.

## How it looks

The three pictures are this product. The list shows saved manasik rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Columns

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Rite | `rite_name` | string | written by the steward |
| Journey | `journey` | select | umrah, hajj_tamattu, hajj_qiran, hajj_ifrad |
| Day of the rite | `rite_day` | string | written by the steward |
| Completed | `done_on` | date | written by the steward |
| Completed | `completed` | bool | written by the steward |
| Group | `group_name` | string | written by the steward |
| Group note | `coach_note` | text | written by the steward |

**Rite.** On the Manasik form this is the string a steward fills for Manasik. A saved example from the seeder looks like: Rite 1.

**Journey.** On the Manasik form this is the select a steward fills for Manasik. A saved example from the seeder looks like: umrah.

**Day of the rite.** On the Manasik form this is the string a steward fills for Manasik. A saved example from the seeder looks like: Day of the rite 1.

**Completed.** On the Manasik form this is the date a steward fills for Manasik. A saved example from the seeder looks like: 2026-12-02.

**Completed.** On the Manasik form this is the bool a steward fills for Manasik. A saved example from the seeder looks like: yes.

**Group.** On the Manasik form this is the string a steward fills for Manasik. A saved example from the seeder looks like: Group 1.

**Group note.** On the Manasik form this is the text a steward fills for Manasik. A saved example from the seeder looks like: Notes for group note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## A worked example

| Rite | Journey | Day of the rite | Completed | Completed | Group | Group note |
| --- | --- | --- | --- | --- | --- | --- |
| Rite 1 | umrah | Day of the rite 1 | 2026-12-02 | yes | Group 1 | Notes for group note on record 1. |
| Rite 2 | hajj tamattu | Day of the rite 2 | 2026-12-03 | no | Group 2 | Notes for group note on record 2. |
| Rite 3 | hajj qiran | Day of the rite 3 | 2026-12-04 | yes | Group 3 | Notes for group note on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## Households

**Households** keeps the people around the practice: name, role, masjid, a way to reach them, whether they are active, and a short note. Roles for this faith are household, imam, teacher, student, guest. A record in Manasik can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Daily use

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts manasik rows and households.
3. Open **Manasik**. Edit a seeded row or create one.
4. Fill Rite, Journey, Day of the rite, Completed, Completed, Group, Group note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Boundaries

Moon sighting can move Ramadan, Shawwal, and Dhul Hijjah by a day. Calculation methods for salah differ by city. This desk stores the method and the time you used. It does not issue a fatwa.

Manasik does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Next

- Export `rite_steps` when a household asks for its own copy.
- Remind stewards the day before a dated **Journey** falls due.
- Let two people edit the same Manasik row without overwriting each other’s last note.
- Keep a weekly digest that lists open manasik rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

