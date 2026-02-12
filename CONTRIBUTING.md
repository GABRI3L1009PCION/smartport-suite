# Guía de contribución

## Convenciones

- Arquitectura modular por dominio (`app/Modules/<Domain>`).
- Cada cambio funcional incluye migración, pruebas y docs.
- Commits recomendados: `feat(module): ...`, `fix(module): ...`, `docs: ...`, `test: ...`.
- Idioma de documentación: español.

## Flujo

1. Crear rama de trabajo.
2. Implementar cambios + pruebas.
3. Ejecutar:
   - `php artisan test`
   - `./vendor/bin/pint --test`
4. Abrir PR con resumen de riesgos, rollback y evidencia de pruebas.
