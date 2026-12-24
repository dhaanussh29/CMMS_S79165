# SHIPYARD CMMS - Eight Maintenance Plans

## Overview
Eight maintenance plans for the 10 assets on Training Vessel Seri Ilmu. The plans consist of:
- **3 calendar-based plans** (due after X days)
- **3 running-hour-based plans** (due after X hours of operation)
- **2 dual-trigger plans** (due when EITHER calendar time OR running hours threshold is reached)

## Calendar-Based Plans (3)

| Plan ID | Asset | Task/Description | Trigger Type | Interval | Last Completion Date | Last Completion Hours | Due Date Calculation |
|---------|-------|------------------|--------------|----------|---------------------|----------------------|---------------------|
| P01 | A01 (Port main engine) | Engine inspection and lubrication | calendar | 30 days | 2026-11-01 (synthetic) | 1200 | due_date = 2026-11-01 + 30 days = 2026-12-01 |
| P02 | A05 (Generator set) | Generator service and filter change | calendar | 60 days | 2026-10-15 (synthetic) | 850 | due_date = 2026-10-15 + 60 days = 2026-12-14 |
| P03 | A06 (Bilge pump) | Bilge pump check and testing | calendar | 45 days | 2026-11-10 (synthetic) | 350 | due_date = 2026-11-10 + 45 days = 2026-12-25 |

## Running-Hour-Based Plans (3)

| Plan ID | Asset | Task/Description | Trigger Type | Interval | Last Completion Hours | Current Meter Reading | Due At Calculation |
|---------|-------|------------------|--------------|----------|----------------------|----------------------|-------------------|
| P04 | A01 (Port main engine) | Engine oil and filter change | running_hour | 500 hours | 1200 hours | cumulative_hours | due_at = 1200 + 500 = 1700 hours |
| P05 | A03-A04 (Port/Starboard gearbox) | Gearbox oil inspection and change | running_hour | 1000 hours | 0 (initial) | cumulative_hours | due_at = 0 + 1000 = 1000 hours |
| P06 | A05 (Generator set) | Generator major maintenance | running_hour | 300 hours | 850 hours | cumulative_hours | due_at = 850 + 300 = 1150 hours |

## Dual-Trigger Plans (2)

| Plan ID | Asset | Task/Description | Trigger Type | Calendar Interval | Hours Interval | Last Completion Date | Last Completion Hours | Due Logic |
|---------|-------|------------------|--------------|-------------------|---------------|---------------------|----------------------|-----------|
| P07 | A01 (Port main engine) | Comprehensive engine overhaul | dual-trigger | 60 days | 400 hours | 2026-11-01 | 1200 | due = calendar_due OR hours_due |
| P08 | A07 (Fire pump) | Fire pump functional testing | dual-trigger | 90 days | 200 hours | 2026-10-20 | 50 | due = calendar_due OR hours_due |

## Trigger Type Definitions

### Calendar-Only (P01, P02, P03)
- **Due when**: Current local date >= calendar_due_date
- **Calendar due date**: last_completion_date + interval_days
- **Example**: P01 last completed 2026-11-01, interval 30 days → due 2026-12-01
- **Status logic**:
  - Today >= due_date → "Due"
  - Today > due_date → "Overdue"
  - Today < due_date → "Not Due"

### Running-Hour-Only (P04, P05, P06)
- **Due when**: current_cumulative_hours >= hours_due_at
- **Hours due at**: last_completion_hours + interval_hours
- **Example**: P04 last completed at 1200 hours, interval 500 hours → due at 1700 hours
- **Status logic**:
  - cumulative_hours >= due_at → "Due"
  - cumulative_hours > due_at → "Overdue"
  - cumulative_hours < due_at → "Not Due"

### Dual-Trigger (P07, P08)
- **Due when**: EITHER calendar trigger OR hours trigger is reached
- **calendar_due**: current_date >= calendar_due_date
- **hours_due**: current_hours >= hours_due_at
- **Status logic**:
  - calendar_due OR hours_due → "Due"
  - calendar_due AND hours_due → "Due (both triggers)"
  - Neither → "Not Due"
- **Key principle**: Dual plan becomes due when EITHER threshold is reached (OR logic, not AND)

## Synthetic Teaching Notes
- All intervals are teaching examples, not manufacturer instructions
- Baseline dates/hours are synthetic starting points
- Meter readings are cumulative and should not decrease unexplainedly
- Source label for all intervals: "Synthetic teaching scenario"
- Equality at the threshold means "Due" (not "Overdue")
- Past the threshold means "Overdue"