References (WIP)

Docker recap:
  - nginx + PHP:8-FPM https://marc.it/dockerize-application-with-nginx-and-php8
  - Dockerfile recap: https://docs.docker.com/reference/dockerfile/
  - Docker-compose + Networks recap: https://docs.docker.com/compose/how-tos/networking/
  - Very good youtube Playlist: https://www.youtube.com/playlist?list=PLQH1-k79HB396mS8xRQ5gih5iqkQw-4aV

PHP:
  - Amazing PHP tutorial (with database connection): https://laracasts.com/series/php-for-beginners
  - Send email verification: https://medium.com/@wwwebadvisor/implementing-user-registration-with-email-verification-in-php-c4635f3e139c
  - Session start and end: https://codeswithpankaj.com/php-session-tutorial-with-login-and-logout-example/

PostgreSQL:
  - Connect to database: https://hasura.io/blog/top-psql-commands-and-flags-you-need-to-know-postgresql
  - PDO driver: https://www.php.net/manual/en/ref.pdo-pgsql.php
  - Useful commands: https://blog.eamonncottrell.com/a-list-of-postgresql-commands-for-beginners
  - auto-increment: https://www.tutorialspoint.com/postgresql/postgresql_using_autoincrement.htm

MVC:
  - https://requiremind.github.io/a-most-simple-php-mvc-beginners-tutorial/


NEXT STEP: LIKES AND COMMENTS:

--> send JSON from the browser with fetch(...)
--> read it in PHP with json_decode()
--> respond with header(...) and echo json_encode([...])
The closest existing example is the JSON payload in create.js, and the route/controller wiring starts in routes.php and post.php

Useful guides for this:

MDN Fetch API: https://developer.mozilla.org/en-US/docs/Web/API/Fetch_API
MDN Using Fetch: https://developer.mozilla.org/en-US/docs/Web/API/Fetch_API/Using_Fetch
MDN Response.json(): https://developer.mozilla.org/en-US/docs/Web/API/Response/json
PHP json_decode(): https://www.php.net/manual/en/function.json-decode.php
PHP json_encode(): https://www.php.net/manual/en/function.json-encode.php
PHP reading raw request body: https://www.php.net/manual/en/wrappers.php.php#wrappers.php.input
A good implementation shape for likes/comments is:

POST /post/like with { postId, action }
POST /post/comment with { postId, content }
return { success: true, liked: true, likeCount: 12 } or { success: false, error: "..." }
