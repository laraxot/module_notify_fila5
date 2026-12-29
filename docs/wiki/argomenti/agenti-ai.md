---
title: "Notify · Agenti AI"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, notify, agenti-ai]
qmd: "Notify Agenti AI"
---

# Notify · Agenti AI

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [🚀 GSD Workflow (Get Shit Done)](#01-gsd-workflow-2-faa2eb017e) · `ai-agents/01-gsd-workflow-2.md`
- [🎨 BMAD Workflow (Breakthrough Method for Agile AI-Driven Development)](#02-bmad-workflow-2-25068b75fc) · `ai-agents/02-bmad-workflow-2.md`
- [🏛️ Architecture Zen Philosophy](#03-architecture-zen-2-2143154b7e) · `ai-agents/03-architecture-zen-2.md`
- [🎨 Filament Forms & Tables Philosophy](#04-filament-philosophy-2-315d0a3abb) · `ai-agents/04-filament-philosophy-2.md`
- [📋 Front Office Pages Audit Checklist](#05-front-office-audit-2-be67afd31c) · `ai-agents/05-front-office-audit-2.md`
- [🎨 Cinematic Effects & Particles](#06-cinematic-effects-2-2cba442654) · `ai-agents/06-cinematic-effects-2.md`
- [🎨 MCP Servers per Tailwind CSS & UI Frameworks](#07-mcp-tailwind-ui-2-1afdf67773) · `ai-agents/07-mcp-tailwind-ui-2.md`
- [Verified Commit Governance](#08-verified-commit-governance-2-4870e03fe8) · `ai-agents/08-verified-commit-governance-2.md`
- [NotebookLM Skill - Guida Installazione e Utilizzo](#09-notebooklm-skill-2-8358742576) · `ai-agents/09-notebooklm-skill-2.md`
- [Gemini AI Guidelines (../../../wiki/integrations/_da-riconciliare/gemini-2.md) Index](#index-2-39265b1983) · `ai-agents/split/gemini/index-2.md`
- [SuperMemory - AI Memory Infrastructure](#supermemory-quickstart-2-d7647620ec) · `supermemory-quickstart-2.md` · stato draft
- [🦸 Superpowers Installation Summary](#installation-summary-3-3d2caf0124) · `superpowers/installation-summary-3.md` · stato draft
  - variante [`superpowers/installation-summary-2.md`](#installation-summary-2-1b7bd25128)
- [Gemini Rules (Modular)](#gemini-2-d90e26be7f) · `wiki/integrations/_da-riconciliare/gemini-2.md`
- [Divergenza: gemini-2.md](#gemini-2.divergenza-c9ef9a3895) · `wiki/integrations/_da-riconciliare/gemini-2.divergenza.md`
- [SuperMemory - AI Memory Infrastructure](#supermemory-quickstart-2-1fe43301b4) · `wiki/integrations/_da-riconciliare/supermemory-quickstart-2.md`
  - variante [`wiki/integrations/_da-riconciliare/supermemory-quickstart-3.md`](#supermemory-quickstart-3-b9acae0508)
  - variante [`wiki/integrations/_da-riconciliare/supermemory-quickstart-4.md`](#supermemory-quickstart-4-7ffe10ec6b)

<a id="01-gsd-workflow-2-faa2eb017e"></a>

## 🚀 GSD Workflow (Get Shit Done)

Fonte `ai-agents/01-gsd-workflow-2.md`

**Part of**: [00-INDEX.md](../../ai-agents/00-INDEX.md) — AI Agents Coordination  
**Related**: [02-bmad-workflow-2.md](#02-bmad-workflow-2-25068b75fc) — BMAD Method

#### 📋 Overview

#### 🔧 Installation

```bash
# Interactive install
npx get-shit-done-cc@latest

# Non-interactive (specific runtime)
npx get-shit-done-cc --claude --global
npx get-shit-done-cc --opencode --global
npx get-shit-done-cc --gemini --global
```

**Verify**:
```bash
/gsd:help    # Claude Code / Gemini
/gsd-help    # OpenCode
$gsd-help    # Codex
```

---

#### 📊 Core Workflow

##### 1. New Project
```bash
/gsd:new-project [--auto]
```
- Questions → Research → Requirements → Roadmap

##### 2. Phase Workflow
```bash
# For each phase:
/gsd:discuss-phase 1      # Capture decisions
/gsd:plan-phase 1         # Research + planning
/gsd:execute-phase 1      # Implementation
/gsd:verify-work 1        # Human verification
/gsd:ship 1               # Create PR
```

##### 3. Milestone Management
```bash
/gsd:complete-milestone   # Archive milestone
/gsd:new-milestone        # Start new version
```

---

#### 🎯 Wave Execution

```
WAVE 1 (parallel)     WAVE 2 (parallel)     WAVE 3
┌─────────┐ ┌─────────┐  ┌─────────┐ ┌─────────┐  ┌─────────┐
│ Plan 01 │ │ Plan 02 │→ │ Plan 03 │ │ Plan 04 │→ │ Plan 05 │
│ User    │ │ Product │  │ Orders  │ │ Cart    │  │ Checkout│
│ Model   │ │ Model   │  │ API     │ │ API     │  │ UI      │
└─────────┘ └─────────┘  └─────────┘ └─────────┘  └─────────┘
```

- **Independent plans** → Same wave → Executed in parallel
- **Dependent plans** → Next wave → Wait for dependencies

---

#### 🛠️ Commands Reference

##### Core Commands
| Command | Description |
|---------|-------------|
| `/gsd:new-project` | Initialize complete project |
| `/gsd:discuss-phase [N]` | Capture implementation decisions |
| `/gsd:plan-phase [N]` | Research + plan for phase |
| `/gsd:execute-phase <N>` | Execute all plans in parallel waves |
| `/gsd:verify-work [N]` | Manual user acceptance testing |
| `/gsd:ship [N] [--draft]` | Create PR from verified work |
| `/gsd:complete-milestone` | Archive milestone, tag release |
| `/gsd:new-milestone [name]` | Start new version |

##### Navigation & Utils
| Command | Description |
|---------|-------------|
| `/gsd:progress` | Where am I? What's next? |
| `/gsd:help` | Show all commands |
| `/gsd:update` | Update GSD |
| `/gsd:pause-work` | Create handoff (mid-phase) |
| `/gsd:resume-work` | Resume session |
| `/gsd:settings` | Configure workflow |
| `/gsd:set-profile <profile>` | quality/balanced/budget/inherit |
| `/gsd:add-todo [desc]` | Capture idea for later |
| `/gsd:debug [desc]` | Systematic debugging |
| `/gsd:health [--repair]` | Verify `.planning/` integrity |
| `/gsd:stats` | Project statistics |

##### Quick Mode (Ad-hoc Tasks)
```bash
/gsd:quick [--full] [--discuss] [--research]
```
- `--discuss`: Capture context before planning
- `--research`: Investigate approaches before planning
- `--full`: Enable plan-checking + verification

---

#### 📁 State Files

GSD maintains these files always loaded in context:

| File | Purpose |
|------|---------|
| `PROJECT.md` | Project vision |
| `research/` | Ecosystem knowledge |
| `requirements-2.md` | Scoped requirements v1/v2 |
| `ROADMAP.md` | Where you're going |
| `state-2.md` | Decisions, blockers, memory |
| `plan-2.md` | Atomic task with XML structure |
| `summary-2.md` | What happened, commit history |

---

#### 🎯 Model Profiles

| Profile | Planning | Execution | Verification |
|---------|----------|-----------|--------------|
| **quality** | Opus | Opus | Sonnet |
| **balanced** (default) | Opus | Sonnet | Sonnet |
| **budget** | Sonnet | Sonnet | Haiku |
| **inherit** | Inherit | Inherit | Inherit |

```bash
/gsd:set-profile budget
```

---

#### ✅ Best Practices

##### DO
- ✅ Use `/gsd:discuss-phase` before planning
- ✅ Verify with `/gsd:verify-work` before shipping
- ✅ Create atomic commits per task
- ✅ Update state-2.md after each session

##### DON'T
- ❌ Skip discussion phase
- ❌ Ship without verification
- ❌ Use wrong profile for production
- ❌ Forget to update state files

---

#### 🔗 Related Documentation

- **BMAD Method**: [02-bmad-workflow-2.md](#02-bmad-workflow-2-25068b75fc)
- **Architecture**: [03-architecture-zen-2.md](#03-architecture-zen-2-2143154b7e)
- **External**: https://github.com/gsd-build/get-shit-done

---

**Last Updated**: 2026-03-20  
**Status**: ✅ Active  
**Enforcement**: Code Review + Pre-commit Hook


<a id="02-bmad-workflow-2-25068b75fc"></a>

## 🎨 BMAD Workflow (Breakthrough Method for Agile AI-Driven Development)

Fonte `ai-agents/02-bmad-workflow-2.md`

**Part of**: [00-INDEX.md](../../ai-agents/00-INDEX.md) — AI Agents Coordination  
**Related**: [01-gsd-workflow-2.md](#01-gsd-workflow-2-faa2eb017e) — GSD Method

#### 📋 Overview

#### 🔧 Installation

```bash
# Interactive install
npx bmad-method install

# Non-interactive (CI/CD)
npx bmad-method install \
  --directory /path/to/project \
  --modules bmm \
  --tools claude-code \
  --yes

# Prerelease
npx bmad-method@next install
```

**Post-Install**:
```bash
bmad-help  # Ask for help
```

---

#### 🎯 Specialized Agents (12+)

| Agent | Role | When to Use |
|-------|------|-------------|
| **PM** | Product Manager | Requirements, prioritization |
| **Architect** | System Architect | Architecture decisions |
| **Developer** | Implementation | Code implementation |
| **UX Designer** | UI/UX Design | User experience |
| **QA** | Quality Assurance | Testing, verification |
| **Analyst** | Research | Benchmarking, analysis |
| **Scrum Master** | Process | Agile workflow |
| **+ 5 more** | Various | Specialized tasks |

---

#### 📊 Modules

| Module | Purpose | Workflows |
|--------|---------|-----------|
| **BMM** (BMad Method) | Core framework | 34+ workflows |
| **BMB** (BMad Builder) | Custom agents | Create custom workflows |
| **TEA** (Test Architect) | Test strategy | Risk-based testing |
| **BMGD** (Game Dev) | Game development | Unity, Unreal, Godot |
| **CIS** (Creative Intelligence) | Innovation | Brainstorming, design thinking |

---

#### 🎭 Party Mode

Bring multiple agent personas into one session to collaborate:

```bash
bmad-party --agents pm,architect,developer
```

Agents discuss together and reach consensus.

---

#### 🛠️ Core Workflows

##### 1. Analysis Phase
- Requirements gathering
- Stakeholder analysis
- Risk assessment

##### 2. Planning Phase
- Architecture design
- Task breakdown
- Estimation

##### 3. Implementation Phase
- Code generation
- Review cycles
- Testing

##### 4. Verification Phase
- UAT
- Quality gates
- Documentation

---

#### ✅ Best Practices

##### DO
- ✅ Use specialized agents for their domain
- ✅ Engage in structured discussions
- ✅ Document decisions in state-2.md
- ✅ Update requirements as you learn

##### DON'T
- ❌ Skip analysis phase
- ❌ Use generic agent for specialized tasks
- ❌ Forget to capture learnings
- ❌ Work without clear requirements

---

#### 🔗 Related Documentation

- **GSD Method**: [01-gsd-workflow-2.md](#01-gsd-workflow-2-faa2eb017e)
- **Architecture**: [03-architecture-zen-2.md](#03-architecture-zen-2-2143154b7e)
- **External**: https://github.com/bmad-code-org/BMAD-METHOD
- **Docs**: https://docs.bmad-method.org

---

**Last Updated**: 2026-03-20  
**Status**: ✅ Active  
**Enforcement**: Code Review + Pre-commit Hook


<a id="03-architecture-zen-2-2143154b7e"></a>

## 🏛️ Architecture Zen Philosophy

Fonte `ai-agents/03-architecture-zen-2.md`

**Part of**: [00-INDEX.md](../../ai-agents/00-INDEX.md) — AI Agents Coordination  
**Related**: [04-filament-philosophy-2.md](#04-filament-philosophy-2-315d0a3abb) — Filament Widgets

#### 🔴 Fundamental Rules
##### 1. **NO Themes/*/Http/Livewire/**

##### 2. **NO laravel/docs/**

**Philosophy**: Documentation distributed, close to code.

```
❌ WRONG
laravel/docs/
  ├── COMPOSER_RULE.md
  └── FILAMENT_RULE.md

✅ CORRECT
docs/                          # Only CROSS-MODULE documents
  ├── ARCHITECTURE_ZEN.md
  └── multi-agent-coordination-2.md

Modules/Predict/docs/          # Predict-specific docs
  ├── PHILOSOPHY.md
  ├── WIDGETS.md
  └── SEEDERS.md

Themes/TwentyOne/docs/         # Theme-specific docs
  ├── DESIGN_SYSTEM.md
  └── KINETIC_WEB_DESIGN.md
```

**Why**:
- **Documentation close to code** = Easier to maintain
- **docs/ root** = Only cross-module documents
- **Module docs** = Module-specific documentation
- **Theme docs** = Theme-specific design system

---

##### 3. **NO foreach in blade for lists**

**Philosophy**: Filament Tables does everything.

```blade
❌ WRONG
@foreach($predicts as $predict)
    <div class="card">{{ $predict->title }}</div>
@endforeach

✅ CORRECT
<x-page side="content" slug="predicts.index" />

// JSON: predicts.index.json
{
  "type": "widget",
  "data": {
    "view": "pub_theme::filament.widgets.predict-table",
    "widget": "Modules\\Predict\\Filament\\Widgets\\PredictTableWidget"
  }
}
```

**Why**:
- **Filament Table** = Search, filters, sorting, pagination (automatic)
- **NO foreach** = NO logic in blade
- **Widget** = Reusable, testable, maintainable

---

##### 4. **NO Blade Logic**

**Philosophy**: Blade is presentation only.

```blade
❌ WRONG
@php
    $probability = $predict->transactions()->sum('amount');
    $participants = $predict->transactions()->distinct('user_id')->count();
@endphp

✅ CORRECT
// Action class
class CalculatePredictStatsAction {
    public function execute(Predict $predict): array {
        return [
            'probability' => $predict->transactions()->sum('amount'),
            'participants' => $predict->transactions()->distinct('user_id')->count(),
        ];
    }
}

// Blade
{{ $stats['probability'] }}
```

**Why**:
- **Blade** = Presentation only (HTML, CSS classes)
- **Actions** = Business logic
- **Components** = Complex presentation logic

---

#### 🧠 Zen Philosophy

##### Theme is the Dress

> **"Module is the body, theme is the dress"**

**Module (Body)**:
- ✅ Business logic
- ✅ Data models
- ✅ Filament Widgets
- ✅ Actions, Services
- ✅ Seeders, Migrations

**Theme (Clothing)**:
- ✅ Layout (app.blade.php)
- ✅ CSS (Tailwind)
- ✅ Aesthetic components
- ✅ Folio pages (routing)
- ❌ NO business logic
- ❌ NO Livewire
- ❌ NO Models

---

##### Filament Widgets are Universal

> **"One widget for all themes"**

```
Modules/Predict/app/Filament/Widgets/PredictTableWidget.php
    ↓
pub_theme::filament.widgets.predict-table (view namespace)
    ↓
Themes/TwentyOne/resources/views/filament/widgets/predict-table.blade.php
```

**Benefits**:
- ✅ Widget written ONCE
- ✅ Used in ALL themes
- ✅ Theme customizes only view
- ✅ Logic ALWAYS in module

---

##### Documentation is Treasure Map

> **"Documentation close to code = Treasure found"**

```
Modules/Predict/
├── app/
│   ├── Models/
│   ├── Filament/
│   └── Actions/
├── docs/              ← Treasure map of Predict
│   ├── PHILOSOPHY.md
│   ├── WIDGETS.md
│   └── SEEDERS.md
└── database/
    └── seeders/
```

**Rule**:
- **docs/ root** = Only cross-module documents
- **Module docs** = Module-specific
- **Theme docs** = Design system, CSS

---

#### 🚨 Common Mistakes

##### 1. ❌ Livewire in Theme

```
Themes/TwentyOne/Http/Livewire/
```

**✅ CORRECT**:
```
Modules/Predict/app/Filament/Widgets/
```

---

##### 2. ❌ Documentation in root

```
laravel/docs/
  └── FILAMENT_RULE.md
```

**✅ CORRECT**:
```
docs/
  └── ARCHITECTURE_ZEN.md

Modules/Predict/docs/
  └── WIDGETS.md
```

---

##### 3. ❌ Foreach in blade

```blade
@foreach($predicts as $predict)
    <x-predict.card :predict="$predict"/>
@endforeach
```

**✅ CORRECT**:
```blade
<x-page side="content" slug="predicts.index" />

// JSON
{
  "type": "widget",
  "widget": "Modules\\Predict\\Filament\\Widgets\\PredictTableWidget"
}
```

---

##### 4. ❌ Logic in blade

```blade
@php
    $volume = $predict->transactions()->sum('amount');
@endphp
```

**✅ CORRECT**:
```php
// Action
class CalculateVolumeAction {
    public function execute(Predict $predict) {
        return $predict->transactions()->sum('amount');
    }
}

// Blade
{{ $volume }}
```

---

#### ✅ Code Review Checklist

Before committing:

##### Architecture
- [ ] ✅ NO `Themes/*/Http/Livewire/`
- [ ] ✅ Widgets in `Modules/*/Filament/Widgets/`
- [ ] ✅ NO `laravel/docs/` (use `docs/` or `Modules/*/docs/`)
- [ ] ✅ NO foreach in blade for lists (use Filament Table)
- [ ] ✅ NO logic in blade (use Actions)

##### Documentation
- [ ] ✅ Documentation close to code
- [ ] ✅ docs/ root = only cross-module
- [ ] ✅ Module docs = module-specific
- [ ] ✅ Theme docs = design system, CSS

##### Enforcement
- [ ] ✅ PHPStan: NO errors
- [ ] ✅ PHPMD: NO warnings
- [ ] ✅ Code Review: Architecture check
- [ ] ✅ Pre-commit hook: Architecture validation

---

#### 🔗 Related Documentation

- **Filament Philosophy**: [04-filament-philosophy-2.md](#04-filament-philosophy-2-315d0a3abb)
- **Front Office Audit**: [05-front-office-audit-2.md](#05-front-office-audit-2-be67afd31c)
- **External**: https://github.com/nWidart/laravel-modules

---

**Last Updated**: 2026-03-20  
**Status**: ✅ Mandatory  
**Enforcement**: PHPStan + Code Review + Pre-commit Hook


<a id="04-filament-philosophy-2-315d0a3abb"></a>

## 🎨 Filament Forms & Tables Philosophy

Fonte `ai-agents/04-filament-philosophy-2.md`

**Part of**: [00-INDEX.md](../../ai-agents/00-INDEX.md) — AI Agents Coordination  
**Related**: [03-architecture-zen-2.md](#03-architecture-zen-2-2143154b7e) — Architecture

#### 🔴 Fundamental Rule

#### 🧠 Philosophy (The WHY)

##### 1. **Don't Repeat Yourself (DRY)**

**❌ WRONG**:
```blade
{{-- Custom form in blade --}}
<form action="/submit" method="POST">
    <input type="text" name="title">
    <button>Submit</button>
</form>

{{-- Custom table in blade --}}
<table>
    @foreach($items as $item)
    <tr>
        <td>{{ $item->title }}</td>
    </tr>
    @endforeach
</table>
```

**✅ CORRECT**:
```php
// Filament Widget
class ContactFormWidget extends Widget
{
    use InteractsWithForms;
    
    public function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('title')->required(),
        ]);
    }
}

class ItemsTableWidget extends TableWidget
{
    public function table(Table $table): Table
    {
        return $table
            ->query(Item::query())
            ->columns([
                TextColumn::make('title')->searchable()->sortable(),
            ])
            ->filters([...])
            ->paginated([12, 24, 48]);
    }
}
```

**Why**:
- Form Filament handles: validation, sanitization, errors automatically
- Table Filament handles: search, filters, sorting, pagination automatically
- **One definition** → used everywhere (back office, front office)

---

##### 2. **Convention Over Configuration**

Filament knows what to do by default:

```php
// ✅ Filament already knows
TextColumn::make('title')
    ->sortable()      // Adds sorting
    ->searchable()    // Adds search with 400ms debounce
    ->toggleable();   // Allows show/hide

// No need to write:
// - SQL for sorting
// - WHERE for search
// - JavaScript for toggle
// - HTML for UI
```

**Why**:
- Less code to write
- Fewer bugs to fix
- Consistency across project
- Automatic updates (Filament improves, you do nothing)

---

##### 3. **Eloquent-First Design**

Filament is designed to **work with Eloquent**.

**❌ WRONG**:
```blade
{{-- Manual query in blade --}}
@php
    $items = DB::table('predicts')
        ->where('status', 'active')
        ->orderBy('created_at', 'desc')
        ->paginate(10);
@endphp

@foreach($items as $item)
    <div>{{ $item->title }}</div>
@endforeach
```

**✅ CORRECT**:
```php
// Filament Table Widget
public function table(Table $table): Table
{
    return $table
        ->query(Predict::query()->where('status', 'active'))
        ->columns([
            TextColumn::make('title')->sortable()->searchable(),
        ])
        ->filters([
            SelectFilter::make('status')
                ->options(['active' => 'Active', 'closed' => 'Closed']),
        ]);
}
```

**Why**:
- Eloquent handles relationships, mutators, accessors automatically
- Filament uses Eloquent for optimized queries (eager loading)
- Less manual SQL → less SQL injection risk

---

##### 4. **Livewire-Powered (Reactive)**

Filament uses **Livewire** for reactivity without JavaScript.

```php
// ✅ Real-time search (no manual AJAX)
TextColumn::make('title')->searchable()

// ✅ Sorting with click (no JavaScript)
TextColumn::make('created_at')->sortable()

// ✅ Reactive filters (no form submit)
SelectFilter::make('category')
    ->options(Category::all()->pluck('name', 'id'))
```

**Why**:
- Better UX (no page reload)
- Less JavaScript code
- Everything in PHP (same language)

---

##### 5. **Feature-Rich Out of the Box**

Filament includes **by default** features you'd implement manually:

| Feature | Custom Blade | Filament |
|---------|--------------|----------|
| Search | ❌ Implement | ✅ `searchable()` |
| Sorting | ❌ Implement | ✅ `sortable()` |
| Filters | ❌ Implement | ✅ `filters()` |
| Pagination | ❌ Implement | ✅ `paginated()` |
| Bulk Actions | ❌ Implement | ✅ `bulkActions()` |
| Export | ❌ Implement | ✅ `ExportAction::make()` |
| Reordering | ❌ Implement | ✅ `reorderable()` |
| Polling | ❌ Implement | ✅ `poll('10s')` |

**Why**:
- Save weeks of development
- Tested and optimized features
- Automatically updated

---

#### 📋 WHEN TO USE

##### ✅ USE Filament Widget When:

1. **Forms**:
   - ✅ Contact forms
   - ✅ Registration forms
   - ✅ Data edit forms
   - ✅ Advanced search forms
   - ✅ Multi-step wizards

2. **Tables/Grids**:
   - ✅ Eloquent record lists
   - ✅ Dashboard with data
   - ✅ Admin panel CRUD
   - ✅ Lists with search/filters
   - ✅ Tables with actions

3. **Dashboard**:
   - ✅ Stats cards (`StatsOverviewWidget`)
   - ✅ Charts (`ChartWidget`)
   - ✅ Recent activity (`TableWidget`)
   - ✅ KPI overview

##### ❌ DON'T USE Filament When:

1. **Custom Layout**:
   - ❌ Landing page with unique design
   - ❌ Masonry grid (Pinterest-style)
   - ❌ Cards with complex layout
   - ❌ Non-tabular visualizations

2. **Public-Facing Pages**:
   - ❌ Public homepage (use blade components)
   - ❌ Marketing pages
   - ❌ Blog post layout

3. **Non-Eloquent Data**:
   - ❌ API responses
   - ❌ Aggregated stats (use Stats Widget)
   - ❌ Third-party data

---

#### 🚨 Common Mistakes

##### 1. ❌ Custom Form in Blade

```blade
{{-- WRONG --}}
<form wire:submit="save">
    <input wire:model="title">
    <button>Save</button>
</form>
```

**✅ CORRECT**:
```php
use InteractsWithForms;

public function form(Form $form): Form
{
    return $form->schema([
        TextInput::make('title')->required(),
    ]);
}
```

---

##### 2. ❌ Custom Table in Blade

```blade
{{-- WRONG --}}
<div class="grid grid-cols-3">
    @foreach($items as $item)
    <div>{{ $item->title }}</div>
    @endforeach
</div>
```

**✅ CORRECT**:
```php
public function table(Table $table): Table
{
    return $table->columns([
        TextColumn::make('title'),
    ]);
}
```

---

##### 3. ❌ Manual Search/Filters

```blade
{{-- WRONG --}}
<form method="GET">
    <input name="search">
    <select name="category">...</select>
    <button>Filter</button>
</form>
```

**✅ CORRECT**:
```php
->filters([
    SelectFilter::make('category')
        ->relationship('category', 'title'),
])
```

---

#### ✅ Code Review Checklist

Before approving a PR:

##### Forms
- [ ] ✅ Used Filament Form Widget (NOT custom blade)
- [ ] ✅ Used `InteractsWithForms` trait
- [ ] ✅ Implemented `HasForms` interface
- [ ] ✅ Schema defined in `form()` method
- [ ] ✅ Validation with Filament validators
- [ ] ✅ `getState()` to get validated data
- [ ] ✅ `mount()` to initialize form
- [ ] ✅ Notifications with `Filament\Notifications`

##### Tables
- [ ] ✅ Extended `TableWidget`
- [ ] ✅ Eloquent query (NOT `DB::table`)
- [ ] ✅ Columns with `sortable()` and `searchable()`
- [ ] ✅ Filters with `filters()`
- [ ] ✅ Actions with `actions()`
- [ ] ✅ Pagination with `paginated()`
- [ ] ✅ Labels for columns (i18n)

##### Dashboard
- [ ] ✅ Stats with `StatsOverviewWidget`
- [ ] ✅ Charts with `ChartWidget`
- [ ] ✅ Tables with `TableWidget`
- [ ] ✅ Shared filters (dashboard-wide)
- [ ] ✅ Responsive (grid columns)

---

#### 🔗 Related Documentation

- **Architecture Zen**: [03-architecture-zen-2.md](#03-architecture-zen-2-2143154b7e)
- **Front Office Audit**: [05-front-office-audit-2.md](#05-front-office-audit-2-be67afd31c)
- **External**: https://filamentphp.com/docs/5.x/tables/overview

---

**Last Updated**: 2026-03-20  
**Status**: ✅ Mandatory  
**Enforcement**: PHPStan + Code Review


<a id="05-front-office-audit-2-be67afd31c"></a>

## 📋 Front Office Pages Audit Checklist

Fonte `ai-agents/05-front-office-audit-2.md`

**Part of**: [00-INDEX.md](../../ai-agents/00-INDEX.md) — AI Agents Coordination  
**Related**: [03-architecture-zen-2.md](#03-architecture-zen-2-2143154b7e) — Architecture

#### 🔍 Mandatory Checklist (Before Commit)
##### 1. Routing Multilingual
##### 2. Filament Forms & Tables
##### 3. NO /tmp Folder
##### 4. NO Emoji Front Office
##### 5. Real Data (NO Mock)
##### 6. Web Design Checklist (31 sources)
##### 7. Quality Gate

#### 📁 Pages to Audit

##### Theme Pages (38 total)

| Category | Count | Status |
|----------|-------|--------|
| **Root Pages** | 6 | ⚠️ Audit |
| **Auth Pages** | 7 | ⚠️ Audit |
| **Content Pages** | 7 | ⚠️ Audit |
| **Feature Pages** | 10 | ⚠️ Audit |
| **Legacy/Test** | 8 | ❌ Remove |

##### Predict Components (50+)

| Category | Count | Status |
|----------|-------|--------|
| **Home Blocks** | 10 | ⚠️ Audit |
| **Predict Components** | 15 | ⚠️ Audit |
| **Article List** | 20+ | ⚠️ Audit |
| **Shared Components** | 10+ | ⚠️ Audit |

---

#### 🚨 Priority Errors

##### Priority 1 (CRITICAL)
1. ❌ Custom forms in blade → Migrate to Filament Form Widgets
2. ❌ Custom table grids → Migrate to Filament Table Widgets
3. ❌ Legacy pages (hello, prova, test) → Remove

##### Priority 2 (HIGH)
4. ❌ Dashboard stats custom → Migrate to Filament Stats Widgets
5. ❌ Manual search/filters → Migrate to Filament filters

##### Priority 3 (MEDIUM)
6. ⚠️ Accessibility (ARIA labels) → Improve
7. ⚠️ Micro-interactions → Add
8. ⚠️ Core Web Vitals → Optimize

---

#### 🔗 Related Documentation

- **Architecture**: [03-architecture-zen-2.md](#03-architecture-zen-2-2143154b7e)
- **Filament**: [04-filament-philosophy-2.md](#04-filament-philosophy-2-315d0a3abb)
- **Cinematic**: [06-cinematic-effects-2.md](#06-cinematic-effects-2-2cba442654)
- **Full Audit**: `docs/project/FRONT_OFFICE_PAGES_AUDIT.md`

---

**Last Updated**: 2026-03-20  
**Status**: ✅ Mandatory  
**Enforcement**: Code Review + Pre-commit Hook


<a id="06-cinematic-effects-2-2cba442654"></a>

## 🎨 Cinematic Effects & Particles

Fonte `ai-agents/06-cinematic-effects-2.md`

**Part of**: [00-INDEX.md](../../ai-agents/00-INDEX.md) — AI Agents Coordination  
**Related**: [06-cinematic-effects-2.md](#06-cinematic-effects-2-2cba442654) — Full guide

#### 📋 Quick Reference
##### CSS-only Particles (Recommended)

#### 🎯 Kinetic Web Design Principles

Based on Berger+Team study (31 Italian sources):

##### 4 Core Principles

| Principle | Description | Why It Matters |
|-----------|-------------|----------------|
| **Utility** | Animations must have function | Prevents distraction |
| **Performance** | Site must not slow down | Optimization critical |
| **Consistency** | Uniform timing and style | Coherent experience |
| **Usability** | Don't confuse users | Short, clear > long, complex |

---

#### 🚨 Common Mistakes

##### 1. ❌ Too Many Animations

```blade
{{-- WRONG --}}
<div class="animate-float animate-pulse animate-glow animate-spin">
    Too much!
</div>

{{-- CORRECT --}}
<div class="animate-kinetic-float">
    One animation per element
</div>
```

##### 2. ❌ Heavy Animations

```blade
{{-- WRONG --}}
<div class="animate-[spin_0.5s_linear_infinite]">
    CPU usage: 100%
</div>

{{-- CORRECT --}}
<div class="animate-kinetic-float" style="animation-duration: 6s;">
    GPU accelerated, 60 FPS
</div>
```

##### 3. ❌ Ignore Accessibility

```blade
{{-- WRONG --}}
<div class="animate-pulse">
    Ignores prefers-reduced-motion
</div>

{{-- CORRECT --}}
<div class="animate-kinetic-pulse">
    @media (prefers-reduced-motion: reduce) {
        animation: none;
    }
</div>
```

---

#### 📊 Comparison: CSS vs JS vs WebGL

| Criteria | CSS-only | tsParticles | Three.js | Winner |
|----------|----------|-------------|----------|--------|
| **Performance** | ✅ 60 FPS | ⚠️ 30-60 FPS | ✅ 60 FPS | ✅ CSS/WebGL |
| **Weight** | ✅ 2KB | ⚠️ 50KB | ❌ 200KB+ | ✅ CSS |
| **Accessibility** | ✅ Native | ⚠️ Configure | ❌ Implement | ✅ CSS |
| **Control** | ⚠️ Basic | ✅ Advanced | ✅ Maximum | ✅ Three.js |
| **Interactivity** | ❌ No | ✅ Mouse | ✅ 3D | ✅ Three.js |
| **SEO** | ✅ Great | ✅ Good | ⚠️ Medium | ✅ CSS |

**Result**:
- **CSS-only** for hero sections, backgrounds
- **tsParticles** for mouse interactions
- **Three.js** for advanced 3D effects

---

#### 🔗 Related Documentation

- **Full Guide**: `docs/project/CINEMATIC_PARTICLES_EFFECTS.md`
- **External**: https://www.berger.team/it/website/kinetisches-webdesign-bewegung-als-zentrales-designelement/

---

**Last Updated**: 2026-03-20  
**Status**: ✅ Mandatory  
**Enforcement**: Code Review + Pre-commit Hook


<a id="07-mcp-tailwind-ui-2-1afdf67773"></a>

## 🎨 MCP Servers per Tailwind CSS & UI Frameworks

Fonte `ai-agents/07-mcp-tailwind-ui-2.md`

**Data**: 2026-03-20  
**Stato**: ✅ OBBLIGATORIO  
**Priorità**: CRITICAL

#### 📋 Panoramica

#### 🔧 MCP Servers Installati

##### 1. Flowbite MCP ✅

**Stato**: ✅ Installato  
**Config**: `.mcp.json`

**Installazione**:
```bash
npx flowbite-mcp
```

**Features**:
- ✅ Convert Figma to Code (Tailwind + Flowbite)
- ✅ Generate Theme File (brand color + UI description)
- ✅ 40+ componenti supportati
- ✅ 20+ frameworks (React, Vue, Laravel, etc.)

**Componenti Supportati**:
- **Core**: Accordion, Alerts, Avatar, Badge, Buttons, Card, Carousel, etc.
- **Forms**: Input, Select, Checkbox, Radio, Toggle, Textarea
- **Layout**: Navbar, Sidebar, Footer, Modal, Drawer
- **Typography**: Headings, Paragraphs, Lists, Links

**Usage**:
```
"Create a hero section using Flowbite with purple brand color"
"Convert this Figma design to Flowbite + Tailwind CSS"
"Generate a professional enterprise UI like Jira"
```

**Configurazione**:
```json
{
  "mcpServers": {
    "flowbite": {
      "command": "npx",
      "args": ["-y", "flowbite-mcp"]
    }
  }
}
```

---

##### 2. Laravel Boost MCP ✅

**Stato**: ✅ Installato  
**Config**: `.mcp.json`

**Installazione**:
```bash
composer require laravel/boost --dev
php artisan boost:install
```

**Features**:
- ✅ Laravel-specific AI assistance
- ✅ Code generation per Laravel conventions
- ✅ Best practices enforcement
- ✅ Integration with Filament, Livewire, Folio

**Usage**:
```
"Create a Filament table widget for Predict model"
"Generate a Livewire component for market cards"
"Add validation rules for user registration"
```

---

##### 3. Tailwind CSS MCP ⏳

**Stato**: ⏳ Da installare  
**Riferimento**: https://www.tailwindapp.com/blog/introducing-tailwinds-mcp-server

**Installazione**:
```bash
npx @tailwindcss/mcp
```

**Features**:
- ✅ Tailwind CSS class suggestions
- ✅ Color palette generation
- ✅ Responsive design helpers
- ✅ Animation utilities

**Usage**:
```
"Create a responsive grid with Tailwind CSS"
"Generate a gradient background with purple and blue"
"Add hover effects with scale and shadow"
```

---

##### 4. shadcn/ui MCP ⏳

**Stato**: ⏳ Da installare  
**Riferimento**: https://ui.shadcn.com/docs/mcp

**Installazione**:
```bash
npx shadcn@latest mcp init --client claude
```

**Features**:
- ✅ 50+ componenti riutilizzabili
- ✅ Registry support (public, private, third-party)
- ✅ Natural language install
- ✅ Multi-registry access

**Componenti**:
- **Layout**: Accordion, Tabs, Separator
- **Navigation**: Breadcrumb, Menubar, Pagination
- **Forms**: Button, Input, Select, Checkbox
- **Overlays**: Dialog, Popover, Sheet, Tooltip
- **Data Display**: Avatar, Badge, Card, Table

**Usage**:
```
"Add the button component to my project"
"Create a contact form using shadcn components"
"Build a landing page with hero and features sections"
```

---

#### 🎯 Skills MCP per Tailwind CSS

##### Skill 1: Tailwind Component Generator

**File**: `.agents/skills/tailwind-component-generator/SKILL.md`

**Purpose**: Generate reusable Tailwind CSS components

**Template**:
```markdown
# Tailwind Component Generator

## Purpose
Generate reusable Tailwind CSS components following project design system.

## When to Use
- Creating new UI components
- Standardizing component styles
- Ensuring design consistency

## Process
1. Identify component type (card, button, input, etc.)
2. Apply project design tokens (colors, spacing, shadows)
3. Add responsive variants (sm, md, lg, xl)
4. Include hover/focus states
5. Ensure accessibility (ARIA labels, focus indicators)

## Output Format
```blade
<x-ui.component-name 
    :prop1="$value1"
    :prop2="$value2"
    class="custom-classes"
/>
```

#### Examples
- Card component with hover effects
- Button with loading state
- Input with validation styles
```

---

### Skill 2: Cinematic Effects Generator

**File**: `.agents/skills/cinematic-effects-generator/SKILL.md`

**Purpose**: Create cinematic animations and particles effects

**Template**:
```markdown
# Cinematic Effects Generator

## Purpose
Create cinematic animations following Berger+Team principles.

## When to Use
- Hero sections
- Feature highlights
- Micro-interactions
- Loading states

## Principles (Berger+Team)
1. **Utility** — Animations have function
2. **Performance** — GPU accelerated, 60 FPS
3. **Consistency** — Uniform timing
4. **Usability** — Short, clear animations

## Animation Types
- **Fade-in** — Staggered delays (100ms, 200ms, 400ms)
- **Scale** — Hover effects (scale-105, scale-110)
- **Float** — Background elements (20s, 25s duration)
- **Pulse** — Attention indicators
- **Gradient** — Text and background animations

## Output Format
```blade
<div class="animate-kinetic-fade-in" style="animation-delay: 200ms;">
    Content
</div>
```

#### Examples
- Hero section with staggered fade-in
- Stats cards with hover scale
- Particles background with float animation
```

---

### Skill 3: Particles Effect Generator

**File**: `.agents/skills/particles-effect-generator/SKILL.md`

**Purpose**: Generate particles effects for backgrounds

**Template**:
```markdown
# Particles Effect Generator

## Purpose
Create particles effects for cinematic backgrounds.

## When to Use
- Hero section backgrounds
- Feature section dividers
- Loading screens
- Modal overlays

## Configuration
- **Count**: 50-100 particles (performance vs visual)
- **Color**: RGBA with opacity (0.3-0.6)
- **Size**: 2-4px
- **Animation**: Float, fade, pulse

## Output Format
```blade
<x-ui.cinematic-particles 
    count="80" 
    color="rgba(147,51,234,0.5)" 
    size="2px" 
/>
```

#### Examples
- Purple particles for hero section
- Blue gradient for feature background
- Gold particles for premium sections
```

---

## 📚 Guidelines

### 1. Design System Guidelines

**File**: `.agents/guidelines/design-system.md`

**Content**:
- **Colors**: Primary (emerald), Secondary (purple), Accent (blue)
- **Spacing**: 4px grid system (4, 8, 12, 16, 24, 32, 48, 64)
- **Typography**: Font sizes (14, 16, 18, 20, 24, 32, 48, 64)
- **Shadows**: 3 levels (sm, md, lg, xl, 2xl)
- **Border Radius**: 4px, 8px, 12px, 16px, 24px, 9999px (full)
- **Animations**: Duration (150ms, 300ms, 500ms, 1000ms)

---

### 2. Accessibility Guidelines

**File**: `.agents/guidelines/accessibility.md`

**Content**:
- **WCAG 2.2 AA** compliance
- **Skip links** for navigation
- **ARIA labels** for interactive elements
- **Focus indicators** (ring-2, ring-offset)
- **Touch targets** ≥ 44x44px
- **Color contrast** ≥ 4.5:1
- **prefers-reduced-motion** support

---

### 3. Performance Guidelines

**File**: `.agents/guidelines/performance.md`

**Content**:
- **Core Web Vitals** targets:
  - LCP < 2.5s
  - INP < 200ms
  - CLS < 0.1
- **GPU acceleration** for animations
- **Lazy loading** for images and components
- **Code splitting** for large components
- **Critical CSS** inline

---

## 🔗 Integration with AI Agents

### Cursor IDE

**File**: `.cursor/mcp.json`
```json
{
  "mcpServers": {
    "flowbite": {
      "command": "npx",
      "args": ["-y", "flowbite-mcp"]
    },
    "laravel-boost": {
      "command": "php",
      "args": ["artisan", "boost:mcp"]
    }
  }
}
```

##### Claude Code

**File**: `~/.claude/commands/gsd-mcp.md`
```markdown
# GSD MCP Commands

/gsd:help — Show all GSD commands
/gsd:new-project — Initialize new project
/gsd:plan-phase [N] — Create plan for phase N
/gsd:execute-phase <N> — Execute phase N
```

---

#### 📊 Best Practices

##### DO ✅
- ✅ Use Flowbite MCP for component generation
- ✅ Use Laravel Boost for Laravel-specific code
- ✅ Follow design system guidelines
- ✅ Ensure accessibility (WCAG 2.2 AA)
- ✅ Optimize for performance (Core Web Vitals)

##### DON'T ❌
- ❌ Hardcode styles (use Tailwind classes)
- ❌ Skip accessibility (ARIA labels, focus indicators)
- ❌ Ignore performance (LCP, INP, CLS)
- ❌ Use emoji in front-office (use SVG icons)
- ❌ Create custom forms/tables (use Filament)

---

#### 🚀 Quick Start

##### 1. Install MCP Servers
```bash
# Flowbite
npx flowbite-mcp

# Laravel Boost
composer require laravel/boost --dev
php artisan boost:install

# Tailwind CSS (optional)
npx @tailwindcss/mcp

# shadcn/ui (optional)
npx shadcn@latest mcp init --client claude
```

##### 2. Configure AI IDE
```json
{
  "mcpServers": {
    "flowbite": {
      "command": "npx",
      "args": ["-y", "flowbite-mcp"]
    },
    "laravel-boost": {
      "command": "php",
      "args": ["artisan", "boost:mcp"]
    }
  }
}
```

##### 3. Use Skills
```
"Create a hero section using Flowbite with purple brand color"
"Generate a Filament table widget for Predict model"
"Add cinematic particles effect to homepage"
```

---

#### 📚 Riferimenti

##### Documentazione Ufficiale
- **Flowbite MCP**: https://flowbite.com/docs/getting-started/mcp/
- **Laravel Boost**: https://laravel.com/docs/12.x/boost
- **Tailwind CSS**: https://tailwindcss.com/docs
- **shadcn/ui**: https://ui.shadcn.com/docs/mcp

##### GitHub
- **Flowbite MCP**: https://github.com/themesberg/flowbite-mcp
- **Laravel Boost**: https://github.com/laravel/boost

##### Community
- **Tailwind Discord**: https://tailwindcss.com/discord
- **Flowbite Discord**: https://discord.gg/flowbite

---

**Last Updated**: 2026-03-20  
**Status**: ✅ Active  
**Enforcement**: Code Review + Pre-commit Hook


<a id="08-verified-commit-governance-2-4870e03fe8"></a>

## Verified Commit Governance

Fonte `ai-agents/08-verified-commit-governance-2.md`

#### Regola

Nel progetto Base Predict Fila5 `git commit` e `git push` NON sono azioni automatiche di fine task.
Si eseguono solo quando il lavoro e stato verificato in modo completo e tracciabile.

#### Cosa significa verificato

Per i moduli o temi toccati bisogna avere:
- `phpstan` eseguito e verde
- `phpmd` eseguito e verde
- `phpinsights` eseguito senza finding bloccanti
- test pertinenti eseguiti e verdi
- verifica runtime sui flussi reali toccati
- documentazione e indici aggiornati

#### Anti-pattern da evitare

- commit per checkpoint emotivo
- push per "salvare" lavoro ancora instabile
- commit mentre ci sono ancora 500, undefined variable, parse error o regressioni note
- commit senza aver controllato i moduli adiacenti toccati dalla modifica

#### Fonti canoniche

- `AGENTS.md`
- `bashscripts/ai/.agents/rules/001-no-commit-without-testing.md`
- `bashscripts/ai/.agents/rules/common/git-workflow.md`
- `bashscripts/ai/.agents/guidelines/development-workflow.md`
- `bashscripts/docs/COMMIT_AND_PUSH_RULE.md`
- `bashscripts/ai/.agents/memories/verified-work-must-be-committed.md`


<a id="09-notebooklm-skill-2-8358742576"></a>

## NotebookLM Skill - Guida Installazione e Utilizzo

Fonte `ai-agents/09-notebooklm-skill-2.md`

**Skill**: `notebooklm`
**Path**: `~/.claude/skills/notebooklm/`
**Versione**: 1.3.0
**Stato**: ✅ Installato (auth richiesta)

#### Cosa fa

#### Setup (una tantum)

##### 1. Installazione (già completata)

```bash
# Già installato in:
ls ~/.claude/skills/notebooklm/
```

Il venv Python + Chrome vengono creati automaticamente al primo uso.

##### 2. Autenticazione Google (richiesta)

```bash
cd ~/.claude/skills/notebooklm
python scripts/run.py auth_manager.py setup
```

Si apre Chrome visibile → effettua login Google → la sessione persiste in `data/browser_state/`.

##### 3. Verifica auth

```bash
python scripts/run.py auth_manager.py status
```

---

#### Comandi principali

```bash
# Interroga notebook attivo
python scripts/run.py ask_question.py --question "..."

# Interroga URL specifico (senza aggiungere al library)
python scripts/run.py ask_question.py --question "..." --notebook-url "https://notebooklm.google.com/notebook/..."

# Aggiungi notebook alla library (Smart Add)
python scripts/run.py ask_question.py --question "What is this notebook about?" --notebook-url "[URL]"
python scripts/run.py notebook_manager.py add --url "[URL]" --name "..." --description "..." --topics "..."

# Lista notebook salvati
python scripts/run.py notebook_manager.py list

# Attiva notebook di default
python scripts/run.py notebook_manager.py activate --id [ID]
```

---

#### Integrazione Kilo Code (`kilo.jsonc`)

Il `kilo.jsonc` è configurato con:

```jsonc
"skills": {
  "paths": ["~/.claude/skills"]
}
```

Kilo Code trova automaticamente lo skill dalla directory `~/.claude/skills/notebooklm/SKILL.md`.

---

#### File di configurazione opzionale

Crea `~/.claude/skills/notebooklm/.env`:

```env
HEADLESS=true            # false = browser visibile (utile per debug)
DEFAULT_NOTEBOOK_ID=     # ID notebook di default
STEALTH_ENABLED=true
```

---

#### Dati persistenti

```
~/.claude/skills/notebooklm/data/
├── library.json          # Notebook salvati
├── auth_info.json        # Stato auth
└── browser_state/
    ├── state.json        # Cookie sessione Google
    └── browser_profile/  # Profilo Chrome (NON committare)
```

---

**Riferimenti**: [GitHub](https://github.com/PleasePrompto/notebooklm-skill)


<a id="index-2-39265b1983"></a>

## Gemini AI Guidelines (../../../wiki/integrations/_da-riconciliare/gemini-2.md) Index

Fonte `ai-agents/split/gemini/index-2.md`

**Source**: [`laravel/Modules/Notify/docs/wiki/integrations/_da-riconciliare/gemini-2.md`](#gemini-2-d90e26be7f) (581 lines)  
**Split Into**: 13 focused files  
**Last Updated**: 2026-04-11  

---

#### Core Guidelines

| Section | File | Lines | Purpose |
|---------|----|----|----|
| Boost Integration | [boost-integration.md](../reference/raccolta-strumenti.md#boost-integration-0de9f65e08) | 139 | Laravel Boost MCP tools overview |
| Foundation Rules | [foundation-rules.md](../reference/raccolta-strumenti.md#foundation-rules-e9a1e3cb09) | 84 | Conventions, structure, skills |
| Boost Rules | [boost-rules.md](../reference/raccolta-strumenti.md#boost-rules-e7196d8d19) | 40 | Artisan, URLs, tinker, docs search |

#### PHP & Framework

| Section | File | Lines | Purpose |
|---------|----|----|----|
| PHP Rules | [php-rules.md](../reference/raccolta-strumenti.md#php-rules-edb5050293) | 37 | Constructors, types, enums, PHPDoc |
| Laravel Core | [laravel-core-rules.md](../reference/raccolta-strumenti.md#laravel-core-rules-fc43560628) | 55 | Database, controllers, auth, testing |
| Laravel v12 | [laravel-v12-rules.md](../reference/raccolta-strumenti.md#laravel-v12-rules-c7d8ce0753) | 25 | Laravel 12 specific rules |

#### Routing & Pages

| Section | File | Lines | Purpose |
|---------|----|----|----|
| Folio Rules | [folio-rules.md](../reference/raccolta-strumenti.md#folio-rules-003a0df2fa) | 8 | File-based routing |

#### UI & Interactivity

| Section | File | Lines | Purpose |
|---------|----|----|----|
| Filament Rules | [filament-rules.md](../reference/raccolta-interfaccia.md#filament-rules-a9e9052296) | 151 | Filament components, resources |
| Flux UI | [fluxui-rules.md](../reference/raccolta-strumenti.md#fluxui-rules-0334bc045e) | 8 | Flux UI components |
| Volt Rules | [volt-rules.md](../reference/raccolta-strumenti.md#volt-rules-3e05231ee3) | 9 | Single-file Livewire |

#### Testing & Quality

| Section | File | Lines | Purpose |
|---------|----|----|----|
| Pest Rules | [pest-rules.md](../reference/raccolta-interfaccia.md#pest-rules-97d11e1a93) | 10 | Pest PHP testing |
| Pint Rules | [pint-rules.md](../reference/raccolta-strumenti.md#pint-rules-8a986c20fb) | 7 | Laravel Pint formatter |

#### Features

| Section | File | Lines | Purpose |
|---------|----|----|----|
| Pennant Rules | [pennant-rules.md](../reference/raccolta-strumenti.md#pennant-rules-c39979be27) | 8 | Feature flags |

---

#### Cross-References

##### Related Documentation
- ← [BMad Agents Index](../../ai-agents/agents/index.md) — 10 agent definitions
- ← [BMad Tasks Index](../../ai-agents/split/tasks/index.md) — 22 reusable tasks
- ← [CLAUDE Index](../reference/raccolta-strumenti.md#index-c0aa643084) — Laravel Boost guidelines
- ← [Main AI Docs Index](../reference/raccolta-strumenti.md#index-cf0ca589bd) — Master index

##### Bidirectional Links
- ← Back to [Main AI Docs Index](../reference/raccolta-strumenti.md#index-cf0ca589bd)
- ← Back to [../../../wiki/integrations/_da-riconciliare/gemini-2.md](#gemini-2-d90e26be7f) (original source)
- ← Back to [Project Docs](../../docs/README.md)

---

#### Usage

These guidelines are loaded by Gemini AI for Laravel development context. For manual reference, see the original [`laravel/Modules/Notify/docs/wiki/integrations/_da-riconciliare/gemini-2.md`](#gemini-2-d90e26be7f).

---

**Maintained By**: AI Agents + Development Team  
**Last Sync**: 2026-04-11


<a id="supermemory-quickstart-2-d7647620ec"></a>

## SuperMemory - AI Memory Infrastructure

Fonte `supermemory-quickstart-2.md` · stato draft

> **Obsoleto: `npm run copy` non esiste piu' (2026-11-11).** Gli asset dei temi
> arrivano nella document root con un symlink, non con una copia. Per il
> procedimento valido vedi
> [Xot/docs/theme-assets-workflow.md](/laravel/Modules/Xot/docs/theme-assets-workflow.md).
> Le istruzioni di copia qui sotto sono lasciate come documentazione storica.

**Project**: FixCity Platform  
**Last Updated**: 2026-04-09  
**API Key**: Configured (sm_BzH3Cugxk1hMDm5V1EHC2N_...)  
**Container Tag**: `ptv`  
**User**: marco.sottana@gmail.com (Xot org)

#### Overview

SuperMemory is the long-term and short-term memory and context infrastructure for AI agents. It provides persistent memory across conversations, semantic search, and knowledge graph capabilities.

**Master MCP Docs**: [Project MCP Servers](documentazione-e-agenti-1.md#mcp-servers-2-0b7c769dad)
**Master MCP Docs**: [Project MCP Servers](documentazione-e-agenti-1.md#mcp-servers-2-0b7c769dad)

#### Quick Start

##### Verify Authentication
```bash
supermemory whoami
```

Expected output:
```
User:  marco.sottana@gmail.com
Org:   Xot (BzH3Cugxk1hMDm5V1EHC2N)
Plan:  free
Auth:  api-key (sm_BzH3Cugxk1hMDm5V1EHC2N_Jr9N****)
```

##### Add Project Context
```bash
cd /var/www/_bases/base_ptv_fila5
supermemory add --tag ptv --file .supermemory/ptv-context.md
```

##### Search Memories
```bash
supermemory search "FixCity architecture" --tag ptv
supermemory search "Laravel Filament patterns" --tag ptv
supermemory search "theme build process" --tag ptv
```

##### Get Profile
```bash
supermemory profile --tag ptv --query "project preferences"
```

#### Core Commands

| Command | Description | Example |
|---------|-------------|---------|
| `add` | Ingest content and extract memories | `supermemory add --tag ptv --file mcp-servers-2.md` |
| `search` | Search memories semantically | `supermemory search "ticket workflow" --tag ptv` |
| `remember` | Store a specific memory | `supermemory remember "All models extend XotBaseModel" --tag ptv` |
| `forget` | Remove a specific memory | `supermemory forget <memory-id>` |
| `update` | Update an existing memory | `supermemory update <memory-id> --content "..."` |
| `profile` | Get user/project profile | `supermemory profile --tag ptv --query "preferences"` |
| `tags` | Manage container tags | `supermemory tags list` |
| `docs` | Manage documents | `supermemory docs list` |

#### FixCity Use Cases

##### 1. Project Context Persistence
Store project architecture decisions:
```bash
supermemory add --tag ptv --content "FixCity uses Nwidart modules + Laraxot extensions. All models extend XotBaseModel. Service providers extend XotBaseServiceProvider."
```

##### 2. Module-Specific Knowledge
Store module patterns:
```bash
supermemory add --tag ptv --content "Fixcity module: Ticket model extends XotBaseModel, uses Filament resources for admin, Folio+Volt for frontoffice."
```

##### 3. Theme Conventions
Store theme development patterns:
```bash
niente `npm run copy`: `public_html/themes/<Tema>` è un symlink a `../../laravel/Themes/<Tema>/public`
supermemory add --tag ptv --content "Sixteen theme: Bootstrap Italia classes replicated with Tailwind @apply. Vite outDir: './public', served via symlink public_html/themes/Sixteen (no copy)."
```

##### 4. Development Workflows
Store build processes:
```bash
supermemory remember "After ANY CSS/JS change in theme: cd Themes/Sixteen && npm run build" --tag ptv
```

##### 5. Architectural Decisions
Store reasoning behind decisions:
```bash
supermemory add --tag ptv --content "Decision: Use Actions over Services for business logic. Rationale: Queueable, testable, reusable. Spatie/laravel-queueable-action package."
```

#### Integration with AI Workflow

##### Before Starting Work
```bash
# Get project context
supermemory profile --tag ptv --query "FixCity project architecture and conventions"

# Search for relevant patterns
supermemory search "Filament widget patterns" --tag ptv
```

##### During Development
```bash
# Store decisions
supermemory remember "Added file upload component to CreateTicketWizardWidget using wire:change" --tag ptv

# Search for similar patterns
supermemory search "file upload Livewire" --tag ptv
```

##### After Completion
```bash
# Store completed work summary
supermemory add --tag ptv --file wiki/session-summary-2.md

# Update project context if needed
supermemory update <context-memory-id> --content "Updated architecture..."
```

#### Container Tags Strategy

| Tag | Purpose | Example Content |
|-----|---------|-----------------|
| `ptv` | Project-wide context | Architecture, conventions, decisions |
| `ptv-{module}` | Module-specific | Module patterns, models, resources |
| `ptv-{theme}` | Theme-specific | Theme conventions, build process |
| `ptv-{session}` | Session-specific | Session summary, decisions made |

#### Best Practices

1. **Use Descriptive Content**: Be specific about what you're storing
2. **Tag Consistently**: Always use `ptv` as base tag
3. **Update Regularly**: Keep memories current with project evolution
4. **Search Before Adding**: Avoid duplicate memories
5. **Use Metadata**: Add metadata for better filtering:
   ```bash
   supermemory add --tag ptv --content "..." --metadata '{"type":"architecture","module":"Xot"}'
   ```

#### Configuration

##### MCP Configuration
Located in `laravel/.mcp.json`:
```json
{
  "supermemory": {
    "command": "supermemory",
    "args": [],
    "env": {
      "SUPERMEMORY_API_KEY": "sm_BzH3Cugxk1hMDm5V1EHC2N_..."
    }
  }
}
```

##### CLI Configuration
Located in `~/.supermemory/projects/-var-www-_bases-base_ptv_fila5/config.json`:
```json
{
  "apiKey": "sm_BzH3Cugxk1hMDm5V1EHC2N_...",
  "containerTag": "ptv"
}
```

#### Troubleshooting

##### Authentication Issues
```bash
# Check authentication
supermemory whoami

# Re-authenticate if needed
supermemory init --api-key YOUR_KEY --container-tag ptv --scope project
```

##### No Results from Search
- Try broader search terms
- Verify container tag: `--tag ptv`
- Wait 1-2 minutes after adding content for processing

##### Content Not Appearing
- Check file path is correct
- Verify content format (markdown preferred)
- Use `supermemory docs list` to see ingested documents

#### Related Documentation

- **Master MCP Docs**: [Project MCP Servers](documentazione-e-agenti-1.md#mcp-servers-2-0b7c769dad)
- **Xot Module MCP**: [Xot MCP Guide](documentazione-e-agenti-1.md#mcp-servers-2-0b7c769dad)
- **Theme MCP**: [Sixteen Theme MCP](../../../../Themes/Sixteen/docs/mcp-servers.md)
- **Master MCP Docs**: [Project MCP Servers](documentazione-e-agenti-1.md#mcp-servers-2-0b7c769dad)
- **Xot Module MCP**: [Xot MCP Guide](documentazione-e-agenti-1.md#mcp-servers-2-0b7c769dad)
- **Theme MCP**: [Sixteen Theme MCP](../../../../../Themes/Sixteen/docs/mcp-servers.md)
- **SuperMemory Skill**: [.qwen/skills/supermemory/](../../.qwen/skills/supermemory/)
- **SuperMemory Console**: https://console.supermemory.ai

---
*This document follows DRY+KISS principles. For general MCP server info, see the master doc.*


<a id="installation-summary-3-3d2caf0124"></a>

## 🦸 Superpowers Installation Summary

Fonte `superpowers/installation-summary-3.md` · stato draft

> **Date**: 2026-03-31  
> **Status**: ✅ Complete  
> **Version**: v5.0.6  
> **Platform**: Cursor

---
#### 📋 Overview

Successfully installed and configured the **Superpowers** agentic skills framework for the FixCity platform.
Successfully installed and configured the **Superpowers** agentic skills framework for the Notify platform.

---

#### ✅ Completed Tasks

##### 1. Framework Installation

**Platform**: Cursor  
**Method**: `/add-plugin superpowers`  
**Status**: ✅ Installed and verified

**Verification**:
```bash
/plugin list
# Shows: superpowers (v5.0.6) ✅
```

---

##### 2. Documentation Created

###### Main Documentation (5 files)

| File | Lines | Purpose |
|------|-------|---------|
| `docs/superpowers/README.md` | 400+ | Main documentation |
| `docs/superpowers/installation.md` | 300+ | Installation guide |
| `docs/superpowers/workflow.md` | 500+ | Workflow details |
| `docs/superpowers/skills-reference.md` | 400+ | All skills reference |
| `docs/superpowers/index.md` | 300+ | Quick reference index |
| `docs/superpowers/index.md` | 300+ | Quick reference index |

###### Module Documentation

| File | Lines | Purpose |
|------|-------|---------|
| `laravel/Modules/docs/superpowers.md` | 500+ | Laravel module integration |

###### AI Resources

| File | Purpose |
|------|---------|
| `.qwen/superpowers.md` | AI agent memory |
| `.github/skills/superpowers/SKILL.md` | GitHub skill definition |

**Total Documentation**: 8 files, 2,400+ lines

---

##### 3. Indices Updated

| File | Updates |
|------|---------|
| `docs/index.md` | Added superpowers section, updated recent updates |
| `docs/superpowers/index.md` | Created new index |
| `docs/superpowers/index.md` | Created new index |

---

#### 🎯 Configuration

##### Default Configuration (Automatic)

- ✅ Skills trigger automatically
- ✅ No manual configuration required
- ✅ TDD enforced
- ✅ Git worktrees enabled
- ✅ Auto review enabled

##### Optional Configuration

File: `.cursor/superpowers-config.json` (created when needed)

```json
{
  "workflow": {
    "enforce_tdd": true,
    "enforce_git_worktrees": true,
    "auto_review": true,
    "complexity_threshold": 10
  },
  "testing": {
    "framework": "pest",
    "coverage_target": 90,
    "parallel": true
  }
}
```

---

#### 📚 Skills Available

##### Planning & Design (3 skills)

1. **brainstorming** - Refine ideas through questions
2. **writing-plans** - Break work into tasks
3. **executing-plans** - Implement planned work

##### Development (3 skills)

4. **test-driven-development** - RED-GREEN-REFACTOR cycle
5. **using-git-worktrees** - Create isolated workspaces
6. **dispatching-parallel-agents** - Coordinate subagents

##### Quality (4 skills)

7. **systematic-debugging** - Structured debugging
8. **verification-before-completion** - Final checks
9. **requesting-code-review** - Initiate review
10. **receiving-code-review** - Handle feedback

##### Meta (2 skills)

11. **writing-skills** - Create custom skills
12. **using-superpowers** - General usage guide

**Total**: 12 core skills

---

#### 🔄 Standard Workflow

```
1. Brainstorming
   ↓
2. Writing Plans
   ↓
3. Git Worktree Setup
   ↓
4. TDD Execution (per task)
   ├─ RED: Write failing test
   ├─ GREEN: Write minimal code
   ├─ REFACTOR: Improve quality
   └─ COMMIT: Save progress
   ↓
5. Code Review (2 stages)
   ├─ Spec Compliance
   └─ Code Quality
   ↓
6. Finish Branch
   ├─ Merge or PR
   └─ Cleanup worktree
```

---

#### 📊 Documentation Coverage

| Layer | Files | Status |
|-------|-------|--------|
| **Main Docs** | 5 | ✅ Complete |
| **Module Docs** | 1 | ✅ Complete |
| **Indices** | 2 | ✅ Complete |
| **AI Memory** | 1 | ✅ Complete |
| **GitHub Skill** | 1 | ✅ Complete |

**Total**: 10 files, 2,400+ lines  
**Coverage**: 100% ✅

---

#### 🎯 Best Practices Enforced

##### 1. Test-Driven Development

**Rule**: Write tests FIRST, always

```php
// ✅ CORRECT
it('creates user', function () {
    $user = User::create(['name' => 'Test']);
    expect($user)->toBeInstanceOf(User::class);
});
// ❌ FAILS initially → implement → ✅ PASSES
```

##### 2. Systematic Debugging

**Process**:
1. Reproduce
2. Isolate
3. Hypothesize
4. Test
5. Fix
6. Verify

##### 3. Git Worktrees

**Always use for features**:
```bash
git worktree add -b feature/my-feature ../worktrees/my-feature
```

##### 4. Code Review

**Two stages**:
1. Spec compliance
2. Code quality

##### 5. Evidence Over Claims

**Verify before declaring success**:
```bash
php artisan test                    # Tests pass
./vendor/bin/phpstan analyse        # No errors
git diff --stat                     # Show changes
```

---

#### 🔧 Quick Start

##### For New Users

1. **Read**: `docs/superpowers/README.md`
2. **Practice**: Start with brainstorming
3. **Apply**: Try TDD on small feature
4. **Master**: Complete workflow end-to-end

##### For Experienced Users

1. **Customize**: Create project-specific skills
2. **Optimize**: Tune workflow for team
3. **Contribute**: Add skills to repository
4. **Mentor**: Help new users

---

#### 📝 Usage Examples

##### Example 1: New Feature

```
User: "I want to add activity tracking"
  ↓
Agent: [Brainstorming - asks questions]
  ↓
Agent: [Design document]
  ↓
User: "Looks good"
  ↓
Agent: [Writing plans - breaks into tasks]
  ↓
Agent: [TDD for each task]
  ↓
Agent: [Code review]
  ↓
Agent: [Finish branch]
```

##### Example 2: Bug Fix

```
User: "User creation fails"
  ↓
Agent: [Systematic debugging]
  1. Reproduce
  2. Isolate
  3. Hypothesize
  4. Test
  5. Fix
  6. Verify ✅
```

---

#### 🔗 Documentation Links

##### Internal

- [Main README](../../superpowers/docs/superpowers/README.md)
- [Installation Guide](../reference/raccolta-strumenti.md#installation-15aa25416b)
- [Workflow Guide](../../superpowers/docs/superpowers/workflow.md)
- [Skills Reference](../../superpowers/docs/superpowers/skills-reference.md)
- [Quick Index](../../superpowers/docs/superpowers/index.md)
- [Quick Index](../../superpowers/docs/superpowers/index.md)
- [Main README](../reference/raccolta-funzionalita.md#readme-d56b9a58ad)
- [Installation Guide](../reference/raccolta-strumenti.md#installation-15aa25416b)
- [Workflow Guide](../reference/raccolta-funzionalita.md#workflow-4d4acd0b44)
- [Skills Reference](../reference/raccolta-conoscenza.md#skills-reference-7c75095e32)
- [Quick Index](../reference/raccolta-funzionalita.md#index-150745a7f2)
- [Quick Index](../reference/raccolta-funzionalita.md#index-150745a7f2)
- [Laravel Integration](../../superpowers/laravel/Modules/docs/superpowers.md)

##### External

- [Superpowers GitHub](https://github.com/obra/superpowers)
- [Superpowers Discord](https://discord.gg/superpowers)
- [Plugin Marketplace](https://cursor.com/plugins/superpowers)

---

#### 📞 Support

##### Getting Help

- **Discord**: Superpowers community
- **GitHub Issues**: https://github.com/obra/superpowers/issues
- **Documentation**: All files in `docs/agenti-e-operazioni/superpowers/`

##### Common Questions

**Q: Do I need to configure anything?**  
A: No, skills trigger automatically.

**Q: How do I update?**  
A: `/plugin update superpowers` in Cursor.

**Q: Can I create custom skills?**  
A: Yes, see `writing-skills` documentation.

---

#### 🎉 Conclusion

Superpowers framework is now:

- ✅ **Installed**: Plugin active in Cursor
- ✅ **Configured**: Automatic triggering enabled
- ✅ **Documented**: Complete documentation (8 files)
- ✅ **Integrated**: Laravel module patterns documented
- ✅ **AI-Ready**: Memory and skill created
- ✅ **Indexed**: All indices updated

**Status**: Ready for production use

---

#### 📈 Next Steps

##### Immediate

1. ✅ Start using workflow on next feature
2. ✅ Practice TDD on small task
3. ✅ Share with team

##### Short-term (1 week)

1. Complete one full workflow cycle
2. Create first custom skill (optional)
3. Document lessons learned

##### Long-term (1 month)

1. Track metrics (coverage, compliance)
2. Optimize workflow for team
3. Contribute to Superpowers project

---

**Maintainer**: Development Team  
**Installation Date**: 2026-03-31  
**Last Review**: 2026-03-31  
**Next Review**: 2026-06-30  
**Version**: v5.0.6  
**Status**: ✅ Installed and Active

<a id="installation-summary-2-1b7bd25128"></a>

Variante `superpowers/installation-summary-2.md` di `superpowers/installation-summary-3.md`: queste righe in più rispetto alle copie qui sopra.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "INSTALLATION SUMMARY"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "INSTALLATION SUMMARY"
issues: []
discussions: []
~~~

</details>

> title: "INSTALLATION SUMMARY"
>
> type: note
>
> tags: [documentation]
>
> created: 2026-09-26
>
> updated: 2026-09-26
>
> qmd: "INSTALLATION SUMMARY"
>
> issues: []
>
> discussions: []


<a id="gemini-2-d90e26be7f"></a>

## Gemini Rules (Modular)

Fonte `wiki/integrations/_da-riconciliare/gemini-2.md`

Testo uguale o quasi a [gemini](../reference/raccolta-funzionalita.md#gemini-38f7cf0b4f). Originale: `git cat-file -p 3c255bc69f91d2efa6973fcd521ae3cd65131cb6`. Pagina prima della riduzione: `git show a5fa4612af:laravel/Modules/Notify/docs/wiki/argomenti/agenti-ai.md`.


<a id="gemini-2.divergenza-c9ef9a3895"></a>

## Divergenza: `gemini-2.md`

Fonte `wiki/integrations/_da-riconciliare/gemini-2.divergenza.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/gemini-2.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/gemini-2.md`
- versione recuperata: `laravel/Modules/Notify/docs/wiki/integrations/_da-riconciliare/gemini-2.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../bmad/stories/5.39.wiki-integrations-ownership.story.md).


<a id="supermemory-quickstart-2-1fe43301b4"></a>

## SuperMemory - AI Memory Infrastructure

Fonte `wiki/integrations/_da-riconciliare/supermemory-quickstart-2.md`

> **Obsoleto: `npm run copy` non esiste piu' (2026-11-11).** Gli asset dei temi
> arrivano nella document root con un symlink, non con una copia. Per il
> procedimento valido vedi
> [Xot/docs/theme-assets-workflow.md](/laravel/Modules/Xot/docs/theme-assets-workflow.md).
> Le istruzioni di copia qui sotto sono lasciate come documentazione storica.

**Project**: Notify Platform  
**Last Updated**: 2026-04-09  
**API Key**: Configured (sm_BzH3Cugxk1hMDm5V1EHC2N_...)  
**Container Tag**: `laraxot`  
**Project**: <nome progetto> Platform  
**Last Updated**: 2026-04-09  
**API Key**: Configured (sm_BzH3Cugxk1hMDm5V1EHC2N_...)  
**Container Tag**: `<nome progetto>`  
**User**: marco.sottana@gmail.com (Xot org)

#### Overview

SuperMemory is the long-term and short-term memory and context infrastructure for AI agents. It provides persistent memory across conversations, semantic search, and knowledge graph capabilities.

**Master MCP Docs**: [Project MCP Servers](../../docs/MCP_SERVERS.md)

#### Quick Start

##### Verify Authentication
```bash
supermemory whoami
```

Expected output:
```
User:  marco.sottana@gmail.com
Org:   Xot (BzH3Cugxk1hMDm5V1EHC2N)
Plan:  free
Auth:  api-key (sm_BzH3Cugxk1hMDm5V1EHC2N_Jr9N****)
```

##### Add Project Context
```bash
cd /var/www/_bases/<nome repository>
supermemory add --tag laraxot --file .supermemory/laraxot-context.md
cd /var/www/_bases/<nome repitory>
supermemory add --tag <nome progetto> --file .supermemory/<nome progetto>-context.md
```

##### Search Memories
```bash
supermemory search "Notify architecture" --tag laraxot
supermemory search "Laravel Filament patterns" --tag laraxot
supermemory search "theme build process" --tag laraxot
supermemory search "<nome progetto> architecture" --tag <nome progetto>
supermemory search "Laravel Filament patterns" --tag <nome progetto>
supermemory search "theme build process" --tag <nome progetto>
```

##### Get Profile
```bash
supermemory profile --tag laraxot --query "project preferences"
supermemory profile --tag <nome progetto> --query "project preferences"
```

#### Core Commands

| Command | Description | Example |
|---------|-------------|---------|
| `add` | Ingest content and extract memories | `supermemory add --tag laraxot --file ../../../mcp-servers-2.md` |
| `search` | Search memories semantically | `supermemory search "ticket workflow" --tag laraxot` |
| `remember` | Store a specific memory | `supermemory remember "All models extend XotBaseModel" --tag laraxot` |
| `forget` | Remove a specific memory | `supermemory forget <memory-id>` |
| `update` | Update an existing memory | `supermemory update <memory-id> --content "..."` |
| `profile` | Get user/project profile | `supermemory profile --tag laraxot --query "preferences"` |
| `tags` | Manage container tags | `supermemory tags list` |
| `docs` | Manage documents | `supermemory docs list` |

#### Notify Use Cases
| `add` | Ingest content and extract memories | `supermemory add --tag <nome progetto> --file ../../../mcp-servers-2.md` |
| `search` | Search memories semantically | `supermemory search "ticket workflow" --tag <nome progetto>` |
| `remember` | Store a specific memory | `supermemory remember "All models extend XotBaseModel" --tag <nome progetto>` |
| `forget` | Remove a specific memory | `supermemory forget <memory-id>` |
| `update` | Update an existing memory | `supermemory update <memory-id> --content "..."` |
| `profile` | Get user/project profile | `supermemory profile --tag <nome progetto> --query "preferences"` |
| `tags` | Manage container tags | `supermemory tags list` |
| `docs` | Manage documents | `supermemory docs list` |

#### <nome progetto> Use Cases

##### 1. Project Context Persistence
Store project architecture decisions:
```bash
supermemory add --tag laraxot --content "Notify uses Nwidart modules + Laraxot extensions. All models extend XotBaseModel. Service providers extend XotBaseServiceProvider."
supermemory add --tag <nome progetto> --content "<nome progetto> uses Nwidart modules + Laraxot extensions. All models extend XotBaseModel. Service providers extend XotBaseServiceProvider."
```

##### 2. Module-Specific Knowledge
Store module patterns:
```bash
supermemory add --tag laraxot --content "App module: Ticket model extends XotBaseModel, uses Filament resources for admin, Folio+Volt for frontoffice."
supermemory add --tag <nome progetto> --content "<nome progetto> module: Ticket model extends XotBaseModel, uses Filament resources for admin, Folio+Volt for frontoffice."
```

##### 3. Theme Conventions
Store theme development patterns:
```bash
supermemory add --tag laraxot --content "Sixteen theme: Bootstrap Italia classes replicated with Tailwind @apply. Vite outDir: './public', then symlink public_html/themes (npm run copy obsoleto) to public_html/themes/Sixteen/."
supermemory add --tag <nome progetto> --content "Sixteen theme: Bootstrap Italia classes replicated with Tailwind @apply. Vite outDir: './public', then symlink public_html/themes (npm run copy obsoleto) to public_html/themes/Sixteen/."
supermemory add --tag laraxot --content "Sixteen theme: Bootstrap Italia classes replicated with Tailwind @apply. Vite outDir: './public', served via symlink public_html/themes/Sixteen (no copy)."
supermemory add --tag <nome progetto> --content "Sixteen theme: Bootstrap Italia classes replicated with Tailwind @apply. Vite outDir: './public', served via symlink public_html/themes/Sixteen (no copy)."
```

##### 4. Development Workflows
Store build processes:
```bash
supermemory remember "After ANY CSS/JS change in theme: cd Themes/Sixteen && npm run build" --tag laraxot
supermemory remember "After ANY CSS/JS change in theme: cd Themes/Sixteen && npm run build" --tag <nome progetto>
```

##### 5. Architectural Decisions
Store reasoning behind decisions:
```bash
supermemory add --tag laraxot --content "Decision: Use Actions over Services for business logic. Rationale: Queueable, testable, reusable. Spatie/laravel-queueable-action package."
supermemory add --tag <nome progetto> --content "Decision: Use Actions over Services for business logic. Rationale: Queueable, testable, reusable. Spatie/laravel-queueable-action package."
```

#### Integration with AI Workflow

##### Before Starting Work
```bash
# Get project context
supermemory profile --tag laraxot --query "Notify project architecture and conventions"

# Search for relevant patterns
supermemory search "Filament widget patterns" --tag laraxot
supermemory profile --tag <nome progetto> --query "<nome progetto> project architecture and conventions"

# Search for relevant patterns
supermemory search "Filament widget patterns" --tag <nome progetto>
```

##### During Development
```bash
# Store decisions
supermemory remember "Added file upload component to CreateTicketWizardWidget using wire:change" --tag laraxot

# Search for similar patterns
supermemory search "file upload Livewire" --tag laraxot
supermemory remember "Added file upload component to CreateTicketWizardWidget using wire:change" --tag <nome progetto>

# Search for similar patterns
supermemory search "file upload Livewire" --tag <nome progetto>
```

##### After Completion
```bash
# Store completed work summary
supermemory add --tag laraxot --file ../../session-summary-2.md
supermemory add --tag <nome progetto> --file ../../session-summary-2.md

# Update project context if needed
supermemory update <context-memory-id> --content "Updated architecture..."
```

#### Container Tags Strategy

| Tag | Purpose | Example Content |
|-----|---------|-----------------|
| `laraxot` | Project-wide context | Architecture, conventions, decisions |
| `laraxot-{module}` | Module-specific | Module patterns, models, resources |
| `laraxot-{theme}` | Theme-specific | Theme conventions, build process |
| `laraxot-{session}` | Session-specific | Session summary, decisions made |
| `<nome progetto>` | Project-wide context | Architecture, conventions, decisions |
| `<nome progetto>-{module}` | Module-specific | Module patterns, models, resources |
| `<nome progetto>-{theme}` | Theme-specific | Theme conventions, build process |
| `<nome progetto>-{session}` | Session-specific | Session summary, decisions made |

#### Best Practices

1. **Use Descriptive Content**: Be specific about what you're storing
2. **Tag Consistently**: Always use `laraxot` as base tag
2. **Tag Consistently**: Always use `<nome progetto>` as base tag
3. **Update Regularly**: Keep memories current with project evolution
4. **Search Before Adding**: Avoid duplicate memories
5. **Use Metadata**: Add metadata for better filtering:
   ```bash
   supermemory add --tag laraxot --content "..." --metadata '{"type":"architecture","module":"Xot"}'
   supermemory add --tag <nome progetto> --content "..." --metadata '{"type":"architecture","module":"Xot"}'
   ```

#### Configuration

##### MCP Configuration
Located in `laravel/.mcp.json`:
```json
{
  "supermemory": {
    "command": "supermemory",
    "args": [],
    "env": {
      "SUPERMEMORY_API_KEY": "sm_BzH3Cugxk1hMDm5V1EHC2N_..."
    }
  }
}
```

##### CLI Configuration
Located in `~/.supermemory/projects/-var-www-_bases-<nome repository>/config.json`:
```json
{
  "apiKey": "sm_BzH3Cugxk1hMDm5V1EHC2N_...",
  "containerTag": "laraxot"
Located in `~/.supermemory/projects/-var-www-_bases-<nome repitory>/config.json`:
```

```json
{
  "apiKey": "sm_BzH3Cugxk1hMDm5V1EHC2N_...",
  "containerTag": "<nome progetto>"
}
```

#### Troubleshooting

##### Authentication Issues
```bash
# Check authentication
supermemory whoami

# Re-authenticate if needed
supermemory init --api-key YOUR_KEY --container-tag laraxot --scope project
supermemory init --api-key YOUR_KEY --container-tag <nome progetto> --scope project
```

##### No Results from Search
- Try broader search terms
- Verify container tag: `--tag laraxot`
- Verify container tag: `--tag <nome progetto>`
- Wait 1-2 minutes after adding content for processing

##### Content Not Appearing
- Check file path is correct
- Verify content format (markdown preferred)
- Use `supermemory docs list` to see ingested documents

#### Related Documentation

- **Master MCP Docs**: [Project MCP Servers](../../docs/MCP_SERVERS.md)
- **Xot Module MCP**: [Xot MCP Guide](../Modules/Xot/docs/MCP_SERVERS.md)
- **Theme MCP**: [Sixteen Theme MCP](../Themes/Sixteen/docs/MCP_SERVERS.md)
- **SuperMemory Skill**: [.qwen/skills/supermemory/](../integrations/_da-riconciliare/.qwen/skills/supermemory/)
- **SuperMemory Console**: https://console.supermemory.ai

---

*This document follows DRY+KISS principles. For general MCP server info, see the master doc.*

<a id="supermemory-quickstart-3-b9acae0508"></a>

Variante `wiki/integrations/_da-riconciliare/supermemory-quickstart-3.md` di `wiki/integrations/_da-riconciliare/supermemory-quickstart-2.md`: queste righe in più rispetto alle copie qui sopra.

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "SUPERMEMORY QUICKSTART"
issues: []
discussions: []
title: "SuperMemory - AI Memory Infrastructure"
module: notify
type: integration
tags: [integrations, modules, notify]
created: 2026-08-24
updated: 2026-08-24
status: superseded
superseded_by: supermemory-quickstart.md
~~~

</details>

~~~~text
niente `npm run copy`: `public_html/themes/<Tema>` è un symlink a `../../laravel/Themes/<Tema>/public`
~~~~

<a id="supermemory-quickstart-4-7ffe10ec6b"></a>

Variante `wiki/integrations/_da-riconciliare/supermemory-quickstart-4.md` di `wiki/integrations/_da-riconciliare/supermemory-quickstart-2.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "supermemory quickstart"
issues: []
discussions: []
title: "SuperMemory - AI Memory Infrastructure"
module: notify
type: integration
tags: [integrations, modules, notify]
created: 2026-08-24
updated: 2026-11-23
status: superseded
superseded_by: supermemory-quickstart.md
~~~

</details>
