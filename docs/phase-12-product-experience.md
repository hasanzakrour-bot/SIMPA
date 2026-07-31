# Phase 12 — Product Experience and Mobile Foundation

## Scope

- Public information architecture: Home, How SIMPA Works, Trust & Transparency, Support, Download App.
- Flat design system with clear typography, responsive grids, borders, accessible focus states and no decorative card shadows.
- Startup-owner project studio: basic profile, problem/solution, market, traction, business model, funding, links and secure documents.
- Investor investment mandate: sectors, amount range, target equity, stages, risk, traction requirements and strategic value.
- Support ticket workflow connected to support agents and super administrators.
- Administrative team management with reviewer, support-agent and platform-analyst roles.
- React Native/Expo mobile foundation.

## Mobile release note

The web download button reads `VITE_ANDROID_APP_URL`. An installable Android APK must be built and signed through Expo EAS, then the resulting URL must be placed in `frontend/.env`.
