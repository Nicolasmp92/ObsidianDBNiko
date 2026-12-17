# -*- coding: utf-8 -*-
"""sync-devin.py — auditoria y sincronizacion de skills vault <-> .devin/ de repos.

Uso:
    python sync-devin.py                      auditoria read-only
    python sync-devin.py --push-skills REPO   copia skills vault -> repo ('vault' = el propio vault)
    python sync-devin.py --pull-skills REPO   copia skills repo -> vault (promocion aprobada)

Tiers (sync-devin.tiers.json):
    nucleo  — se sincroniza a todos los repos
    vault   — vive solo en el vault (skills editoriales/creativas/de documentos)

Regla asociada: 00_Reglas_y_Estandares/reglas/Sincronización vault-devin.md
"""
import hashlib
import json
import os
import shutil
import sys

BASE = os.path.dirname(os.path.abspath(__file__))
STORE_SKILLS = os.path.join(BASE, 'skills')
REGISTRY = os.path.join(BASE, 'sync-devin.repos.json')
TIERS = os.path.join(BASE, 'sync-devin.tiers.json')
VAULT_ROOT = os.path.dirname(BASE)
VAULT_DEVIN_SKILLS = os.path.join(VAULT_ROOT, '.devin', 'skills')


def hash_tree(path):
    """Hash determinista de un arbol de archivos (rutas relativas + contenido).

    Normaliza CRLF -> LF en archivos de texto: los repos viajan entre maquinas
    con git autocrlf y el contenido real es el mismo; sin esto, toda comparacion
    reporta falsas divergencias.
    """
    h = hashlib.sha256()
    for root, dirs, files in sorted(os.walk(path)):
        dirs.sort()
        for f in sorted(files):
            full = os.path.join(root, f)
            rel = os.path.relpath(full, path).replace(os.sep, '/')
            h.update(rel.encode('utf-8'))
            with open(full, 'rb') as fh:
                data = fh.read()
            if b'\x00' not in data[:8000]:  # texto: normalizar finales de linea
                data = data.replace(b'\r\n', b'\n')
            h.update(data)
    return h.hexdigest()


def skill_dirs(path):
    if not os.path.isdir(path):
        return {}
    return {
        d: os.path.join(path, d)
        for d in sorted(os.listdir(path))
        if os.path.isdir(os.path.join(path, d)) and os.path.exists(os.path.join(path, d, 'SKILL.md'))
    }


def cargar_repos():
    with open(REGISTRY, encoding='utf-8') as f:
        data = json.load(f)
    return data['repos']


def cargar_tiers():
    """Retorna (nucleo, vault, sin_clasificar) como sets de nombres."""
    if not os.path.exists(TIERS):
        return None, set(), set()
    with open(TIERS, encoding='utf-8') as f:
        data = json.load(f)
    tiers = data.get('tiers', {})
    nucleo = set(tiers.get('nucleo', []))
    vault = set(tiers.get('vault', []))
    return nucleo, vault, set()


def clasificar(store):
    """Clasifica las skills del store. Las no listadas se tratan como nucleo y se advierten."""
    nucleo, vault_tier, _ = cargar_tiers()
    if nucleo is None:
        return set(store), set(), set()
    sin_clasificar = set(store) - nucleo - vault_tier
    return (nucleo | sin_clasificar) & set(store), vault_tier & set(store), sin_clasificar


def comparar(nombre, esperadas, store, store_hashes, destino_skills):
    """Compara un destino contra las skills esperadas. Retorna numero de hallazgos."""
    problemas = 0
    destino = skill_dirs(destino_skills)
    faltan = sorted(set(esperadas) - set(destino))
    sobran_nucleo = sorted(
        n for n in set(destino) - set(esperadas)
        if n in store  # skills del store que no deberian estar aqui (tier incorrecto)
    )
    divergentes = sorted(
        n for n in set(esperadas) & set(destino)
        if store_hashes[n] != hash_tree(destino[n])
    )
    if not faltan and not sobran_nucleo and not divergentes:
        print(f'  ok: {len(set(esperadas) & set(destino))} skills identicas al store')
        return 0
    for n in faltan:
        print(f'  [push] {n}: falta en destino')
        problemas += 1
    for n in sobran_nucleo:
        print(f'  [tier?] {n}: skill del store presente pero fuera de tier para este destino')
        problemas += 1
    for n in divergentes:
        print(f'  [diverge] {n}: contenido distinto — decidir direccion (push/pull)')
        problemas += 1
    return problemas


def auditar():
    store = skill_dirs(STORE_SKILLS)
    store_hashes = {n: hash_tree(p) for n, p in store.items()}
    nucleo, vault_tier, sin_clasificar = clasificar(store)
    print(f'store vault: {len(store)} skills ({len(nucleo)} nucleo, {len(vault_tier)} vault-only)')
    if sin_clasificar:
        print(f'  [!] sin clasificar en tiers (tratadas como nucleo): {", ".join(sorted(sin_clasificar))}')
    problemas = 0

    # El propio vault es un target: su .devin/skills debe tener TODAS las skills del store
    print(f'\n== vault ({VAULT_ROOT}) ==')
    if not os.path.isdir(VAULT_DEVIN_SKILLS):
        print('  [!] sin .devin/skills — el vault no tiene instaladas sus propias skills')
        problemas += 1
    else:
        problemas += comparar('vault', set(store), store, store_hashes, VAULT_DEVIN_SKILLS)

    for repo in cargar_repos():
        nombre, ruta = repo['nombre'], repo['ruta']
        print(f'\n== {nombre} ({ruta}) ==')
        if repo.get('excluido'):
            print(f'  [excluido] {repo.get("motivo", "sin motivo registrado")}')
            continue
        devin = os.path.join(ruta, '.devin')
        if not os.path.isdir(ruta):
            print('  [skip] ruta no existe en esta maquina')
            continue
        if not os.path.isdir(devin):
            print('  [!] sin .devin/ — repo no adoptado')
            problemas += 1
            continue
        problemas += comparar(nombre, nucleo, store, store_hashes, os.path.join(devin, 'skills'))
    print(f'\nauditoria read-only completa: {problemas} hallazgos')


def copiar_skills(origen_dir, destino_dir, nombres):
    os.makedirs(destino_dir, exist_ok=True)
    for n in nombres:
        src = os.path.join(origen_dir, n)
        dst = os.path.join(destino_dir, n)
        if os.path.isdir(dst):
            shutil.rmtree(dst)
        shutil.copytree(src, dst)
        print(f'  copiada {n}')


def push_pull(modo, nombre_repo):
    store = skill_dirs(STORE_SKILLS)
    nucleo, vault_tier, _ = clasificar(store)

    if nombre_repo == 'vault':
        ruta = VAULT_ROOT
        repo_skills_dir = VAULT_DEVIN_SKILLS
        esperadas = set(store)  # el vault recibe todos los tiers
    else:
        repos = {r['nombre']: r for r in cargar_repos()}
        if nombre_repo not in repos:
            print(f'repo desconocido: {nombre_repo}. Registrados: {", ".join(repos)} (o "vault")')
            sys.exit(1)
        if repos[nombre_repo].get('excluido'):
            print(f'{nombre_repo} esta excluido del sync: {repos[nombre_repo].get("motivo", "")}')
            sys.exit(1)
        ruta = repos[nombre_repo]['ruta']
        repo_skills_dir = os.path.join(ruta, '.devin', 'skills')
        esperadas = nucleo

    repo_skills = skill_dirs(repo_skills_dir)

    if modo == '--push-skills':
        store_hashes = {n: hash_tree(p) for n, p in store.items()}
        objetivos = [
            n for n in sorted(esperadas)
            if n not in repo_skills or hash_tree(repo_skills[n]) != store_hashes[n]
        ]
        if not objetivos:
            print('nada que copiar: destino ya esta al dia')
            return
        print(f'se copiaran {len(objetivos)} skills vault -> {nombre_repo}: {", ".join(objetivos)}')
        if input('confirmar [s/N]: ').strip().lower() != 's':
            print('cancelado')
            return
        copiar_skills(STORE_SKILLS, repo_skills_dir, objetivos)
    else:
        repo_hashes = {n: hash_tree(p) for n, p in repo_skills.items()}
        objetivos = [
            n for n in repo_skills
            if n not in store or hash_tree(store[n]) != repo_hashes[n]
        ]
        if not objetivos:
            print('nada que copiar: vault ya esta al dia')
            return
        print(f'se copiaran {len(objetivos)} skills {nombre_repo} -> vault: {", ".join(objetivos)}')
        print('RECUERDA: un pull es una promocion — requiere decision humana (regla vault-devin)')
        print('y despues clasificar el tier en sync-devin.tiers.json si es skill nueva')
        if input('confirmar [s/N]: ').strip().lower() != 's':
            print('cancelado')
            return
        copiar_skills(repo_skills_dir, STORE_SKILLS, objetivos)
    print('completo — re-verificar con auditoria y regenerar MANIFEST.sha256')


if __name__ == '__main__':
    if len(sys.argv) == 1:
        auditar()
    elif len(sys.argv) == 3 and sys.argv[1] in ('--push-skills', '--pull-skills'):
        push_pull(sys.argv[1], sys.argv[2])
    else:
        print(__doc__)
        sys.exit(2)
