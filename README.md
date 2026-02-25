1) Clone repository

```bash
git clone https://github.com/bukarinevg/house-search-app
cd house-search-app
```

2) Create an environment file

```bash
cp .env.example .env
```

3) Build and start all services

```bash
docker compose up --build -d
```

4) Install dependencies

```bash
docker compose exec home-search-app composer install
```

5) Run database migrations and seed the dataset

```bash
docker compose exec home-search-app php artisan migrate --seed
```

6) Install frontend dependencies and run Vite

```bash
docker compose exec home-search-node npm install
```

```bash
docker compose exec home-search-node npm run dev
```

- API endpoint: GET /api/houses
