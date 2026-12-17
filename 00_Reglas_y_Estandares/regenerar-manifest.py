# -*- coding: utf-8 -*-
"""regenerar-manifest.py — regenera o verifica MANIFEST.sha256 del store de skills.

Uso:
    python regenerar-manifest.py            regenera MANIFEST.sha256
    python regenerar-manifest.py --verify   verifica sin escribir (exit 1 si diverge)

Los hashes normalizan CRLF -> LF en archivos de texto: el vault viaja entre
maquinas con git autocrlf y el contenido real es el mismo. Hashear bytes crudos
produciria falsas divergencias (misma leccion que sync-devin.py).
"""
import hashlib
import os
import sys

BASE = os.path.dirname(os.path.abspath(__file__))
STORE = os.path.join(BASE, 'skills')
MANIFEST = os.path.join(STORE, 'MANIFEST.sha256')


def hash_archivo(path):
    with open(path, 'rb') as f:
        data = f.read()
    if b'\x00' not in data[:8000]:  # texto: normalizar finales de linea
        data = data.replace(b'\r\n', b'\n')
    return hashlib.sha256(data).hexdigest()


def recolectar():
    entradas = {}
    for root, dirs, files in sorted(os.walk(STORE)):
        dirs.sort()
        for f in sorted(files):
            if f == 'MANIFEST.sha256':
                continue
            full = os.path.join(root, f)
            rel = os.path.relpath(full, STORE).replace(os.sep, '/')
            entradas[rel] = hash_archivo(full)
    return entradas


def leer_manifest():
    if not os.path.exists(MANIFEST):
        return {}
    man = {}
    with open(MANIFEST, encoding='utf-8') as f:
        for linea in f:
            if linea.startswith('#'):
                continue
            partes = linea.split()
            if len(partes) >= 2:
                man[partes[-1]] = partes[0]
    return man


def regenerar():
    entradas = recolectar()
    lineas = [f'{h}  {rel}' for rel, h in sorted(entradas.items())]
    with open(MANIFEST, 'w', encoding='utf-8', newline='\n') as f:
        f.write('# MANIFEST.sha256 — integridad del store de skills\n')
        f.write('# regenerar: python regenerar-manifest.py (hashes normalizan CRLF)\n')
        f.write('\n'.join(lineas) + '\n')
    print(f'manifest regenerado: {len(entradas)} archivos')


def verificar():
    disco = recolectar()
    man = leer_manifest()
    faltan = sorted(set(disco) - set(man))
    sobran = sorted(set(man) - set(disco))
    distintos = sorted(k for k in set(disco) & set(man) if disco[k] != man[k])
    ok = not faltan and not sobran and not distintos
    if ok:
        print(f'manifest integro: {len(disco)} archivos verificados')
    else:
        for a in faltan:
            print(f'  [falta en manifest] {a}')
        for a in sobran:
            print(f'  [sobra en manifest — archivo eliminado] {a}')
        for a in distintos:
            print(f'  [hash distinto] {a}')
        print(f'manifest NO integro: {len(faltan) + len(sobran) + len(distintos)} divergencias')
    return ok


if __name__ == '__main__':
    if '--verify' in sys.argv:
        sys.exit(0 if verificar() else 1)
    regenerar()
