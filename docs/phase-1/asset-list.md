# SHIPYARD CMMS - Asset List (10 Assets)

## Overview
Ten ship assets covering three ship systems for the Training Vessel Seri Ilmu. Each asset has a unique code, name, subsystem, location, criticality rating, and service status. Assets A01-A04 cover Propulsion, A05-A07 cover Electrical Power, and A08-A10 cover Fluid Systems.

## Asset Details

| ID | Name | Subsystem | Location | Criticality | Service Status | Has Meter |
|----|------|-----------|----------|-------------|----------------|-----------|
| A01 | Port main engine | Propulsion | Engine room | High | Operational | Yes |
| A02 | Starboard main engine | Propulsion | Engine room | High | Operational | Yes |
| A03 | Port gearbox | Transmission | Engine room | High | Operational | No |
| A04 | Starboard gearbox | Transmission | Engine room | High | Operational | No |
| A05 | Generator set | Electrical power | Engine room | Medium | Operational | Yes |
| A06 | Bilge pump | Bilge system | Lower hold | Medium | Operational | No |
| A07 | Fire pump | Fire main | Deck | Critical | Operational | No |
| A08 | Steering hydraulic unit | Steering | Bridge | Critical | Operational | No |
| A09 | Sea-water cooling pump | Cooling | Engine room | Medium | Operational | Yes |
| A10 | Air compressor | Compressed air | Engine room | Low | Operational | No |

## Subsystem Coverage
- **Propulsion** (4 assets: A01-A04): Main engines and gearboxes - critical for vessel movement
- **Electrical Power** (3 assets: A05, A09, A10): Generator sets, cooling, compressed air - essential for ship operations
- **Fluid Systems** (3 assets: A06-A08): Bilge pump, fire pump, steering hydraulic - safety-critical systems

## Criticality Rating
- **High**: Propulsion assets (A01-A04) - failure stops vessel movement
- **Critical** (A07-A08): Fire pump and steering - failure is safety emergency
- **Medium** (A05-A06, A09): Generator, bilge, cooling - important but not immediately catastrophic
- **Low** (A10): Air compressor - supportive system

## Service Status
All assets are currently "Operational". This can be changed to "Out of Service" or "Under Maintenance" when assets are being worked on or retired.

## Meter Assets
Running-hour meters are recorded for assets that accumulate operational hours:
- **A01** (Port main engine): Yes - engine operating hours
- **A05** (Generator set): Yes - generator running hours
- **A09** (Sea-water cooling pump): Yes - pump operating hours
- **A03, A04** (Gearboxes): No - hours tracked separately or not meter-driven
- **A06, A07, A08, A10**: No - or meters not fitted

## Unique Constraints
- Each asset_code must be unique within the vessel
- asset_code format: A01-A10 (as specified)
- vessel reference: Training Vessel Seri Ilmu