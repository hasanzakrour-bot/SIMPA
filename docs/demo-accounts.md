# SIMPA Demo Accounts

The release-candidate seeder creates four deterministic accounts for local demonstrations and acceptance testing.

| Role | Email | Password |
|---|---|---|
| Super Admin | `admin@simpa.test` | `Password123!` |
| Reviewer | `reviewer@simpa.test` | `Password123!` |
| Startup Owner | `owner@simpa.test` | `Password123!` |
| Investor | `investor@simpa.test` | `Password123!` |

## Demo scenario

The seeded scenario includes:

- Two published projects: FinTech and HealthTech.
- One draft AgriTech project.
- A completed investor preference profile.
- High and medium matching results with score details.
- An accepted investment interest.
- A two-version accepted investment offer.
- An active deal in the `due_diligence` stage.
- A data room with legal and financial folders.
- An approved investor data-room permission.
- A scheduled meeting.
- An active conversation with sample messages.
- An administration complaint under review.

## Safety

These credentials are only for local development, product demonstrations, and test environments. Do not enable the demo seeder in production. The seeder blocks production execution unless `SIMPA_ALLOW_DEMO_SEED=true` is set intentionally.
