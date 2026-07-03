# Notifications — карта контексту

Повний список PHP-контрактів — у `src/Shared/Contract`; тут фіксується
лише значення кожного факту для Notifications.

Вхідні факти:

- **MatchCreated** означає: обидва учасники пари дізнаються про метч.
- **UserBlocked**, **ConversationClosedForBlock** означають: сталася
  safety-подія — Notifications знає про неї, але сповіщень не породжує
  (див. invariants.md).

Вихідних фактів немає: Notifications — кінцевий споживач, він нічого
не публікує.
