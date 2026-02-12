# Catálogo inicial de eventos

Todos los eventos incluyen:
- `event_id` (UUID)
- `schema_version`
- `idempotency_key`
- `tenant_id` / `organization_id`
- `payload`
- `occurred_at`

## Eventos base MVP
- `GateAppointmentCreated`
- `TruckCheckedIn`
- `TruckCheckedOut`
- `ContainerGateIn` (vía Track&Trace)
- `ContainerMoved` (preparado)
- `ContainerLoadedOnVessel` (preparado)
- `ContainerDischargedFromVessel` (preparado)
- `CustomsHoldPlaced` (preparado)
- `CustomsHoldReleased` (preparado)
- `DocumentUploaded` (preparado)
- `DocumentApproved` (preparado)
- `InvoiceGenerated` (preparado)
- `PaymentReceived` (preparado)
