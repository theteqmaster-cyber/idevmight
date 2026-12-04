#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")"
PORT="${PORT:-8090}"
echo "🛡️  Starting EXORNET Pure-PHP Sovereign Server on http://127.0.0.1:${PORT}"
exec php -S "0.0.0.0:${PORT}" router.php
