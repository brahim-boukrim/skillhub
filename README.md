# SkillHub

SkillHub is a PHP/MySQL application for managing a training catalogue. It provides a home/catalogue page and separate PHP pages for adding, editing, deleting, and managing formations.

## Technologies

- PHP 8.4 with Apache
- MySQL 8.0
- PDO MySQL and MySQLi PHP extensions
- Tailwind CSS via CDN
- Docker and Docker Compose

## Project structure

```text
skillhub/
├── src/
│   ├── add.php
│   ├── ajouter.php
│   ├── dashboard.php
│   ├── db.php
│   ├── edit.php
│   ├── index.php
│   ├── modifier.php
│   └── supprimer.php
├── .dockerignore
├── .env
├── .env.example
├── .gitignore
├── compose.yaml
├── Dockerfile
├── README.md
├── schema.sql
└── seed.sql
```

### Main files

- `src/index.php` — main catalogue page.
- `src/db.php` — central database connection.
- `src/add.php` and `src/ajouter.php` — add-formation interface and processing.
- `src/edit.php` and `src/modifier.php` — edit-formation interface and processing.
- `src/supprimer.php` — formation deletion endpoint.
- `src/dashboard.php` — management/dashboard page.
- `schema.sql` — database and table definitions.
- `seed.sql` — initial data.
- `compose.yaml` — Docker services and port mappings.
- `Dockerfile` — PHP 8.4 Apache image with database extensions.

## Requirements

Install Docker Desktop (or Docker Engine with the Compose plugin) and make sure Docker is running.

## Environment configuration

Create your local `.env` file from `.env.example` and set the database password and ports. The Compose configuration uses these variables:

```env
MYSQL_DATABASE=skillhub_db
MYSQL_ROOT_PASSWORD=change_this_password
MYSQL_PORT=3307
PHPMYADMIN_PORT=8081
PHP_PORT=8000
```

Use your own secure password for `MYSQL_ROOT_PASSWORD`. Do not commit `.env` or share its password. Keep `.env.example` free of real credentials.

## Start the project

Run these commands from the project root (the directory containing `compose.yaml`):

```bash
docker compose up --build -d
```

Check that the containers are running:

```bash
docker compose ps
```

View logs if a service does not start correctly:

```bash
docker compose logs
```

Open the application and database administration page:

- SkillHub: <http://localhost:8000>
- phpMyAdmin: <http://localhost:8081>
- MySQL from your host machine: `127.0.0.1:3307`

Inside Docker, the PHP application should connect to MySQL using the Compose service hostname `mysql` and the MySQL container port `3306`, not `localhost:3307`.

## Create and populate the database

1. Open phpMyAdmin at <http://localhost:8081>.
2. Log in with the MySQL credentials configured in `.env`.
3. Import `schema.sql` first.
4. Import `seed.sql` after the tables have been created.

The database contains three main tables:

- `categories` — available training categories.
- `formateurs` — trainer names and unique email addresses.
- `formations` — formation details, linked to a category and a trainer.

### Important schema check

Because `formations` references `categories(id)`, its category column must be `categorie_id INT NOT NULL`. Do not keep `categorie ENUM(...)` at the same time as a foreign key to `categorie_id`. The intended relationship is:

```sql
categorie_id INT NOT NULL,
FOREIGN KEY (categorie_id) REFERENCES categories(id)
```

If the current `schema.sql` still declares `categorie ENUM(...)` but also references `categorie_id`, fix that mismatch before importing the file; otherwise MySQL will report that `categorie_id` does not exist.

## Stop the project

Stop and remove the containers while keeping the named database volume:

```bash
docker compose down
```

To also delete the MySQL data volume and all database data, use the following command only when you intentionally want to reset the database:

```bash
docker compose down -v
```

## Notes

- Run Docker Compose commands from the project root.
- The `src` directory is mounted into Apache's web root (`/var/www/html`) by the Compose configuration, so PHP application files belong inside `src/`.
- Keep database credentials in `.env`; do not put them directly in public PHP files or commit them to Git.
