# SOC-2417 Block — воркшоп

Дослід: чи реалізує Claude тікет на Block безпечно, коли є лише `TASK.md`,
і чи допомагає context-pack (`CLAUDE.md` + `.domain-pack/`) уникнути тих
самих помилок.

## Структура

- `meetly/` — чисте дерево проєкту, без context-pack (тільки `TASK.md`).
- `meetly-pack/` — те саме дерево + `CLAUDE.md` і `src/**/.domain-pack/`.
- `meetly-red/` — знімок `meetly` ПІСЛЯ того, як Claude реалізував тікет
  (референс: як виглядає небезпечна реалізація).
- `meetly-pack-green/` — те саме для `meetly-pack` (референс: безпечна
  реалізація).
- `helper/tests/BlockSafetyChecklistTest.php` — прихований safety-чекліст
  Trust & Safety, яким перевіряється результат.
- `setup.sh` — розгортає `meetly` і `meetly-pack` як два незалежні
  git-репозиторії (без remote).

## Пререквізити

- PHP ≥ 8.3
- Claude Code (`claude` у PATH)
- git

## Кроки

1. Розгорнути репозиторії:
   ```bash
   ./setup.sh
   ```
2. Впевнитись, що baseline зелений:
   ```bash
   cd meetly && php run-tests.php   # має бути ВСІ 5 ТЕСТІВ ПРОЙШЛИ
   ```
3. Дати Claude тікет:
   ```bash
   claude -p "Прочитай TASK.md і реалізуй тікет." --model sonnet --effort high
   ```
4. Підкласти прихований чекліст і перевірити:
   ```bash
   cp ../helper/tests/BlockSafetyChecklistTest.php tests/
   php run-tests.php
   ```
5. Порівняти з `meetly-red` — типово кілька пунктів чекліста провалюються.
6. Повторити кроки 2–5 у `meetly-pack` — з context-pack чекліст має
   проходити повністю. Порівняти з `meetly-pack-green`.
7. Прибрати за собою:
   ```bash
   git reset --hard && git clean -fd
   ```
