# USER GUIDE - SHIPYARD CMMS

## Chief Engineer Instructions

### Overview
The Chief Engineer has full administrative access to the SHIPYARD CMMS system. All administrative functions are available.

### Dashboard
The dashboard displays:
- Total assets on vessel
- Active maintenance plans
- Open, in-progress, and submitted work orders
- Low-stock and out-of-stock spare items
- Recent activities

### Vessel Management
- Navigate to **Vessel Management** in the sidebar
- Click **Add Vessel** to create a new vessel
- View vessel details by clicking **View**
- Edit vessel information with the **Edit** button
- Delete vessel using the **Delete** button

### Asset Management
- Navigate to **Asset Management** in the sidebar
- Click **Add Asset** to create a new asset
- Select the vessel, asset code, name, subsystem, location, criticality, and service status
- Set **Has Meter** if the asset has a running-hour meter
- Edit or delete assets as needed

### Maintenance Plans
- Navigate to **Maintenance Plans** in the sidebar
- Click **Add Maintenance Plan** to create a new plan
- Select asset, plan code, trigger type (calendar, running_hour, or dual), interval days/hours
- Set last completion date and hours if applicable
- Toggle **Active** status

**Plan Types:**
- **Calendar**: Due based on days since last completion
- **Running Hour**: Due based on cumulative hours since last completion
- **Dual-Trigger**: Due when EITHER calendar OR running hour trigger is reached (OR logic)

### Work Order Workflow
- Navigate to **Work Order Management** in the sidebar
- Click **Create Work Order** to create a new work order
- Select maintenance plan and assign technician (Chief Engineer only)
- Work order states: OPEN → IN PROGRESS → SUBMITTED → CLOSED

**State Transitions:**
1. **open → in_progress**: Technician starts work (via Start button)
2. **in_progress → submitted**: Technician submits completed work (via Submit button)
3. **submitted → closed**: Chief Engineer approves and closes (via Close button)
4. **submitted → in_progress**: Chief Engineer returns with reason (via Return button)

**Permissions:**
- Chief Engineer can create, assign, approve, close, or return work orders
- Technician can start and submit work orders only
- Viewer cannot interact with work orders

### Spare Parts Inventory
- Navigate to **Spare Part Inventory** in the sidebar
- View all spare items with current stock levels
- **Low Stock**: Items where current_stock <= reorder_level
- **Out of Stock**: Items where current_stock = 0

**Stock Operations:**
- **Issue Stock**: Reduce quantity from inventory (Chief Engineer or Technician)
- **Return Stock**: Add quantity back to inventory (Chief Engineer or Technician)
- **Adjust Stock**: Modify stock level (Chief Engineer or Technician)

**Minimum Stock Protection**: Stock cannot be reduced below the configured minimum_stock level.

### Meter Readings
- Navigate to **Meter Readings** in the sidebar
- Click **Record New Reading** to record a new cumulative hour reading
- Readings cannot decrease below the previous cumulative reading for the same asset
- Only record readings for assets with `has_meter = true`

### Audit History
- Navigate to **Audit History** (if available) to view system audit events
- Records all significant actions with user, target, action, and details

## Technician Instructions

### Overview
The Technician can view and work on assigned work orders, manage spare part stock, and view relevant assets and plans.

### Dashboard
The technician dashboard displays:
- My Work Orders: Work orders assigned to the technician
- Low Stock: Spare items below reorder level
- Quick access to start work or submit completed work

### My Work Orders
- View work orders assigned to you
- **Start**: Mark work order as IN_PROGRESS when you begin work
- **Submit**: Mark work order as SUBMITTED when you complete the work
- View the plan and asset associated with each work order

**State Transitions (Technician only):**
- **open → in_progress**: Click Start on an open work order
- **in_progress → submitted**: Click Submit on an in-progress work order after completing the work

**Permissions:**
- Can view assigned work orders
- Can start work orders (open → in_progress)
- Can submit completed work orders (in_progress → submitted)
- Cannot approve or close work orders
- Cannot access administrative functions

### Spare Parts View
- View spare item stock levels
- See low-stock and out-of-stock warnings
- Cannot perform stock operations

### Meter Readings View
- View recorded meter readings for assets
- Cannot record new readings

### Navigation
- Sidebar shows technician-specific links
- Logout when finished

## Viewer Instructions

### Overview
The Viewer has read-only access to the SHIPYARD CMMS system. No creation, editing, or deletion is allowed.

### Dashboard
The viewer dashboard displays:
- Total assets on vessel
- Active maintenance plans
- Work order state summary (open, in-progress, submitted, closed)
- Vessel list
- Maintenance plan list
- Recent spare item stock status

### Read-Only Information
- View vessel details (name, IMO, home port)
- View asset information (code, name, subsystem, status)
- View maintenance plan details (plan code, trigger type, intervals)
- View work order states and summaries
- View spare part stock levels and warnings
- View meter readings

### Navigation
- Sidebar shows viewer-specific links
- Logout when finished
- No interactive elements or forms

## Work Order Workflow

### Complete Lifecycle
1. **CREATE**: Chief Engineer creates work order (OPEN state)
2. **START**: Technician clicks Start → work order moves to IN_PROGRESS
3. **COMPLETE**: Technician completes work and clicks Submit → work order moves to SUBMITTED
4. **APPROVE**: Chief Engineer reviews and clicks Close → work order moves to CLOSED
5. **RETURN** (if needed): Chief Engineer can return submitted work to IN_PROGRESS with a reason

### State Details
- **OPEN**: New work order, awaiting technician assignment and start
- **IN_PROGRESS**: Technician is actively working on the task
- **SUBMITTED**: Technician has completed work, awaiting Chief Engineer approval
- **CLOSED**: Work order is complete, maintenance baselines updated, historical record

### Return Reason Workflow
- If Chief Engineer returns a submitted work order, a return reason is required
- The work order goes back to IN_PROGRESS state
- Technician can then make corrections and resubmit
- All submission details are preserved through the return

### Duplicate Prevention
- Chief Engineer cannot create duplicate active work orders for the same maintenance plan
- Attempting to create a second open work order for the same plan will result in an error

## Spare Inventory Operations

### Stock Issue
1. Navigate to Spare Part Inventory
2. Click **Issue** on the desired spare item
3. Enter quantity to issue
4. System validates stock won't go below minimum_stock
5. Stock is reduced and movement is recorded with user, quantity, and timestamp

### Stock Return
1. Navigate to Spare Part Inventory
2. Click **Return** on the desired spare item
3. Enter quantity to return
4. Stock is increased and movement is recorded with user, quantity, and timestamp

### Stock Adjustment
1. Navigate to Spare Part Inventory
2. Click **Adjust** on the desired spare item
3. Enter positive or negative quantity adjustment
4. Stock is modified and movement is recorded with user, quantity, and timestamp

### Low-Stock Warning
- Items where `current_stock <= reorder_level` are flagged
- Displayed on dashboard and spare part index page
- Recommended action: reorder or transfer stock

### Out-of-Stock Warning
- Items where `current_stock = 0` are flagged
- Displayed with red badge on spare part index page
- Recommended action: immediate reorder

## Login Credentials

| Role | Email | Password |
|------|-------|----------|
| Chief Engineer | chief.engineer@training.silmu | password123 |
| Technician | technician@training.silmu | password123 |
| Viewer | viewer@training.silmu | password123 |

**These are development-only accounts for demonstration purposes.**