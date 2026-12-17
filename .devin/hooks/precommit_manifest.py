# -*- coding: utf-8 -*-
"""precommit_manifest.py — hook PreToolUse del vault.

Antes de un `git commit`, regenera MANIFEST.sha256 del store de skills y lo
agrega al staging si cambio. Asi el manifest nunca queda desactualizado respecto
al contenido de 00_Reglas_y_Estandares/skills/.

Recibe el evento del hook por stdin (JSON). Nunca bloquea el commit: cualquier
error interno termina en exit 0 silencioso para no estorbar el flujo.
"""
import json
import os
import subprocess
import sys

VAULT_ROOT = os.path.dirname(os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
SCRIPT = os.path.join(VAULT_ROOT, '00_Reglas_y_Estandares', 'regenerar-manifest.py')
MANIFEST_REL = os.path.join('00_Reglas_y_Estandares', 'skills', 'MANIFEST.sha256')


def main():
    try:
        evento = json.load(sys.stdin)
    except Exception:
        return
    comando = (evento.get('tool_input') or {}).get('command') or ''
    if 'git' not in comando or 'commit' not in comando:
        return
    if not os.path.exists(SCRIPT):
        return

    # regenerar siempre: el script es idempotente y barato (~300 archivos)
    subprocess.run(
        [sys.executable, SCRIPT],
        cwd=VAULT_ROOT, capture_output=True
    )
    # si el manifest cambio respecto al index/HEAD, agregarlo al staging
    subprocess.run(
        ['git', 'add', MANIFEST_REL],
        cwd=VAULT_ROOT, capture_output=True
    )
    print('[hook] MANIFEST.sha256 regenerado y agregado al commit', file=sys.stderr)


if __name__ == '__main__':
    try:
        main()
    except Exception:
        pass  # nunca bloquear un commit por un error del hook
    sys.exit(0)
