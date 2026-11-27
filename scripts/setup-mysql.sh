#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
PHP_BIN="${PHP_BIN:-/Applications/XAMPP/xamppfiles/bin/php}"
MYSQL_BIN="${MYSQL_BIN:-/Applications/XAMPP/xamppfiles/bin/mysql}"

cd "$ROOT"

# Prefer TCP — XAMPP socket under /var/mysql can be unreadable without elevated perms
MYSQL_ARGS=(-h 127.0.0.1 -P 3306 -u root)

if ! "$MYSQL_BIN" "${MYSQL_ARGS[@]}" -e "SELECT 1" >/dev/null 2>&1; then
  echo "MySQL is not running. Start MySQL in the XAMPP control panel, then re-run this script."
  exit 1
fi

"$MYSQL_BIN" "${MYSQL_ARGS[@]}" -e "CREATE DATABASE IF NOT EXISTS bikenix CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
"$PHP_BIN" artisan migrate:fresh --seed --force
"$PHP_BIN" artisan storage:link || true
echo "BikeNix MySQL database is ready. Run: php artisan serve"
