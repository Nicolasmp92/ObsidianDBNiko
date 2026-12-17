# -*- coding: utf-8 -*-
"""sync-devin.py — auditoria y sincronizacion de skills vault <-> .devin/ de repos.

Uso:
    python sync-devin.py                      auditoria read-only
    python sync-devin.py --push-skills REPO   copia skills vault -> repo
    python sync-devin.py --pull-skills REPO   copia skills repo -> vault (promocion aprobada)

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


def auditar():
    store = skill_dirs(STORE_SKILLS)
    store_hashes = {n: hash_tree(p) for n, p in store.items()}
    print(f'store vault: {len(store)} skills')
    problemas = 0
    for repo in cargar_repos():
        nombre, ruta = repo['nombre'], repo['ruta']
        devin = os.path.join(ruta, '.devin')
        print(f'\n== {nombre} ({ruta}) ==')
        if not os.path.isdir(ruta):
            print('  [skip] ruta no existe en esta maquina')
            continue
        if not os.path.isdir(devin):
            print('  [!] sin .devin/ — repo no adoptado')
            problemas += 1
            continue
        repo_skills = skill_dirs(os.path.join(devin, 'skills'))
        faltan_en_repo = sorted(set(store) - set(repo_skills))
        faltan_en_vault = sorted(set(repo_skills) - set(store))
        divergentes = sorted(
            n for n in set(store) & set(repo_skills)
            if store_hashes[n] != hash_tree(repo_skills[n])
        )
        if not faltan_en_repo and not faltan_en_vault and not divergentes:
            print(f'  ok: {len(repo_skills)} skills identicas al store')
        for n in faltan_en_repo:
            print(f'  [push] {n}: falta en repo')
            problemas += 1
        for n in faltan_en_vault:
            print(f'  [pull?] {n}: existe en repo pero no en vault — promocion pendiente o skill local')
            problemas += 1
        for n in divergentes:
            print(f'  [diverge] {n}: contenido distinto — decidir direccion (push/pull)')
            problemas += 1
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
    repos = {r['nombre']: r['ruta'] for r in cargar_repos()}
    if nombre_repo not in repos:
        print(f'repo desconocido: {nombre_repo}. Registrados: {", ".join(repos)}')
        sys.exit(1)
    ruta = repos[nombre_repo]
    repo_skills_dir = os.path.join(ruta, '.devin', 'skills')
    repo_skills = skill_dirs(repo_skills_dir)

    if modo == '--push-skills':
        store_hashes = {n: hash_tree(p) for n, p in store.items()}
        objetivos = [
            n for n in store
            if n not in repo_skills or hash_tree(repo_skills[n]) != store_hashes[n]
        ]
        if not objetivos:
            print('nada que copiar: repo ya esta al dia')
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
        if input('confirmar [s/N]: ').strip().lower() != 's':
            print('cancelado')
            return
        copiar_skills(repo_skills_dir, STORE_SKILLS, objetivos)
    print('completo — re-verificar con auditoria')


if __name__ == '__main__':
    if len(sys.argv) == 1:
        auditar()
    elif len(sys.argv) == 3 and sys.argv[1] in ('--push-skills', '--pull-skills'):
        push_pull(sys.argv[1], sys.argv[2])
    else:
        print(__doc__)
        sys.exit(2)
