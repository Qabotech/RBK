#!/usr/bin/env bash
# Builds the site and publishes it to the `deploy` branch, which Hostinger pulls
# into public_html/rbk.
#
# deploy branch layout (= the server folder):
#   .htaccess        rewrites every request into public/ (nothing else is reachable)
#   app/ bootstrap/ config/ database/ lang/ routes/ resources/ storage/
#   artisan composer.json composer.lock   (Hostinger runs `composer install` on pull)
#   public/index.php                       Laravel, answers /api/*
#   public/index.html + public/assets/     the built Vue app
#
# Only committed files are deployed (git archive of HEAD), so commit first.
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
cd "$ROOT"

if [[ -n "$(git status --porcelain -- app bootstrap config database lang routes resources public frontend composer.json composer.lock)" ]]; then
  echo "Uncommitted changes in deployed paths: commit them first." >&2
  exit 1
fi

REMOTE_URL="$(git remote get-url origin)"
SHA="$(git rev-parse --short HEAD)"
BRANCH="$(git rev-parse --abbrev-ref HEAD)"
WORK="$(mktemp -d)"
trap 'rm -rf "$WORK"' EXIT

echo "==> Building frontend"
(cd frontend && npm ci --no-audit --no-fund && npm run build)

echo "==> Preparing deploy branch"
if git ls-remote --exit-code --heads "$REMOTE_URL" deploy >/dev/null; then
  git clone -q --depth 1 -b deploy "$REMOTE_URL" "$WORK/out"
else
  git init -q -b deploy "$WORK/out"
  git -C "$WORK/out" remote add origin "$REMOTE_URL"
fi
OUT="$WORK/out"
find "$OUT" -mindepth 1 -maxdepth 1 ! -name .git -exec rm -rf {} +

# Backend (only what the server needs)
git -c core.autocrlf=false archive HEAD app bootstrap config database lang routes resources storage public artisan composer.json composer.lock \
  | tar -x -C "$OUT"
rm -rf "$OUT/public/build" "$OUT/resources/js" "$OUT/resources/css"

# Frontend build into public/
cp -a frontend/dist/. "$OUT/public/"

# Server-side files
# (taken from git, not the working copy, so line endings stay LF)
git show HEAD:scripts/deploy/root.htaccess > "$OUT/.htaccess"
git show HEAD:scripts/deploy/gitignore > "$OUT/.gitignore"
git show HEAD:scripts/deploy/after-pull.sh > "$OUT/after-pull.sh"

echo "==> Publishing"
cd "$OUT"
git -c core.autocrlf=false add -A
if git diff --cached --quiet; then
  echo "No changes to deploy"
  exit 0
fi
git -c user.name="$(git -C "$ROOT" config user.name)" -c user.email="$(git -C "$ROOT" config user.email)" \
  commit -q -m "Deploy $SHA from $BRANCH"
git push -q origin deploy
echo "Pushed deploy branch ($SHA). Now pull it on Hostinger (see README)."
