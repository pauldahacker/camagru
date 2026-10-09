# Summary

**Camagru is part of 42's Advanced Curriculum.**

The PDF of the original subject is attached.

The goal is to create a small web application (Instagram 2012-style) allowing basic photo and video editing using webcam and some predefined images.

**Stack: PHP 8 (FPM), nginx, PostgreSQL, vanilla JS.**

## Requirements
- Docker + Docker Compose v2
  
## Setup
```
git clone <repository-url>
cd camagru
cp .env.example .env   # fill in the values
```

| env Variable | Description |
|---|---|
| `BASE_URL` | Public URL of the app, e.g. `http://localhost:8080` |
| `DB_NAME`, `DB_USER`, `DB_PASS` | PostgreSQL credentials (any values) |
| `SMTP_HOST`, `SMTP_PORT`, `SMTP_USER`, `SMTP_PASS`, `SMTP_FROM` | SMTP server for verification / recovery emails |

## Run
```
docker compose up --build -d
```
Open http://localhost:8080

## Stop
```
docker compose down
```

## Reset (deletes all users, posts and uploads)
```
docker compose down -v
```

# References:

Docker recap:
  - nginx + PHP:8-FPM https://marc.it/dockerize-application-with-nginx-and-php8
  - Dockerfile recap: https://docs.docker.com/reference/dockerfile/
  - Docker-compose + Networks recap: https://docs.docker.com/compose/how-tos/networking/
  - Very good youtube Playlist: https://www.youtube.com/playlist?list=PLQH1-k79HB396mS8xRQ5gih5iqkQw-4aV

PHP:
  - Amazing PHP tutorial (with database connection): https://laracasts.com/series/php-for-beginners
  - Send email verification: https://medium.com/@wwwebadvisor/implementing-user-registration-with-email-verification-in-php-c4635f3e139c
  - Session start and end: https://codeswithpankaj.com/php-session-tutorial-with-login-and-logout-example/
  - PHP json_decode(): https://www.php.net/manual/en/function.json-decode.php
  - PHP json_encode(): https://www.php.net/manual/en/function.json-encode.php
  - PHP reading raw request body: https://www.php.net/manual/en/wrappers.php.php#wrappers.php.input

PostgreSQL:
  - Connect to database: https://hasura.io/blog/top-psql-commands-and-flags-you-need-to-know-postgresql
  - PDO driver: https://www.php.net/manual/en/ref.pdo-pgsql.php
  - Useful commands: https://blog.eamonncottrell.com/a-list-of-postgresql-commands-for-beginners
  - auto-increment: https://www.tutorialspoint.com/postgresql/postgresql_using_autoincrement.htm

MVC:
  - https://requiremind.github.io/a-most-simple-php-mvc-beginners-tutorial/

Other useful guides:

  - MDN Fetch API: https://developer.mozilla.org/en-US/docs/Web/API/Fetch_API
  - MDN Using Fetch: https://developer.mozilla.org/en-US/docs/Web/API/Fetch_API/Using_Fetch
  - MDN Response.json(): https://developer.mozilla.org/en-US/docs/Web/API/Response/json
