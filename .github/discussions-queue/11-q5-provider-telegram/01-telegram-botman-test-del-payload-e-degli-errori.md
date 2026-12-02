---
title: "Q5 · Telegram Botman: test del payload e degli errori: come lo affrontiamo?"
category: Ideas
milestone: 11
---

**Milestone:** [Q5 · Provider Telegram](https://github.com/laraxot/module_notify_fila5/milestone/11) · **Issue:** #907

## Contesto

app/Actions/Telegram/SendBotmanTelegramAction.php (176 righe) senza test dedicato del payload.

## Proposta di partenza

Test con Http::fake su successo, chat_id errato, token scaduto.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.
