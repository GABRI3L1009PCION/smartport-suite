# Guía de seguridad empresarial (base)

## Controles implementados en MVP
- Autenticación por token API con hashing SHA-256.
- RBAC por permisos granulares vía middleware `permission`.
- Scoping multi-tenant en consultas críticas.
- Auditoría firmada en `audit_logs`.
- Event store auditable en `domain_events`.

## Controles planificados (v1+)
- SSO OIDC/SAML + MFA TOTP/WebAuthn.
- ABAC avanzado por atributos (org, contenedor, naviera, etc.).
- Rotación de llaves con KMS/HSM.
- WAF administrado y reglas anti-DDoS.
- SAST/DAST, scanning de imágenes y dependabot.

## Políticas recomendadas
- Contraseñas robustas + lockout + detección de login anómalo.
- Separación de duties (SoD) en roles críticos.
- Retención configurable y borrado seguro.
