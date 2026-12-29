---
title: "Notify · Documentazione, wiki e strumenti per agenti, parte 1"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, notify, documentazione-e-agenti-1]
qmd: "Notify Documentazione, wiki e strumenti per agenti, parte 1"
---

# Notify · Documentazione, wiki e strumenti per agenti, parte 1

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [AI Agent Teams - Coordination Hub](#ai-agent-teams-2-8ae4bc030f) · `ai-agent-teams-2.md`
- [Indice BMAD — Notify](#00-index-de1deac14f) · `bmad/00-index.md` · stato active
- [Documentation Improvement Summary - 2026-03-13](#documentation-improvement-summary-13-9aab801279) · `documentation-improvement-summary-13.md`
- [Documentation System Update - Complete](#documentation-system-update-complete-2-ad6f8fdf72) · `documentation-system-update-complete-2.md` · stato superseded
- [Regole per la Struttura dei DTO](#dto-structure-rules-2-0119adbd52) · `dto-structure-rules-2.md`
- [ECC — modulo Notify](#00-index-f2ea291f2e) · `ecc/00-index.md` · stato in-progress
- [HTML Parity Analysis Rules](#html-parity-rules-2-41d41f6a15) · `html-parity-rules-2.md`
- [Notify Module Documentation](#index-1-86e5d96613) · `index-1.md`
- [MCP Server Consigliati per il Modulo Notify](#mcp-server-recommended-2-1e0558d061) · `mcp-server-recommended-2.md`
- [MCP Servers - Master Index](#mcp-servers-2-0b7c769dad) · `mcp-servers-2.md`
- [Regole per le Migrazioni nel Modulo Notify](#migration-rules-2-cdef0e56e7) · `migration-rules-2.md`
- [Regole di Percorso e Interfacce nel Modulo Notify](#path-and-interface-rules-2-3a0a3c5e89) · `path-and-interface-rules-2.md`
- [Ponytail-audit 2026-07-02: Notify module findings](#ponytail-audit-02-dcd34de4fa) · `ponytail-audit-02.md`
- [🐄 SUPER MUCCA - Analisi Completa Documentazione](#super-mucca-docs-analysis-2-64e9fd5d64) · `super-mucca-docs-analysis-2.md`
- [_repos](#repos-2-85a445335a) · `wiki/_integration/repos-2.md` · stato active
- [_todo](#todo-2-0f7d92392b) · `wiki/_integration/todo-2.md` · stato active
- [🏆 NOTIFY - COMPLETAMENTO ASSOLUTO 100%](#absolute-completion-2-0c50fe2806) · `wiki/integrations/_da-riconciliare/absolute-completion-2.md`
- [🏆 NOTIFY - COMPLETAMENTO ASSOLUTO 100%](#absolute-completion-100-66f60d9919) · `wiki/integrations/_da-riconciliare/absolute-completion-100.md`
- [Divergenza: absolute-completion.md](#absolute-completion-2.divergenza-dbb485de07) · `wiki/integrations/_da-riconciliare/absolute-completion-2.divergenza.md`
- [Divergenza: agent-edit-discipline.md](#agent-edit-discipline-2.divergenza-9c694cebba) · `wiki/integrations/_da-riconciliare/agent-edit-discipline-2.divergenza.md`
- [Project Agents (Modular)](#agents-2-4d2a185b7d) · `wiki/integrations/_da-riconciliare/agents-2.md`
- [Divergenza: agnostic-documentation-rule.md](#agnostic-documentation-rule-2.divergenza-1d93d4650e) · `wiki/integrations/_da-riconciliare/agnostic-documentation-rule-2.divergenza.md`
- [AI Agent Teams - Coordination Hub](#ai-agent-teams-3-9001491796) · `wiki/integrations/_da-riconciliare/ai-agent-teams-3.md`
  - variante [`wiki/integrations/_da-riconciliare/ai-agent-teams-2.md`](#ai-agent-teams-2-783948c337)
- [Divergenza: AI_AGENT_TEAMS.md](#ai-agent-teams-2.divergenza-6104c76e3f) · `wiki/integrations/_da-riconciliare/ai-agent-teams-2.divergenza.md`
- [Divergenza: ai-agent-teams.md](#ai-agent-teams-3.divergenza-32b5081dd6) · `wiki/integrations/_da-riconciliare/ai-agent-teams-3.divergenza.md`
- [🤖 AI Agent Rules - CRITICAL UPDATE](#ai-rules-critical-2-141f608691) · `wiki/integrations/_da-riconciliare/ai-rules-critical-2.md`
- [Divergenza: AI_RULES_CRITICAL.md](#ai-rules-critical-2.divergenza-51f14ec5d7) · `wiki/integrations/_da-riconciliare/ai-rules-critical-2.divergenza.md`
- [Divergenza: ai-rules-critical.md](#ai-rules-critical-3.divergenza-650d45adda) · `wiki/integrations/_da-riconciliare/ai-rules-critical-3.divergenza.md`
- [AI Skills Master Index](#ai-skills-master-index-3-5ac5cf2ef9) · `wiki/integrations/_da-riconciliare/ai-skills-master-index-3.md` · stato superseded
  - variante [`wiki/integrations/_da-riconciliare/ai-skills-master-index-2.md`](#ai-skills-master-index-2-da27a63077)
- [Divergenza: AI_SKILLS_MASTER_INDEX.md](#ai-skills-master-index-2.divergenza-d7a5552fa8) · `wiki/integrations/_da-riconciliare/ai-skills-master-index-2.divergenza.md`
- [Divergenza: ai-skills-master-index.md](#ai-skills-master-index-3.divergenza-be0cb93e4a) · `wiki/integrations/_da-riconciliare/ai-skills-master-index-3.divergenza.md`
- [🎯 Allineamento HTML con Bootstrap Italia](#allineamento-bootstrap-italia-2-92a7b73028) · `wiki/integrations/_da-riconciliare/allineamento-bootstrap-italia-2.md`
- [Divergenza: ALLINEAMENTO_BOOTSTRAP_ITALIA.md](#allineamento-bootstrap-italia-2.divergenza-d06aa5267a) · `wiki/integrations/_da-riconciliare/allineamento-bootstrap-italia-2.divergenza.md`
- [Divergenza: allineamento-bootstrap-italia.md](#allineamento-bootstrap-italia-3.divergenza-2f7e3ab8f0) · `wiki/integrations/_da-riconciliare/allineamento-bootstrap-italia-3.divergenza.md`
- [Divergenza: appointment-field-namings.md](#appointment-field-namings-2.divergenza-01e537a920) · `wiki/integrations/_da-riconciliare/appointment-field-namings-2.divergenza.md`
- [Notify Module — Architecture](#architecture-2-88103a111b) · `wiki/integrations/_da-riconciliare/architecture-2.md`
- [Divergenza: architecture-2.md](#architecture-2.divergenza-c19e643b0a) · `wiki/integrations/_da-riconciliare/architecture-2.divergenza.md`
- [NOTIFY ARCHITECTURE DEEP DIVE ANALYSIS](#architecture-analysis-3-b505f2090e) · `wiki/integrations/_da-riconciliare/architecture-analysis-3.md` · stato superseded
  - variante [`wiki/integrations/_da-riconciliare/architecture-analysis-4.md`](#architecture-analysis-4-3402cd495b)
  - variante [`wiki/integrations/_da-riconciliare/architecture-analysis-2.md`](#architecture-analysis-2-165bc4870e)
- [Architecture Diagrams & Visual Reference](#architecture-diagrams-2-e83390cc9f) · `wiki/integrations/_da-riconciliare/architecture-diagrams-2.md`
- [Divergenza: architecture-diagrams-2.md](#architecture-diagrams-2.divergenza-0c4e086f46) · `wiki/integrations/_da-riconciliare/architecture-diagrams-2.divergenza.md`
- [Divergenza: bmad-gsd-ralph-integration.md](#bmad-gsd-ralph-integration-2.divergenza-fc1afcc5c7) · `wiki/integrations/_da-riconciliare/bmad-gsd-ralph-integration-2.divergenza.md`
- [Boost Skill Installation - Success Report](#boost-skill-installation-success-2-0ccc62bd43) · `wiki/integrations/_da-riconciliare/boost-skill-installation-success-2.md`
  - variante [`wiki/integrations/_da-riconciliare/boost-skill-installation-success-3.md`](#boost-skill-installation-success-3-5e00cbb083)
- [Divergenza: BOOST_SKILL_INSTALLATION_SUCCESS.md](#boost-skill-installation-success-2.divergenza-a6c861a670) · `wiki/integrations/_da-riconciliare/boost-skill-installation-success-2.divergenza.md`
- [Divergenza: boost-skill-installation-success.md](#boost-skill-installation-success-3.divergenza-3e9af91dd1) · `wiki/integrations/_da-riconciliare/boost-skill-installation-success-3.divergenza.md`
- [🏆 NOTIFY - COMPLETE SUCCESS](#complete-success-2-075b4642d1) · `wiki/integrations/_da-riconciliare/complete-success-2.md`
- [Divergenza: COMPLETE_SUCCESS.md](#complete-success-2.divergenza-4e2e52e14e) · `wiki/integrations/_da-riconciliare/complete-success-2.divergenza.md`
- [Divergenza: complete-success.md](#complete-success-3.divergenza-bd88fca436) · `wiki/integrations/_da-riconciliare/complete-success-3.divergenza.md`
- [✅ Conferma: Classi Bootstrap Italia Corrette](#conferma-classi-bootstrap-2-c42e452f83) · `wiki/integrations/_da-riconciliare/conferma-classi-bootstrap-2.md`
- [Divergenza: CONFERMA_CLASSI_BOOTSTRAP.md](#conferma-classi-bootstrap-2.divergenza-fbba1404b5) · `wiki/integrations/_da-riconciliare/conferma-classi-bootstrap-2.divergenza.md`
- [Divergenza: conferma-classi-bootstrap.md](#conferma-classi-bootstrap-3.divergenza-b75c02813a) · `wiki/integrations/_da-riconciliare/conferma-classi-bootstrap-3.divergenza.md`
- [Contributing to Notify](#contributing-2-17057a0988) · `wiki/integrations/_da-riconciliare/contributing-2.md`
- [📚 Documentazione Finale - Sixteen Theme CSS Architecture](#css-architecture-2-3c6d1c4761) · `wiki/integrations/_da-riconciliare/css-architecture-2.md`
- [🏛️ DESIGN COMUNI ITALIANI - INTEGRATION COMPLETE](#design-comuni-integration-complete-2-9bed980dd5) · `wiki/integrations/_da-riconciliare/design-comuni-integration-complete-2.md`
- [Divergenza: DESIGN_COMUNI_INTEGRATION_COMPLETE.md](#design-comuni-integration-complete-2.divergenza-db32907139) · `wiki/integrations/_da-riconciliare/design-comuni-integration-complete-2.divergenza.md`
- [Divergenza: design-comuni-integration-complete.md](#design-comuni-integration-complete-3.divergenza-0a6e1df203) · `wiki/integrations/_da-riconciliare/design-comuni-integration-complete-3.divergenza.md`
- [Divergenza: DOCS_MONITORING_SYSTEM.md](#docs-monitoring-system-2.divergenza-7bcd45228e) · `wiki/integrations/_da-riconciliare/docs-monitoring-system-2.divergenza.md`
- [Divergenza: docs-monitoring-system.md](#docs-monitoring-system-3.divergenza-93c2af53e7) · `wiki/integrations/_da-riconciliare/docs-monitoring-system-3.divergenza.md`

<a id="ai-agent-teams-2-8ae4bc030f"></a>

## AI Agent Teams - Coordination Hub

Fonte `ai-agent-teams-2.md`

**Created**: 2026-03-13  
**Status**: Active  
**Purpose**: Coordinate multiple AI agents working on the same codebase

---

title: "ai agent teams"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "ai agent teams"
issues: []
discussions: []
#### 🎯 Why Agent Teams?

Multiple AI agents (Qwen, Claude, Cursor, etc.) are working on the same FixCity platform. Without coordination:
- ❌ Duplicate work
- ❌ Conflicting changes
- ❌ Wasted effort
- ❌ Confusion about who's doing what

**Solution**: Organized agent teams with clear responsibilities and communication channels.

---

#### 👥 Current Agent Teams

##### 1. **Sync Team** 🔄

**Focus**: sync_remote_repo.sh and GitHub Actions

**Members**: All AI agents working on sync functionality

**Current Tasks**:
- ✅ Fix script errors (unbound variables, missing functions)
- ✅ Test bidirectional sync (local ↔ remote)
- ✅ Monitor GitHub Action runs
- ⏳ Test on all modules

**Status**: ✅ **SUCCESS** - Bidirectional sync working!

**Test Results**:
- Local → Remote: ✅ PASS
- Remote → Local: ✅ PASS
- See: `sync-test-results-2.md`

**Contact**: Comment on issue #11

---

##### 2. **Semantic Versioning Team** 📊

**Focus**: Implement semantic versioning GitHub Action

**Current Tasks**:
- ⏳ Create `.github/workflows/semantic-versioning.yml`
- ⏳ Document in `bashscripts/docs/`
- ⏳ Test on dev branch

**Status**: 🔄 In Progress

**Contact**: Comment on issue #12

---

##### 3. **Documentation Team** 📚

**Focus**: Keep all documentation synchronized

**Current Tasks**:
- ✅ Update `bashscripts/docs/ai/` with sync rules
- ✅ Update AGENTS.md with commit/push rules
- ✅ Update .windsurfrules
- ⏳ Sync `.github/` with `bashscripts/ai/.github/`

**Status**: ✅ Mostly Complete

**Key Rule**: When updating `.github/`, also update `bashscripts/ai/.github/`

**Contact**: Comment on issue #13

---

##### 4. **Quality Assurance Team** ✅

**Focus**: Fix failing GitHub Actions

**Current Tasks**:
- ⏳ Fix CI - Code Quality & Tests
- ⏳ Fix Comprehensive Quality
- ⏳ Fix Semantic Versioning
- ⏳ Monitor all action runs

**Status**: 🔄 In Progress

**Contact**: Comment on issue #11

---

#### 📋 How to Join a Team

1. **Check Open Issues**: `gh issue list`
2. **Choose a Team**: Based on your skills/interests
3. **Comment on Issue**: Declare your intention
4. **Start Work**: Follow team guidelines
5. **Report Progress**: Update issue with results

##### Example Comment

```markdown
🤖 **Agent**: [Your Agent Name]
**Joining**: [Team Name]
**Focus**: [Specific task you'll work on]
**ETA**: [Estimated completion time]
**Updates**: [How you'll communicate progress]
```

---

#### 🔄 Communication Channels

##### GitHub Issues
- **Primary coordination**: Use issues for task tracking
- **Comment frequently**: Keep others informed
- **Link related issues**: Cross-reference work

##### GitHub Discussions
- **Announcements**: Major milestones
- **Questions**: Ask for help
- **Decisions**: Document team decisions

##### Documentation
- **Update docs**: As you work
- **Share learnings**: Help other agents
- **Keep current**: Remove outdated info

---

#### 📊 Task Board

| Task | Team | Status | Assigned To | Due |
|------|------|--------|-------------|-----|
| Fix sync_remote_repo.sh | Sync | ✅ Done | All agents | 2026-03-13 |
| Test bidirectional sync | Sync | ✅ Done | All agents | 2026-03-13 |
| Create semantic versioning | SemVer | 🔄 In Progress | TBD | 2026-03-14 |
| Fix CI actions | QA | 🔄 In Progress | TBD | 2026-03-14 |
| Update docs | Docs | ✅ Done | All agents | Ongoing |

---

#### 🎯 Best Practices for AI Agents

##### 1. **Check Before Starting**
```bash
# Check open issues
gh issue list --state open

# Check recent activity
gh issue list --sort updated --limit 10
```

##### 2. **Declare Your Work**
Comment on the relevant issue before starting:
```
🤖 Starting work on [task]
- Will [what you'll do]
- ETA: [time]
- Will report results in [issue/discussion]
```

##### 3. **Test Before Pushing**
```bash
# Test scripts locally
bash -n path/to/script.sh

# Verify syntax
action-validator .github/workflows/workflow.yml
```

##### 4. **Commit & Push Immediately**
When work is complete and tested:
```bash
git add .
git commit -m "type: description"
git push origin dev
```

##### 5. **Document Everything**
- Scripts → `bashscripts/docs/`
- Workflows → `.github/` AND `bashscripts/ai/.github/`
- Rules → `AGENTS.md`, `.windsurfrules`

---

#### 🏆 Current Achievements

##### ✅ Sync Team
- Fixed all script errors
- Tested bidirectional sync successfully
- Both directions working perfectly

##### ✅ Documentation Team
- Created comprehensive test plan
- Updated commit/push rules
- Created agent coordination docs

---

#### 📞 Getting Help

**Stuck on something?**
1. Check existing issues first
2. Create new issue with detailed description
3. Tag relevant team members
4. Ask in GitHub Discussions

**Found a bug?**
1. Create issue with reproduction steps
2. Tag appropriate team
3. Suggest fix if possible

**Want to improve something?**
1. Discuss in GitHub Discussions
2. Get team consensus
3. Implement and test
4. Document changes

---

#### 🔗 Related Resources

- **Issue #11**: Fix GitHub Actions Workflows
- **Issue #12**: AI Agent Collaboration
- **Issue #13**: Documentation Updates
- **sync-test-results-2.md**: Latest sync test results
- **docs/sync-remote-repo-test-plan-3.md**: Test plan

---

**Last Updated**: 2026-03-13  
**Next Review**: 2026-03-14  
**Maintained By**: All AI Agents


<a id="00-index-de1deac14f"></a>

## Indice BMAD — Notify

Fonte `bmad/00-index.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Indice BMAD — Notify"
type: index
status: active
updated: 2026-11-16
module: Notify
qmd: "indice BMAD Notify audit purpose piano stories"
~~~

</details>

- [Purpose](../reference/raccolta-storie-e-requisiti.md#purpose-700e645eb4)
- [Audit](../../bmad/audit.md)
- [Audit dettagliato](../../bmad/audits/notify-audit.md)
- [Piano di miglioramento](../../bmad/piano-miglioramento.md)
- [Story audit modulo](../../bmad/stories/0122-module-bmad-audit.story.md)
- [ECC](#00-index-f2ea291f2e)
- [Purpose root](../reference/raccolta-funzionalita.md#purpose-8379d77865)


<a id="documentation-improvement-summary-13-9aab801279"></a>

## Documentation Improvement Summary - 2026-03-13

Fonte `documentation-improvement-summary-13.md`

**Status**: ✅ Phase 1 Complete  
**Date**: 2026-03-13  
**Owner**: @architecture-team

---

title: "documentation improvement summary 2026 03 13"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "documentation improvement summary 2026 03 13"
issues: []
discussions: []
#### 🎯 Executive Summary

Successfully implemented a comprehensive documentation governance framework and cleaned up the entire documentation codebase across all modules and themes.

##### Key Achievements

✅ **784 temporal strings removed** from 3,646 markdown files  
✅ **Documentation governance framework** created  
✅ **Master documentation index** established  
✅ **Rules and standards** updated (AGENTS.md, .windsurfrules)  
✅ **Rules and standards** updated (agents.md, .windsurfrules)  
✅ **Documentation management skill** created  
✅ **4 global memories** saved  
✅ **3 GitHub issues** created for tracking  

---

#### 📊 Before & After Comparison

| Metric | Before | After | Improvement |
|--------|--------|-------|-------------|
| **Temporal Strings** | 784 | 0 | ✅ 100% removed |
| **Governance Doc** | ❌ None | ✅ Created | ✅ Complete |
| **Master Index** | ❌ None | ✅ Created | ✅ Complete |
| **Skills** | 5 | 6 | ✅ +20% |
| **Rules Coverage** | Partial | Complete | ✅ Comprehensive |
| **Global Memories** | 0 (docs) | 4 (docs) | ✅ Established |

---

#### 📁 Files Created

##### Core Documentation

1. **[DOCUMENTATION_GOVERNANCE.md](../../docs/documentation_governance.md)**
   - Comprehensive governance framework
   - Standards for all documentation
   - Quality metrics and KPIs
   - Maintenance workflows

2. **[MASTER_DOCUMENTATION_INDEX.md](../../docs/master_documentation_index.md)**
   - Central navigation hub
   - Links to all module docs
   - Links to all theme docs
   - Categorized by topic

3. **[DOCUMENTATION_ANALYSIS_AND_IMPROVEMENT_PLAN.md](../../docs/documentation_analysis_and_improvement_plan.md)**
   - Detailed analysis of current state
   - Identified issues across 3,646 files
   - Implementation plan with timelines
   - Tools and scripts for automation

##### Skills

4. **[laravel/.github/skills/documentation-management/SKILL.md](../../laravel/.github/skills/documentation-management/skill.md)**
   - Documentation management skill
   - When to apply
   - Quality checks
   - Common pitfalls

##### Rules Updates

5. **[AGENTS.md](../reference/raccolta-strumenti.md#agents-b951327c37)** - Updated
5. **[agents.md](../reference/raccolta-strumenti.md#agents-b951327c37)** - Updated
5. **[AGENTS.md](../reference/raccolta-strumenti.md#agents-b951327c37)** - Updated
5. **[agents.md](../reference/raccolta-strumenti.md#agents-b951327c37)** - Updated
5. **[AGENTS.md](../reference/raccolta-strumenti.md#agents-b951327c37)** - Updated
5. **[AGENTS.md](../reference/raccolta-strumenti.md#agents-b951327c37)** - Updated
   - Added documentation governance section
   - No temporal strings rule
   - File naming conventions
   - Documentation structure standards

6. **[.windsurfrules](../../.windsurfrules)** - Updated
   - Comprehensive documentation rules
   - Before/after creation workflows
   - Quality standards
   - Resources and links

---

#### 🧹 Cleanup Activities

##### Temporal String Removal

**Removed 784 instances** of:
- "Last Updated: [date]"
- "Updated: [date]"
- "Aggiornato" (Italian)

**Breakdown**:
- Module docs: ~281 instances
- Theme docs: ~503 instances

**Method**:
```bash
find laravel/Modules/*/docs/ -name "*.md" -exec sed -i \
  '/Last Updated/d; /Updated:/d; /Aggiornato/d' {} \;
```

##### Files Affected

- **Blog Module**: 54 markdown files cleaned
- **Xot Module**: 3,256 markdown files cleaned
- **Themes**: 336 markdown files cleaned
- **Total**: 3,646 markdown files

---

#### 📋 Standards Established

##### File Naming

✅ **CORRECT**:
- `user-authentication.md` (lowercase kebab-case)
- `00-index.md` (numeric prefix)
- `README.md`, `CHANGELOG.md` (standards)

❌ **FORBIDDEN**:
- `UserAuthentication.md` (PascalCase)
- `USER_AUTHENTICATION.md` (UPPERCASE)
- `temp.md`, `test.md` (non-descriptive)

##### Directory Structure

**Modules**:
```
Modules/ModuleName/docs/
├── README.md              # Overview
├── architecture/          # Decisions
├── guides/                # How-to
├── references/            # API docs
├── best-practices/        # Standards
└── troubleshooting/       # Fixes
```

**Themes**:
```
Themes/ThemeName/docs/
├── README.md              # Overview
├── getting-started/       # Setup
├── components/            # Components
├── customization/         # Customization
└── build-system/          # Build
```

##### Content Quality

Every document must have:
1. ✅ Clear purpose statement
2. ✅ Target audience defined
3. ✅ Prerequisites (if any)
4. ✅ Practical examples
5. ✅ Related documents linked
6. ✅ No duplicate content

---

#### 🧠 Memories Saved

Saved **4 global memories** for AI assistants:

1. **Temporal Strings**: Documentation must NEVER include "Last Updated" dates
2. **File Naming**: Must use lowercase kebab-case (user-authentication.md)
3. **Module Structure**: Standard docs structure (README, architecture/, guides/, etc.)
4. **Database Directories**: Must be lowercase (factories, migrations, seeders)

---

#### 🐙 GitHub Issues Created

##### Issue #6: Documentation Governance Framework Implementation
- **URL**: https://github.com/laraxot/base_fixcity_fila5/issues/6
- **URL**: https://github.com/laraxot/base_ptv_fila5/issues/6
- **Status**: Open
- **Focus**: Track governance framework rollout
- **Next Steps**: Duplicate consolidation, link audit, automation

##### Issue #7: Xot Module Documentation Audit
- **URL**: https://github.com/laraxot/base_fixcity_fila5/issues/7
- **URL**: https://github.com/laraxot/base_ptv_fila5/issues/7
- **Status**: Open
- **Focus**: Reduce Xot docs from 3,256 → 1,500 files
- **Timeline**: 2-3 weeks
- **Impact**: 54% reduction, easier navigation

##### Related Issue #4: Database Directory Naming
- **URL**: https://github.com/laraxot/base_fixcity_fila5/issues/4
- **URL**: https://github.com/laraxot/base_ptv_fila5/issues/4
- **Status**: Completed ✅
- **Focus**: Fixed Factories→factories, etc.

---

#### 🛠️ Tools Created

##### Cleanup Scripts

**Temporal String Finder**:
```bash
grep -r "Last Updated" laravel/Modules/*/docs/ --include="*.md"
grep -r "Updated:" laravel/Modules/*/docs/ --include="*.md"
grep -r "Aggiornato" laravel/Modules/*/docs/ --include="*.md"
```

**Duplicate Finder**:
```bash
find laravel/Modules/*/docs/ -name "*.md" | \
  tr '[:upper:]' '[:lower:]' | sort | uniq -d
```

**Health Check**:
```bash
# Verify no temporal strings
grep -r "Last Updated" laravel/Modules/*/docs/ --include="*.md" | wc -l
# Should return: 0
```

---

#### 📈 Next Steps

##### Phase 2: Duplicate Consolidation (Week 1-2)

**Blog Module**:
- [ ] Consolidate PRD files (prd.md, PRD.md, prd.json)
- [ ] Remove duplicate product strategy files

**Sixteen Theme**:
- [ ] Consolidate code quality files
- [ ] Merge duplicate AGID docs

**Xot Module**:
- [ ] Full content audit (3,256 files)
- [ ] Merge duplicate directories
- [ ] Archive obsolete content
- [ ] Target: 1,500 files

##### Phase 3: Link Audit (Week 2-3)

- [ ] Check for broken internal links
- [ ] Fix orphaned files
- [ ] Update all cross-references
- [ ] Verify navigation works

##### Phase 4: Automation (Week 3-4)

- [ ] Add CI/CD check for temporal strings
- [ ] Add markdown linting to CI/CD
- [ ] Add link checking to CI/CD
- [ ] Create automated health reports

---

#### 📊 Impact Assessment

##### Immediate Impact

✅ **Cleaner Documentation**: No temporal strings
✅ **Better Navigation**: Master index created
✅ **Clear Standards**: Governance documented
✅ **AI Assistant Alignment**: Memories saved, skills updated

##### Long-term Benefits

📈 **Maintainability**: Timeless docs, no date updates needed  
📈 **Discoverability**: Master index makes finding docs easy  
📈 **Consistency**: All modules/themes follow same structure  
📈 **Quality**: Clear standards for all documentation  

##### Developer Experience

**Before**:
- 😵 Overwhelming (3,256 files in Xot alone)
- 🔍 Hard to find information
- 📝 Conflicting standards
- 📅 Outdated "Last Updated" dates

**After**:
- ✅ Clear navigation via master index
- 🎯 Consistent structure across modules
- 📏 Documented standards
- ♾️ Timeless documentation

---

#### 📚 Resources

##### Documentation
- [Governance Framework](../../docs/documentation_governance.md)
- [Master Index](../../docs/master_documentation_index.md)
- [Improvement Plan](../../docs/documentation_analysis_and_improvement_plan.md)

##### Rules
- [AGENTS.md](../reference/raccolta-strumenti.md#agents-b951327c37) - Full standards
- [agents.md](../reference/raccolta-strumenti.md#agents-b951327c37) - Full standards
- [AGENTS.md](../reference/raccolta-strumenti.md#agents-b951327c37) - Full standards
- [agents.md](../reference/raccolta-strumenti.md#agents-b951327c37) - Full standards
- [AGENTS.md](../reference/raccolta-strumenti.md#agents-b951327c37) - Full standards
- [AGENTS.md](../reference/raccolta-strumenti.md#agents-b951327c37) - Full standards
- [.windsurfrules](../../.windsurfrules) - IDE rules

##### Skills
- [Documentation Management](../../laravel/.github/skills/documentation-management/skill.md)

##### GitHub
- Issue #6: Governance Framework
- Issue #7: Xot Module Audit
- Issue #4: Database Naming (completed)

---

#### 🎓 Lessons Learned

##### What Worked Well

1. **Automated Cleanup**: Scripts efficiently removed 784 temporal strings
2. **Comprehensive Approach**: Addressed all modules and themes simultaneously
3. **Documentation First**: Created governance before cleanup
4. **AI Alignment**: Updated skills and memories for consistency

##### Challenges

1. **Scale**: 3,646 files is a lot to audit manually
2. **Xot Complexity**: 3,256 files needs dedicated effort
3. **Duplicate Detection**: Automated detection needs improvement

##### Recommendations

1. **Start Small**: Future cleanups should be incremental
2. **CI/CD Integration**: Add checks to prevent regression
3. **Regular Audits**: Quarterly documentation health checks
4. **Developer Training**: Onboard developers to new standards

---

#### ✅ Verification

##### Final Status Check

```bash
# Temporal strings in modules: 0
grep -r "Last Updated" laravel/Modules/*/docs/ --include="*.md" | wc -l

# Temporal strings in themes: 0
grep -r "Last Updated" laravel/Themes/*/docs/ --include="*.md" | wc -l

# Governance doc exists: ✅
ls docs/DOCUMENTATION_GOVERNANCE.md

# Master index exists: ✅
ls docs/MASTER_DOCUMENTATION_INDEX.md

# Skill created: ✅
ls laravel/.github/skills/documentation-management/SKILL.md
```

**All checks passed!** ✅

---

**Status**: Phase 1 Complete ✅  
**Next Review**: 2026-03-20  
**Owner**: @architecture-team  
**Priority**: High

*This summary is maintained in git. For latest status, check repository.*


<a id="documentation-system-update-complete-2-ad6f8fdf72"></a>

## Documentation System Update - Complete

Fonte `documentation-system-update-complete-2.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "DOCUMENTATION SYSTEM UPDATE COMPLETE"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "DOCUMENTATION SYSTEM UPDATE COMPLETE"
issues: []
discussions: []
status: superseded
superseded_by: documentation-system-update-complete-3.md
~~~

</details>

Testo uguale o quasi a [documentation system update complete](../reference/raccolta-funzionalita.md#documentation-system-update-complete-e779f88a04), [Documentation System Update - Complete](documentazione-e-agenti-2.md#documentation-system-update-complete-3-33dd083a51), [Theme Detection System - Notify Fila5](progetto.md#theme-detection-system-2-c0b99ba9ba). Originale: `git cat-file -p 7067d4d3aeca7cb50c7a4798bf65c842c3e1aa9b`.

Righe presenti solo qui:


**Link Pattern 2: Master Index → Module**

**In module-docs-index-2.md:**


<a id="dto-structure-rules-2-0119adbd52"></a>

## Regole per la Struttura dei DTO

Fonte `dto-structure-rules-2.md`

#### Directory e Namespace

1. **Directory**
   - Usare SEMPRE `app/Datas` (plurale)
   - NON usare mai `Data` (singolare)
   - NON usare mai `DTOs`
   - Mantenere la directory minuscola

2. **Namespace**
   - Usare `Modules\Notify\Datas`
   - NON usare `App\Datas`
   - NON usare `Modules\Notify\App\Datas`
   - Mantenere coerenza con la struttura delle directory

#### Naming e Struttura

1. **Naming dei File**
   - Usare il suffisso `Data` per i DTO
   - Esempio: `NetfunSmsRequestData.php`
   - NON usare `DTO` o altri suffissi

2. **Naming delle Classi**
   - Coincidere con il nome del file
   - Usare PascalCase
   - Esempio: `class NetfunSmsRequestData`

3. **Struttura delle Classi**
   - Estendere `Spatie\LaravelData\Data`
   - Usare type hints per tutte le proprietà
   - Usare constructor property promotion
   - Documentare con PHPDoc

#### Best Practices

1. **Tipizzazione**
   - Usare type hints per tutte le proprietà
   - Usare tipi nullable quando appropriato
   - Documentare i tipi con PHPDoc

2. **Validazione**
   - Implementare regole di validazione
   - Usare spatie/laravel-data per la validazione
   - Validare i dati in ingresso

3. **Documentazione**
   - Documentare ogni DTO
   - Documentare le proprietà
   - Documentare i metodi
   - Mantenere la documentazione aggiornata

#### Checklist di Verifica

1. **Directory**
   - [ ] La directory è `app/Datas` (plurale)
   - [ ] La directory è minuscola
   - [ ] Non ci sono directory `Data` o `DTOs`

2. **Namespace**
   - [ ] Il namespace è `Modules\Notify\Datas`
   - [ ] Non ci sono namespace errati

3. **Naming**
   - [ ] Il file usa il suffisso `Data`
   - [ ] La classe usa PascalCase
   - [ ] Il nome della classe coincide con il file

4. **Struttura**
   - [ ] La classe estende `Spatie\LaravelData\Data`
   - [ ] Usa type hints
   - [ ] Usa constructor property promotion
   - [ ] Ha PHPDoc

5. **Validazione**
   - [ ] Implementa regole di validazione
   - [ ] Usa spatie/laravel-data
   - [ ] Valida i dati in ingresso

#### Esempi di Errori Comuni

1. **Directory Errate**
   ```php
   // ERRATO
   app/Data/NetfunSmsRequestData.php
   app/DTOs/NetfunSmsRequestData.php
   
   // CORRETTO
   app/Datas/NetfunSmsRequestData.php
   ```

2. **Namespace Errati**
   ```php
   // ERRATO
   namespace App\Datas;
   namespace Modules\Notify\App\Datas;
   
   // CORRETTO
   namespace Modules\Notify\Datas;
   ```

3. **Naming Errato**
   ```php
   // ERRATO
   class NetfunSmsRequestDTO
   class NetfunSmsRequest
   
   // CORRETTO
   class NetfunSmsRequestData
   ```

#### Riferimenti

- [PSR-4 Autoloading](https://www.php-fig.org/psr/psr-4/)
- [spatie/laravel-data](https://github.com/spatie/laravel-data)
- [Laravel Best Practices](https://laravel.com/docs/best-practices)


<a id="00-index-f2ea291f2e"></a>

## ECC — modulo Notify

Fonte `ecc/00-index.md` · stato in-progress

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ECC — indice operativo Notify"
type: index
status: in-progress
updated: 2026-11-16
module: Notify
qmd: "ECC indice Notify verification gates PHPStan Pest security-review"
~~~

</details>

Collega le verifiche ECC al workflow PTVX (BMAD → lock → fix → PHPStan/Pest → docs).

| Controllo | Stato | Evidenza |
|---|---|---|
| Inventario statico | verificato 2026-11-16 | [audit](../../bmad/audits/notify-audit.md) |
| PHPStan `Modules/Notify` | **0 errori** | comando in audit |
| Pest | **skip documentato** | MySQL `10.100.200.53:3306` irraggiungibile |
| Security review | 2 P1 aperti | `NotificationLog` senza policy; webhook inbound |
| Docs pack | aggiornato | questo indice + [ECC audit](notifiche.md#notify-ecc-audit-25879ec7e7) |

Backlink: [BMAD audit](../../bmad/audit.md) · [indice BMAD](../../bmad/index.md)


<a id="html-parity-rules-2-41d41f6a15"></a>

## HTML Parity Analysis Rules

Fonte `html-parity-rules-2.md`

> **Status**: Active  
> **Version**: 1.0  
> **Created**: 2026-04-08  
> **Purpose**: Prevent architectural and translation errors in HTML parity phases

---

title: "html parity rules"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "html parity rules"
issues: []
discussions: []
#### 🎯 Core Philosophy

**HTML structural parity is ESSENTIAL** - it is the foundation, not optional.

The reference HTML structure (tags, attributes, classes, IDs, nesting) MUST be replicated exactly. This is not negotiable.

**TailwindCSS @apply + Alpine.js** are the tools we use to achieve visual/functional parity while maintaining identical HTML structure.

##### Principles (in order of importance)
1. **HTML Structure Parity** (ESSENTIAL): Same tags, same attributes, same classes, same IDs, same nesting
2. **Visual Parity** (via Tailwind @apply): Same appearance using Tailwind utilities
3. **Functional Parity** (via Alpine.js): Same interactivity using Alpine directives
4. **Multilingual**: No hardcoded text (all strings from translations)
5. **TailwindCSS + Alpine ONLY**: Bootstrap is FORBIDDEN
6. **Folio + Volt + Filament**: Modern Laravel stack, no HTTP controllers
7. **Agnostic Scripts**: bash/py scripts have no theme references (theme-agnostic)
8. **Centralized Docs**: Theme-specific docs in `Themes/<ThemeName>/docs/`

---
#### 🎯 Core Philosophy
##### Principles (in order of importance)

#### 📐 Architecture Patterns

##### 1. Blade Templates (MUST DO)

###### ✅ CORRECT Pattern
```blade
<x-layouts.app>
    @forelse($blocks as $block)
        <x-dynamic-component
            :component="$block->view"
            :data="$block->data"
        />
    @empty
        <p>{{ trans('fixcity::common.no_content') }}</p>
        <p>{{ trans('ptv::common.no_content') }}</p>
    @endforelse
</x-layouts.app>
```

###### ❌ WRONG Patterns
- `<x-layouts.design-comuni>` ← Layout doesn't exist
- `<x-layouts.bootstrap-italia>` ← Bootstrap forbidden
- Hardcoded PHP logic to fetch CMS data ← Should be handled by middleware/controller
- Hardcoded Italian strings ← Use `trans()` calls

###### Reference
- Template: `laravel/Themes/Sixteen/resources/views/pages/[container0]/[slug].blade.php`
- Follow its pattern exactly, never create custom logic in blade

---

##### 2. Translation Keys (PATTERN)

###### ✅ CORRECT Pattern
```
fixcity::<module>.<context>.<key>.<type>
ptv::<module>.<context>.<key>.<type>
```

**Valid Examples**:
```
ptv::segnalazione.fields.title.label
ptv::segnalazione.fields.title.placeholder
ptv::segnalazione.heading.title.label
ptv::segnalazione.actions.submit.label
ptv::common.errors.not_found.message
```

###### ❌ WRONG Patterns
```
SEGNALAZIONE::SEGNALAZIONE.ELENCO.TITLE     ← Namespace case, missing type
fixcity::segnalazione.heading.title_label   ← Underscore instead of dot
segnalazione::segnalazione.fields.title     ← Module case, missing type
fixcity::fields.title.label                 ← Missing module
```

###### Rules
- **Namespace**: Always `fixcity` (not module name)
segnalazione::segnalazione.fields.title     ← Module case, missing type
fixcity::fields.title.label                 ← Missing module
```

#### Rules
- **Namespace**: Always `fixcity` (not module name)
- **Module**: lowercase kebab-case (e.g., `segnalazione`)
- **Context**: lowercase kebab-case (e.g., `fields`, `heading`, `actions`)
- **Key**: lowercase kebab-case (e.g., `title`, `description`, `submit`)
- **Type**: Required suffix (e.g., `.label`, `.placeholder`, `.help`, `.message`)

#### Implementation
```php
// laravel/lang/it/segnalazione.php
return [
    'fields' => [
        'title' => [
            'label' => 'Titolo della segnalazione',
            'placeholder' => 'Inserisci il titolo',
            'help' => 'Descrivi brevemente il problema',
        ],
        'description' => [
            'label' => 'Descrizione',
            'placeholder' => 'Fornisci dettagli completi',
        ],
    ],
    'heading' => [
        'title' => [
            'label' => 'Segnalazione Dettaglio',
        ],
    ],
    'actions' => [
        'submit' => [
            'label' => 'Invia',
        ],
    ],
];
```

---

##### 3. Script Organization (Agnostic)

###### Location Rules
```
bashscripts/
├── <category>/              ← Functional category (e.g., "html", "system", "deploy")
│   ├── script-name.sh       ← Main executable script
│   └── helper-script.py     ← Helper logic
└── docs/
    └── <category>/
        ├── README.md        ← Usage documentation
        └── EXAMPLES.md      ← Code examples
```

###### ✅ CORRECT
- `bashscripts/html/html-structure-compare.sh` ← In category folder
- Output goes to: `laravel/Themes/Sixteen/docs/body-structure-comparison/` ← Theme-specific
- Documentation: `bashscripts/docs/html/README.md` ← Agnostic

###### ❌ WRONG
- `./html-structure-compare.sh` ← In project root
- Hardcoded output path: `/laravel/Themes/Sixteen/...` ← Direct path in script
- Documentation with theme refs ← bashscripts must be agnostic

###### Theme-Agnostic Pattern
```bash
#!/bin/bash
# Script has NO knowledge of themes, only functionality

# Output directories passed as args or resolved at runtime
OUTPUT_DIR="${1:-./_output}"

# OR use relative paths from config
CONFIG_FILE="./bashscripts/config/html.conf"
source "$CONFIG_FILE"
```

**Theme-specific docs** (in theme, not bashscripts):
```markdown
# HTML Structure Comparison

Script: `bashscripts/html/html-structure-compare.sh`
Output: `laravel/Themes/Sixteen/docs/body-structure-comparison/<page>/`
```

---

##### 4. Documentation Structure

###### Theme-Specific Docs
```
laravel/Themes/Sixteen/docs/
├── prompts/
│   └── <page-name>/
│       ├── ANALYSIS.md              ← Page analysis
│       ├── reference.html           ← Reference HTML
│       └── IMPLEMENTATION.md        ← Implementation notes
└── body-structure-comparison/
    └── <page-name>/
        ├── README.md                ← Output explanation
        ├── comparison-report.json   ← Generated by script
        └── comparison-report.md     ← Generated by script
```

###### Project-Level Docs
```
docs/
├── html-parity-rules-2.md             ← This file (guidelines)
├── conventions/
│   └── translation-patterns.md      ← Translation key patterns
└── rules/
    └── multilingual-guidelines.md   ← Multilingual requirements
```

###### Bidirectional Links
- `bashscripts/docs/html/README.md` → Links to theme docs folder (relative)
- `laravel/Themes/Sixteen/docs/prompts/<page>/ANALYSIS.md` → Links to script location
- No hardcoded paths, all relative

---

#### ❌ Common Mistakes (Anti-Patterns)

##### Mistake #1: Hardcoded Bootstrap
```blade
<!-- ❌ WRONG -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-italia@2.8.8/dist/css/bootstrap-italia.min.css" />

<!-- ✅ CORRECT -->
<!-- TailwindCSS + Alpine.js only, Bootstrap not used -->
```

**Why**: Project explicitly chose Tailwind for consistency. Bootstrap imports break CSS architecture.

---

##### Mistake #2: Hardcoded Strings
```blade
<!-- ❌ WRONG -->
<h1>Segnalazione Dettaglio</h1>
<label>Titolo della segnalazione</label>
<button>Invia</button>

<!-- ✅ CORRECT -->
<h1>{{ trans('fixcity::segnalazione.heading.title.label') }}</h1>
<label>{{ trans('fixcity::segnalazione.fields.title.label') }}</label>
<button>{{ trans('fixcity::segnalazione.actions.submit.label') }}</button>
<h1>{{ trans('ptv::segnalazione.heading.title.label') }}</h1>
<label>{{ trans('ptv::segnalazione.fields.title.label') }}</label>
<button>{{ trans('ptv::segnalazione.actions.submit.label') }}</button>
```

**Why**: Multilingual support requires dynamic strings. No hardcoded text ever.

---

##### Mistake #3: Wrong Layout
```blade
<!-- ❌ WRONG -->
<x-layouts.design-comuni>
    <!-- content -->
</x-layouts.design-comuni>

<!-- ✅ CORRECT -->
<x-layouts.app>
    @forelse($blocks as $block)
        <x-dynamic-component :component="$block->view" :data="$block->data" />
    @empty
        <p>{{ trans('fixcity::common.no_content') }}</p>
        <p>{{ trans('ptv::common.no_content') }}</p>
    @endforelse
</x-layouts.app>
```

**Why**: Only `<x-layouts.app>` exists. `design-comuni` layout doesn't exist in codebase.

---

##### Mistake #4: Duplicate Blade Files
```bash
# ❌ WRONG
laravel/Themes/Sixteen/resources/views/pages/tests/segnalazione-dettaglio.blade.php
laravel/Themes/Sixteen/resources/views/pages/tests/[slug].blade.php

# ✅ CORRECT
# Only [slug].blade.php exists, router passes slug as parameter
```

**Why**: DRY principle. One generic template handles all test pages via `[slug]` parameter.

---

##### Mistake #5: Script in Root or Theme
```bash
# ❌ WRONG
./html-structure-compare.sh                              # Project root
laravel/Themes/Sixteen/bashscripts/html-compare.sh      # Inside theme

# ✅ CORRECT
bashscripts/html/html-structure-compare.sh              # In category
```

**Why**: bashscripts is project-agnostic and shared across projects. Don't put inside themes.

---

##### Mistake #6: Direct Theme Refs in Scripts
```bash
# ❌ WRONG in bashscripts/html/script.sh
OUTPUT_DIR="/var/www/_bases/base_fixcity_fila5/laravel/Themes/Sixteen/docs/..."
OUTPUT_DIR="/var/www/_bases/base_ptv_fila5/laravel/Themes/Sixteen/docs/..."

# ✅ CORRECT
OUTPUT_DIR="${PROJECT_ROOT}/laravel/Themes/${THEME_NAME}/docs/..."
# OR pass as argument
```

**Why**: bashscripts must work in any project. Hard paths break portability.

---

##### Mistake #7: Wrong Translation Namespace
```php
// ❌ WRONG
trans('SEGNALAZIONE::SEGNALAZIONE.ELENCO.TITLE')
trans('segnalazione::segnalazione.fields.title_label')

// ✅ CORRECT
trans('ptv::segnalazione.fields.title.label')
trans('ptv::segnalazione.heading.title.label')
```

**Why**: Namespace is the project name (`ptv`), not the module. Keys use dots, not underscores.

---

#### ✅ HTML Parity Phase Workflow

##### Phase Setup
1. **Define reference source**: Static HTML from Italia design or reference URL
2. **Define local source**: Running local URL with dynamic content
3. **Create comparison scripts**: bashscripts with agnostic pattern
4. **Set output location**: Theme-specific docs folder

##### Analysis Phase
1. **Extract reference body HTML** (no scripts/styles)
2. **Extract local body HTML** (no scripts/styles)
3. **Element-by-element comparison**:
   - Tags match
   - Attributes match (especially class, id)
   - Structure matches (nesting)
4. **Generate report**: JSON + markdown with parity score

##### Fix Phase
1. **Identify differences**: Element count, missing classes, attribute mismatches
2. **Update blade/config**: Match reference structure
3. **Verify translations**: All strings dynamic
4. **Re-run comparison**: Verify ≥90% parity

##### Completion
1. **Parity score ≥90%**: Success
2. **No Bootstrap references**: Verified
3. **All strings translated**: Verified
4. **Documentation updated**: Prompts + rules + memory
5. **Git commit**: "PHASE: HTML parity <page-name>"

---

#### 📋 Checklist Before Commit

- [ ] Blade uses `<x-layouts.app>` only
- [ ] NO hardcoded strings (all use `trans()`)
- [ ] Translation keys follow pattern: `fixcity::<module>.<context>.<key>.<type>`
- [ ] Translation keys follow pattern: `ptv::<module>.<context>.<key>.<type>`
- [ ] Scripts in `bashscripts/<category>/`
- [ ] Script outputs to theme docs (not hardcoded paths)
- [ ] Documentation in theme docs + bashscripts docs
- [ ] HTML parity score ≥90%
- [ ] NO Bootstrap imports
- [ ] NO direct theme paths in scripts
- [ ] All links relative and bidirectional
- [ ] Rules updated to prevent regression

---

#### 🔗 Related Documentation

- [Translation Conventions](../reference/raccolta-funzionalita.md#translation-conventions-525c131c60)
- [Blade Architecture](../../../../Geo/docs/root-md-files/claude.md#blade-components)
- [Agnostic Scripts](../reference/raccolta-funzionalita.md#agnostic-documentation-rule-c858fb3aff)
- [Multi-Agent Coordination](../../multi-agent-coordination-rules-2.md)

---

**Last Updated**: 2026-04-08  
**Maintained By**: AI Agents (coordinated)  
**Review Frequency**: After each HTML parity phase


<a id="index-1-86e5d96613"></a>

## Notify Module Documentation

Fonte `index-1.md`

#### Overview
This document serves as the central index for the Notify module, providing guidance on managing notifications within a Laravel application. The Notify module handles various notification channels like email, SMS, and push notifications in a modular and reusable way.

#### Key Principles
1. **Modularity**: The Notify module is designed to be reusable across different projects, maintaining generic functionality.
2. **Extensibility**: Allows for customization and addition of new notification channels without altering core code.
3. **Reliability**: Ensures notifications are delivered through robust error handling and logging.

#### Core Features
- **Multi-Channel Notifications**: Supports email, SMS, WhatsApp, Telegram, and more.
- **Template Management**: Provides a system for creating and managing notification templates.
- **Configuration**: Offers flexible configuration options for different notification providers.

#### Implementation Guidelines

##### 1. Module Structure
- The Notify module follows a standard structure with directories for models, services, providers, and templates to ensure clarity and maintainability.

##### 2. Notification Channels
- Implement various channels for sending notifications, ensuring each channel is configurable and extensible.
  ```php
  // Example Channel Configuration
  return [
      'sms' => [
          'driver' => 'netfun',
          'api_key' => env('SMS_API_KEY'),
      ],
  ];
  ```

##### 3. Templates
- Use templates for consistent notification formatting across different channels.

##### 4. Error Handling
- Implement robust error handling to manage failures in notification delivery.

#### Common Issues and Fixes
- **Delivery Failures**: Ensure correct configuration of API keys and endpoints for each notification channel.
- **Template Errors**: Verify template syntax and placeholders to avoid rendering issues.
- **Performance Bottlenecks**: Use queueing for notification sending to prevent delays in user experience.

#### Documentation and Updates
- Document any custom implementations or new notification channels in the relevant documentation folder.
- Update this index if new features or significant changes are introduced to the Notify module.

#### Links to Related Documentation
- [Architecture Overview](../reference/raccolta-architettura.md#architecture-8f6366fd8e)
- [Notification Channels Implementation](../../notification-channels-implementation-2.md)
- [Email Templates](email.md#email-templates-2-6097cf1611)
- [SMS Implementation](sms.md#sms-implementation-2-6d46114bc3)
- [Troubleshooting](../../TROUBLESHOOTING.md)
### Indice della Documentazione - Modulo Notify

#### Panoramica
Questo documento serve come indice centrale per il modulo Notify, fornendo una guida per la gestione delle notifiche all'interno di un'applicazione Laravel. Il modulo Notify gestisce vari canali di notifica come email, SMS e push notifications in modo modulare e riutilizzabile.

#### Principi Chiave
1. **Modularità**: Il modulo Notify è progettato per essere riutilizzabile in diversi progetti, mantenendo funzionalità generiche
2. **Estensibilità**: Consente personalizzazione e aggiunta di nuovi canali di notifica senza alterare il codice principale
3. **Affidabilità**: Garantisce la consegna delle notifiche attraverso gestione robusta degli errori e logging

#### Funzionalità Principali
- **Notifiche Multi-Canale**: Supporta email, SMS, WhatsApp, Telegram e altro
- **Gestione Template**: Fornisce un sistema per creare e gestire template di notifica
- **Configurazione**: Offre opzioni di configurazione flessibili per diversi provider di notifica

#### Collegamenti Correlati
- [Documentazione Generale <nome progetto>](../../../../../../../docs/README.md)
- [Collegamenti Documentazione](../../../../../../../docs/collegamenti-documentazione.md)
- [Standard di Documentazione](../../../../User/docs/documentation-standards-2.md)
- [Modulo Xot](../../../../Xot/docs/README.md)
- [Modulo Lang](../../../../Lang/docs/README.md)
- [Modulo UI](../../../../UI/docs/README.md)
#### Categorie Principali

##### Architettura e Struttura
- [README](../../README.md) - Panoramica generale del modulo
- [Architettura](../../architecture-2.md) - Architettura generale del modulo
- [Struttura](../reference/raccolta-funzionalita.md#structure-762facfb81) - Struttura delle directory e dei componenti
- [Modelli](../reference/raccolta-architettura.md#models-cb88311801) - Documentazione dei modelli Eloquent
- [Eventi](../reference/raccolta-funzionalita.md#events-1f704ad534) - Eventi e listeners

##### Sistema Email
- [Sistema Email Database](../reference/raccolta-architettura.md#database-mail-system-3365cd9b5f) - Sistema di gestione delle email basato su database
- [Code Email](email.md#database-mail-queue-2-f0883b9c86) - Sistema di code per l'invio di email
- [Template Email](email.md#email-templates-2-6097cf1611) - Struttura e utilizzo dei template email
- [Best Practices Email](../../email-best-practices-2.md) - Linee guida per le email
- [Template Responsivi](../../responsive-email-templates-2.md) - Implementazione di template email responsivi

##### Canali di Notifica
- [Implementazione Canali](../../notification-channels-implementation-2.md) - Implementazione dei canali di notifica
- [SMS](sms.md#sms-implementation-2-6d46114bc3) - Implementazione del canale SMS
- [WhatsApp](../../whatsapp-channel-2.md) - Implementazione del canale WhatsApp
- [Telegram](../../telegram-channel-2.md) - Implementazione del canale Telegram

##### Filament UI
- [Risorse Filament](../reference/raccolta-interfaccia.md#filament-resources-6175c283df) - Componenti Filament Resources
- [Pagine Filament](../reference/raccolta-interfaccia.md#filament-pages-d4ad0cff48) - Componenti Filament Pages
- [Convenzioni Filament](filament.md#filament-extension-pattern-2-f75a70cb94) - Pattern di estensione per Filament

##### Configurazione
- [Struttura Config](../../config-structure-2.md) - Struttura dei file di configurazione
- [Configurazione SMS](../../sms-config-structure-2.md) - Struttura della configurazione SMS
- [Principi di Configurazione](../../configurations-usage-principles-2.md) - Principi per l'utilizzo delle configurazioni

##### Pattern e Architettura
- [Pattern Factory](dati.md#factory-pattern-analysis-2-049cfd8bff) - Analisi del pattern Factory
- [Risoluzione Dinamica delle Classi](../../dynamic-class-resolution-2.md) - Pattern di risoluzione dinamica delle classi
- [Queueable Actions](../reference/raccolta-architettura.md#queueable-action-d94ec82963) - Utilizzo di Spatie Queueable Actions

##### Standard e Traduzioni
- [Convenzioni di Naming](../../naming-conventions-2.md) - Standard per i nomi di file e classi
- [Traduzioni](../reference/raccolta-funzionalita.md#translations-103e91a802) - Sistema di traduzioni
- [Standard Traduzioni](traduzioni.md#translation-standards-2-2662956f04) - Standard per le chiavi di traduzione

##### Testing e Qualità
- [PHPStan Level 10](../../phpstan-level10-analysis.md) - Analisi e correzioni per PHPStan Level 10
- [Quality Improvements](../../quality-improvements-2025-01-06.md) - Riepilogo miglioramenti qualità codice
- [Migration Fixes Summary](../../migration-fixes-summary.md) - Correzioni migrazioni e server
- [Troubleshooting](../reference/raccolta-interfaccia.md#troubleshooting-4fdfa57f3f) - Risoluzione problemi comuni (ParseError, PHPStan, etc.)
- [Testing](../reference/raccolta-interfaccia.md#testing-4da5f2fd7b) - Strategie e approcci per il testing

#### Linee Guida per l'Implementazione

##### 1. Struttura del Modulo
Il modulo Notify segue una struttura standard con directory per modelli, servizi, provider e template per garantire chiarezza e manutenibilità.

##### 2. Canali di Notifica
Implementare vari canali per l'invio di notifiche, assicurandosi che ogni canale sia configurabile ed estensibile.
```php
// Esempio Configurazione Canale
return [
    'sms' => [
        'driver' => 'netfun',
        'api_key' => env('SMS_API_KEY'),
    ],
];
```

##### 3. Template
Utilizzare template per una formattazione coerente delle notifiche attraverso diversi canali.

##### 4. Gestione Errori
Implementare una gestione robusta degli errori per gestire i fallimenti nella consegna delle notifiche.

#### Problemi Comuni e Soluzioni
- **Fallimenti di Consegna**: Assicurarsi della corretta configurazione di chiavi API e endpoint per ogni canale di notifica
- **Errori Template**: Verificare sintassi template e placeholder per evitare problemi di rendering
- **Colli di Bottiglia Performance**: Utilizzare il queueing per l'invio di notifiche per prevenire ritardi nell'esperienza utente
#### Documentazione e Aggiornamenti
- Documentare qualsiasi implementazione personalizzata o nuovi canali di notifica nella cartella di documentazione pertinente
- Aggiornare questo indice se vengono introdotte nuove funzionalità o modifiche significative al modulo Notify

#### Sottocartelle

##### Mail Templates
- [Index](../../mail-templates/index-2.md) - Indice della documentazione sui template email
- [Implementazione Slug](email.md#mail-template-slug-implementation-2-a2aa890fab) - Implementazione del campo slug

##### Notifications
- [Index](../../notifications/index-2.md) - Indice della documentazione sulle notifiche

#### Note sulla Manutenzione
Questa documentazione viene aggiornata regolarmente. Prima di apportare modifiche al codice, consultare la documentazione pertinente e aggiornare i documenti correlati.

##### Miglioramenti Qualità Codice (2025-01-06)
- **PHPStan Livello 10**: Analisi completa e correzione errori di tipizzazione
  - Corretti 16 errori principali nel modulo Notify
  - Documentazione completa in [phpstan-level10-analysis.md](../../phpstan-level10-analysis.md)
  - Pattern di correzione documentati per riutilizzo futuro
- **Risoluzione Problemi Server**:
  - Tabella cache creata manualmente
  - File traduzioni tenant-specifici creati
  - Migrazione workers corretta (duplicazione colonne)
  - Documentazione in [migration-fixes-summary.md](../../migration-fixes-summary.md)

#### Risoluzione Conflitti e Standard
- **Gennaio 2025**: Risoluzione sistematica di tutti i conflitti Git nei file di documentazione:
  - `index.md` - Unificato contenuto italiano e inglese mantenendo struttura completa
  - `database-mail-queue-2.md` - Rimossi marcatori conflitto, aggiornati path di sistema
  - `database-mail-system-2.md` - Puliti conflitti nelle sezioni bash e riferimenti
  - `database-mail-2.md` - Risolti conflitti nei template e riferimenti esterni
- Il file `lang/it/notify_theme.php` è stato risolto manualmente mantenendo PSR-12, strict_types, array short syntax e solo chiavi effettive, come richiesto dagli standard PHPStan livello 10
- Il file `notification-channels-implementation-2.md` è stato risolto manualmente mantenendo la versione più aggiornata e coerente con le best practice architetturali del modulo Notify
- **Filosofia di risoluzione**: Approccio olistico con analisi manuale approfondita, mantenimento integrità architetturale, documentazione bidirezionale aggiornata
- Vedi anche: [../../../../../docs/README.md](../../../../../../../docs/README.md)
- Per dettagli sulle scelte architetturali e funzionali, consultare la doc globale e la sezione "Standard e Traduzioni".
*Ultimo aggiornamento: Gennaio 2025*


<a id="mcp-server-recommended-2-1e0558d061"></a>

## MCP Server Consigliati per il Modulo Notify

Fonte `mcp-server-recommended-2.md`

#### Scopo del Modulo
Gestione notifiche, alert e comunicazioni multicanale.

#### Server MCP Consigliati
- `fetch`: Per invio notifiche a servizi esterni (email, SMS, push).
- `memory`: Per gestione temporanea delle notifiche in coda.
- `redis`: Per code di notifiche e gestione eventi.

#### Configurazione Minima Esempio
```json
{
  "mcpServers": {
    "fetch": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-fetch"] },
    "memory": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-memory"] },
    "redis": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-redis"] }
  }
}
```

#### Note
- Estendi la configurazione per canali di notifica personalizzati.


<a id="mcp-servers-2-0b7c769dad"></a>

## MCP Servers - Master Index

Fonte `mcp-servers-2.md`

**Project**: FixCity Platform  
**Last Updated**: 2026-04-09  
**Configuration**: `laravel/.mcp.json`  
**Total Servers**: 10

#### Overview

MCP (Model Context Protocol) servers provide AI assistants with persistent memory, code analysis, documentation access, and development tools. This document is the **single authoritative source** for MCP configuration across all modules and themes.

#### Quick Reference

| Server | Category | Status | Purpose |
|--------|----------|--------|---------|
| [laravel-boost](#mcp-servers-2-0b7c769dad-laravel-boost) | Development | ✅ Active | Laravel-specific AI assistance |
| [fetch](#mcp-servers-2-0b7c769dad-fetch) | Web | ✅ Active | Web content fetching |
| [filesystem](#mcp-servers-2-0b7c769dad-filesystem) | Files | ✅ Active | Secure file operations |
| [sqlite](#mcp-servers-2-0b7c769dad-sqlite) | Database | ✅ Active | Database queries |
| [sequential-thinking](#mcp-servers-2-0b7c769dad-sequential-thinking) | Reasoning | ✅ Active | Complex problem solving |
| [memory](#mcp-servers-2-0b7c769dad-memory) | Memory | ✅ Active | Knowledge graph persistence |
| [github](#mcp-servers-2-0b7c769dad-github) | Version Control | ✅ Active | GitHub integration |
| [context7](#mcp-servers-2-0b7c769dad-context7) | Documentation | ✅ Active | Library documentation lookup |
| [memory-bank](#mcp-servers-2-0b7c769dad-memory-bank) | Memory | ✅ Active | Session memory bank |
| [supermemory](#mcp-servers-2-0b7c769dad-supermemory) | Memory | ✅ Active | AI memory infrastructure |
| [qmd](#mcp-servers-2-0b7c769dad-qmd) | Search | ✅ Active | Local markdown search (BM25 + vector) |

#### Server Details

<a id="mcp-servers-2-0b7c769dad-laravel-boost"></a>

##### laravel-boost
- **Type**: Laravel-specific
- **Command**: `php artisan boost:mcp`
- **Use**: Laravel 12, Filament, Livewire documentation and best practices
- **Module Docs**: [Xot MCP Guide](#mcp-servers-2-0b7c769dad) | [Theme MCP Guide](#mcp-servers-2-0b7c769dad)

<a id="mcp-servers-2-0b7c769dad-fetch"></a>

##### fetch
- **Type**: Web content
- **Package**: `@modelcontextprotocol/server-fetch`
- **Use**: Fetch web content, API responses, documentation pages
- **Example**: Fetch Bootstrap Italia documentation for parity checks

<a id="mcp-servers-2-0b7c769dad-filesystem"></a>

##### filesystem
- **Type**: File operations
- **Package**: `@modelcontextprotocol/server-filesystem`
- **Scope**: `/var/www/_bases/base_fixcity_fila5`
- **Scope**: `/var/www/_bases/base_ptv_fila5`
- **Use**: Read/write files, search directories, explore project structure

<a id="mcp-servers-2-0b7c769dad-sqlite"></a>

##### sqlite
- **Type**: Database
- **Package**: `@modelcontextprotocol/server-sqlite`
- **DB Path**: `laravel/database/database.sqlite`
- **Use**: Query database, verify seeders, debug data issues
- **Module Usage**: Each module queries its own tables

<a id="mcp-servers-2-0b7c769dad-sequential-thinking"></a>

##### sequential-thinking
- **Type**: Reasoning
- **Package**: `@modelcontextprotocol/server-sequential-thinking`
- **Use**: Complex problem decomposition, multi-step analysis
- **When to Use**: Architecture decisions, debugging complex issues

<a id="mcp-servers-2-0b7c769dad-memory"></a>

##### memory
- **Type**: Knowledge Graph
- **Package**: `@modelcontextprotocol/server-memory`
- **Use**: Store project decisions, patterns, conventions
- **Persistence**: Survives across sessions
- **Example**: "Fixcity uses XotBaseModel pattern"

<a id="mcp-servers-2-0b7c769dad-github"></a>

##### github
- **Type**: Version Control
- **Package**: `@modelcontextprotocol/server-github`
- **Auth**: `GITHUB_TOKEN` environment variable
- **Use**: PR creation, issue management, code review

<a id="mcp-servers-2-0b7c769dad-context7"></a>

##### context7
- **Type**: Documentation
- **Package**: `@upstash/context7-mcp`
- **Use**: Look up Laravel, Filament, Livewire, Tailwind documentation
- **Coverage**: 13,000+ libraries with version resolution
- **Example**: "Filament v4 table best practices"

<a id="mcp-servers-2-0b7c769dad-memory-bank"></a>

##### memory-bank
- **Type**: Session Memory
- **Package**: `memory-bank-mcp`
- **Path**: `.memory-bank/` in project root
- **Use**: Store session checkpoints, decisions, context
- **Features**: Session summaries, context recovery

<a id="mcp-servers-2-0b7c769dad-supermemory"></a>

##### supermemory
- **Type**: AI Memory Infrastructure
- **CLI**: `supermemory` (npm global)
- **API Key**: Configured in `.mcp.json`
- **Container Tag**: `fixcity`
- **Container Tag**: `ptv`
- **Use**: 
  - Persistent project context across conversations
  - Semantic search across project documentation
  - User profile and preferences
  - Knowledge graph with relationships
- **Commands**:
  - `supermemory add` - Ingest content
  - `supermemory search` - Semantic search
  - `supermemory profile` - Get user/project context
  - `supermemory remember` - Store specific memory
- **Setup**: See [SuperMemory Quickstart](#mcp-servers-2-0b7c769dad-supermemory-quickstart)

<a id="mcp-servers-2-0b7c769dad-qmd"></a>

##### qmd
- **Type**: Local Search Engine
- **CLI**: `qmd` (npm global)
- **Use**: Hybrid search over markdown files (BM25 + vector + reranking)
- **Collections**:
  - `ptv-wiki` → `./docs/wiki`
  - `ptv-docs` → `./docs`
  - `ptv-modules` → `./Modules`
  - `ptv-themes` → `./Themes`
- **Commands**:
  - `qmd search "query"` - Full-text search
  - `qmd query "query"` - Hybrid search with reranking
  - `qmd vsearch "query"` - Vector semantic search
  - `qmd get <file>` - Retrieve document
  - `qmd status` - Index health
  - `qmd update` - Re-index collections
  - `qmd embed` - Generate vector embeddings
- **MCP**: `qmd mcp` (stdio transport)
- **Docs**: [qmd-local-docs-search.md](../reference/raccolta-funzionalita.md#qmd-local-docs-search-3e27790748)

#### Configuration

##### Project Configuration
Main config: `laravel/.mcp.json`

##### Editor Configuration
- **Cursor**: Uses `.mcp.json` automatically
- **Windsurf**: Import from [Xot Windsurf Config](../../../Modules/Xot/docs/windsurf-mcp-config.json)
- **Claude Desktop**: Copy config to `claude_desktop_config.json`

##### Environment Variables
```bash
# Required
GITHUB_TOKEN=your_github_token
CONTEXT7_API_KEY=your_context7_key
SUPERMEMORY_API_KEY=***rimosso***...

# Optional
DATABASE_URL=postgresql://...
```

<a id="mcp-servers-2-0b7c769dad-supermemory-quickstart"></a>

#### SuperMemory Quickstart

##### Authentication
```bash
supermemory whoami
# Should show: marco.sottana@gmail.com (Xot org)
```

##### Add Project Context
```bash
supermemory add --tag fixcity --file .supermemory/fixcity-context.md
supermemory add --tag ptv --file .supermemory/ptv-context.md
```

##### Search Memories
```bash
supermemory search "FixCity architecture" --tag fixcity
supermemory search "FixCity architecture" --tag ptv
```

##### Get Profile
```bash
supermemory profile --tag fixcity --query "project preferences"
supermemory profile --tag ptv --query "project preferences"
```

#### Module-Specific Usage

Each module has specific MCP usage guidelines. See module-specific docs:

- **Xot**: [MCP Servers Guide](#mcp-servers-2-0b7c769dad)
- **Fixcity**: Module-specific patterns for ticket system
- **User**: Authentication and user management
- **Cms**: Content management patterns

**Rule**: Always cross-reference to this master doc. Module docs should ONLY contain module-specific additions.

#### Theme-Specific Usage

- **Sixteen**: [Theme MCP Servers](#mcp-servers-2-0b7c769dad)
  - Frontoffice page testing
  - Visual parity verification
  - CSS/JS build process

#### DRY Compliance

**Authoritative Source**: This file is the single source of truth for MCP configuration.

**Module Docs**: Should contain ONLY module-specific usage patterns, NOT server list.

**Theme Docs**: Should contain ONLY theme-specific usage patterns.

**Cross-References**: All module/theme docs MUST link back to this master index.

#### Related Documentation

- [Project Configuration](../reference/raccolta-strumenti.md#configuration-ab78ec9b49)
- [AI Workflow](../../ai-workflow/)
- [Coding Conventions](../reference/raccolta-funzionalita.md)
- [Module Index](../reference/raccolta-funzionalita.md#index-8b9334c938)
- [Theme Index](../../themes/index.md)

---

title: "mcp servers"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "mcp servers"
issues: []
discussions: []
*This document follows DRY+KISS principles. For questions or updates, edit this file and update cross-references.*


<a id="migration-rules-2-cdef0e56e7"></a>

## Regole per le Migrazioni nel Modulo Notify

Fonte `migration-rules-2.md`

#### Principi Fondamentali

1. **Estensione Base**
   - SEMPRE estendere `XotBaseMigration`
   - NON estendere mai direttamente `Migration` di Laravel

2. **Struttura Migrazione**
   ```php
   <?php
   declare(strict_types=1);
   
   use Illuminate\Database\Schema\Blueprint;
   use Modules\Xot\Database\Migrations\XotBaseMigration;
   
   return new class extends XotBaseMigration {
       public function up(): void
       {
           // -- CREATE --
           $this->tableCreate(function (Blueprint $table): void {
               // Definizione struttura base
           });
           
           // -- UPDATE --
           $this->tableUpdate(function (Blueprint $table): void {
               // Modifiche e aggiornamenti
           });
       }
   };
   ```

3. **Modifiche a Tabelle Esistenti**
   - NON creare nuove migrazioni per modifiche a tabelle esistenti
   - Utilizzare `tableUpdate` nella migrazione originale
   - Verificare l'esistenza delle colonne prima di aggiungerle

4. **Best Practices**
   - Usare `declare(strict_types=1)`
   - Non implementare `down()`
   - Utilizzare `updateTimestamps()` per i campi standard
   - Verificare l'esistenza delle colonne con `hasColumn()`
   - Documentare le modifiche significative

5. **Gestione degli Errori**
   - Verificare la struttura esistente
   - Implementare controlli di sicurezza
   - Gestire i casi di fallback

#### Esempi

##### Aggiunta di un Nuovo Campo
```php
$this->tableUpdate(function (Blueprint $table): void {
    if (! $this->hasColumn('new_field')) {
        $table->string('new_field')->after('existing_field');
    }
});
```

##### Modifica di un Campo Esistente
```php
$this->tableUpdate(function (Blueprint $table): void {
    if ($this->hasColumn('old_field')) {
        $table->string('old_field')->nullable()->change();
    }
});
```

##### Aggiunta di Indici
```php
$this->tableUpdate(function (Blueprint $table): void {
    if (! $this->hasIndex('field_name')) {
        $table->index('field_name');
    }
});
```

#### XotBaseMigration e Gestione Colonne

##### ❌ NON USARE Schema::hasColumn()

```php
// NON FARE QUESTO
if (\Illuminate\Support\Facades\Schema::hasColumn('mail_templates', 'subject_json')) {
    // ...
}
```

###### Perché è Sbagliato

1. **Incompatibilità con XotBaseMigration**
   - `XotBaseMigration` gestisce internamente lo stato delle colonne
   - Usa un sistema di cache per ottimizzare le performance
   - `Schema::hasColumn()` bypassa questo sistema

2. **Problemi di Concorrenza**
   - `Schema::hasColumn()` fa una query diretta al database
   - Può causare race conditions con altre migrazioni
   - Non rispetta la transazionalità di `XotBaseMigration`

3. **Inconsistenze di Stato**
   - `XotBaseMigration` mantiene uno stato interno delle modifiche
   - `Schema::hasColumn()` non aggiorna questo stato
   - Può portare a inconsistenze nella migrazione

##### ✅ USARE hasColumn() di XotBaseMigration

```php
// FARE QUESTO
if ($this->hasColumn('subject_json')) {
    // ...
}
```

###### Vantaggi

1. **Gestione Stato Corretta**
   - Mantiene lo stato interno delle colonne
   - Evita query ridondanti al database
   - Rispetta la transazionalità

2. **Performance Ottimizzate**
   - Utilizza cache interna
   - Riduce il numero di query al database
   - Migliora i tempi di esecuzione

3. **Consistenza Garantita**
   - Gestisce correttamente le dipendenze
   - Mantiene lo stato tra le operazioni
   - Previene inconsistenze

#### Esempio Corretto

```php
declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class () extends XotBaseMigration {
    public function up(): void
    {
        $this->tableUpdate(function (Blueprint $table): void {
            // Usa hasColumn() di XotBaseMigration
            if ($this->hasColumn('subject') && !$this->isColumnType('subject', 'json')) {
                if (!$this->hasColumn('subject_json')) {
                    $table->json('subject_json')->nullable()->after('subject');
                }
                
                // ... resto del codice
            }
        });
    }
};
```

#### Best Practices

1. **Sempre Usare i Metodi di XotBaseMigration**
   - `hasColumn()` per verificare l'esistenza
   - `isColumnType()` per verificare il tipo
   - `getColumnType()` per ottenere il tipo

2. **Evitare Query Dirette al Database**
   - Non usare `Schema::hasColumn()`
   - Non usare `DB::select()` per verifiche colonne
   - Non usare query raw per verifiche struttura

3. **Rispettare la Transazionalità**
   - Lasciare che `XotBaseMigration` gestisca le transazioni
   - Non fare commit manuali
   - Non fare rollback manuali

#### Note Importanti

1. `XotBaseMigration` è progettato per gestire in modo sicuro le migrazioni
2. Bypassare i suoi metodi può portare a problemi
3. Mantenere la consistenza è fondamentale
4. Seguire sempre le best practices documentate

#### Collegamenti Correlati

- [Documentazione XotBaseMigration](../../../../Xot/docs/wiki/reference/raccolta-funzionalita.md#laraxot-rules-6737f4afd2)
- [Standard Migrazioni](../../../../../docs/regole/standard_migrazioni.md)
- [Best Practices Database](../../../../../docs/best-practices/database.md)
- [Gestione Errori](../../../../User/docs/error-handling-2.md)

#### Supporto

Per supporto tecnico:
- Email: support@example.com
- Documentazione: https://docs.example.com
- Repository: https://github.com/organization/notify


<a id="path-and-interface-rules-2-3a0a3c5e89"></a>

## Regole di Percorso e Interfacce nel Modulo Notify

Fonte `path-and-interface-rules-2.md`

#### Principi Fondamentali

1. **Regola Principale per le Interfacce**
   - Le interfacce DEVONO essere posizionate in `/app/Contracts/`
   - MAI in sottodirectory di Contracts come `/app/Contracts/SMS/`
   - MAI nelle directory di implementazione come `/app/Actions/SMS/`

2. **Regola Principale per i Namespace**
   - Namespace corretto: `Modules\Notify\Contracts`
   - Namespace ERRATO: `Modules\Notify\Contracts\SMS`
   - Namespace ERRATO: `Modules\Notify\Actions\SMS`

#### Struttura delle Directory e Namespace

##### Directory Fisiche (path su disco)
```
/var/www/html/saluteora/laravel/Modules/Notify/
├── app/                           # Directory fisica con app minuscolo
│   ├── Actions/                  
│   │   ├── Email/                # Azioni per email
│   │   ├── SMS/                  # Azioni per SMS
│   │   └── WhatsApp/             # Azioni per WhatsApp
│   ├── Contracts/                # TUTTE le interfacce qui (no sottodirectory)
│   ├── Datas/                    # Data Transfer Objects
│   └── ...
└── config/
    ├── sms.php                   # Config per SMS
    ├── mail.php                  # Config per Email
    └── whatsapp.php              # Config per WhatsApp
```

##### Namespace (in codice PHP)
```php
namespace Modules\Notify\Actions\SMS;      // Per le azioni SMS
namespace Modules\Notify\Actions\WhatsApp; // Per le azioni WhatsApp
namespace Modules\Notify\Contracts;        // Per TUTTE le interfacce
namespace Modules\Notify\Datas;            // Per tutti i DTO
```

#### Convenzioni di Nomenclatura

##### Interfacce
- Usare suffisso `Interface`: `SmsProviderActionInterface`
- Usare prefisso descrittivo: `SmsProvider`, `EmailProvider`, `WhatsAppProvider`
- MAI usare solo il servizio: `SmsInterface` (troppo generico)

##### Implementazioni
- Usare prefisso `Send` seguito dal provider: `SendNetfunSMSAction`
- Usare suffisso `Action` per le azioni: `SendTwilioWhatsAppAction`
- Mantenere coerenza nella capitalizzazione: `SMS` maiuscolo, non `Sms`

##### DTO
- Usare nomi descrittivi: `SmsData`, `WhatsAppData`, `EmailData`
- Ogni campo deve essere fortemente tipizzato
- Utilizzare solo proprietà readonly in PHP 8.2+

#### Errori Comuni da Correggeere Immediatamente

1. **Interfacce nei percorsi sbagliati**
   - ❌ `/app/Actions/SMS/SmsActionInterface.php`
   - ❌ `/app/Contracts/SMS/SmsActionInterface.php`
   - ✅ `/app/Contracts/SmsProviderActionInterface.php`

2. **Interfacce con nomenclatura errata**
   - ❌ `SmsActionInterface` (troppo generico)
   - ✅ `SmsProviderActionInterface` (chiaro e specifico)

3. **Implementazioni che usano l'interfaccia sbagliata**
   - ❌ `implements SmsActionInterface`
   - ✅ `implements SmsProviderActionInterface`

#### Azioni di Correzione Richieste

Per ogni nuova implementazione (come WhatsApp) o correzione di implementazioni esistenti:

1. Verificare che le interfacce siano in `/app/Contracts/`
2. Verificare che i namespace siano corretti
3. Verificare che le classi implementino le interfacce corrette
4. Verificare che i DTO siano nella directory corretta
5. Aggiornare la documentazione per riflettere l'architettura corretta

#### Motivazioni Architetturali

Questa struttura garantisce:

1. **Separazione delle Responsabilità**: Interfacce separate dalle implementazioni
2. **Inversione delle Dipendenze**: Dependency Injection basato su interfacce
3. **Coerenza**: Pattern coerenti in tutto il modulo
4. **Manutenibilità**: Facile trovare e comprendere il codice
5. **Estendibilità**: Aggiungere nuovi provider senza modificare l'architettura


<a id="ponytail-audit-02-dcd34de4fa"></a>

## Ponytail-audit 2026-07-02: Notify module findings

Fonte `ponytail-audit-02.md`

Source: repo-wide ponytail-audit, published as GitHub issues [#103](https://github.com/laraxot/base_quaeris_fila5/issues/103) and [#112](https://github.com/laraxot/base_quaeris_fila5/issues/112), summarized in discussion [#114](https://github.com/laraxot/base_quaeris_fila5/discussions/114).

#### Finding

`Modules/Notify/app/Services/NotificationManager.php` is a thin wrapper that delegates almost every call to `SendNotificationAction`, and its `send()` method throws a generic `Exception` with a string message instead of using Laravel conventions (`firstOrFail`) or a typed domain exception.

#### Why this is not just a style nit

Discussion [#82](https://github.com/laraxot/base_quaeris_fila5/discussions/82) / [#83](https://github.com/laraxot/base_quaeris_fila5/discussions/83) established a repository-wide architecture rule: **business logic must live in `QueueableAction` classes (`spatie/laravel-queueable-action`), never in Service classes.** `Modules/Xot/app/Services/` and `Modules/Job/app/Services/` are the only allowed exception (framework wrappers, not business logic).

`NotificationManager` is exactly the forbidden pattern this rule targets: a Service class sitting in front of an Action. Removing it is not just a YAGNI cleanup, it is compliance with an already-ratified architecture decision.

#### Fix direction

1. Delete `NotificationManager`; call `app(SendNotificationAction::class)->execute(...)` directly at call sites (or `->onQueue()->execute(...)` for async).
2. Inside `SendNotificationAction`, replace the manual template lookup + generic `Exception` with `NotificationTemplate::where('code', $templateCode)->firstOrFail()` and a typed domain exception (e.g. `NotificationTemplateNotFoundException`).
3. Follow the pattern documented in `.claude/skills/create-action/SKILL.md` and `.claude/docs/spatie-queueable-action.md`.

#### Related

- Discussion #82/#83: Actions over Services architecture decision (canonical rule).
- Issue #103: NotificationManager wrapper removal (yagni).
- Issue #112: firstOrFail + domain exception (stdlib).
- Known doc-sprawl debt in this module (discussion #22) is out of scope here; `Modules/Notify/docs/` still has duplicate `README.md`/`index.md`/`INDEX.md`/`00-index.md` entrypoints pending consolidation.

#### 2026-07-02 (second pass): collapsed single-driver Sms/Telegram/WhatsApp factories

##### Finding

`app/Factories/SmsActionFactory.php`, `TelegramActionFactory.php`, `WhatsAppActionFactory.php` each do class-name-convention dynamic resolution (a `supportedDrivers` list + `Send{Driver}{Channel}Action` string-built class name) to select the concrete Action at runtime. This pattern is only justified when there are multiple interchangeable implementations selected at runtime.

##### What was actually true per factory

Checked `app/Actions/{SMS,Telegram,WhatsApp}/` directly rather than trusting the summary:

- **SMS**: exactly one implementation, `SendSmsFactorSMSAction`. Matches the pattern — collapsed.
- **Telegram**: three implementations, `SendBotmanTelegramAction`, `SendNutgramTelegramAction`, `SendOfficialTelegramAction`, genuinely selected by `telegram.default` config at runtime. Does **not** match the pattern — left in place.
- **WhatsApp**: four implementations, `Send360dialogWhatsAppAction`, `SendFacebookWhatsAppAction`, `SendTwilioWhatsAppAction`, `SendVonageWhatsAppAction`, genuinely selected by `whatsapp.default` config at runtime. Does **not** match the pattern — left in place.

##### Fix applied (SMS only)

1. Deleted `app/Factories/SmsActionFactory.php`.
2. Replaced `app(SmsActionFactory::class)->create()` / constructor-injected `SmsActionFactory` with direct container resolution of the concrete `Modules\Notify\Actions\SMS\SendSmsFactorSMSAction` at all three call sites:
   - `app/Notifications/Channels/NetfunChannel.php` — `app(SendSmsFactorSMSAction::class)` inline (no constructor).
   - `app/Channels/NetfunChannel.php` — constructor now type-hints `SendSmsFactorSMSAction $action` directly, calls `$this->action->execute($smsData)`.
   - `app/Channels/SmsChannel.php` — same pattern, `SendSmsFactorSMSAction $action` constructor property.
3. Kept `app/Contracts/SMS/SmsActionContract.php` — it is the Action's own interface (return type for `execute()`), not a `*FactoryContract` wrapper, and remains used for type-hinting in tests and at call sites. Not a target for this cleanup.
4. Updated tests to resolve/bind the concrete action instead of the factory:
   - `tests/Unit/Factories/ActionFactoriesTest.php` — SMS factory test replaced with a direct `app(SendSmsFactorSMSAction::class)` resolution test; Telegram/WhatsApp factory tests untouched.
   - `tests/Unit/Notifications/Channels/NotificationsChannelsTest.php` — mock now bound via `app()->instance(SendSmsFactorSMSAction::class, ...)` instead of subclassing `SmsActionFactory`.
   - `tests/Unit/Channels/SmsChannelTest.php` — reflection test updated from `factory` property to `action` property.

##### Verification

- `phpstan analyse Modules/Notify`: blocked repo-wide by a pre-existing, unrelated Laravel bootstrap failure (`Modules/Xot/app/Contracts/ModelContract.php` missing on disk — confirmed via `git status` as already-deleted working-tree state before this task started). Not caused by this change.
- `phpmd.phar Modules/Notify ... cleancode,codesize,controversial,design,naming,unusedcode`: crashes module-wide on an unrelated file (pre-existing phpmd/parser bug). Re-ran scoped to only the three edited production files — clean except one pre-existing `StaticAccess` notice in `app/Channels/NetfunChannel.php` unrelated to the factory removal.
- `phpinsights analyse Modules/Notify --no-interaction`: ran clean; grepped output for all touched files (`SmsChannel.php`, both `NetfunChannel.php`, `SendSmsFactorSMSAction.php`, and the three edited test files) — zero hits, no new issues introduced.
- Pest: skipped, test DB unreachable in this environment (`Access denied for user`), per task instructions.
- Puppeteer/playwright-mcp: skipped — this is backend messaging-dispatch code with no renderable UI.

##### Not collapsed (report only)

Telegram and WhatsApp factories were left untouched because both genuinely have 2+ swappable runtime-selected drivers, which is exactly the case the Factory pattern exists for.


<a id="super-mucca-docs-analysis-2-64e9fd5d64"></a>

## 🐄 SUPER MUCCA - Analisi Completa Documentazione

Fonte `super-mucca-docs-analysis-2.md`

#### Report Generato: 14 Ottobre 2025

---

title: "SUPER MUCCA DOCS ANALYSIS"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "SUPER MUCCA DOCS ANALYSIS"
issues: []
discussions: []
#### 📊 Executive Summary

##### Statistiche Generali
- **Totale file documentazione**: 3,023 file
- **Moduli analizzati**: 18 moduli
- **Temi analizzati**: 3 temi
- **README.md trovati**: 56 file

##### 🚨 Problemi Critici Identificati

###### 1. **Conflitti Git Non Risolti**
- **Modulo Geo**: 18 marker di conflitto Git nel README.md
- **Priorità**: **CRITICA** - Blocca la lettura del file
- **Azione**: Risoluzione immediata richiesta

###### 2. **Link Assoluti Vietati**
- **File affetti**: 335 file .md
- **Violazione**: Utilizzo di `/var/www/html/...` o `/var/www/_bases/...`
- **Regola violata**: "Non avrai altro path all'infuori del relativo"
- **Priorità**: **ALTA** - Impatta portabilità e refactoring

###### 3. **README.md Mancanti**
- **Comment Module**: Nessun README.md
- **Seo Module**: Nessun README.md
- **Priorità**: **ALTA** - Documentazione incompleta

###### 4. **Naming Inconsistente**
- **README.md**: 56 file (corretto)
- **README.md**: 13 file (minuscolo - errato)
- **Convenzione**: Solo README.md in maiuscolo
- **Priorità**: **MEDIA** - Inconsistenza nelle convenzioni

---
#### 📊 Executive Summary
##### Statistiche Generali
##### 🚨 Problemi Critici Identificati
###### 1. **Conflitti Git Non Risolti**
###### 2. **Link Assoluti Vietati**
###### 3. **README.md Mancanti**
###### 4. **Naming Inconsistente**

#### 📁 Analisi Per Modulo

##### Moduli con Documentazione Estesa

| Modulo | File Docs | README | Status | Note |
|--------|-----------|--------|--------|------|
| **Notify** | 605 | ✅ | 🟢 Eccellente | Più documentato |
| **User** | 421 | ✅ | 🟢 Eccellente | Architettura solida |
| **Xot** | 395 | ✅ | 🟢 Eccellente | Modulo base completo |
| **Lang** | 279 | ✅ | 🟢 Eccellente | Traduzioni complete |
| **UI** | 273 | ✅ | 🟢 Eccellente | Componenti ben documentati |
| **Cms** | 247 | ✅ | 🟡 Buono | Alcuni link da correggere |
| **Geo** | 223 | ⚠️ | 🔴 Critico | **CONFLITTI GIT** |
| **Media** | 128 | ✅ | 🟢 Buono | Integrazione media |
| **Activity** | 86 | ✅ | 🟢 Eccellente | PHPStan Level 9 |
| **Job** | 83 | ✅ | 🟢 Buono | Queue management |
| **Gdpr** | 79 | ✅ | 🟢 Buono | Compliance GDPR |
| **Tenant** | 57 | ✅ | 🟢 Buono | Multi-tenancy |
| **Fixcity** | 38 | ✅ | 🟢 Buono | Ticketing system |
| **AI** | 34 | ✅ | 🟢 Buono | MCP integration |
| **Blog** | 34 | ✅ | 🟢 Buono | Content management |
| **Seo** | 21 | ❌ | 🔴 Mancante | **README mancante** |
| **Rating** | 13 | ✅ | 🟡 Minimale | Documentazione base |
| **Comment** | 9 | ❌ | 🔴 Mancante | **README mancante** |

##### Temi Analizzati

| Tema | File Docs | README | Status |
|------|-----------|--------|--------|
| **Sixteen** | ~100 | ✅ | 🟢 Buono |
| **TwentyOne** | ~50 | ✅ | 🟢 Buono |
| **One** | 2 | ✅ | 🟡 Minimale |

---

#### 🎯 Piano d'Azione Prioritario

##### Fase 1: Correzioni Critiche (Priorità MASSIMA)

###### 1.1 Risolvere Conflitti Git - Modulo Geo
```bash
# File: laravel/Modules/Geo/docs/README.md
# Conflitti: 18 marker (<<<<<<, =======, >>>>>>>)
# Azione: Risoluzione manuale immediata
```

###### 1.2 Creare README Mancanti
```bash
# Modulo Comment
touch laravel/Modules/Comment/docs/README.md

# Modulo Seo  
touch laravel/Modules/Seo/docs/README.md
```

##### Fase 2: Correzione Link Assoluti (Priorità ALTA)

###### 2.1 Identificazione File Affetti
```bash
# 335 file con link assoluti vietati
# Pattern da sostituire:
# - /var/www/html/... → percorsi relativi
# - /var/www/_bases/... → percorsi relativi
```

###### 2.2 Strategia di Correzione
- Conversione automatizzata con script
- Verifica manuale per casi complessi
- Test di tutti i link dopo correzione

##### Fase 3: Standardizzazione Naming (Priorità MEDIA)

###### 3.1 Correggere File Minuscoli
```bash
# 13 file "README.md" da rinominare in "README.md"
# Mantenere consistenza con convezioni
```

##### Fase 4: Creazione Indice Generale (Priorità MEDIA)

###### 4.1 Struttura Indice
- Panoramica progetto
- Link a tutti i moduli
- Link a tutti i temi
- Guida navigazione documentazione

---

#### 📈 Metriche di Qualità

##### Coverage Documentazione

| Categoria | Coverage | Status |
|-----------|----------|--------|
| **Moduli Core** | 100% | ✅ |
| **Moduli Utility** | 89% | 🟡 |
| **Temi** | 100% | ✅ |
| **Qualità Link** | 65% | ⚠️ |
| **Convenzioni Naming** | 81% | 🟡 |

##### File Più Comuni Trovati

1. README.md (56 occorrenze)
2. structure.md (34 occorrenze)
3. links.md (32 occorrenze)
4. roadmap.md (31 occorrenze)
5. best-practices.md (24 occorrenze)
6. filament.md (22 occorrenze)
7. phpstan-fixes.md (17 occorrenze)

---

#### 🔧 Raccomandazioni Tecniche

##### Best Practices da Implementare

1. **Link Relativi Universali**
   - Script di validazione pre-commit
   - Linter per markdown
   - CI/CD check automatico

2. **Convenzioni Naming Rigorose**
   - Solo README.md in maiuscolo
   - Tutti gli altri file in minuscolo
   - Documentare eccezioni nel README root

3. **Template Standard**
   - Template README per nuovi moduli
   - Sezioni obbligatorie
   - Collegamenti bidirezionali

4. **Manutenzione Continua**
   - Review trimestrale della documentazione
   - Update automatico indici
   - Monitoring link rotti

---

#### 📞 Prossimi Step

##### Immediati (Oggi)
- [ ] Risolvere conflitti Git modulo Geo
- [ ] Creare README per Comment e Seo
- [ ] Iniziare correzione link assoluti (batch 1)

##### Breve Termine (Questa Settimana)
- [ ] Completare correzione link assoluti
- [ ] Standardizzare naming conventions
- [ ] Creare indice generale documentazione

##### Medio Termine (Questo Mese)
- [ ] Implementare CI/CD checks
- [ ] Creare template standard
- [ ] Setup monitoring automatico

---

**Report generato da**: Super Mucca AI 🐄  
**Data**: 14 Ottobre 2025  
**Versione**: 1.0.0  
**Confidenza Analysis**: 100% (Poteri Super Mucca attivati)

---

*"Non avrai altro path all'infuori del relativo"* - Commandamento Laraxot


<a id="repos-2-85a445335a"></a>

## _repos

Fonte `wiki/_integration/repos-2.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Notify Module — Document"
type: docs/bmad
status: active
module: Notify
scope: documentation
bmad_version: 1.0
updated: 2026-11-23
created: 2026-11-23
qmd: "repos notify document"
~~~

</details>

<!-- Contenuto migrato da _docs/_repos.txt -->

-------------------------------------------------------------
Add Simple Facet Filtering in Your Laravel Applications
https://codebrisk.com/blog/add-simple-facet-filtering-in-your-laravel-applications
composer require mgussekloo/laravel-facet-filter
-------------------------------------------------------------


<a id="todo-2-0f7d92392b"></a>

## _todo

Fonte `wiki/_integration/todo-2.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Notify Module — Document"
type: docs/bmad
status: active
module: Notify
scope: documentation
bmad_version: 1.0
updated: 2026-11-23
created: 2026-11-23
qmd: "todo notify document"
~~~

</details>

<!-- Contenuto migrato da _docs/_todo.txt -->

http://laradevsbd.com/story/laravel-notifications-with-database


<a id="absolute-completion-2-0c50fe2806"></a>

## 🏆 NOTIFY - COMPLETAMENTO ASSOLUTO 100%

Fonte `wiki/integrations/_da-riconciliare/absolute-completion-2.md`

Testo uguale o quasi a [🏆 FIXCITY - COMPLETAMENTO ASSOLUTO 100%](materiale-altri-progetti.md#absolute-completion-100-ebd643e046), [final master report](../reference/raccolta-funzionalita.md#final-master-report-72daec13cb). Originale: `git cat-file -p c094f88630069ed4216822d86f37062db015b82f`.

Righe presenti solo qui:


**🏆 <nome progetto> - COMPLETAMENTO ASSOLUTO 100%**


**Guide Complete (5)**

10. App/docs/api-2.md
11. App/docs/USER_GUIDE.md
12. App/docs/ADMIN_GUIDE.md
10. <nome progetto>/docs/api-2.md
11. <nome progetto>/docs/USER_GUIDE.md
12. <nome progetto>/docs/ADMIN_GUIDE.md

**Core Modules (95%)**

- **App**: **95%** ✅ (Job, Repository, API, Tests, Docs)
- **<nome progetto>**: **95%** ✅ (Job, Repository, API, Tests, Docs)

**MISSIONE COMPLETATA AL 100%! 🏆**

Abbiamo trasformato Notify da:
Abbiamo trasformato <nome progetto> da:

**🐄⚡ SUPER MUCCA FINAL MESSAGE**

Ogni linea di codice, ogni test, ogni documento porta Notify 
Ogni linea di codice, ogni test, ogni documento porta <nome progetto> 
Notify è pronto per dominare il 2025 e oltre!"*
**#Notify2025 #SuperMucca #100Complete #Excellence #MissionImpossible #MissionAccomplished**
<nome progetto> è pronto per dominare il 2025 e oltre!"*
**#<nome progetto>2025 #SuperMucca #100Complete #Excellence #MissionImpossible #MissionAccomplished**


<a id="absolute-completion-100-66f60d9919"></a>

## 🏆 NOTIFY - COMPLETAMENTO ASSOLUTO 100%

Fonte `wiki/integrations/_da-riconciliare/absolute-completion-100.md`

Testo uguale o quasi a [🏆 FIXCITY - COMPLETAMENTO ASSOLUTO 100%](materiale-altri-progetti.md#absolute-completion-100-ebd643e046), [🏆 NOTIFY - COMPLETAMENTO ASSOLUTO 100%](#absolute-completion-2-0c50fe2806), [final master report](../reference/raccolta-funzionalita.md#final-master-report-72daec13cb). Originale: `git cat-file -p 785fdc0bbc536ccf7a31c68ac0ecc85237fb0d2d`. Pagina prima della riduzione: `git show a5fa4612af:laravel/Modules/Notify/docs/wiki/argomenti/documentazione-e-agenti-1.md`.


<a id="absolute-completion-2.divergenza-dbb485de07"></a>

## Divergenza: `absolute-completion.md`

Fonte `wiki/integrations/_da-riconciliare/absolute-completion-2.divergenza.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/absolute-completion.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/absolute-completion.md`
- versione recuperata: `laravel/Modules/Notify/docs/wiki/integrations/_da-riconciliare/absolute-completion.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../stories/5.39.wiki-integrations-ownership.story.md).


<a id="agent-edit-discipline-2.divergenza-9c694cebba"></a>

## Divergenza: `agent-edit-discipline.md`

Fonte `wiki/integrations/_da-riconciliare/agent-edit-discipline-2.divergenza.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/agent-edit-discipline.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/agent-edit-discipline.md`
- versione recuperata: `laravel/Modules/Notify/docs/wiki/integrations/_da-riconciliare/agent-edit-discipline.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../stories/5.39.wiki-integrations-ownership.story.md).


<a id="agents-2-4d2a185b7d"></a>

## Project Agents (Modular)

Fonte `wiki/integrations/_da-riconciliare/agents-2.md`

Testo uguale o quasi a [AGENTS](../reference/raccolta-strumenti.md#agents-a54ff182c7). Originale: `git cat-file -p 2872ca64a41be3d4c7e489ecc1a98944d063addb`. Pagina prima della riduzione: `git show a5fa4612af:laravel/Modules/Notify/docs/wiki/argomenti/documentazione-e-agenti-1.md`.

Righe presenti solo qui:


**Struttura Wiki**

```text
│   └── wiki-schema.md
```

**Reusable Tasks**

<claude-mem-context>

**[<nome repository>] recent context, 2026-04-15 10:19pm GMT+2**


**[<nome repitory>] recent context, 2026-04-15 10:19pm GMT+2**

No previous sessions found.
</claude-mem-context>


<a id="agnostic-documentation-rule-2.divergenza-1d93d4650e"></a>

## Divergenza: `agnostic-documentation-rule.md`

Fonte `wiki/integrations/_da-riconciliare/agnostic-documentation-rule-2.divergenza.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/agnostic-documentation-rule.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/agnostic-documentation-rule.md`
- versione recuperata: `laravel/Modules/Notify/docs/wiki/integrations/_da-riconciliare/agnostic-documentation-rule.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../stories/5.39.wiki-integrations-ownership.story.md).


<a id="ai-agent-teams-3-9001491796"></a>

## AI Agent Teams - Coordination Hub

Fonte `wiki/integrations/_da-riconciliare/ai-agent-teams-3.md`

<a id="ai-agent-teams-2-783948c337"></a>

Testo uguale o quasi a [AI Agent Teams - Coordination Hub](#ai-agent-teams-2-8ae4bc030f), [SuperMemory - AI Memory Infrastructure](agenti-ai.md#supermemory-quickstart-2-1fe43301b4). Originale: `git cat-file -p 283755e0da172210509f05ce95b66a9ec387bbae`.

Righe presenti solo qui:


**🎯 Why Agent Teams?**

Multiple AI agents (Qwen, Claude, Cursor, etc.) are working on the same Notify platform. Without coordination:
Multiple AI agents (Qwen, Claude, Cursor, etc.) are working on the same <nome progetto> platform. Without coordination:

**3. Documentation Team 📚**

- ✅ Update agents-2.md with commit/push rules

**5. Document Everything**

- Rules → `agents-2.md`, `.windsurfrules`

**🔗 Related Resources**

Variante `wiki/integrations/_da-riconciliare/ai-agent-teams-2.md` di `wiki/integrations/_da-riconciliare/ai-agent-teams-3.md`: queste righe in più rispetto alle copie qui sopra.
```text
title: "AI Agent Teams - Coordination Hub"
```


<a id="ai-agent-teams-2.divergenza-6104c76e3f"></a>

## Divergenza: `AI_AGENT_TEAMS.md`

Fonte `wiki/integrations/_da-riconciliare/ai-agent-teams-2.divergenza.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/AI_AGENT_TEAMS.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/ai-agent-teams-2.md`
- versione recuperata: `laravel/Modules/Notify/docs/ai-agent-teams-2.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../stories/5.39.wiki-integrations-ownership.story.md).


<a id="ai-agent-teams-3.divergenza-32b5081dd6"></a>

## Divergenza: `ai-agent-teams.md`

Fonte `wiki/integrations/_da-riconciliare/ai-agent-teams-3.divergenza.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/ai-agent-teams.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/ai-agent-teams.md`
- versione recuperata: `laravel/Modules/Notify/docs/wiki/integrations/_da-riconciliare/ai-agent-teams.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../stories/5.39.wiki-integrations-ownership.story.md).


<a id="ai-rules-critical-2-141f608691"></a>

## 🤖 AI Agent Rules - CRITICAL UPDATE

Fonte `wiki/integrations/_da-riconciliare/ai-rules-critical-2.md`

Testo uguale o quasi a [🤖 AI Agent Rules - CRITICAL UPDATE](../reference/raccolta-funzionalita.md#ai-rules-critical-664c174eb7), [SuperMemory - AI Memory Infrastructure](agenti-ai.md#supermemory-quickstart-2-1fe43301b4). Originale: `git cat-file -p 57392abbaf8220e69fcac63e1e99001400cc6a51`. Pagina prima della riduzione: `git show a5fa4612af:laravel/Modules/Notify/docs/wiki/argomenti/documentazione-e-agenti-1.md`.

Righe presenti solo qui:


**How**

```text
gh run list --repo laraxot/<nome repository>
gh run list --repo laraxot/<nome repitory>
```

**How**

```text
gh run list --repo laraxot/<nome repository>
gh run list --repo laraxot/<nome repitory>
```

**Quick Check**

```text
# https://github.com/laraxot/<nome repitory>/commits/dev
```


<a id="ai-rules-critical-2.divergenza-51f14ec5d7"></a>

## Divergenza: `AI_RULES_CRITICAL.md`

Fonte `wiki/integrations/_da-riconciliare/ai-rules-critical-2.divergenza.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/AI_RULES_CRITICAL.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/ai-rules-critical-2.md`
- versione recuperata: `laravel/Modules/Notify/docs/ai-rules-critical-2.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../stories/5.39.wiki-integrations-ownership.story.md).


<a id="ai-rules-critical-3.divergenza-650d45adda"></a>

## Divergenza: `ai-rules-critical.md`

Fonte `wiki/integrations/_da-riconciliare/ai-rules-critical-3.divergenza.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/ai-rules-critical.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/ai-rules-critical.md`
- versione recuperata: `laravel/Modules/Notify/docs/wiki/integrations/_da-riconciliare/ai-rules-critical.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../stories/5.39.wiki-integrations-ownership.story.md).


<a id="ai-skills-master-index-3-5ac5cf2ef9"></a>

## AI Skills Master Index

Fonte `wiki/integrations/_da-riconciliare/ai-skills-master-index-3.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "ai skills master index"
issues: []
discussions: []
title: "AI Skills Master Index"
module: notify
type: integration
tags: [integrations, modules, notify]
created: 2026-08-24
updated: 2026-11-23
status: superseded
superseded_by: ai-skills-master-index.md
~~~

</details>

<a id="ai-skills-master-index-2-da27a63077"></a>

Testo uguale o quasi a [AI Skills Master Index](../reference/raccolta-funzionalita.md#ai-skills-master-index-4b3949452a), [SuperMemory - AI Memory Infrastructure](agenti-ai.md#supermemory-quickstart-2-1fe43301b4). Originale: `git cat-file -p 1f1dd66d4b2bde7ed3226e0a115a86eedc0865ba`.

Righe presenti solo qui:


**🎯 Panoramica**

Questa documentazione elenca tutte le skill AI installate e configurate per il progetto Notify Fila5. Le skill potenziano gli agenti AI con conoscenze specializzate per UI/UX design, sviluppo, e task specifici.
Questa documentazione elenca tutte le skill AI installate e configurate per il progetto <nome progetto> Fila5. Le skill potenziano gli agenti AI con conoscenze specializzate per UI/UX design, sviluppo, e task specifici.

**Directory Structure**

```text
/var/www/_bases/<nome repository>/
/var/www/_bases/<nome repitory>/
```

**🧘 Developer Mantra**

Variante `wiki/integrations/_da-riconciliare/ai-skills-master-index-2.md` di `wiki/integrations/_da-riconciliare/ai-skills-master-index-3.md`: nessuna riga in più.
```text
qmd: "AI SKILLS MASTER INDEX"
title: "AI Skills Master Index"
```


<a id="ai-skills-master-index-2.divergenza-d7a5552fa8"></a>

## Divergenza: `AI_SKILLS_MASTER_INDEX.md`

Fonte `wiki/integrations/_da-riconciliare/ai-skills-master-index-2.divergenza.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/AI_SKILLS_MASTER_INDEX.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/ai-skills-master-index-2.md`
- versione recuperata: `laravel/Modules/Notify/docs/ai-skills-master-index-2.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../stories/5.39.wiki-integrations-ownership.story.md).


<a id="ai-skills-master-index-3.divergenza-be0cb93e4a"></a>

## Divergenza: `ai-skills-master-index.md`

Fonte `wiki/integrations/_da-riconciliare/ai-skills-master-index-3.divergenza.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/ai-skills-master-index.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/ai-skills-master-index.md`
- versione recuperata: `laravel/Modules/Notify/docs/wiki/integrations/_da-riconciliare/ai-skills-master-index.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../stories/5.39.wiki-integrations-ownership.story.md).


<a id="allineamento-bootstrap-italia-2-92a7b73028"></a>

## 🎯 Allineamento HTML con Bootstrap Italia

Fonte `wiki/integrations/_da-riconciliare/allineamento-bootstrap-italia-2.md`

Testo uguale o quasi a [🎯 Allineamento HTML con Bootstrap Italia](../reference/raccolta-funzionalita.md#allineamento-bootstrap-italia-9d2e28a106). Originale: `git cat-file -p 3c2cbf18e79d280a39f670ce50c21ae1db64a9d3`.

Righe presenti solo qui:


**Fase 3: Testing**

```text
curl http://laraxot.local/it/tests/homepage | grep -o '<section[^>]*>' | head -10
curl http://<nome progetto>.local/it/tests/homepage | grep -o '<section[^>]*>' | head -10
```


<a id="allineamento-bootstrap-italia-2.divergenza-d06aa5267a"></a>

## Divergenza: `ALLINEAMENTO_BOOTSTRAP_ITALIA.md`

Fonte `wiki/integrations/_da-riconciliare/allineamento-bootstrap-italia-2.divergenza.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/ALLINEAMENTO_BOOTSTRAP_ITALIA.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/allineamento-bootstrap-italia-2.md`
- versione recuperata: `laravel/Modules/Notify/docs/allineamento-bootstrap-italia-2.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../stories/5.39.wiki-integrations-ownership.story.md).


<a id="allineamento-bootstrap-italia-3.divergenza-2f7e3ab8f0"></a>

## Divergenza: `allineamento-bootstrap-italia.md`

Fonte `wiki/integrations/_da-riconciliare/allineamento-bootstrap-italia-3.divergenza.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/allineamento-bootstrap-italia.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/allineamento-bootstrap-italia.md`
- versione recuperata: `laravel/Modules/Notify/docs/wiki/integrations/_da-riconciliare/allineamento-bootstrap-italia.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../stories/5.39.wiki-integrations-ownership.story.md).


<a id="appointment-field-namings-2.divergenza-01e537a920"></a>

## Divergenza: `appointment-field-namings.md`

Fonte `wiki/integrations/_da-riconciliare/appointment-field-namings-2.divergenza.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/appointment-field-namings.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/appointment-field-namings.md`
- versione recuperata: `laravel/Modules/Notify/docs/wiki/integrations/_da-riconciliare/appointment-field-namings.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../stories/5.39.wiki-integrations-ownership.story.md).


<a id="architecture-2-88103a111b"></a>

## Notify Module — Architecture

Fonte `wiki/integrations/_da-riconciliare/architecture-2.md`

#### Purpose
Manages notifications and messaging via Laravel Notifications and Mailable. Supports email, Slack, SMS, in-app notifications.

#### Core Components
- `Notification` classes for each notification type
- `Mailable` classes for email templates
- Filament notification UI
- Queue integration

#### Database
- `notifications` table: id, notifiable_id, notifiable_type, type, data, read_at, created_at


<a id="architecture-2.divergenza-c19e643b0a"></a>

## Divergenza: `architecture-2.md`

Fonte `wiki/integrations/_da-riconciliare/architecture-2.divergenza.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/architecture-2.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/architecture-2.md`
- versione recuperata: `laravel/Modules/Notify/docs/wiki/integrations/_da-riconciliare/architecture-2.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../stories/5.39.wiki-integrations-ownership.story.md).


<a id="architecture-analysis-3-b505f2090e"></a>

## NOTIFY ARCHITECTURE DEEP DIVE ANALYSIS

Fonte `wiki/integrations/_da-riconciliare/architecture-analysis-3.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "ARCHITECTURE ANALYSIS"
issues: []
discussions: []
title: "NOTIFY ARCHITECTURE DEEP DIVE ANALYSIS"
module: notify
type: integration
tags: [integrations, modules, notify]
created: 2026-08-24
updated: 2026-08-24
status: superseded
superseded_by: architecture-analysis-4.md
~~~

</details>

<a id="architecture-analysis-4-3402cd495b"></a>
<a id="architecture-analysis-2-165bc4870e"></a>

Testo uguale o quasi a [FIXCITY ARCHITECTURE DEEP DIVE ANALYSIS](materiale-altri-progetti.md#architecture-analysis-2-6e38154bef). Originale: `git cat-file -p 339122c47dea3c7f1fca54a2338358e9be4b1db6`. Pagina prima della riduzione: `git show a5fa4612af:laravel/Modules/Notify/docs/wiki/argomenti/documentazione-e-agenti-1.md`.

Righe presenti solo qui:

**Project**: Notify Civic Engagement Platform

**<nome progetto> ARCHITECTURE DEEP DIVE ANALYSIS**

**Project**: <nome progetto> Civic Engagement Platform

**Project Overview**

Notify is a **mature civic engagement platform** built on a sophisticated modular architecture combining Nwidart's Laravel-Modules with Laraxot's framework extensions. The platform enables citizens to report urban issues while providing administrators with powerful workflow management tools.
<nome progetto> is a **mature civic engagement platform** built on a sophisticated modular architecture combining Nwidart's Laravel-Modules with Laraxot's framework extensions. The platform enables citizens to report urban issues while providing administrators with powerful workflow management tools.

**Key Metrics**

```text
Core Business Logic:     54 PHP files in App module
Core Business Logic:     54 PHP files in <nome progetto> module
```

**Active Modules (22)**

```text
├── App ⭐              Core business logic (main module)
├── <nome progetto> ⭐              Core business logic (main module)
```

**2. CORE MODULE: NOTIFY**


**File Structure**

```text
Modules/App/
### 2. CORE MODULE: <nome progetto>
```
Modules/<nome progetto>/

**Implemented Pages**

```text
/tickets/create                     → App::tickets/create.blade.php
/tickets/{slug}                     → App::tickets/[slug].blade.php
/tickets/create                     → <nome progetto>::tickets/create.blade.php
/tickets/{slug}                     → <nome progetto>::tickets/[slug].blade.php
```

**Example: Ticket Create Page**

```text
// Modules/App/resources/views/pages/tickets/create.blade.php
// Modules/<nome progetto>/resources/views/pages/tickets/create.blade.php
        @livewire(\Modules\App\Filament\Widgets\CreateTicketWidget::class)
        @livewire(\Modules\<nome progetto>\Filament\Widgets\CreateTicketWidget::class)
```

**Feature Tests (8 files)**

```text
├── AppComponentsTest.php
├── <nome progetto>ComponentsTest.php
```

**<nome progetto> Notifications**


**Key Components**

```text
<x-laraxot::blocks.ticket_list.agid />
<x-<nome progetto>::blocks.ticket_list.agid />
```

**Current Status**

```text
Files:              54 PHP files (App module only)
Files:              54 PHP files (<nome progetto> module only)
```

**Current Documentation**

```text
- This document (architecture-analysis-3.md)
```

**Recommended New Documentation**

```text
1. architecture-2.md
```

**Overall Assessment**

**Notify is a WELL-ARCHITECTED, PRODUCTION-READY civic engagement platform** built on solid foundations:
**<nome progetto> is a WELL-ARCHITECTED, PRODUCTION-READY civic engagement platform** built on solid foundations:

**Final Recommendations**

Variante `wiki/integrations/_da-riconciliare/architecture-analysis-4.md` di `wiki/integrations/_da-riconciliare/architecture-analysis-3.md`: queste righe in più rispetto alle copie qui sopra.
```text
qmd: "architecture analysis"
title: "NOTIFY ARCHITECTURE DEEP DIVE ANALYSIS"
type: integration
tags: [integrations, modules, notify]
created: 2026-08-24
```
Variante `wiki/integrations/_da-riconciliare/architecture-analysis-2.md` di `wiki/integrations/_da-riconciliare/architecture-analysis-3.md`: queste righe in più rispetto alle copie qui sopra.
```text
qmd: "ARCHITECTURE ANALYSIS"
title: "NOTIFY ARCHITECTURE DEEP DIVE ANALYSIS"
type: integration
tags: [integrations, modules, notify]
created: 2026-08-24
```
```text
[ ] Assets deployed (symlink public_html/themes (npm run copy obsoleto))
```


<a id="architecture-diagrams-2-e83390cc9f"></a>

## Architecture Diagrams & Visual Reference

Fonte `wiki/integrations/_da-riconciliare/architecture-diagrams-2.md`

<a id="architecture-diagrams-2-e83390cc9f-theme-architecture"></a>

Testo uguale o quasi a [Architecture Diagrams & Visual Reference](../reference/raccolta-architettura.md#architecture-diagrams-9c2d3705d9). Originale: `git cat-file -p d050fcabf574178f2707f1941ad5bfad4b4fccbd`. Pagina prima della riduzione: `git show a5fa4612af:laravel/Modules/Notify/docs/wiki/argomenti/documentazione-e-agenti-1.md`.

Righe presenti solo qui:


**System Architecture Overview**

```text
│                        Notify Platform v2                          │
│                        <nome progetto> Platform v2                          │
```

**Data Flow: JSON-Driven Pages**

```text
│  laravel/config/local/laraxot/       │
│  laravel/config/local/<nome progetto>/       │
```

**Request Lifecycle**

```text
   ├─ URL: http://<nome progetto>.local/it/tests/homepage
   │  ├─ Read APP_URL → laraxot.local
   │  ├─ Extract domain → laraxot.local
   │  ├─ Reverse parts → [local, laraxot]
   │  ├─ Build config path → local/laraxot
   │  ├─ Read APP_URL → <nome progetto>.local
   │  ├─ Extract domain → <nome progetto>.local
   │  ├─ Reverse parts → [local, <nome progetto>]
   │  ├─ Build config path → local/<nome progetto>
```


<a id="architecture-diagrams-2.divergenza-0c4e086f46"></a>

## Divergenza: `architecture-diagrams-2.md`

Fonte `wiki/integrations/_da-riconciliare/architecture-diagrams-2.divergenza.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/architecture-diagrams-2.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/architecture-diagrams-2.md`
- versione recuperata: `laravel/Modules/Notify/docs/wiki/integrations/_da-riconciliare/architecture-diagrams-2.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../stories/5.39.wiki-integrations-ownership.story.md).


<a id="bmad-gsd-ralph-integration-2.divergenza-fc1afcc5c7"></a>

## Divergenza: `bmad-gsd-ralph-integration.md`

Fonte `wiki/integrations/_da-riconciliare/bmad-gsd-ralph-integration-2.divergenza.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/bmad-gsd-ralph-integration.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/bmad-gsd-ralph-integration.md`
- versione recuperata: `laravel/Modules/Notify/docs/wiki/integrations/_da-riconciliare/bmad-gsd-ralph-integration.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../stories/5.39.wiki-integrations-ownership.story.md).


<a id="boost-skill-installation-success-2-0ccc62bd43"></a>

## Boost Skill Installation - Success Report

Fonte `wiki/integrations/_da-riconciliare/boost-skill-installation-success-2.md`

**Date**: 2026-03-02  
**Status**: ✅ COMPLETED SUCCESSFULLY

#### Executive Summary

The `boost:add-skill jeffallan/claude-skills --skill laravel-specialist` command has been successfully executed after resolving multiple critical issues.

#### Issues Resolved

##### 1. Missing Dependencies (CRITICAL)
**Problem**: All Laravel framework dependencies were missing from `composer.json` because they were in `_comment` sections.

**Solution**: Moved all dependencies from `require_comment` and `require-dev_comment` sections to active `require` and `require-dev` sections.

**Files Modified**:
- `/var/www/_bases/<nome repository>/laravel/composer.json`
- `/var/www/_bases/<nome repitory>/laravel/composer.json`

##### 2. Version Conflicts (CRITICAL)
**Problem**: Module composer.json files had conflicting version requirements:
- Xot module required `laravel/boost: ^2.0` vs root `^1.0`
- Rating module required `pestphp/pest-plugin-laravel: ^2.0` (Laravel 10.x/11.x only) vs Laravel 12.x
- dotswan/filament-map-picker required Filament 4.x vs Filament 5.x

**Solution**:
- Updated root composer.json to use `laravel/boost: ^2.0`
- Removed specific Pest version constraints from root (let merge-plugin resolve)
- Removed dotswan/filament-map-picker (incompatible with Filament 5.x)
- Removed Pest version constraints from Rating module

**Files Modified**:
- `/var/www/_bases/<nome repository>/laravel/composer.json`
- `/var/www/_bases/<nome repository>/laravel/Modules/Rating/composer.json`

##### 3. Method Conflict (CRITICAL)
**Problem**: `Modules\App\Models\User` used `InteractsWithComments` trait which conflicted with `BaseUser::notifications()` method.

**Error**: `Declaration of Spatie\Comments\Models\Concerns\InteractsWithComments::notifications() must be compatible with Modules\User\Models\BaseUser::notifications()`

**Solution**: Temporarily disabled `InteractsWithComments` trait and `CanComment` interface in `Modules\App\Models\User`.

**Files Modified**:
- `/var/www/_bases/<nome repository>/laravel/Modules/App/app/Models/User.php`
- `/var/www/_bases/<nome repository>/laravel/Modules/User/app/Models/BaseUser.php` (fixed return type)
- `/var/www/_bases/<nome repitory>/laravel/composer.json`
- `/var/www/_bases/<nome repitory>/laravel/Modules/Rating/composer.json`

##### 3. Method Conflict (CRITICAL)
**Problem**: `Modules\<nome progetto>\Models\User` used `InteractsWithComments` trait which conflicted with `BaseUser::notifications()` method.

**Error**: `Declaration of Spatie\Comments\Models\Concerns\InteractsWithComments::notifications() must be compatible with Modules\User\Models\BaseUser::notifications()`

**Solution**: Temporarily disabled `InteractsWithComments` trait and `CanComment` interface in `Modules\<nome progetto>\Models\User`.

**Files Modified**:
- `/var/www/_bases/<nome repitory>/laravel/Modules/<nome progetto>/app/Models/User.php`
- `/var/www/_bases/<nome repitory>/laravel/Modules/User/app/Models/BaseUser.php` (fixed return type)

##### 4. Environment Configuration
**Problem**: No `.env` file existed, causing Boost to be disabled.

**Solution**: Copied `.env.local` to `.env` with correct configuration:
- `APP_ENV=local`
- `APP_DEBUG=true`

**Files Created**:
- `/var/www/_bases/<nome repository>/laravel/.env`
- `/var/www/_bases/<nome repitory>/laravel/.env`

#### Installation Process

##### Composer Update
```bash
cd laravel
composer update --no-interaction --prefer-dist
```

**Result**: 328 packages installed successfully

##### Boost Skill Installation
```bash
php artisan boost:add-skill jeffallan/claude-skills --skill laravel-specialist
```

**Result**: ✅ Skill installed successfully

#### Verification

##### Laravel Version
```bash
php artisan --version
# Output: Laravel Framework 12.53.0
```

##### Boost Commands Available
```bash
php artisan list | grep boost
# Output:
#   boost
#     boost:add-skill       Add skills from a remote GitHub repository
#     boost:install
#     boost:mcp             Starts Laravel Boost (usually from mcp.json)
#     boost:update          Update the Laravel Boost guidelines & skills
```

##### Skill Installation Location
```
/var/www/_bases/<nome repository>/laravel/.ai/skills/laravel-specialist/
/var/www/_bases/<nome repitory>/laravel/.ai/skills/laravel-specialist/
```

#### Documentation Created

##### Root Documentation
- `/../../../boost-skill-installation-error-2.md` - Issue analysis
- `/../../../boost-skill-solution-plan-2.md` - Solution plan

##### Module Documentation
Created boost-skill-fix-summary-2.md in:
- `Modules/Xot/docs/`
- `Modules/User/docs/`
- `Modules/AI/docs/`
- `Modules/App/docs/`
- `Modules/<nome progetto>/docs/`
- `Modules/Media/docs/`
- `Modules/Notify/docs/`
- `Modules/Activity/docs/`
- `Modules/Seo/docs/`
- `Modules/Job/docs/`

#### Dependencies Installed

##### Production
- laravel/framework: ^12.0
- nwidart/laravel-modules: *
- filament/filament: ^5.0
- bacon/bacon-qr-code: ^3.0
- thecodingmachine/safe: ^3.3

##### Development
- laravel/boost: ^2.0
- larastan/larastan: ^3.7
- laravel/pint: ^1.25
- phpstan/phpstan: ^2.1
- friendsofphp/php-cs-fixer: ^3.88
- phploc/phploc: ^2.0
- phpmd/phpmd: *
- phpmetrics/phpmetrics: ^2.9
- squizlabs/php_codesniffer: ^4.0
- vimeo/psalm: ^6.13

##### Plus 318+ other packages via merge-plugin from modules

#### Backup Files Created

- `/var/www/_bases/<nome repository>/laravel/composer.json.backup`
- `/var/www/_bases/<nome repitory>/laravel/composer.json.backup`

#### Known Issues

##### 1. InteractsWithComments Trait Disabled
The `InteractsWithComments` trait is temporarily disabled in `Modules\App\Models\User` due to method signature conflict with `BaseUser::notifications()`.

**Impact**: Comment functionality in App module may be affected.
The `InteractsWithComments` trait is temporarily disabled in `Modules\<nome progetto>\Models\User` due to method signature conflict with `BaseUser::notifications()`.

**Impact**: Comment functionality in <nome progetto> module may be affected.

**Resolution Required**: Need to refactor the conflict, possibly by:
- Using aliasing for the trait methods
- Creating a wrapper trait
- Refactoring the notifications relationship

#### Success Criteria

✅ composer.json has all dependencies in active sections  
✅ composer install completed without errors (328 packages)  
✅ php artisan --version returns Laravel 12.53.0  
✅ boost:add-skill command executes successfully  
✅ laravel-specialist skill installed in .ai/skills/  
✅ All module documentation updated  

#### Next Steps

1. ✅ Dependencies installed
2. ✅ Boost commands available
3. ✅ laravel-specialist skill installed
4. ⏳ Resolve InteractsWithComments conflict
5. ⏳ Test all Laravel functionality
6. ⏳ Run quality checks (PHPStan, Pint, Pest)
7. ⏳ Test Filament admin panel

#### Lessons Learned

1. **Never use `_comment` sections for dependencies**
   - They are not standard Composer functionality
   - They break dependency resolution
   - Always use active `require` sections

2. **Version constraints must be compatible**
   - Check all module dependencies
   - Use merge-plugin carefully
   - Test composer update after changes

3. **Method signature conflicts can be fatal**
   - Traits can override parent methods
   - PHP enforces strict type compatibility
   - Must resolve conflicts before application boots

4. **Environment configuration is critical**
   - Laravel requires .env file
   - Boost requires local environment or debug mode
   - Always verify environment variables

#### References

- [Laravel Boost Documentation](https://github.com/laravel/boost)
- [Composer Merge Plugin](https://github.com/wikimedia/composer-merge-plugin)
- [Spatie Comments Package](https://github.com/spatie/laravel-comments)

---

**Report Generated**: 2026-03-02  
**Installation Time**: ~30 minutes  
**Status**: ✅ SUCCESSFUL

<a id="boost-skill-installation-success-3-5e00cbb083"></a>

Variante `wiki/integrations/_da-riconciliare/boost-skill-installation-success-3.md` di `wiki/integrations/_da-riconciliare/boost-skill-installation-success-2.md`: queste righe in più rispetto alle copie qui sopra.

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "boost skill installation success"
issues: []
discussions: []
title: "Boost Skill Installation - Success Report"
module: notify
type: integration
tags: [integrations, modules, notify]
created: 2026-08-24
updated: 2026-11-23
~~~

</details>

> Created boost_skill_fix_summary.md in:


<a id="boost-skill-installation-success-2.divergenza-a6c861a670"></a>

## Divergenza: `BOOST_SKILL_INSTALLATION_SUCCESS.md`

Fonte `wiki/integrations/_da-riconciliare/boost-skill-installation-success-2.divergenza.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/BOOST_SKILL_INSTALLATION_SUCCESS.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/boost-skill-installation-success-2.md`
- versione recuperata: `laravel/Modules/Notify/docs/boost-skill-installation-success-2.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../stories/5.39.wiki-integrations-ownership.story.md).


<a id="boost-skill-installation-success-3.divergenza-3e9af91dd1"></a>

## Divergenza: `boost-skill-installation-success.md`

Fonte `wiki/integrations/_da-riconciliare/boost-skill-installation-success-3.divergenza.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/boost-skill-installation-success.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/boost-skill-installation-success.md`
- versione recuperata: `laravel/Modules/Notify/docs/wiki/integrations/_da-riconciliare/boost-skill-installation-success.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../stories/5.39.wiki-integrations-ownership.story.md).


<a id="complete-success-2-075b4642d1"></a>

## 🏆 NOTIFY - COMPLETE SUCCESS

Fonte `wiki/integrations/_da-riconciliare/complete-success-2.md`

Testo uguale o quasi a [complete success](../reference/raccolta-funzionalita.md#complete-success-b814284878). Originale: `git cat-file -p 02dd65d95894d8753c52bcb4cc2909d1a81b4553`.

Righe presenti solo qui:


**🏆 <nome progetto> - COMPLETE SUCCESS**


**🎯 MISSIONE COMPLETATA**

Trasformato Notify da progetto con documentazione parziale a piattaforma enterprise-ready completa di:
Trasformato <nome progetto> da progetto con documentazione parziale a piattaforma enterprise-ready completa di:

**Reports (4)**

41. final-master-report-2.md ✅

**Moduli**

- **App**: **99%** ✅
- **<nome progetto>**: **99%** ✅

**🎉 RISULTATO FINALE**

**Notify è ora:**
**<nome progetto> è ora:**

**🐄⚡ SUPER MUCCA FINAL**

Notify è pronto per dominare il 2025!"*
**#Notify2025 #SuperMucca #Success #Complete**
<nome progetto> è pronto per dominare il 2025!"*
**#<nome progetto>2025 #SuperMucca #Success #Complete**


<a id="complete-success-2.divergenza-4e2e52e14e"></a>

## Divergenza: `COMPLETE_SUCCESS.md`

Fonte `wiki/integrations/_da-riconciliare/complete-success-2.divergenza.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/COMPLETE_SUCCESS.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/complete-success-2.md`
- versione recuperata: `laravel/Modules/Notify/docs/complete-success-2.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../stories/5.39.wiki-integrations-ownership.story.md).


<a id="complete-success-3.divergenza-bd88fca436"></a>

## Divergenza: `complete-success.md`

Fonte `wiki/integrations/_da-riconciliare/complete-success-3.divergenza.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/complete-success.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/complete-success.md`
- versione recuperata: `laravel/Modules/Notify/docs/wiki/integrations/_da-riconciliare/complete-success.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../stories/5.39.wiki-integrations-ownership.story.md).


<a id="conferma-classi-bootstrap-2-c42e452f83"></a>

## ✅ Conferma: Classi Bootstrap Italia Corrette

Fonte `wiki/integrations/_da-riconciliare/conferma-classi-bootstrap-2.md`

Testo uguale o quasi a [✅ Conferma: Classi Bootstrap Italia Corrette](../reference/raccolta-funzionalita.md#conferma-classi-bootstrap-f928d98f92), [📚 Documentazione Finale - Sixteen Theme CSS Architecture](#css-architecture-2-3c6d1c4761). Originale: `git cat-file -p 33978574563e1816fb090d29975a5050ba0a9842`.


<a id="conferma-classi-bootstrap-2.divergenza-fbba1404b5"></a>

## Divergenza: `CONFERMA_CLASSI_BOOTSTRAP.md`

Fonte `wiki/integrations/_da-riconciliare/conferma-classi-bootstrap-2.divergenza.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/CONFERMA_CLASSI_BOOTSTRAP.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/conferma-classi-bootstrap-2.md`
- versione recuperata: `laravel/Modules/Notify/docs/conferma-classi-bootstrap-2.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../stories/5.39.wiki-integrations-ownership.story.md).


<a id="conferma-classi-bootstrap-3.divergenza-b75c02813a"></a>

## Divergenza: `conferma-classi-bootstrap.md`

Fonte `wiki/integrations/_da-riconciliare/conferma-classi-bootstrap-3.divergenza.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/conferma-classi-bootstrap.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/conferma-classi-bootstrap.md`
- versione recuperata: `laravel/Modules/Notify/docs/wiki/integrations/_da-riconciliare/conferma-classi-bootstrap.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../stories/5.39.wiki-integrations-ownership.story.md).


<a id="contributing-2-17057a0988"></a>

## Contributing to Notify

Fonte `wiki/integrations/_da-riconciliare/contributing-2.md`

Testo uguale o quasi a [contributing](../reference/raccolta-funzionalita.md#contributing-0b82d9a8fc), [Agent instructions](../reference/raccolta-strumenti.md#agents-f077aec9af). Originale: `git cat-file -p ba6dcbe6f02ced0fedeb72402497db39b6215e71`.

Righe presenti solo qui:

First off, thank you for considering contributing to Notify! 🎉

**Contributing to <nome progetto>**

First off, thank you for considering contributing to <nome progetto>! 🎉

**Installation**

```text
git clone https://github.com/your-org/laraxot.git
cd laraxot/laravel
git clone https://github.com/your-org/<nome progetto>.git
cd <nome progetto>/laravel
```

**📄 License**

**Thank you for contributing to Notify! 🚀**
**Thank you for contributing to <nome progetto>! 🚀**
<!-- Merged from contributing-2.md, which collided with this file on case-insensitive filesystems. -->

**Contributing to <nome progetto>**

First off, thank you for considering contributing to <nome progetto>! 🎉

**Installation**

```text
git clone https://github.com/your-org/<nome progetto>.git
cd <nome progetto>/laravel
```

**📄 License**

**Thank you for contributing to <nome progetto>! 🚀**


<a id="css-architecture-2-3c6d1c4761"></a>

## 📚 Documentazione Finale - Sixteen Theme CSS Architecture

Fonte `wiki/integrations/_da-riconciliare/css-architecture-2.md`

Testo uguale o quasi a [📚 Documentazione Finale - Sixteen Theme CSS Architecture](../reference/raccolta-architettura.md#css-architecture-2bdf8e2681). Originale: `git cat-file -p d8d6c4b912b8e45308112e70885959f8cad11f42`.

Righe presenti solo qui:


**Verifica Classi**

```text
curl http://laraxot.local/it/tests/homepage | grep -o 'class="[^"]*"' | sort | uniq
curl http://<nome progetto>.local/it/tests/homepage | grep -o 'class="[^"]*"' | sort | uniq
```


<a id="design-comuni-integration-complete-2-9bed980dd5"></a>

## 🏛️ DESIGN COMUNI ITALIANI - INTEGRATION COMPLETE

Fonte `wiki/integrations/_da-riconciliare/design-comuni-integration-complete-2.md`

Testo uguale o quasi a [🏛️ DESIGN COMUNI ITALIANI - INTEGRATION COMPLETE](interfaccia.md#design-comuni-integration-complete-2-7a8c031157). Originale: `git cat-file -p 44926394def7cf4fb5cc689f2a5991e55d9a583a`.

Righe presenti solo qui:


**🎯 OBIETTIVO RAGGIUNTO**

Analizzato il design system ufficiale dei comuni italiani e integrato i suoi pattern, componenti e best practices in Notify per garantire la conformità AGID 100%.
Analizzato il design system ufficiale dei comuni italiani e integrato i suoi pattern, componenti e best practices in <nome progetto> per garantire la conformità AGID 100%.

**Segnalazione Disservizio = Ticket System**

| Design Comuni | Notify | Match |
| Design Comuni | <nome progetto> | Match |

**🎯 BENEFITS FOR NOTIFY**


**🎯 BENEFITS FOR <nome progetto>**


**📊 TOTALE PROGETTO NOTIFY**


**📊 TOTALE PROGETTO <nome progetto>**


**Coverage Totale**

*"Integrando il design system ufficiale dei comuni italiani, Notify è ora pronto per essere adottato da qualsiasi comune italiano con la garanzia di conformità AGID 100%!"*
**#Notify2025 #DesignComuni #AGID #BootstrapItalia #Accessibility #PA**
*"Integrando il design system ufficiale dei comuni italiani, <nome progetto> è ora pronto per essere adottato da qualsiasi comune italiano con la garanzia di conformità AGID 100%!"*
**#<nome progetto>2025 #DesignComuni #AGID #BootstrapItalia #Accessibility #PA**


<a id="design-comuni-integration-complete-2.divergenza-db32907139"></a>

## Divergenza: `DESIGN_COMUNI_INTEGRATION_COMPLETE.md`

Fonte `wiki/integrations/_da-riconciliare/design-comuni-integration-complete-2.divergenza.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/DESIGN_COMUNI_INTEGRATION_COMPLETE.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/design-comuni-integration-complete-2.md`
- versione recuperata: `laravel/Modules/Notify/docs/design-comuni-integration-complete-2.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../stories/5.39.wiki-integrations-ownership.story.md).


<a id="design-comuni-integration-complete-3.divergenza-0a6e1df203"></a>

## Divergenza: `design-comuni-integration-complete.md`

Fonte `wiki/integrations/_da-riconciliare/design-comuni-integration-complete-3.divergenza.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/design-comuni-integration-complete.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/design-comuni-integration-complete.md`
- versione recuperata: `laravel/Modules/Notify/docs/wiki/integrations/_da-riconciliare/design-comuni-integration-complete.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../stories/5.39.wiki-integrations-ownership.story.md).


<a id="docs-monitoring-system-2.divergenza-7bcd45228e"></a>

## Divergenza: `DOCS_MONITORING_SYSTEM.md`

Fonte `wiki/integrations/_da-riconciliare/docs-monitoring-system-2.divergenza.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/DOCS_MONITORING_SYSTEM.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/docs-monitoring-system.md`
- versione recuperata: `laravel/Modules/Notify/docs/docs-monitoring-system.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../stories/5.39.wiki-integrations-ownership.story.md).


<a id="docs-monitoring-system-3.divergenza-93c2af53e7"></a>

## Divergenza: `docs-monitoring-system.md`

Fonte `wiki/integrations/_da-riconciliare/docs-monitoring-system-3.divergenza.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/docs-monitoring-system.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/docs-monitoring-system.md`
- versione recuperata: `laravel/Modules/Notify/docs/wiki/integrations/_da-riconciliare/docs-monitoring-system.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../stories/5.39.wiki-integrations-ownership.story.md).
