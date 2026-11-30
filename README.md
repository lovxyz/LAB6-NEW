# Product Management System

React frontend with an authenticated PHP/LavaLust-style API and Aiven MySQL.

## Demo login
- Username: `admin`
- Password: `admin123`

Override with `DEMO_USERNAME` and `DEMO_PASSWORD` environment variables.

## Local setup

### Database
Run `database/schema.sql` in MySQL or Aiven.

### API
Copy values from `api/.env.example` into environment variables. Locally:

```powershell
cd api
php -S localhost:8080 index.php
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
1. Create an Aiven MySQL service and execute `database/schema.sql`.
2. Deploy `api` with `api/Dockerfile` or use `render.yaml`.
3. Configure MySQL variables, `JWT_SECRET`, demo credentials, and `FRONTEND_URL` in Render.
4. Deploy `frontend` as a static site and set `VITE_API_URL` to the Render API URL.
5. Never commit `.env`, database passwords, or private SSL files.
