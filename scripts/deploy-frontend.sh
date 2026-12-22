#!/usr/bin/env bash
# Build frontend/ and publish the result to the `deploy` branch
# (same job as .github/workflows/deploy-frontend.yml, run locally).
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
REMOTE_URL="$(git -C "$ROOT" remote get-url origin)"
SHA="$(git -C "$ROOT" rev-parse --short HEAD)"
OUT="$(mktemp -d)"
trap 'rm -rf "$OUT"' EXIT

(cd "$ROOT/frontend" && npm ci --no-audit --no-fund && npm run build)

if git ls-remote --exit-code --heads "$REMOTE_URL" deploy >/dev/null; then
  git clone -q --depth 1 -b deploy "$REMOTE_URL" "$OUT"
else
  git init -q -b deploy "$OUT" && git -C "$OUT" remote add origin "$REMOTE_URL"
fi
find "$OUT" -mindepth 1 -maxdepth 1 ! -name .git -exec rm -rf {} +
cp -a "$ROOT/frontend/dist/." "$OUT/"
cd "$OUT"
git -c core.autocrlf=false add -A
if git diff --cached --quiet; then echo "No changes to deploy"; exit 0; fi
git commit -q -m "Deploy $SHA (local)"
git push -q origin deploy
echo "Pushed deploy branch ($SHA)"
