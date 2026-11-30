#!/usr/bin/env bash
# QA-bot headless: audita el vault (o una ruta) con Gemini CLI.
# Uso:  bash .gemini/qa.sh [ruta_opcional]
# Env:  MODEL=<modelo> para sobreescribir el modelo.
# Salida: 02_Outputs/QA/qa-<fecha>-<hora>.md
set -euo pipefail
cd "$(dirname "$0")/.."

MODEL="${MODEL:-gemini-3.5-flash-lite}"
TARGET="${1:-el vault completo}"
STAMP=$(date +%Y-%m-%d-%H%M)
OUT="02_Outputs/QA/qa-${STAMP}.md"
mkdir -p "02_Outputs/QA"

PROMPT="Actua como QA-bot segun tu GEMINI.md. Audita: ${TARGET}.
Excluye .git, .obsidian, .devin, .gemini y 99_Archivados.
Entrega el reporte en el formato definido en GEMINI.md. No modifiques nada."

gemini -m "$MODEL" -p "$PROMPT" --output-format text | tee "$OUT"
echo
echo "Reporte guardado en: $OUT"
