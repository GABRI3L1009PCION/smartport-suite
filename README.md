# SmartPort Suite

SmartPort Suite es una plataforma portuaria integral tipo SaaS (multi-tenant) para operar terminales y ecosistemas logísticos (navieras, transportistas, agencias, clientes y autoridades) desde una sola base tecnológica con seguridad empresarial, trazabilidad y operación en tiempo real.

## Stack implementado (MVP)

- **Backend**: Laravel 12 API-first, monolito modular evolutivo a microservicios.
- **Datos**: PostgreSQL (modelo pensado para tenant_id + particionado futuro), Redis (colas/cache planeado), event store en `domain_events`.
- **Seguridad**: Auth por token API (base para OIDC/SAML + MFA), RBAC por permisos granulares, auditoría con firma HMAC.
- **Tiempo real**: endpoint de dashboard agregando estado operacional (preparado para WebSockets/SSE).
- **CI/CD**: GitHub Actions con lint y pruebas.

## Arquitectura y documentación

- Arquitectura: `docs/architecture/architecture.md`
- Backlog: `docs/backlog/product-backlog.md`
- Modelo de datos (ERD textual): `docs/architecture/data-model.md`
- API (OpenAPI): `docs/api/openapi.yaml`
- Seguridad Zero Trust: `docs/security/security-guide.md`
- Runbook operativo: `docs/runbooks/operations-runbook.md`
- Guía de contribución: `CONTRIBUTING.md`

## Módulos MVP entregados

1. **Core/IAM**: tenants, organizaciones, usuarios, roles/permisos, login/logout, auditoría, event store.
2. **Gate & Turnos**: creación/listado de citas, check-in/check-out.
3. **Track & Trace**: registro de eventos de contenedor y timeline.
4. **Dashboard real-time**: resumen operativo por tenant.

## Arranque local

```bash
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Credenciales seed:
- usuario: `admin@smartport.local`
- contraseña: `SmartPort123!`

### Flujo básico API

1. Login:
```bash
curl -X POST http://localhost:8000/api/v1/auth/login \
  -H 'Content-Type: application/json' \
  -d '{"email":"admin@smartport.local","password":"SmartPort123!"}'
```
2. Usar `token` en `Authorization: Bearer <token>`.

## Hoja de ruta

- **MVP (actual)**: Core + Gate + Track&Trace + Dashboard.
- **v1**: Yard, Berth Planning, Documentos/Workflow, Integraciones EDI.
- **v2**: Finanzas, mantenimiento de equipos, analítica predictiva, ISPS/CCTV.
