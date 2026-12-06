# Cozy Backend (EXT:cozy_backend)

[![TYPO3 14](https://img.shields.io/badge/TYPO3-14-orange.svg)](https://get.typo3.org/version/14)
[![PHP 8.2+](https://img.shields.io/badge/PHP-8.2%2B-blue.svg)](https://www.php.net/supported-versions.php)

## Overview

**Cozy Backend** is a development-focused TYPO3 extension designed to demonstrate modern configuration techniques and advanced features in **TYPO3 v14**. It serves as a comprehensive playground for developers to explore the latest TYPO3 backend customization options, PHP 8 attributes, and modern architectural patterns.

> [!IMPORTANT]
> This extension is intended for educational and development purposes. It is not meant for production use.

Install it only as a development dependency:

```bash
composer req mblunck/cozy-backend --dev
```

---

## Key Features

### 1. Modern Configuration via SiteSets
Introduced in TYPO3 v13.1, **SiteSets** allow for a cleaner, more modular configuration:
- Centralized setup and reusable configuration.
- Simplified management of PageTS, UserTS, and TypoScript.
- Better separation of concerns in global project architecture.
- Route enhancers shipped with the set in `route-enhancers.yaml` (TYPO3 14.1+), merged into every site that depends on it.

### 2. TypoScript `PAGEVIEW` Syntax
Demonstrates the modern way of page rendering:
- Usage of the new `PAGEVIEW` content object.
- Clean and readable TypoScript configuration.
- Modular setup ready for modern TYPO3 projects.

### 3. Advanced Backend Customization
Shows how to tailor the TYPO3 Backend without relying on outdated patterns:
- **Backend UI:** Custom color schemes, logos, and login screen adjustments.
- **EventListeners:** Extending the PageLayout and other core components using the PSR-14 Event API (no XCLASS required).
- **PageTS/UserTS:** Pre-filling content elements and streamlining editor workflows.

### 4. Lightweight Content Elements
Modern content element development without Extbase:
- TCA-only content elements.
- Pure Fluid-based rendering for maximum performance.
- Use of DataProcessors for flexible data preparation.


### 5. Favicons maintainable in the backend
Favicons are rendered by a readable Fluid template (`Resources/Private/PageView/Head/Favicons.fluid.html`),
included as `FLUIDTEMPLATE` in `page.headerData`:
- The folder comes from the site setting `page.favicons.path`, which admins and integrators change in the backend (Site Settings).
- Default: the versioned icons in `EXT:cozy_backend/Resources/Public/Icons/`.
- Custom icons: upload them with the same file names and set e.g. `FAL:1:/favicons/` – since TYPO3 14, `f:uri.resource` resolves `FAL:` identifiers.
- The web manifest lists its icons from the same folder; no static routes are needed.

### 6. AI support: core-first recipes and a Claude skill
AI assistants tend to build new content elements, Extbase plugins or XCLASSes for editor wishes that
TYPO3 already solves with configuration. This extension ships its examples as **machine-readable recipes**
plus a **Claude skill** that makes the assistant check the core solution first.

```
Resources/Private/Ai/cozy-backend/
  SKILL.md                  # workflow, priorities, anti-patterns
  recipes/_decision-tree.md # editor need -> recipe
  recipes/*.md              # one recipe per pattern, with frontmatter and example paths
```

Use the skill in a project (Claude Code):

```
mkdir -p .claude/skills
ln -s ../../vendor/mblunck/cozy-backend/Resources/Private/Ai/cozy-backend .claude/skills/cozy-backend
```

Validate the recipes (frontmatter, ids, example paths; also runs in CI):

```
php Build/Scripts/validate-recipes.php
```

**MCP:** there is no own MCP server. [hn/typo3-mcp-server](https://github.com/hauptsacheNet/typo3-mcp-server)
lets an AI edit content in workspaces with the rights of a backend user and respects TCEFORM, item lists,
TCAdefaults and permissions – a clean editor backend is also a clean AI interface (recipe `ai-ready-backend`).
If it is installed and TYPO3 runs in **Development** context, cozy_backend adds two read-only developer
tools (registered in `Configuration/Services.php`):

| Tool | Purpose |
|---|---|
| `GetBackendRecipe(id?)` | Decision tree and core-first recipes from this extension |
| `GetPageTsConfig(pageId, path?)` | Effective page TSconfig of a page (admins only) |

```
vendor/bin/typo3 mcp:test GetBackendRecipe '{"id":"tceform-hide-rename"}'
vendor/bin/typo3 mcp:test GetPageTsConfig '{"pageId":1,"path":"TCEFORM.tt_content"}'
```

[stefanfroemken/changelog-mcp](https://github.com/froemken/changelog-mcp) searches the TYPO3 core
changelogs (`search_changelogs`); the skill uses it, if available, to verify the version notes of the recipes.

## Technical Highlights

- **PHP 8.2+** features (Attributes, Arrow Functions, etc.).
- **TYPO3 v14** Core APIs (SiteSets, Event API).
- **Vite** integration for modern frontend asset handling.

---

## Versioning

Releases follow `MAJOR.MINOR.PATCH`, adapted to an educational extension:

| Part  | Raised when | Example |
|-------|-------------|---------|
| MAJOR | a new TYPO3 LTS is supported. MAJOR always equals the TYPO3 major version. | `14.0.0` for TYPO3 14 |
| MINOR | a new example is added, or an existing example gains a new function | a hook example is rewritten as a PSR-14 event listener |
| PATCH | an example is fixed without changing what it shows; documentation and dependency constraints | a broken TypoScript path is corrected |

Because MAJOR is bound to TYPO3, an example can change or be removed in a MINOR release.
Pin the version you saw in a talk (`composer req mblunck/cozy-backend:~14.1.0 --dev`) if you want to follow along exactly.

Releases are created with the GitHub workflow *Release* (`patch` or `minor`); it raises the version, tags it and publishes the release notes.

---

## Installation

```bash
composer req mblunck/cozy-backend --dev
```

Once installed, include the **Cozy Backend** SiteSet in your site configuration to activate the examples.

---

## License

This project is licensed under the GPL-2.0-or-later (see `composer.json`).
