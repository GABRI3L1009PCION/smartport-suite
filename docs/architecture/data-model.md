# Modelo de datos (ERD textual)

## Núcleo multi-tenant
- `tenants (1) -> (N) organizations`
- `tenants (1) -> (N) users`
- `roles (N) <-> (N) permissions`
- `users (N) <-> (N) roles`

## Event sourcing y auditoría
- `domain_events`: catálogo de eventos auditables con `schema_version`, `idempotency_key`, scope tenant/org.
- `audit_logs`: bitácora firmada (HMAC) para trazabilidad de acciones.

## Gate & Track
- `gate_appointments`: citas y lifecycle operativo.
- `container_events`: eventos históricos de contenedor.
- `container_snapshots`: estado actual por contenedor para lecturas rápidas.

## Reglas de diseño para alto volumen
- Índices por `tenant_id`, `event_at`, `status`, `container_number`.
- Paginación obligatoria en endpoints listados.
- Preparado para particionar por fecha en tablas de eventos/auditoría.
