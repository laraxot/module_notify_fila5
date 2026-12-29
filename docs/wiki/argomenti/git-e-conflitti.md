---
title: "Notify · Git, sincronizzazione e conflitti"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, notify, git-e-conflitti]
qmd: "Notify Git, sincronizzazione e conflitti"
---

# Notify · Git, sincronizzazione e conflitti

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Audit collisioni Git committate in bashscripts](#git-conflict-resolution-2-79c082ef66) · `git-conflict-resolution-2.md`
- [GitHub Issues and Discussions Recommendations](#github-issues-recommendations-2-54706244a6) · `github-issues-recommendations-2.md`
  - variante [`github-issues-recommendations-4.md`](#github-issues-recommendations-4-3eca99df91)
  - variante [`github-issues-recommendations-3.md`](#github-issues-recommendations-3-e0054932a5)
- [🔄 Sync .github with bashscripts/ai/.github](#github-sync-rule-2-5047527a3e) · `github-sync-rule-2.md`
- [🚨 CRITICAL: bashscripts/ in .gitignore](#bashscripts-gitignore-workaround-3-5a7b9532fa) · `wiki/integrations/_da-riconciliare/bashscripts-gitignore-workaround-3.md`
  - variante [`wiki/integrations/_da-riconciliare/bashscripts-gitignore-workaround-2.md`](#bashscripts-gitignore-workaround-2-d0d0c2a0f4)
- [Divergenza: BASHSCRIPTS_GITIGNORE_WORKAROUND.md](#bashscripts-gitignore-workaround-2.divergenza-ee6e770d54) · `wiki/integrations/_da-riconciliare/bashscripts-gitignore-workaround-2.divergenza.md`
- [Divergenza: bashscripts-gitignore-workaround.md](#bashscripts-gitignore-workaround-3.divergenza-1ffb472d0b) · `wiki/integrations/_da-riconciliare/bashscripts-gitignore-workaround-3.divergenza.md`
- [GitHub Actions Status & Fixes](#github-actions-status-2-c1d633d1b9) · `wiki/integrations/_da-riconciliare/github-actions-status-2.md`
- [🔄 Sync .github with bashscripts/ai/.github](#github-sync-rule-2-37bf2643f5) · `wiki/integrations/_da-riconciliare/github-sync-rule-2.md`
- [Divergenza: index-conflict.md](#index-conflict-2.divergenza-7f7331edda) · `wiki/integrations/_da-riconciliare/index-conflict-2.divergenza.md`
- [Divergenza: merge-conflicts-list.md](#merge-conflicts-list-2.divergenza-27f9f55618) · `wiki/integrations/_da-riconciliare/merge-conflicts-list-2.divergenza.md`
- [Divergenza: multi-org-sync-laraxot-provtv.md](#multi-org-sync-laraxot-provtv-2.divergenza-851ea65fcf) · `wiki/integrations/_da-riconciliare/multi-org-sync-laraxot-provtv-2.divergenza.md`
- [Sync Remote Repo - Test Plan](#sync-remote-repo-test-plan-3-ce3faa4178) · `wiki/integrations/_da-riconciliare/sync-remote-repo-test-plan-3.md`
- [Divergenza: SYNC_REMOTE_REPO_TEST_PLAN.md](#sync-remote-repo-test-plan-2.divergenza-e0494d6e44) · `wiki/integrations/_da-riconciliare/sync-remote-repo-test-plan-2.divergenza.md`

<a id="git-conflict-resolution-2-79c082ef66"></a>

## Audit collisioni Git committate in bashscripts

Fonte `git-conflict-resolution-2.md`

Risoluzione deterministica per singolo blocco: lato non vuoto, superset, metadata `updated` più recente, quindi HEAD come spareggio conservativo.

| File | Blocchi | Decisioni | SHA-256 prima → dopo |
|---|---:|---|---|
| `laravel/Modules/Notify/docs/index.md` | 2 | newer_metadata=1, shorter_tiebreak=1 | `b6ff7585314d` → `b8a49d9ca9f6` |


<a id="github-issues-recommendations-2-54706244a6"></a>

## GitHub Issues and Discussions Recommendations

Fonte `github-issues-recommendations-2.md`

**Generated**: 2026-03-02
**Based on**: Analysis of base_laravelpizza and base_techplanner_fila5 reference projects
**Current State**: FixCity platform achieved 0 PHPStan errors (Level 10)

---

title: "github issues recommendations 2026 03 02"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "github issues recommendations 2026 03 02"
issues: []
discussions: []
#### Executive Summary

After studying the reference projects (base_laravelpizza and base_techplanner_fila5) and analyzing the current state of the FixCity platform, I've identified key areas where documentation, best practices, and technical debt should be tracked through GitHub issues and discussions.

##### Key Findings:
- **PHPStan Level 10**: ✅ **ACHIEVED** - 0 errors in production code
- **Documentation**: Good coverage in Xot module, inconsistent across other modules
- **Reference Projects**: Show advanced patterns for logging, performance, and documentation structure
- **Technical Debt**: Several areas need systematic tracking and improvement

---
#### Executive Summary
##### Key Findings:

#### Recommended GitHub Issues

##### 1. Documentation Improvements

###### Issue #1: Create Unified Module Documentation Index
**Type**: Issue
**Priority**: High
**Labels**: documentation, enhancement, good first issue

**Description**:
Create a centralized documentation index that links to all module documentation, similar to base_laravelpizza and base_techplanner_fila5 patterns. Currently, documentation is scattered across modules without a unified navigation structure.

**Related Modules**: All modules
**Reference**: `/var/www/_bases/base_laravelpizza/laravel/Modules/Xot/docs/00-index.md`

**Tasks**:
- [ ] Create `/laravel/Modules/docs/00-index.md` with links to all module docs
- [ ] Add consistent structure across all module `00-index.md` files
- [ ] Include quick start guides for each module
- [ ] Add "Recently Updated" section tracking
- [ ] Create cross-module dependency documentation

**Expected Outcome**: Single entry point for all module documentation with consistent structure.

---

###### Issue #2: Standardize Module README Files
**Type**: Issue
**Priority**: Medium
**Labels**: documentation, standards, enhancement

**Description**:
Not all modules have comprehensive README files. Standardize README structure across all modules following the pattern established in Xot, Cms, and User modules from reference projects.

**Related Modules**: Blog, Comment, Rating, Seo, AI
**Reference**: `/var/www/_bases/base_laravelpizza/laravel/Modules/Cms/docs/README.md`

**Standard README Structure**:
```markdown
# [Module Name] Module

## Overview
- Purpose and functionality
- Key features
- Dependencies

## Installation
- Configuration steps
- Required permissions
- Database migrations

## Usage
- Common use cases
- Code examples
- Filament resources

## Architecture
- Models and relationships
- Services/Actions
- API endpoints

## Testing
- Test coverage
- Running tests
- Test data factories

## Contributing
- Development guidelines
- Code style
- Pull request process
```

**Tasks**:
- [ ] Audit all modules for README completeness
- [ ] Create README template based on reference projects
- [ ] Implement READMEs for missing modules
- [ ] Update existing READMEs to match standard
- [ ] Add CHANGELOG section to each README

**Expected Outcome**: Consistent, comprehensive documentation across all 17 modules.

---

###### Issue #3: Create Module Roadmap Documentation
**Type**: Issue
**Priority**: Medium
**Labels**: documentation, planning, enhancement

**Description**:
Create roadmap documents for each module outlining planned features, improvements, and technical debt. Reference projects show comprehensive roadmaps for major modules.

**Related Modules**: All modules, especially Fixcity, Blog, Cms
**Reference**: `/var/www/_bases/base_laravelpizza/laravel/Modules/Job/docs/roadmap/`

**Roadmap Template**:
```markdown
# [Module Name] Roadmap

## Completed
- Feature 1 (YYYY-MM-DD)
- Feature 2 (YYYY-MM-DD)

## In Progress
- Feature 3 (target: YYYY-MM-DD)
- [ ] Sub-task 1
- [ ] Sub-task 2

## Planned
- Feature 4 (priority: high)
- Feature 5 (priority: medium)
- Feature 6 (priority: low)

## Technical Debt
- [ ] Item 1
- [ ] Item 2

## Breaking Changes
- None planned
```

**Tasks**:
- [ ] Create roadmaps for all modules
- [ ] Link roadmaps from module READMEs
- [ ] Establish roadmap update process
- [ ] Create central roadmap index

**Expected Outcome**: Clear visibility into module development plans and technical debt.

---

###### Issue #4: Document Filament 5 Migration Patterns
**Type**: Issue
**Priority**: High
**Labels**: documentation, filament, migration

**Description**:
The platform uses Filament 5 but lacks comprehensive migration documentation. Reference projects have detailed Filament 5 migration guides that should be adapted for FixCity.

**Related Modules**: All modules with Filament resources
**Reference**: `/var/www/_bases/base_laravelpizza/laravel/Modules/Xot/docs/01-filament-5-migration-guide.md`

**Content Requirements**:
- Migration checklist
- Breaking changes from Filament 4
- Code pattern changes (form() → getFormSchema())
- Action array string keys requirement
- Widget changes
- Testing patterns for Filament 5

**Tasks**:
- [ ] Create comprehensive Filament 5 migration guide
- [ ] Document all Filament 5-specific patterns used
- [ ] Add troubleshooting section
- [ ] Include code examples for common patterns
- [ ] Create Filament 5 quick reference

**Expected Outcome**: Complete documentation for Filament 5 patterns used in the platform.

---

##### 2. Best Practices Documentation

###### Issue #5: Document Logging Best Practices (Based on Reference Projects)
**Type**: Issue
**Priority**: High
**Labels**: documentation, performance, best-practices

**Description**:
Reference projects emphasize logging performance optimization. FixCity has some logging documentation (LOGGING_BEST_PRACTICES_2026-03-02.md) but needs comprehensive coverage across all modules.

**Related Modules**: All modules
**Reference**: FixCity's own `LOGGING_BEST_PRACTICES_2026-03-02.md` and reference project patterns

**Key Points to Document**:
- NEVER use Log::info() for routine operations (30-50% performance impact)
- Use Log::error() only for actual errors
- Use Log::warning() for potential issues
- Use database audit tables instead of logs for tracking events
- LOG_LEVEL configuration (warning in production, debug in development)

**Tasks**:
- [ ] Create module-specific logging guidelines
- [ ] Document audit trail patterns
- [ ] Add logging examples for each module
- [ ] Create logging performance testing guide
- [ ] Document log aggregation strategy

**Expected Outcome**: Consistent, performance-optimized logging across all modules.

---

###### Issue #6: Document DRY Principle Implementation
**Type**: Issue
**Priority**: High
**Labels**: documentation, architecture, best-practices

**Description**:
AGENTS.md emphasizes DRY principle for trait methods, but this needs comprehensive documentation with examples and anti-patterns.

**Related Modules**: All modules, especially Cms (HasBlocks, SushiToJsons traits)
**Reference**: `/var/www/_bases/base_fixcity_fila5/docs/DryTraitMethods.md`
**Reference**: `/var/www/_bases/base_ptv_fila5/docs/DryTraitMethods.md`

**Content Requirements**:
- Trait method ownership principles
- Examples of DRY violations and corrections
- When to add methods to traits vs models
- Static methods in traits (SRP principle)
- Code review checklist for DRY compliance

**Tasks**:
- [ ] Expand DRY documentation with more examples
- [ ] Create DRY violation detection patterns
- [ ] Add code review checklist
- [ ] Document refactoring patterns for DRY compliance
- [ ] Create DRY compliance testing guide

**Expected Outcome**: Clear guidelines and examples for maintaining DRY principle.

---

###### Issue #7: Document PHPStan Level 10 Compliance Patterns
**Type**: Issue
**Priority**: High
**Labels**: documentation, phpstan, quality

**Description**:
While FixCity achieved 0 PHPStan errors, the patterns and solutions should be thoroughly documented for future development and maintenance.

**Related Modules**: All modules
**Reference**: `/var/www/_bases/base_fixcity_fila5/PHPSTAN_FINAL_REPORT.md`
**Reference**: `/var/www/_bases/base_ptv_fila5/PHPSTAN_FINAL_REPORT.md`

**Content Requirements**:
- Common PHPStan errors and solutions
- Type safety patterns
- Generic type annotations
- Array shape definitions
- Relationship type annotations
- Factory patterns
- Contract interface completeness

**Tasks**:
- [ ] Create PHPStan Level 10 quick reference
- [ ] Document all error patterns encountered and solutions
- [ ] Create code templates for common patterns
- [ ] Add PHPStan to new module checklist
- [ ] Document PHPStan CI/CD integration

**Expected Outcome**: Comprehensive reference for maintaining PHPStan Level 10 compliance.

---

###### Issue #8: Document Multi-Tenancy Patterns
**Type**: Issue
**Priority**: Medium
**Labels**: documentation, architecture, multi-tenancy

**Description**:
The Tenant module exists but lacks comprehensive documentation on multi-tenancy patterns. Reference projects show detailed tenant isolation documentation.

**Related Modules**: Tenant, User, all modules with tenant-aware models
**Reference**: `/var/www/_bases/base_laravelpizza/laravel/Modules/Tenant/docs/`

**Content Requirements**:
- Tenant isolation patterns
- Tenant context management
- Database per tenant vs schema per tenant
- Tenant-specific configurations
- Testing multi-tenant applications
- Migration patterns for multi-tenancy

**Tasks**:
- [ ] Document tenant isolation strategies
- [ ] Create multi-tenancy quick start guide
- [ ] Document tenant testing patterns
- [ ] Add migration examples for multi-tenancy
- [ ] Create troubleshooting guide for common issues

**Expected Outcome**: Complete documentation for multi-tenancy implementation.

---

##### 3. Technical Debt

###### Issue #9: Audit and Refactor Legacy Code
**Type**: Issue
**Priority**: Medium
**Labels**: technical-debt, refactoring, quality

**Description**:
While PHPStan Level 10 is achieved, there may be legacy code patterns that don't follow current best practices. Systematic audit needed.

**Related Modules**: All modules
**Reference**: Reference projects' code quality patterns

**Audit Areas**:
- Service classes (should be Actions)
- Controllers (should be Volt/Folio)
- Routes files (should use Filament/Folio)
- Logging patterns (remove excessive Log::info())
- Trait method duplications
- Interface completeness

**Tasks**:
- [ ] Audit all modules for anti-patterns
- [ ] Create refactoring plan for each violation
- [ ] Prioritize by impact and effort
- [ ] Track refactoring progress
- [ ] Update AGENTS.md with new patterns
- [ ] Update agents.md with new patterns

**Expected Outcome**: Clean codebase following all Laraxot architectural rules.

---

###### Issue #10: Improve Test Coverage
**Type**: Issue
**Priority**: Medium
**Labels**: testing, quality, enhancement

**Description**:
PHPStan tests configuration shows 13,982 errors in tests (from reference project pattern). Need systematic test improvement plan.

**Related Modules**: All modules
**Reference**: `/var/www/_bases/base_fixcity_fila5/PHPSTAN_FINAL_REPORT.md`
**Reference**: `/var/www/_bases/base_ptv_fila5/PHPSTAN_FINAL_REPORT.md`

**Test Areas to Improve**:
- Test type safety
- Pest integration patterns
- Filament resource testing
- Action testing patterns
- Feature test completeness
- Unit test coverage

**Tasks**:
- [ ] Audit test coverage per module
- [ ] Create test templates for common patterns
- [ ] Fix type safety issues in tests
- [ ] Add missing feature tests
- [ ] Document testing best practices

**Expected Outcome**: High test coverage with type-safe tests.

---

###### Issue #11: Document and Optimize Performance
**Type**: Issue
**Priority**: Medium
**Labels**: performance, documentation, optimization

**Description**:
Reference projects show comprehensive performance documentation. FixCity needs similar coverage for performance patterns and optimization strategies.

**Related Modules**: All modules, especially Cms and Xot
**Reference**: `/var/www/_bases/base_laravelpizza/laravel/Modules/Xot/docs/memory-optimization-filament.md`

**Content Requirements**:
- Filament memory optimization patterns
- Database query optimization
- N+1 query prevention
- Caching strategies
- Performance monitoring
- Load testing patterns

**Tasks**:
- [ ] Document performance patterns used
- [ ] Create performance testing guide
- [ ] Add performance monitoring setup
- [ ] Document optimization strategies
- [ ] Create performance checklist

**Expected Outcome**: Comprehensive performance documentation and optimization guidelines.

---

###### Issue #12: Document Security Best Practices
**Type**: Issue
**Priority**: High
**Labels**: security, documentation, best-practices

**Description**:
Security patterns need comprehensive documentation, especially for authentication, authorization, and data protection.

**Related Modules**: User, Gdpr, Tenant, all modules with sensitive data
**Reference**: `/var/www/_bases/base_laravelpizza/laravel/Modules/Gdpr/docs/`

**Content Requirements**:
- Authentication patterns
- Authorization and permissions
- GDPR compliance
- Data encryption
- Input validation
- SQL injection prevention
- XSS prevention
- CSRF protection

**Tasks**:
- [ ] Document security patterns used
- [ ] Create security checklist
- [ ] Document GDPR compliance patterns
- [ ] Add security testing guide
- [ ] Create incident response plan

**Expected Outcome**: Complete security documentation and best practices.

---

##### 4. Theme and UI Documentation

###### Issue #13: Create Theme Development Documentation
**Type**: Issue
**Priority**: Low
**Labels**: documentation, theme, enhancement

**Description**:
Themes directory exists but is empty. Need documentation on theme development patterns following "Tema come Vestito" philosophy.

**Related Modules**: UI, all modules with frontend components
**Reference**: Reference projects' theme patterns

**Content Requirements**:
- Theme architecture
- Custom theme creation
- Theme component patterns
- Theme customization
- Theme testing
- Theme deployment

**Tasks**:
- [ ] Document theme architecture
- [ ] Create theme development guide
- [ ] Add theme examples
- [ ] Document theme customization patterns
- [ ] Create theme testing guide

**Expected Outcome**: Complete theme development documentation.

---

###### Issue #14: Document UI Component Patterns
**Type**: Issue
**Priority**: Medium
**Labels**: documentation, ui, components

**Description**:
UI module needs comprehensive documentation of reusable components and patterns.

**Related Modules**: UI, all modules with custom components
**Reference**: `/var/www/_bases/base_laravelpizza/laravel/Modules/UI/docs/`

**Content Requirements**:
- Available components
- Component usage examples
- Component customization
- Component testing
- Component accessibility

**Tasks**:
- [ ] Document all UI components
- [ ] Create component gallery
- [ ] Add usage examples
- [ ] Document component patterns
- [ ] Create component testing guide

**Expected Outcome**: Comprehensive UI component documentation.

---

##### 5. Integration and API Documentation

###### Issue #15: Document Module Integration Patterns
**Type**: Issue
**Priority**: Medium
**Labels**: documentation, integration, architecture

**Description**:
Document how modules integrate with each other, including dependencies, events, and data flow.

**Related Modules**: All modules
**Reference**: `/var/www/_bases/base_laravelpizza/laravel/Modules/Xot/docs/cross-module-integration.md`

**Content Requirements**:
- Module dependency graph
- Event system integration
- Service provider integration
- Data flow patterns
- Integration testing
- Breaking change management

**Tasks**:
- [ ] Create module dependency map
- [ ] Document integration patterns
- [ ] Create integration testing guide
- [ ] Document breaking change process
- [ ] Add integration examples

**Expected Outcome**: Clear documentation of module integration patterns.

---

###### Issue #16: Document API Patterns
**Type**: Issue
**Priority**: Medium
**Labels**: documentation, api, rest

**Description**:
Document API patterns, including resource transformations, versioning, and authentication.

**Related Modules**: All modules with API endpoints
**Reference**: Reference projects' API patterns

**Content Requirements**:
- API resource patterns
- API versioning
- API authentication
- API documentation (OpenAPI/Swagger)
- API testing
- API rate limiting

**Tasks**:
- [ ] Document API patterns used
- [ ] Create API quick start guide
- [ ] Add API testing documentation
- [ ] Document API versioning strategy
- [ ] Create API examples

**Expected Outcome**: Comprehensive API documentation.

---

#### Recommended GitHub Discussions

##### Discussion #1: Future Architecture Improvements
**Type**: Discussion
**Category**: Ideas
**Labels**: architecture, discussion

**Description**:
Open discussion about potential architecture improvements based on patterns from reference projects. Topics include:
- Advanced caching strategies
- Event sourcing patterns
- Microservices considerations
- GraphQL vs REST API
- Real-time features (WebSockets, LiveWire)

**Expected Outcome**: Community feedback and consensus on future direction.

---

##### Discussion #2: Documentation Tooling
**Type**: Discussion
**Category**: Ideas
**Labels**: documentation, tooling, discussion

**Description**:
Discuss and select documentation tooling for better organization and presentation. Options include:
- Docusaurus
- MkDocs
- GitBook
- VitePress
- Static site generators

**Expected Outcome**: Decision on documentation platform and migration plan.

---

##### Discussion #3: Performance Optimization Strategy
**Type**: Discussion
**Category**: Ideas
**Labels**: performance, discussion

**Description**:
Discuss comprehensive performance optimization strategy based on reference project patterns. Topics include:
- Caching layer architecture
- Database optimization
- Frontend optimization
- CDN integration
- Monitoring and alerting

**Expected Outcome**: Prioritized performance improvement roadmap.

---

##### Discussion #4: Testing Strategy Review
**Type**: Discussion
**Category**: Ideas
**Labels**: testing, discussion

**Description**:
Review and improve testing strategy. Topics include:
- Test coverage targets
- Testing pyramid balance
- E2E testing tools
- Performance testing
- Security testing

**Expected Outcome**: Enhanced testing strategy with clear guidelines.

---

##### Discussion #5: CI/CD Pipeline Enhancement
**Type**: Discussion
**Category**: Ideas
**Labels**: ci-cd, discussion

**Description**:
Discuss CI/CD pipeline improvements. Topics include:
- Automated testing
- Automated deployments
- Quality gates
- Security scanning
- Performance monitoring

**Expected Outcome**: Robust CI/CD pipeline with comprehensive checks.

---

#### Implementation Priority Matrix

| Priority | Issues | Estimated Effort | Impact |
|----------|--------|------------------|--------|
| **Critical** | #1, #4, #5, #6, #7, #12 | 4-6 weeks | Very High |
| **High** | #2, #8 | 2-3 weeks | High |
| **Medium** | #3, #10, #11, #14, #15, #16 | 6-8 weeks | Medium |
| **Low** | #9, #13 | 1-2 weeks | Low |

**Total Estimated Effort**: 13-19 weeks

---

#### Next Steps

1. **Immediate (Week 1-2)**:
   - Create Issue #1: Unified Module Documentation Index
   - Create Issue #4: Filament 5 Migration Documentation
   - Create Issue #5: Logging Best Practices (expand existing)

2. **Short Term (Week 3-4)**:
   - Create Issue #6: DRY Principle Documentation
   - Create Issue #7: PHPStan Level 10 Patterns
   - Create Issue #2: Standardize Module READMEs

3. **Medium Term (Week 5-8)**:
   - Create Issue #3: Module Roadmaps
   - Create Issue #8: Multi-Tenancy Documentation
   - Create Issue #12: Security Best Practices

4. **Long Term (Week 9-19)**:
   - Complete all remaining issues
   - Implement CI/CD discussions
   - Review and iterate based on feedback

---

#### Success Metrics

- All 17 modules have comprehensive READMEs
- Unified documentation index with 100% coverage
- All critical and high priority issues completed
- 90%+ documentation coverage score
- 50%+ reduction in onboarding time for new developers
- 75%+ reduction in questions about patterns and best practices

---

#### References

- `/var/www/_bases/base_laravelpizza/laravel/Modules/Xot/docs/` - Comprehensive Xot documentation
- `/var/www/_bases/base_techplanner_fila5/laravel/Modules/Xot/docs/` - Alternative Xot patterns
- `/var/www/_bases/base_fixcity_fila5/AGENTS.md` - Current architectural rules
- `/var/www/_bases/base_fixcity_fila5/PHPSTAN_FINAL_REPORT.md` - PHPStan achievement
- `/var/www/_bases/base_fixcity_fila5/laravel/Modules/Xot/docs/LOGGING_BEST_PRACTICES_2026-03-02.md` - Logging patterns
- `/var/www/_bases/base_ptv_fila5/agents.md` - Current architectural rules
- `/var/www/_bases/base_ptv_fila5/AGENTS.md` - Current architectural rules
- `/var/www/_bases/base_ptv_fila5/PHPSTAN_FINAL_REPORT.md` - PHPStan achievement
- `/var/www/_bases/base_ptv_fila5/laravel/Modules/Xot/docs/LOGGING_BEST_PRACTICES_2026-03-02.md` - Logging patterns

---

**Document Version**: 1.0
**Last Updated**: 2026-03-02
**Status**: Ready for Implementation

<a id="github-issues-recommendations-4-3eca99df91"></a>

Variante `github-issues-recommendations-4.md` di `github-issues-recommendations-2.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "github issues recommendations 2026 03 02"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "github issues recommendations 2026 03 02"
issues: []
discussions: []
~~~

</details>

<a id="github-issues-recommendations-3-e0054932a5"></a>

Variante `github-issues-recommendations-3.md` di `github-issues-recommendations-2.md`: queste righe in più rispetto alle copie qui sopra.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "github-issues-recommendations-3.md (alias)"
status: superseded
superseded_by: "./github-issues-recommendations.md"
type: alias
updated: 2026-11-24
qmd: "github-issues-recommendations-2026-03 alias superseded"
~~~

</details>

> Alias (superseded)
>
> Canonico: [`./github-issues-recommendations.md`](../reference/raccolta-strumenti.md#github-issues-recommendations-16f8f668e5).
>
> Questo path resta solo per link storici; non aggiungere contenuto qui.
>
> updated: 2026-11-23


<a id="github-sync-rule-2-5047527a3e"></a>

## 🔄 Sync .github with bashscripts/ai/.github

Fonte `github-sync-rule-2.md`

> **Last Updated**: 2026-03-13  
> **Status**: ✅ Active  
> **Rule**: CRITICAL

---

title: "github sync rule"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "github sync rule"
issues: []
discussions: []
#### 🎯 Rule Statement

**QUANDO aggiorni `.github/` → DEVI sincronizzare `bashscripts/ai/.github/`**

---

#### 📋 Why

1. **bashscripts/ è nel .gitignore**
   - Il repository principale ignora tutta la cartella `bashscripts/`
   - I file `.github/` dentro bashscripts NON vengono commitati automaticamente
   - Devi copiare manualmente i file

2. **Consistenza**
   - Stessi workflow in entrambi i posti
   - Stesse configurazioni
   - Stessi template

3. **Multi-Agent Collaboration**
   - Altri agenti AI lavorano su bashscripts
   - Devono avere gli stessi workflow
   - Documentazione centralizzata

---

#### 🔧 How To Sync

##### Manual Sync (Every Time)

```bash
# After updating .github/workflows/
cd /var/www/_bases/base_fixcity_fila5
cd /var/www/_bases/base_ptv_fila5

# Create directory if needed
mkdir -p bashscripts/ai/.github/workflows

# Copy workflow files
cp .github/workflows/*.yml bashscripts/ai/.github/workflows/

# Copy other files
cp .github/*.md bashscripts/ai/.github/
cp .github/*.yml bashscripts/ai/.github/

# Document the sync
echo "Synced .github with bashscripts/ai/.github on $(date)" >> bashscripts/ai/.github/SYNC_LOG.md
```

---

#### 📝 Files to Sync

##### Always Sync

| Source | Destination | Purpose |
|--------|-------------|---------|
| `.github/workflows/*.yml` | `bashscripts/ai/.github/workflows/` | All workflows |
| `.github/contributing-2.md` | `bashscripts/ai/.github/` | Contribution guide |
| `.github/pull_request_template.md` | `bashscripts/ai/.github/` | PR template |
| `.github/dependabot.yml` | `bashscripts/ai/.github/` | Dependabot config |
| `.github/SECURITY.md` | `bashscripts/ai/.github/` | Security policy |

---

#### 🚨 Common Mistakes

##### ❌ WRONG

```bash
# Update .github/workflows/sync-remote-repo.yml
# Commit and push
# FORGET to sync bashscripts/ai/.github/
```

##### ✅ RIGHT

```bash
# Update .github/workflows/sync-remote-repo.yml
# Copy to bashscripts/ai/.github/workflows/
# Document the sync
# Commit and push
```

---

#### 📚 Documentation Requirements

##### Create SYNC_LOG.md

**Location**: `bashscripts/ai/.github/SYNC_LOG.md`

**Format**:
```markdown
# .github Sync Log

| Date | Action | Files Synced | Agent |
|------|--------|--------------|-------|
| 2026-03-13 | Initial sync | All workflows | @marco76tv |
| 2026-03-13 | Update sync-remote-repo.yml | sync-remote-repo.yml | @marco76tv |
```

---

#### 🤖 Multi-Agent Rule

**ALL AI AGENTS MUST**:

1. ✅ Sync .github with bashscripts/ai/.github
2. ✅ Document the sync in SYNC_LOG.md
3. ✅ Verify both locations have same files
4. ✅ Commit both locations together

---

#### 🔍 Verification Commands

```bash
# Check if files are in sync
diff .github/workflows/sync-remote-repo.yml bashscripts/ai/.github/workflows/sync-remote-repo.yml

# List all workflows in both locations
echo "=== .github/workflows ==="
ls -la .github/workflows/

echo "=== bashscripts/ai/.github/workflows ==="
ls -la bashscripts/ai/.github/workflows/
```

---

#### 📊 Current Status

| File | .github | bashscripts/ai/.github | Status |
|------|---------|------------------------|--------|
| sync-remote-repo.yml | ✅ | ✅ | ✅ Synced |
| sync-subtrees.yml | ✅ | ✅ | ✅ Synced |
| semantic-versioning.yml | ✅ | ✅ | ✅ Synced |
| ci.yml | ✅ | ❌ | ⚠️ To Sync |
| comprehensive-quality.yml | ✅ | ❌ | ⚠️ To Sync |

---

#### 🎯 Best Practices

##### Before Commit

1. ✅ Updated .github workflows?
2. ✅ Copied to bashscripts/ai/.github?
3. ✅ Updated SYNC_LOG.md?
4. ✅ Verified both locations?

##### After Commit

1. ✅ Check GitHub Actions
2. ✅ Verify workflows run
3. ✅ Update documentation

---

**Rule Created**: 2026-03-13  
**Reason**: bashscripts/ is in .gitignore  
**Applies To**: All AI agents working on .github


<a id="bashscripts-gitignore-workaround-3-5a7b9532fa"></a>

## 🚨 CRITICAL: bashscripts/ in .gitignore

Fonte `wiki/integrations/_da-riconciliare/bashscripts-gitignore-workaround-3.md`

<a id="bashscripts-gitignore-workaround-2-d0d0c2a0f4"></a>

Testo uguale o quasi a [bashscripts gitignore workaround](../reference/raccolta-strumenti.md#bashscripts-gitignore-workaround-494f3a18c3), [SuperMemory - AI Memory Infrastructure](agenti-ai.md#supermemory-quickstart-2-1fe43301b4), [🤖 AI Agent Rules - CRITICAL UPDATE](documentazione-e-agenti-1.md#ai-rules-critical-2-141f608691), [✅ Kilo (OpenCode) Configuration - COMPLETE](progetto.md#kilo-configuration-complete-2-4a13c8563c). Originale: `git cat-file -p a889819a14afd303248a030af409e7fca6978613`.

Righe presenti solo qui:


**📞 For AI Agents**

Variante `wiki/integrations/_da-riconciliare/bashscripts-gitignore-workaround-2.md` di `wiki/integrations/_da-riconciliare/bashscripts-gitignore-workaround-3.md`: nessuna riga in più.
```text
qmd: "BASHSCRIPTS GITIGNORE WORKAROUND"
title: "CRITICAL: bashscripts/ in .gitignore"
```


<a id="bashscripts-gitignore-workaround-2.divergenza-ee6e770d54"></a>

## Divergenza: `BASHSCRIPTS_GITIGNORE_WORKAROUND.md`

Fonte `wiki/integrations/_da-riconciliare/bashscripts-gitignore-workaround-2.divergenza.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/BASHSCRIPTS_GITIGNORE_WORKAROUND.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/bashscripts-gitignore-workaround-2.md`
- versione recuperata: `laravel/Modules/Notify/docs/bashscripts-gitignore-workaround-2.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../bmad/stories/5.39.wiki-integrations-ownership.story.md).


<a id="bashscripts-gitignore-workaround-3.divergenza-1ffb472d0b"></a>

## Divergenza: `bashscripts-gitignore-workaround.md`

Fonte `wiki/integrations/_da-riconciliare/bashscripts-gitignore-workaround-3.divergenza.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/bashscripts-gitignore-workaround.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/bashscripts-gitignore-workaround.md`
- versione recuperata: `laravel/Modules/Notify/docs/wiki/integrations/_da-riconciliare/bashscripts-gitignore-workaround.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../bmad/stories/5.39.wiki-integrations-ownership.story.md).


<a id="github-actions-status-2-c1d633d1b9"></a>

## GitHub Actions Status & Fixes

Fonte `wiki/integrations/_da-riconciliare/github-actions-status-2.md`

Testo uguale o quasi a [GitHub Actions Status & Fixes](../reference/raccolta-architettura.md#github-actions-status-3ecad04aa5). Originale: `git cat-file -p 2d69a89ec3dc8671b81b5f7a774d9f9d6d91addb`.

Righe presenti solo qui:


**Summary**

Analisi e fix delle GitHub Actions del repository <nome repository>.
Analisi e fix delle GitHub Actions del repository <nome repitory>.


<a id="github-sync-rule-2-37bf2643f5"></a>

## 🔄 Sync .github with bashscripts/ai/.github

Fonte `wiki/integrations/_da-riconciliare/github-sync-rule-2.md`

Testo uguale o quasi a [🔄 Sync .github with bashscripts/ai/.github](#github-sync-rule-2-5047527a3e), [SuperMemory - AI Memory Infrastructure](agenti-ai.md#supermemory-quickstart-2-1fe43301b4). Originale: `git cat-file -p 438662d51cdff800f84e2e62d00f43ee5e7981c2`.

Righe presenti solo qui:


**Always Sync**

| `../../../../../Geo/docs/root-md-files/security-2.md` | `bashscripts/ai/.github/` | Security policy |


<a id="index-conflict-2.divergenza-7f7331edda"></a>

## Divergenza: `index-conflict.md`

Fonte `wiki/integrations/_da-riconciliare/index-conflict-2.divergenza.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/index-conflict.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/index-conflict.md`
- versione recuperata: `laravel/Modules/Notify/docs/wiki/integrations/_da-riconciliare/index-conflict.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../bmad/stories/5.39.wiki-integrations-ownership.story.md).


<a id="merge-conflicts-list-2.divergenza-27f9f55618"></a>

## Divergenza: `merge-conflicts-list.md`

Fonte `wiki/integrations/_da-riconciliare/merge-conflicts-list-2.divergenza.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/merge-conflicts-list.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/merge-conflicts-list.md`
- versione recuperata: `laravel/Modules/Notify/docs/wiki/integrations/_da-riconciliare/merge-conflicts-list.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../bmad/stories/5.39.wiki-integrations-ownership.story.md).


<a id="multi-org-sync-laraxot-provtv-2.divergenza-851ea65fcf"></a>

## Divergenza: `multi-org-sync-laraxot-provtv.md`

Fonte `wiki/integrations/_da-riconciliare/multi-org-sync-laraxot-provtv-2.divergenza.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/multi-org-sync-laraxot-provtv.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/multi-org-sync-laraxot-provtv.md`
- versione recuperata: `laravel/Modules/Notify/docs/wiki/integrations/_da-riconciliare/multi-org-sync-laraxot-provtv.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../bmad/stories/5.39.wiki-integrations-ownership.story.md).


<a id="sync-remote-repo-test-plan-3-ce3faa4178"></a>

## Sync Remote Repo - Test Plan

Fonte `wiki/integrations/_da-riconciliare/sync-remote-repo-test-plan-3.md`

Testo uguale o quasi a [Sync Remote Repo - Test Plan](../reference/raccolta-interfaccia.md#sync-remote-repo-test-plan-8aa6f8c6d5). Originale: `git cat-file -p 6f52fee8d3eb6efbf09f96cc44319ba27ffafdb0`.


<a id="sync-remote-repo-test-plan-2.divergenza-e0494d6e44"></a>

## Divergenza: `SYNC_REMOTE_REPO_TEST_PLAN.md`

Fonte `wiki/integrations/_da-riconciliare/sync-remote-repo-test-plan-2.divergenza.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/SYNC_REMOTE_REPO_TEST_PLAN.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/sync-remote-repo-test-plan-3.md`
- versione recuperata: `laravel/Modules/Notify/docs/sync-remote-repo-test-plan-3.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../bmad/stories/5.39.wiki-integrations-ownership.story.md).
