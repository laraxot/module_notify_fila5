---
title: "Notify Module Documentation"
type: index
tags: [notify, docs]
module: Notify
created: 2026-07-20
updated: 2026-12-24
qmd: "notify documentazione index module documentation notifiche canali contratti ADR"
issues:
  - "https://github.com/laraxot/module_notify_fila5/issues/56"
  - "https://github.com/laraxot/module_notify_fila5/issues/81"
discussions:
  - "https://github.com/laraxot/module_notify_fila5/discussions/57"
related:
  - ../README.md
  - wiki/reference/raccolta-funzionalita.md
  - contracts/index.md
  - adr/index.md
---

# Notify Module Documentation

Indice canonico della documentazione del modulo Notify: notifiche multi-canale
(email, SMS, WhatsApp, Telegram e push), template, provider e contratti delle
Action.

## Scopo e principi

- **Modularità:** il modulo resta riusabile tra progetti e tenant.
- **Estensibilità:** nuovi provider entrano tramite le astrazioni esistenti,
  senza duplicare la logica dei canali.
- **Affidabilità:** error handling, logging e queueing sono parte del contratto
  di consegna.

## Architettura e configurazione

- [Scopo](wiki/reference/raccolta-funzionalita.md#scopo-5d013d0bdc)
- [Architettura](wiki/argomenti/architettura.md#architecture-b82bfe7e81)
- [Struttura del progetto](wiki/reference/raccolta-funzionalita.md#project-structure-a57cabbf6c)
- [Sistema mail su database](wiki/reference/raccolta-architettura.md#database-mail-system-3365cd9b5f)
- [Provider di notifica](wiki/reference/raccolta-conoscenza.md#notification-providers-guide-eef2c5ae82)
- [Layout mail](wiki/reference/raccolta-interfaccia.md#mail-layouts-guide-5c53bc820f)
- [Migrazione dei template mail](wiki/reference/raccolta-architettura.md#mail-template-migration-guide-88f9133e83)
- [Design moderno delle email](wiki/reference/raccolta-interfaccia.md#modern-email-design-patterns-243aaceead)
- [Configurazione SMS](wiki/reference/raccolta-strumenti.md#sms-config-structure-b742ed8089)
- [Traduzioni Notify](./notify-translation-guide.md)

## Canali

- [Panoramica notifiche](wiki/reference/raccolta-funzionalita.md#readme-8e486f9c1c)
- [Notifiche multi-canale](wiki/reference/raccolta-funzionalita.md#multi-channel-notifications-6303ec5d66)
- [Implementazione SMS](wiki/reference/raccolta-funzionalita.md#sms-implementation-details-29a6d27ffb)
- [Guida Telegram](wiki/reference/raccolta-conoscenza.md#telegram-notifications-guide-5f0cc74639)

## Contratti, decisioni e lavoro corrente

- [Contratti delle Action](contracts/index.md)
- [Decisioni architetturali](./adr/index.md)
- [Story BMAD](stories/)
- [Funzionalità mancanti](wiki/reference/raccolta-funzionalita.md#missing-features-6d3ac5c262)
- [Roadmap dei miglioramenti](wiki/reference/raccolta-storie-e-requisiti.md#roadmap-miglioramenti-0dec695414)
- [Changelog](./CHANGELOG.md)

## Regola di manutenzione

Questo file è un indice, non un archivio di sessioni. Le decisioni durature
vanno in ADR o nella wiki del modulo; gli esiti di lavoro vanno nelle story
BMAD. La documentazione storica resta in `archive/docs-legacy/` quando esiste,
senza duplicare il contenuto nell'indice corrente.

## Altre voci

- [Purpose](wiki/reference/raccolta-funzionalita.md#purpose-8379d77865)
- [BMAD](wiki/argomenti/documentazione-e-agenti-1.md#00-index-de1deac14f)
- [ECC](wiki/argomenti/documentazione-e-agenti-1.md#00-index-f2ea291f2e)
- [Troubleshooting](wiki/reference/raccolta-interfaccia.md#troubleshooting-4fdfa57f3f)
- [Documentazione generale del progetto](../../../../docs/README.md)
- [Modulo Xot](../../Xot/docs/README.md)
- [Modulo Lang](../../Lang/docs/README.md)
- [Modulo UI](../../UI/docs/README.md)
- [Convenzioni di Naming](wiki/reference/raccolta-interfaccia.md#naming-conventions-fe596465ba) - Standard per i nomi di file e classi
- [Template email](wiki/reference/raccolta-funzionalita.md#index-4cb6a6b4c7) - Indice della documentazione sui template email
- [Notifiche](wiki/reference/raccolta-funzionalita.md#index-b7c02cf400) - Indice della documentazione sulle notifiche
