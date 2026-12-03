---
title: "Q8 · Netfun: mb_convert_encoding del testo: come lo affrontiamo?"
category: Ideas
milestone: 14
---

**Milestone:** [Q8 · SMS e Netfun](https://github.com/laraxot/module_notify_fila5/milestone/14) · **Issue:** #962

## Contesto

SendNetfunSMSAction usa Safe\mb_convert_encoding: verificare la codifica attesa dall'API e gli accenti.

## Proposta di partenza

Test con testo accentato ed emoji.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.
