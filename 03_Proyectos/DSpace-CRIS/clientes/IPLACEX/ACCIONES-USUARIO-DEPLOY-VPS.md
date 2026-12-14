---
tipo: checklist-usuario
proyecto: dspace-cris-iplacex
actualizado: 2026-12-11
tags: [iplacex, deploy, github-actions, secrets, vps]
---

# Acciones manuales del usuario — deploy VPS IPLACEX

## Estado

**Completado:** los 4 secrets fueron creados, el workflow run #5 deployó
exitosamente el commit `f7e58ea` y el usuario eliminó la llave privada local.
Ya no falta configuración manual para el deploy.

## 1. Crear los 4 secrets en GitHub

Abrir la configuración de secrets del repo privado:

`https://github.com/Nicolasmp92/dspace-cris-iplacex/settings/secrets/actions`

Crear estos **repository secrets** exactamente con estos nombres:

| Secret | Valor |
|---|---|
| `VPS_HOST` | `200.141.25.56` |
| `VPS_USER` | `niko` |
| `VPS_KNOWN_HOSTS` | `200.141.25.56 ssh-ed25519 AAAAC3NzaC1lZDI1NTE5AAAAICIYqvPKj2ueI+yqHZ0IpbmcUjr8afxDHMh7ZxTP5JRf` |
| `VPS_SSH_KEY` | contenido completo de la llave privada local |

### Cómo copiar la llave privada sin mostrarla en pantalla

En PowerShell:

```powershell
Get-Content $env:USERPROFILE\.ssh\iplacex-github-deploy-ed25519 | Set-Clipboard
```

Luego pegarla directamente en el campo del secret `VPS_SSH_KEY`.

Debe incluir las líneas:

```text
-----BEGIN OPENSSH PRIVATE KEY-----
...
-----END OPENSSH PRIVATE KEY-----
```

No pegarla en chat, correo ni archivos del repo.

## 2. Avisar cuando los secrets estén listos

Después de eso yo puedo:

1. preparar `.env` en el VPS;
2. ejecutar el primer deploy;
3. levantar los contenedores;
4. verificar HTTPS;
5. inicializar entidades CRIS;
6. cargar la estructura mock.

## 3. Después de validar el primer deploy

Recomendación de seguridad: borrar la llave privada local una vez que GitHub
Actions haya deployado correctamente:

```powershell
Remove-Item $env:USERPROFILE\.ssh\iplacex-github-deploy-ed25519
```

Conservar la pública no compromete nada:

```text
C:\Users\ferlu\.ssh\iplacex-github-deploy-ed25519.pub
```

Si en el futuro hace falta rotarla, se genera una nueva y se reemplaza el secret.

## Implicaciones de seguridad de la llave dedicada

- La llave privada permite entrar por SSH como `niko` al VPS.
- `niko` pertenece al grupo `docker`; controlar Docker es operativamente casi
  equivalente a administrador/root, porque un contenedor privilegiado puede montar
  o modificar el filesystem del host.
- Por eso esta llave no debe existir en el repo, correo, chat ni documentos.
- El riesgo se reduce porque:
  - es una llave dedicada y revocable de forma independiente;
  - solo vive en GitHub Secrets del repo privado;
  - no usa la llave personal del usuario;
  - `VPS_KNOWN_HOSTS` fija la identidad del servidor y reduce riesgo MITM.
- Riesgo residual: cualquier persona con permiso de escritura/administración del
  repo podría modificar workflows o ejecutar código que use el secret. Mantener el
  repo privado, limitar colaboradores y revisar cambios en `.github/workflows/`.
- Si hay sospecha de filtración: eliminar la línea correspondiente de
  `/home/niko/.ssh/authorized_keys` en el VPS, borrar el secret y generar otro par.

## Huella pública registrada

```text
SHA256:kD77gLPodNMtGRsUIp1JwDkVNb8pcvaXSS4IuYr3wD4
```

La llave ya fue autorizada en el VPS y validada con login de prueba.
