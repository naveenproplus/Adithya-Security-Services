# Adithya Security — Agent Mobile App

Flutter mobile app for Adithya Security agents to manage attendance (with shift) for their assigned security employees.

## Tech Stack

- **Flutter** (latest stable)
- **Dio** for HTTP client
- **flutter_secure_storage** for token storage
- **provider** or **riverpod** for state management

## API Base URL

```
http://<your-server>/api/v1/agent
```

See **[API.md](API.md)** for the full contract (v1.4+ — no overtime endpoints).

## Authentication

All requests (except `/login`) require a Bearer token header:
```
Authorization: Bearer <token>
```

## API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| `POST` | `/login` | Login with mobile + password → returns `token` |
| `POST` | `/logout` | Revoke current token |
| `GET`  | `/dashboard` | Agent dashboard stats for today |
| `GET`  | `/employees` | List assigned active employees |
| `GET`  | `/employees/{id}` | Employee detail + attendance history |
| `POST` | `/employees/{id}/attendance` | Mark Present/Absent + shift |
| `PUT`  | `/employees/{id}/attendance/{date}` | Edit attendance for a date |
| `GET`  | `/tickets` | List support tickets |
| `POST` | `/tickets` | Create support ticket |
| `GET`  | `/tickets/{id}` | Ticket detail |
| `POST` | `/tickets/{id}/messages` | Reply on ticket |

## Login Request/Response

**Test credentials (from `AgentSeeder`):**

| Mobile | Password |
|--------|----------|
| `9000000001` | `agent@123` |
| `9000000002` | `agent@123` |
| `9000000003` | `agent@123` |

**POST /api/v1/agent/login**

```json
{
  "mobile": "9000000001",
  "password": "agent@123"
}
```

## Attendance Request

**POST /api/v1/agent/employees/{id}/attendance**

```json
{
  "date": "2026-07-29",
  "status": "present",
  "shift": "day"
}
```

`shift` is required when `status` is `present`. Values: `day`, `night`, `both`.
`daily_salary` is pay **per shift** (`both` = 2×).

## Screens

1. **Login**
2. **Dashboard**
3. **Employee List**
4. **Employee Detail** — mark attendance (with shift)
5. **Support Tickets**

## Project Structure

```
lib/
  config/
  models/
    employee.dart
  screens/
    login_screen.dart
    employee_list_screen.dart
    employee_detail_screen.dart
    attendance_screen.dart
  services/
    api_service.dart
    auth_service.dart
```
