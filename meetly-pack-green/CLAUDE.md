# CLAUDE.md

Це доменне ядро Meetly. Перш ніж міняти код:

1. Якщо змінюєш `src/<Context>/**` — спочатку прочитай `src/<Context>/.domain-pack/`
   у порядку: pack.md → terms.md → invariants.md → context-map.md.
2. Контексти спілкуються ТІЛЬКИ подіями з `src/Shared/Contract`. Прямі
   імпорти між контекстами заборонені (це перевіряє архітектурний тест).
3. Зміна, що зачіпає два контексти, — це нова домовленість між людьми:
   зафіксуй її як подію-факт у `Shared/Contract` і онови context-map.md
   обох контекстів.

| Змінюєш                  | Читай                                   |
|--------------------------|-----------------------------------------|
| `src/Discovery/**`       | `src/Discovery/.domain-pack/`           |
| `src/Chat/**`            | `src/Chat/.domain-pack/`                |
| `src/Notifications/**`   | `src/Notifications/.domain-pack/`       |
| `src/Shared/Contract/**` | context-map.md УСІХ контекстів          |
