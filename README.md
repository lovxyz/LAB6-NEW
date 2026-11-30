# Product Management System

React frontend with an authenticated PHP/LavaLust-style API and Aiven MySQL.

## Demo login
Create the demo administrator through `DEMO_ADMIN_USERNAME` and `DEMO_ADMIN_PASSWORD` in the backend environment. Do not commit these credentials.

## Local setup

### Database
Run `database/schema.sql` in MySQL or Aiven. The migrations will create the application tables on API startup.

### API
Copy values from `api/.env.example` into a local `api/.env` file and set real database and secret values. Locally:

```powershell
cd api
php -S localhost:8080 public/index.php
```

### Frontend

```powershell
cd frontend
copy .env.example .env
npm install
npm run dev
```
Set `VITE_API_URL=http://localhost:8080/api` locally.

## API endpoints

| Method | Endpoint | Authentication |
|---|---|---|
| POST | `/api/auth/login` | No |
| GET | `/api/products` | Yes |
| POST | `/api/products` | Yes |
| PUT/PATCH | `/api/products/{id}` | Yes |
| DELETE | `/api/products/{id}` | Yes |

Send `Authorization: Bearer <token>` for protected requests.

## Deployment
1. Create an external MySQL service such as Aiven or use the database credentials you already provisioned.
2. Execute the required migrations through the API startup command; the Docker container runs `php lava migration run` before Apache starts.
3. Deploy the API from the repository root with `api/Dockerfile` and the root `render.yaml`.
4. Set all database variables, `JWT_SECRET`, `REFRESH_TOKEN_KEY`, `APP_KEY`, demo credentials, and `FRONTEND_URL` in Render.
5. Deploy the frontend as a static site and set `VITE_API_URL` to the public API URL ending in `/api`.
6. Never commit `.env`, database passwords, private keys, or private SSL files.
