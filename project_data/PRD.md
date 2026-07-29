# Sai Securities Service — Workforce & Salary Management Platform (Product Requirements Document)

> **Audience:** Developer Team, QA, Project Coordinators
> **Purpose:** Define the complete functional scope of the Admin Web Application and Agent Mobile Application so the development team can build, estimate, and test the system
> **No prior context required**

---

## What is this project?

Sai Securities Service manages **security personnel** deployed at various client organizations and locations. This platform digitizes that operation: Agents mark daily **attendance** and **overtime** for the Security employees assigned to them, and the system automatically calculates **salary**, tracks **advances**, and gives the Admin full **financial visibility** (profit & loss) across the business.

**Application parts:**
1. **Admin Web Application** — Used by the single Admin to manage Agents, Security employees, salary, advances, expenses, and reports
2. **Agent Mobile Application** — Used by Agents to mark attendance and overtime for their assigned Security employees only

---

## User types

| Who | How they log in | What they do |
|-----|-----------------|--------------|
| **Admin** | Email/Mobile + password (single Admin account, expandable to staff roles later — see Assumptions) | Full control: create Agents, create Security employees, map employees to Agents, manage salary/advances, view all reports |
| **Agent** | Mobile number + password | View only their assigned Security employees; mark attendance; record extra hours |

Admin and Agents **cannot** use the same login screen (Web vs Mobile, separate credential flows).

There is **no self-registration**. Both Agent accounts and Security employee profiles are created only by the Admin.

---

## Complete business flow (step by step)

### Stage 1 — Admin creates an Agent

1. Admin logs into the Web Application
2. Goes to **Agents → Add Agent**
3. Enters: Name, Mobile Number, Password, (optional) Email, Address
4. System creates the Agent account
5. Agent can now log in to the Mobile Application with these credentials

**Rules:**
- Mobile number must be unique across all Agents
- Admin can activate/deactivate an Agent account at any time
- A deactivated Agent cannot log in but their historical attendance/salary data is retained

---

### Stage 2 — Admin creates a Security employee profile

1. Admin goes to **Security Employees → Add Employee**
2. Enters:
   - Personal details (Name, Mobile, Photo, Address, ID proof)
   - Work location (site/organization the employee is deployed to)
   - **Daily Salary** (fixed amount per present day)
   - **Extra Hour Rate** (fixed amount per overtime hour)
   - **Assigned Agent** (mandatory — mapping)
3. System creates the profile and links it to the selected Agent

**Rules:**
- Every Security employee must be mapped to exactly **one** Agent at a time
- Admin can reassign an employee to a different Agent; historical records stay linked to the Agent who was active on that date
- Daily Salary and Extra Hour Rate can be edited later by Admin only (changes apply from the date of edit onward, not retroactively)

---

### Stage 3 — Agent views assigned Security personnel

1. Agent logs into the Mobile Application
2. Sees **My Security Personnel** — list of employees mapped to them only
3. Taps an employee to view: name, photo, **work location**, daily salary, extra hour rate, attendance history

**Rules:**
- Agent cannot see employees mapped to other Agents
- Agent cannot edit employee profile details (name, salary, rate) — view-only

---

### Stage 4 — Marking daily attendance

1. Agent opens an employee from their list
2. Marks status for the day: **Present** or **Absent**
3. Submits — attendance is saved instantly (no Admin approval needed for the mark itself)

**Rules:**
- One attendance entry per employee per calendar day
- Agent can only mark attendance for the current day and (configurable) a limited number of past days, to prevent backdating abuse — **flag for client confirmation**
- If Present → system automatically calculates that day's salary using the employee's Daily Salary (see Stage 6)
- If Absent → no salary is calculated for that day

---

### Stage 5 — Recording extra working hours

1. On a day the Security employee works overtime, Agent opens the employee
2. Selects **Add Extra Hours**
3. Enters number of extra hours worked
4. Submits

**Rules:**
- Extra Hours can only be added for a day already marked **Present**
- Extra Hours entry automatically triggers overtime salary calculation: `Extra Hours × Extra Hour Rate`
- Only one Extra Hours entry per employee per day (Agent can edit the same day's entry before month-end lock — see Assumptions)

These four actions — **view assigned personnel, view work location, mark attendance, record extra hours** — are the only operations available in the Agent Mobile Application.

---

### Stage 6 — Automatic salary calculation

This runs **automatically** — no manual trigger needed.

**How it works:**
1. When Agent marks an employee **Present**, system adds `Daily Salary` to that employee's running salary total for the month
2. When Agent adds **Extra Hours**, system adds `Extra Hours × Extra Hour Rate` to the same running total
3. Employee's month-to-date Gross Salary = sum of all daily salary credits + all overtime credits

**Example:** Employee has Daily Salary ₹600 and Extra Hour Rate ₹50/hr. In a month: 24 Present days, 6 Absent days, 10 total extra hours logged.
- Salary from attendance: 24 × ₹600 = ₹14,400
- Salary from overtime: 10 × ₹50 = ₹500
- **Gross Salary = ₹14,900**

---

### Stage 7 — Advance management

1. Security employee requests an advance (offline, verbally or via Agent)
2. Admin goes to **Security Employees → [Employee] → Add Advance**
3. Enters amount and date
4. System records it against that employee for the current salary month

**Rules:**
- Only Admin can record advances (Agents have no access to this)
- Advance is deducted from that month's Net Payable Salary
- Multiple advances in the same month are summed into **Total Advance Amount**

---

### Stage 8 — Monthly salary summary

At the end of every month, system **automatically generates** a salary summary per Security employee:

| Field | Description |
|-------|--------------|
| Total Working Days | Days in the month applicable for this employee |
| Present Days | Count of days marked Present |
| Absent Days | Count of days marked Absent |
| Extra Working Hours | Total overtime hours logged |
| Gross Salary | (Present Days × Daily Salary) + (Extra Hours × Extra Hour Rate) |
| Total Advance Amount | Sum of advances recorded that month |
| Other Deductions | Any manual deduction Admin adds (e.g. penalty, uniform cost) |
| **Net Payable Salary** | Gross Salary − Total Advance Amount − Other Deductions |

**Example:** Gross Salary ₹14,900 → Advance ₹2,000 → Other Deductions ₹200 → **Net Payable Salary = ₹12,700**

Admin uses this summary to process the actual salary payment (payment itself happens offline/bank transfer outside the system — see "What this project does NOT have").

---

### Stage 9 — Admin Dashboard (monitoring)

Admin Dashboard shows real-time summary:

- Total Security personnel
- Present employees today
- Absent employees today
- Total Extra Working Hours (today / month, selectable)
- Agent-wise attendance summary (how many present/absent under each Agent)
- Location-wise attendance summary (how many present/absent per work location)

---

### Stage 10 — Profit & Loss management

Admin gets full financial visibility through reports:

| Metric | Source |
|--------|--------|
| Total Revenue | Manually entered by Admin per client contract/invoice (see Assumptions) |
| Total Salary Expenses | Sum of Gross Salary across all employees for the period |
| Advance Payments | Sum of all advances given in the period |
| Other Operational Expenses | Manually entered by Admin (rent, transport, misc.) |
| **Net Profit / Net Loss** | Total Revenue − (Total Salary Expenses + Other Operational Expenses) |

Dashboard presents these as summary cards and period-wise (monthly/yearly) charts.

---

## Admin Web Application workflows

### Daily/regular admin tasks

| Task | Where in admin | What admin does |
|------|----------------|-----------------|
| Create/edit Agents | Agents | Add agent, activate/deactivate, reset password |
| Create/edit Security employees | Security Employees | Add profile, set Daily Salary & Extra Hour Rate, assign/reassign Agent |
| Review attendance | Attendance | View/filter attendance by Agent, location, date; correct entries if needed |
| Record advances | Security Employees → Advances | Add advance amount and date |
| Add other deductions | Salary → Deductions | Add one-off deduction before month-end summary is finalized |
| Enter revenue & expenses | Finance | Add revenue entries and operational expense entries |

### Security Employee management

| Action | Description |
|--------|--------------|
| Add employee | Personal details, work location, Daily Salary, Extra Hour Rate, Agent mapping |
| Edit employee | Update details; salary/rate changes apply from edit date forward |
| Reassign Agent | Change which Agent manages the employee going forward |
| Activate/deactivate | Remove employee from active duty without deleting history |
| View salary history | Month-wise Gross/Net salary records |

### Reports (for management)

| Report | What it shows |
|--------|---------------|
| Dashboard | Summary numbers (present/absent/overtime today) |
| Attendance Report | Agent-wise / Location-wise / Employee-wise, date range filter |
| Monthly Salary Summary | Per-employee Gross, Advance, Deductions, Net Payable |
| Advance Report | All advances given, by employee/date |
| Profit & Loss Report | Revenue vs Expenses vs Net Profit/Loss, by month/year |
| Expense Report | Operational expenses breakdown |

### Settings

| Setting | Options |
|---------|---------|
| Contact details | Company phone, email |
| Salary month cycle | Define start/end date of salary month (e.g. 1st–30th, or 26th–25th) |
| Past-date attendance limit | Number of days Agent is allowed to backdate attendance |

### Staff & permissions

- Currently one Admin role with full access
- **Future scope (flag for client confirmation):** additional admin staff logins with limited permissions (e.g. "can view reports" but "cannot edit salary rates")

---

## Money & data flow summary (simple diagram)

```
Admin creates Agent
        ↓
Admin creates Security Employee (sets Daily Salary + Extra Hour Rate) → maps to Agent
        ↓
Agent marks Attendance (Present/Absent) daily
        ↓
Agent logs Extra Hours (if overtime worked)
        ↓
    AUTOMATIC SALARY CALCULATION
   (Present days × Daily Salary) + (Extra Hours × Extra Hour Rate)
        ↓
Admin records Advances (if requested) + Other Deductions
        ↓
End of Month → AUTOMATIC SALARY SUMMARY per employee
  (Gross Salary − Advances − Deductions = Net Payable Salary)
        ↓
Admin processes actual payment (offline)
        ↓
Admin enters Revenue + Operational Expenses
        ↓
    PROFIT & LOSS REPORT
  (Revenue − Salary Expenses − Other Expenses = Net Profit/Loss)
```

---

## Key numbers to remember (Sai Securities)

| Item | Value |
|------|-------|
| Number of Admins | 1 (expandable later) |
| Agents per Security employee | 1 (single mapping at a time) |
| Attendance statuses | Present, Absent |
| Extra Hours entry | Allowed only on Present days |
| Salary formula | (Present Days × Daily Salary) + (Extra Hours × Extra Hour Rate) |
| Net Payable formula | Gross Salary − Advances − Other Deductions |
| Agent login | Mobile + password |
| Admin login | Email/Mobile + password |
| Reporting cuts | Agent-wise, Location-wise, Employee-wise |

---

## Functional requirements summary

| Module | Requirement |
|--------|-------------|
| Agent Management | Admin can create, edit, activate/deactivate Agent accounts |
| Security Employee Management | Admin can create, edit profiles with salary configuration and Agent mapping |
| Attendance Management | Agent marks Present/Absent per employee per day; Admin can view/correct |
| Overtime Management | Agent logs extra hours on Present days; auto-calculated into salary |
| Salary Calculation | Fully automatic based on attendance + overtime, no manual entry needed |
| Advance Management | Admin records advances; auto-deducted from monthly Net Payable |
| Expense Tracking | Admin manually logs operational expenses and revenue |
| Profit & Loss Analysis | System computes Net Profit/Loss from revenue vs total expenses |
| Reports & Analytics | Dashboard + downloadable/exportable reports across all modules |

---

## Assumptions & dependencies

- Salary month cycle (calendar month vs custom cycle) to be confirmed with client before development
- Actual salary/advance **payout** (bank transfer, cash) happens outside the system — system only calculates and reports amounts
- Revenue figures are manually entered by Admin; no client-invoicing module is in scope unless added later
- Backdating limit for attendance entry needs client confirmation (recommended default: 2 days)
- Location field is a simple text/dropdown entry per employee, not GPS-tracked check-in/out (flag if geo-fencing is required)
- Single currency (INR) only
- No employee self-service login in this phase — employees do not access the app directly

---

## What this project does NOT have (initial scope)

Use this to clarify scope with the client before development:

- GPS-based check-in/check-out or geo-fencing for attendance
- Employee-facing login/app (Security employees don't log in themselves)
- Automated salary payout / bank integration — Admin processes payment manually outside the system
- Multiple Agents per Security employee — one active mapping only
- Multi-admin roles with granular permissions (planned as future scope)
- Multi-currency support — INR only
- Automated revenue/invoice generation — revenue is manually logged by Admin

---

## Acceptance criteria (high level)

- Admin can create an Agent and that Agent can successfully log in on the mobile app
- Admin can create a Security employee, set Daily Salary and Extra Hour Rate, and map to one Agent
- Agent's mobile app shows only employees mapped to them, with correct work location
- Marking an employee Present correctly adds Daily Salary to that month's running Gross Salary
- Adding Extra Hours on a Present day correctly adds `hours × rate` to Gross Salary
- Attempting to add Extra Hours on an Absent day is blocked
- Admin dashboard totals (present/absent/overtime, agent-wise, location-wise) match underlying attendance data for the selected date/period
- Recording an advance reduces that month's Net Payable Salary by the exact advance amount
- Month-end salary summary correctly computes: Gross Salary − Advances − Other Deductions = Net Payable Salary
- Profit & Loss report correctly computes: Revenue − (Salary Expenses + Other Expenses) = Net Profit/Loss
- Deactivating an Agent or Security employee stops future actions but preserves historical records

---

## How to use this document

For each module above, confirm with the client:

> **"Is this exactly what's needed, does it need changes, or is it out of scope for this phase?"**

Any change from what's written here should be documented explicitly (numbers, workflow steps, approval owners, etc.) before development begins on that module.

---

*Reference: PRD prepared for Sai Securities Service Workforce & Salary Management Platform*
