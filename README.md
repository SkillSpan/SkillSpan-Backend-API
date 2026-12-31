# SkillSpan API

REST API backend for **SkillSpan** — a platform that connects learners with companies through
skill-based projects, evaluations, and verified professional records.

Built with **Laravel 12** (PHP 8.3) and **MySQL 8**, and shipped as a **Docker** image so the exact
same build runs on a laptop and on a production VPS.

---

## Arabic API responses

Send `Accept-Language: ar` (or a regional variant such as `ar-JO`) for Arabic.
Use `en` to explicitly request English. Without a preference, protected routes
use the signed-in account's locale, while public references default to English.
Cache localized responses by language and account. Honor `Vary` and the ETag
of the selected representation.

- Read translated labels from optional `name_ar`, `title_ar`, `description_ar`,
  `category_ar` and `skill_name_ar` fields. Fall back to the original value.
  The catalog in `lang/ar` covers seeded roles, skills, specializations and
  universities in the 22 Arab countries in the bundled dataset. Role search also accepts Arabic titles.
- Project authors can provide optional `title_ar`, `description_ar`, `objectives_ar`,
  `learning_outcomes_ar` (list), and per-role `title_ar` and `description_ar`.
  Learning resources accept `title_ar` and `prerequisites_ar`. Stored translations
  can accompany the original fields in either locale. Use them for Arabic display only.
- Arabic matching responses may include `reasons_ar`, `explanation_ar` and
  `limiting_factors_ar`. Unknown lines remain in the original language.
- For baseline assessments, display `question_text_ar` and `options_ar[i]`
  when present. **Always submit the original `options[i].value` string** with the
  original question ID. Arabic labels are returned only for matching snapshot
  text and choices. Existing attempts and scoring payloads remain unchanged.
- Read `title_ar` and `body_ar` independently for supported notifications.
  Stored titles, human messages and deduplication keys remain intact.
- Continue using HTTP status, error codes and field names for application
  logic. Localized messages are intended for display. Untranslated messages,
  existing generated reports and authored content may retain their source language.

## Tech Stack

| Layer | Technology |
|---|---|
| Language | PHP 8.3 (CLI image) |
| Framework | Laravel 12 |
| Auth | Laravel Sanctum (bearer tokens) |
| Database | MySQL 8.0 |
| Container | Docker + Docker Compose |
| Docs | OpenAPI / Swagger UI at `/docs` |

---

## Project Structure

```
.
├─ app/                     # application code (controllers, services, models, ...)
├─ bootstrap/               # framework bootstrap + cache
├─ config/                  # configuration files
├─ database/                # migrations, seeders, factories
├─ docs/
│  ├─ screenshots/          # deployment screenshots (Assignment #3)
│  └─ notes.md              # deployment notes and challenges
├─ public/                  # web root
├─ resources/               # views and assets
├─ routes/                  # api.php, web.php, console.php
├─ storage/                 # logs, cache, uploaded files
├─ tests/                   # PHPUnit feature and unit tests
├─ Dockerfile               # production image
├─ docker-compose.yml       # app + MySQL for local / VPS runs
├─ .dockerignore
├─ .gitignore
├─ LICENSE
└─ README.md
```

---

## Requirements

- Docker Engine 20+ (with the Compose plugin) — or Docker Desktop on Windows/macOS
- Git
- No local PHP or MySQL installation is needed; everything runs in containers.

---

## Run Locally

```bash
git clone <repository-url>
cd Back-End

cp .env.example .env
docker compose run --rm --no-deps app php artisan key:generate

docker compose up -d --build
```

The API is then available on **http://localhost:10000**.

Useful commands:

```bash
docker compose ps                  # container status
docker compose logs -f app         # follow application logs
docker compose down                # stop
docker compose down -v             # stop and delete the database volume
```

Health check:

```bash
curl -i http://localhost:10000/up
```

A `401 Unauthorized` JSON response from an API route is expected and proves the stack is running —
those routes require a Sanctum token.

---

## Deploy to a VPS

The steps below assume a fresh **Ubuntu 22.04 / 24.04** server with a public IP.

### 1. Access the server

Connect over SSH (or use the provider's web terminal):

```bash
ssh <user>@<server-ip>
```

### 2. Install Git and Docker

```bash
sudo apt update
sudo apt install -y git docker.io docker-compose-v2
sudo systemctl enable --now docker

git --version
docker --version
```

### 3. Clone the repository

```bash
git clone -b feature/authentication https://github.com/SkillSpan/Back-End.git
cd Back-End
```

### 4. Configure the environment

```bash
cp .env.example .env
nano .env
```

Set at least:



```bash
docker compose run --rm --no-deps app php artisan key:generate
```

> The database password is read from `.env` by `docker-compose.yml`. Keep it out of Git — `.env` is
> already ignored.

### 5. Build and run

```bash
docker compose up -d --build
```

The first build installs Composer dependencies and PHP extensions, so it takes a few minutes.

### 6. Open the port

Allow inbound TCP **10000** in the provider's firewall / security group:

```bash
sudo ufw allow 10000/tcp    # only if ufw is enabled
```

### 7. Verify the deployment

```bash
docker compose ps
docker compose logs --tail=50 app
curl -i http://<server-ip>:10000/up
```

Then open `http://<server-ip>:10000/docs` in a browser.

---

## Production URL

> **TODO:** replace the placeholders below once the deployment is live.




## Deployment Notes

Challenges faced during the VPS deployment and how they were resolved are documented in
[`docs/notes.md`](docs/notes.md).

---

## Arabic frontend contract update

Send `Accept-Language: ar` or `en`. Swagger exposes this header for API operations.
Responses include `Content-Language` and `Vary: Accept-Language`.

Assessment `questions[].options` now contains objects in **both** languages.
This replaces the previous string-array response contract. Update clients to read
the object fields before consuming the new response. The internal frozen bank
and the data-science scoring payload still contain the original strings.

```json
{
  "question_text": "What is Git used for?",
  "question_text_ar": "فيم يُستخدم Git؟",
  "options": [
    {
      "value": "Tracking changes to source code over time",
      "label": "Tracking changes to source code over time",
      "label_ar": "تتبع تغييرات الشيفرة المصدرية بمرور الوقت"
    }
  ]
}
```

The example above shows one choice only. Display `label_ar ?? label` in Arabic,
and `label` in English. Submit the exact `value` as `answer`. Known frozen
translations are included even when the requested language is English. Unknown
or changed snapshots have `label_ar: null` and no `question_text_ar`.
`options_original` retains the original string array for migration.

Career roles expose both `title_ar` and the frontend alias `name_ar` in Arabic.
Skills taxonomy exposes `name_ar` and `category_ar` for known catalog names,
including category names used as taxonomy nodes. Original identifiers stay stable.

Typed recommendations expose optional `title_ar`, `reason_ar` (a string preserving line breaks) and
`limiting_factors_ar`. For empty typed results, `limiting_reasons` and
`next_actions` use known Arabic system templates under `ar`, with corresponding
`limiting_reasons_ar` and `next_actions_ar` arrays. Unknown intelligence-generated
text remains original until the data-science localization handoff is implemented.

The support handoff system message returns an Arabic `body` under `ar`, plus
`body_ar` and `body_original`. Human-authored support messages are preserved.
Stored project/resource translations and notification template translations remain
optional. Missing content translations must fall back to the original text.

Profile/catalog Arabic fields for specializations, universities, skills and career
roles require an Arabic request. Do not reuse an English response as an Arabic
catalog response without refetching. Assessment labels and country `name_ar` are
available in both languages. Stored project/resource content may include translations
in either language when populated, depending on the endpoint.

Recommendation explanations include `skill_name_ar` for known skill names in
`gaps`, `matched_skills` and `unmet_requirements` under Arabic requests. Scalar
`reason_ar` preserves line breaks. Missing career-role descriptions are filled by
`CareerRoleDescriptionSeeder` using the existing catalog readiness template,
without overwriting authored descriptions or changing role activation.

University name translations cover the Arab-country snapshot catalog. Remaining
global university names require curated translation data and retain their original
names. This release does not claim complete global university-name translation.

## License

Released under the [MIT License](LICENSE).
