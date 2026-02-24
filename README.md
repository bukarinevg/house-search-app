1) Clone repository

```bash
git clone https://github.com/bukarinevg/
cd 
```

2) Create an environment file

```bash
cp .env.use.this .env
```

3) Build and start all services

```bash
docker compose up --build -d
```

4) Install dependencies

```bash
docker compose exec home-search-app composer install
```

5) Run database migrations

```bash
docker compose exec home-search-app php artisan migrate
```

