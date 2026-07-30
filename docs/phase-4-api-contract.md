# SIMPA Phase 4 API Contract

## Base route

`/api/v1/investor/preferences`

All routes require a valid Sanctum token and the `investor` role.

## Endpoints

| Method | URL | Permission | Purpose |
|---|---|---|---|
| GET | `/api/v1/investor/preferences` | `investment-preferences.view` | Return the current investor preference profile, creating an empty profile when absent. |
| PUT | `/api/v1/investor/preferences` | `investment-preferences.update` | Replace scalar criteria and supplied preference collections in one transaction. |
| GET | `/api/v1/investor/preferences/options` | `investment-preferences.view` | Return stage, funding, risk, frequency and exit-strategy options. |

## Important validation rules

- Minimum investment cannot exceed maximum investment.
- Remaining capacity cannot exceed available capacity.
- Minimum ownership cannot exceed maximum ownership.
- Target ownership must remain inside the selected range.
- Minimum valuation cannot exceed maximum valuation.
- A category or exact location cannot be preferred and excluded simultaneously.
- Governorates and cities must belong to the selected country hierarchy.
- Currency is normalized to an uppercase ISO-style three-character code.

## Privacy

Investor preference details are available only to the owning investor. They will be consumed internally by the matching engine in Phase 5; they are not exposed to startup owners.
