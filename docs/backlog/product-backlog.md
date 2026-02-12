# Backlog maestro SmartPort Suite

## Épica 0: Plataforma base
- Historia: Como super admin quiero crear tenants y organizaciones para aislar datos.
- Historia: Como IAM admin quiero definir roles/permisos por módulo.
- Tareas: migraciones core, seed inicial, middleware auth, auditoría.

## Épica 1 (MVP): Gate & Turnos + Track & Trace + Dashboard
- Historia: Como operador gate quiero crear citas de camiones.
- Historia: Como supervisor gate quiero registrar check-in/check-out.
- Historia: Como planner quiero ver timeline de contenedor.
- Historia: Como gerente operaciones quiero dashboard de estado en tiempo real.
- Tareas: endpoints REST, eventos de dominio, pruebas feature.

## Épica 2 (v1): Yard + Muelle + Documentos
- Yard plan, movimientos, inventario y evidencias.
- Berth planning, operación de buques, incidencias.
- Document management con workflow de aprobación.

## Épica 3 (v1): Integraciones y autoridades
- Webhooks, clientes API, puentes EDI.
- Holds/releases aduana y registro de inspecciones.

## Épica 4 (v2): Finanzas + Assets + Analytics avanzados + ISPS
- Facturación por eventos y CxC.
- Mantenimiento preventivo/correctivo de equipos.
- Predicción de congestión y optimización.
- Seguridad física y conectores CCTV/LPR.

## Orden de implementación
1. Core/IAM + auditoría + event store
2. Gate & Turnos
3. Track & Trace
4. Dashboard real-time
5. CI/CD + hardening seguridad
6. Módulos v1 y v2 incrementales
