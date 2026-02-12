# Runbook operativo SmartPort Suite

## Incidente: degradación API
1. Verificar salud `/up`.
2. Revisar métricas de latencia/errores 5xx.
3. Revisar cola de jobs y backlog Redis.
4. Activar modo degradado (solo lectura dashboard si aplica).

## Incidente: crecimiento de eventos
1. Medir cardinalidad por `tenant_id` en `domain_events`.
2. Aplicar archivado por ventana temporal.
3. Habilitar particionado por rango de fecha.

## Recuperación de desastre
1. Restaurar backup base.
2. Reproducir WAL hasta punto objetivo (RPO <= 15 min).
3. Validar integridad referencial + smoke tests API.
