# MarathonHub Starter

This starter scaffolds a real-time fundraising dashboard for Indiana University Dance Marathon (IUDM) with a lightweight Node/Express API and a React + Vite front end.

## Project Layout
- `backend/` – Express API with WebSocket (Socket.IO) support, mock data, and endpoints for auth, donations, leaderboards, push-days, goals, and notifications.
- `frontend/` – React dashboard using IU Crimson and Cream palette. Includes landing page, donation flow, search, leaderboards, and role-based dashboards.
- `public_html/` – Legacy PHP prototype preserved for reference.

## Getting Started

### Prerequisites
- Node.js 18+

### Backend
```bash
cd backend
npm install
npm run dev
```
The API runs on `http://localhost:4000` and emits real-time donation events on Socket.IO.

### Frontend
```bash
cd frontend
npm install
npm run dev
```
Open the dev server (default `http://localhost:5173`) and interact with the mock dashboards.

### Verification
- Build the frontend bundle to ensure assets compile:
  ```bash
  cd frontend
  npm install
  npm run build
  ```
- Smoke-test the API locally in another shell:
  ```bash
  cd backend
  npm install
  npm run start
  ```
- Visit the landing page, dashboards, and donation flow to validate mock data and Socket.IO updates end-to-end.

## Key Demo Flows
- **Role-based auth:** POST to `/api/auth/login` or `/api/auth/register` (mock token).
- **Donations:** POST to `/api/donations` or use the donation page to trigger live feed updates.
- **Search:** `/api/fundraisers?query=` powers the search page.
- **Leaderboards:** `/api/leaderboard?type=teams|individuals` drive team/individual toggles.
- **Dashboards:** `/api/dashboards/member/:id` and `/api/dashboards/exec` return role-specific summaries.
- **Push Days & Notifications:** `/api/push-days` and `/api/notifications` expose planning and messaging data.

## Notes
- Mock data lives in `backend/src/dataStore.js` and auto-generates periodic demo donations.
- Socket.IO sends `donation:seed` on connect and `donation:new` on every donation.
- Adjust the UI theme via `frontend/src/index.css` to fit the IU Crimson (#990000) and Cream palette.

## Future Enhancements
- Replace mock auth with OAuth/SAML or a Supabase/Firebase backend.
- Persist data using Postgres or Supabase, and wire goals/push-days to real tables.
- Add charting (e.g., Recharts) for goal trends and hourly analytics.
