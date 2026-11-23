---
title: "gemini overview"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "gemini overview"
issues: []
discussions: []
---

# GEMINI Overview

Panoramica del progetto Laravel per agenti Gemini.

## Progetto

Questo è un progetto Laravel che fornisce un tema "meetup" per Laravel meetups. Usa un'architettura modulare chiamata "Laraxot", dove le feature sono separate in moduli. Il progetto usa tecnologie moderne come Folio (file-based routing) e Volt (single-file Livewire components), e Filament per l'admin panel.

---

title: "gemini overview"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "gemini overview"
issues: []
discussions: []
## Building and Running

### Setup

```bash
# Dalla cartella laravel
composer run setup
```

Questo installerà:
- Composer dependencies
- Crea .env file
- Genera application key
- Esegue migrazioni database
- Installa NPM dependencies
- Build frontend assets

---

### Development

```bash
# Dalla cartella laravel
composer run dev
```

Avvia:
- Laravel dev server su `http://127.0.0.1:8000`
- Queue listener
- Log watcher
- Vite dev server

---

### Testing

```bash
composer run test
```

---

## Development Conventions

- **Architecture**: "Laraxot" modular architecture
- **Frontend**: Folio + Volt per pagine pubbliche
- **Code Quality**: PHPStan level 10 obbligatorio
- **Documentation**: Ogni modulo/tema ha `docs/` directory

---

## 🔗 Link

- [Indice GEMINI](./gemini-split-index.md)
<<<<<<< .merge_file_UiIC2T
<<<<<<< .merge_file_w0Jcze
- [GEMINI.md originale](../../GEMINI.md)
=======
- [gemini.md originale](../../gemini.md)
>>>>>>> .merge_file_rYcBxS
=======
<<<<<<< .merge_file_aQqsce
- [GEMINI.md originale](../../GEMINI.md)
=======
- [gemini.md originale](../../gemini.md)
>>>>>>> .merge_file_4bqmia
>>>>>>> .merge_file_B1r78e
- [Index principale](./index.md)
