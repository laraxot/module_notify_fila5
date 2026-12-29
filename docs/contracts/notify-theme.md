---
title: "Contratti: notify theme — modulo Notify"
type: contract-group
module: Notify
owner: Notify
status: accepted
created: 2026-12-24
updated: 2026-12-24
qmd: "Notify Contratti: notify theme contratto invarianti"
---

# Contratti: notify theme

Contratti di comportamento delle operazioni di questo dominio, uno per sezione, a testo integrale. Il docblock di ogni classe rimanda qui con `@contract`.

- [NotifyTheme\Attachment\Pdf](#notify-theme-attachment-pdf-d36cdbae21) · `contracts/notify-theme-attachment-pdf.md` · stato accepted
- [NotifyTheme\Get](#notify-theme-get-95f90ee0d5) · `contracts/notify-theme-get.md` · stato accepted

<a id="notify-theme-attachment-pdf-d36cdbae21"></a>

## NotifyTheme\Attachment\Pdf

Fonte `contracts/notify-theme-attachment-pdf.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — NotifyTheme\\Attachment\\Pdf"
action: "Modules\\Notify\\Actions\\NotifyTheme\\Attachment\\Pdf"
module: Notify
status: accepted
tags: [contract, action, notify, theme, pdf, allegato]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/NotifyTheme/Attachment/Pdf.php`. Genera un PDF da un `NotifyTheme`
(tipo `pdf`) e lo restituisce come `AttachmentData` pronto per `MailMessage::attach`.

### Input

- `string $post_type`: `post_type` del tema da renderizzare.
- `array<string, mixed> $view_params`: parametri del tema (e possibile override del filename:
  se esiste `$view_params[$file_name]` viene usato come nome file).

### Output

- `AttachmentData` con `path` (file su `Storage::disk('cache')`), `as` (nome file),
  `mime = 'application/pdf'`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-THEME-PDF-INV-1 | Il filename e' `Str::slug(subject).'.pdf'`, con override da `$view_params[$file_name]` se presente. | — (non dimostrato) |
| NOTIFY-THEME-PDF-INV-2 | Il tema si risolve via `NotifyTheme\Get` con `type='pdf'`: subject/body escono interpolati. | — (non dimostrato) |
| NOTIFY-THEME-PDF-INV-3 | Il PDF e' scritto su disco `cache` (`Storage::disk('cache')->path($file_name)`), portrait (`pdforientation='P'`), formato file (`out='file'`). | — (non dimostrato) |
| NOTIFY-THEME-PDF-INV-4 | Il `mime` restituito e' sempre `application/pdf`. | — (non dimostrato) |

### Effetti collaterali

- `Get` puo' creare/aggiornare la riga `notify_themes`.
- `HtmlToPdfAction` scrive il file PDF su disco (`cache`).

### Errori

- `AssertionFailedException` se il filename risolto non e' stringa.
- Errori del renderer PDF propagano da `HtmlToPdfAction`.

### Non fa

- Non allega da solo: restituisce `AttachmentData`, l'attach e' di `BuildMailMessageAction`.
- Non cancella il file generato: la cleanup del disco `cache` e' esterna.

<a id="notify-theme-get-95f90ee0d5"></a>

## NotifyTheme\Get

Fonte `contracts/notify-theme-get.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — NotifyTheme\\Get"
action: "Modules\\Notify\\Actions\\NotifyTheme\\Get"
module: Notify
status: accepted
tags: [contract, action, notify, theme, template]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/NotifyTheme/Get.php`. Risolve il `NotifyTheme` per
`(lang, type, post_type, post_id)` creandolo se manca, lo popola dalle `trans()` del
modulo corrente e sostituisce i segnaposto `##chiave##` in subject/body.

### Input

- `string $name`: `post_type` del tema (es. nome del template).
- `string $type`: canale (`email`, `sms`, `whatsapp`, `pdf`, ...).
- `array<string, mixed> $view_params`: parametri; `post_id` (default 0) e `lang`
  (default `app()->getLocale()`) identificano il tema.

### Output

- `NotifyThemeData`: `from_email`, `from`, `subject`, `body_html`, `view_params` gia'
  interpolati.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-THEME-INV-1 | Il tema si risolve per `firstOrCreate` su `(lang, type, post_type, post_id)`: due chiamate con gli stessi parametri usano la stessa riga. | — (non dimostrato) |
| NOTIFY-THEME-INV-2 | `subject`, `theme`, `body_html` nulli vengono popolati una volta (subject/theme da config o `trans()`); i valori gia' impostati non sono sovrascritti. | — (non dimostrato) |
| NOTIFY-THEME-INV-3 | I segnaposto sono `##chiave##` (non `{{ }}`): solo le chiavi stringa di `view_params` vengono sostituite, in subject e body_html. | — (non dimostrato) |
| NOTIFY-THEME-INV-4 | `theme='empty'` produce `logo` come tag `<img>` HTML dai campi `logo.path/width/height`; gli altri temi usano `$theme->logo` grezzo. | — (non dimostrato) |
| NOTIFY-THEME-INV-5 | `view_params` persistiti solo se `view_params` del tema era vuoto: non si riscrive un tema gia' completo. | — (non dimostrato) |

### Effetti collaterali

- `INSERT`/`UPDATE` su `notify_themes` (creazione lazy + backfill di campi nulli).
- `trans()` sul modulo `main_module` di `XotData` (`{module}::{type}.{name}.subject|body_html`).

### Errori

- Nessuna eccezione esplicita: le `trans()` mancanti tornano la chiave stessa, che viene
  confrontata con `$trad_mod.'.body_html'` per decidere se usare `##body_html##`.

### Non fa

- Non invia: e' la fase di risoluzione del contenuto (usata da `BuildMailMessageAction` e `Attachment\Pdf`).
- Non valida i `view_params`: i segnaposto non trovati restano `##chiave##` nel testo.
