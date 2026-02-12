# Arquitectura propuesta SmartPort Suite

## 1) Diagrama lógico (texto)

```text
[Usuarios / Sistemas externos]
   |  Web / Mobile / API / EDI
   v
[API Gateway + WAF + Rate Limit + OIDC/SAML]
   |
   +--> [Core IAM Module] -----> [RBAC + ABAC + MFA + API Keys]
   |
   +--> [Gate & Turnos Module] -- publica --> [Event Bus]
   |
   +--> [Track & Trace Module] - publica --> [Event Bus]
   |
   +--> [Dashboard Query Module] <--- consume --- [Event Bus]
   |
   +--> [Audit Module] ---------> [Audit Logs Inmutables]
   |
   +--> [Integration Module] <--> [EDI/API/Webhooks]

[Event Bus (Kafka objetivo / tabla domain_events en MVP)]
   |
   +--> [Workers/Jobs Async]

[PostgreSQL Primario + Réplica lectura]
[Redis Cache/Queue]
[Object Storage S3-compatible]
[Observabilidad: OpenTelemetry + Prometheus + Grafana + OpenSearch]
```

## 2) Decisiones clave

1. **Estrategia multi-tenant**: `tenant_id` en tablas operativas (aislamiento lógico fuerte + facilidad de analítica agregada + menor complejidad operativa inicial). Evolución a particionado por `tenant_id + tiempo`.
2. **Arquitectura evolutiva**: monolito modular Laravel para MVP, con fronteras de dominio que permiten extraer microservicios cuando el throughput lo demande.
3. **Event-driven**: persistencia de eventos en `domain_events` (event store base) y publicación a bus externo en v1.
4. **Seguridad Zero Trust**: autenticación fuerte + autorización RBAC/ABAC + auditoría firmada + mínimos privilegios.
5. **Escalabilidad**: operaciones críticas asincrónicas, índices por tenant/tiempo, caché y paginación obligatoria.

## 3) SRE / disponibilidad

- SLA objetivo inicial: **99.9%**, diseño hacia 99.95%.
- RPO recomendado: **<= 15 min**.
- RTO recomendado: **<= 60 min**.
- Backups automáticos diarios + WAL continuo, pruebas de restauración mensuales.
- Multi-AZ, colas con reintentos exponenciales, degradación elegante (modo consulta).
