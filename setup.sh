#!/usr/bin/env bash
set -euo pipefail

# Розгортає meetly і meetly-pack як два незалежні git-репозиторії
# (без жодного remote) прямо тут, у папці all/.
# Запускати з будь-якого місця — скрипт орієнтується на свою власну локацію.

DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"

init_repo() {
  local path="$1"

  if [[ ! -d "$path" ]]; then
    echo "!! $path не знайдено, пропускаю" >&2
    return
  fi

  if [[ -d "$path/.git" ]]; then
    echo "== $path вже git-репозиторій, пропускаю"
    return
  fi

  (cd "$path" && git init -q && git add -A && git commit -qm "meetly/core")
  echo "== $path розгорнуто як окремий репозиторій"
}

init_repo "$DIR/meetly"
init_repo "$DIR/meetly-pack"
