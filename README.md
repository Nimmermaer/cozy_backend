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

## Examples: implementation and result in the backend

Every example names **where you see it** in the backend and **how it is built**.
Module names follow TYPO3 14 (*Content > Layout* was *Web > Page*, *Content > Records* was *Web > List*).
Activate the **Cozy Backend** site set in your site first.

### Editing forms

**Fields hidden, renamed, options changed**
- *See it:* edit a *Text & Media* element: image width/height, start/stop and several appearance fields are gone, labels differ only for this type, the *Layout* select has new options.
- *Built with:* page TSconfig `TCEFORM` – `Configuration/TsConfig/Page/TCEFORM.tsconfig`. Labels are given both as plain strings and as `LLL:` references on purpose.

**Pre-filled fields**
- *See it:* create a new content element or page: header, bodytext, abstract, keywords and author already have values.
- *Built with:* page TSconfig `TCAdefaults` (`Configuration/TsConfig/Page/TCAdefaults.tsconfig`); the header and the abstract come from site settings and can be changed per site without code.

**Copying without "(copy)" and without hiding**
- *See it:* copy a page or a content element: the title stays unchanged and the copy stays visible.
- *Built with:* page TSconfig `TCEMAIN` – `Configuration/TsConfig/Page/TCEMAIN.tsconfig`.

### Content elements

**New content element wizard with presets**
- *See it:* *Content > Layout*, "+ Content": tab *Cozy Backend* with "Text links Bild rechts" (a *Text & Images* element with layout, image position and header already set) and *Element Liste* with a preset sorting.
- *Built with:* `mod.wizards.newContentElement` – `Configuration/TsConfig/Page/Mod/Wizard/`.

**Double text** – two rich text columns
- *See it:* content element *Element mit zwei Textblöcken*: two RTE fields side by side.
- *Built with:* TCA only, no Extbase: `addRecordType()` with `columnsOverrides` for the RTE (`Configuration/TCA/Overrides/220-tt_content-content-type-doubletext.php`), rendering via `lib.contentElement` and `Resources/Private/Templates/DoubleText.fluid.html`.

**Slider – only allowed in one column**
- *See it:* with the *Sidebar* backend layout, the header column accepts only *Slider* elements.
- *Built with:* `allowedContentTypes` in the backend layout (`Configuration/TsConfig/Page/Mod/WebLayout/BackendLayouts/Sidebar.tsconfig`), rendering with the Fluid components `molecules.slider` and `atoms.slide`.

**Element List – USER and dataProcessing side by side**
- *See it:* plugin *Element Liste* and content element *Element Liste (dataProcessing)* with the same FlexForm (sorting, page) and the same output: a list with a sliding-window pagination.
- *Built with:*
  - **USER (the classic way):** `Classes/UserFunc/ElementListUserFunc.php` reads the FlexForm through the Record API (the page field uses `relationship = manyToOne`), queries the database and renders a Fluid view itself.
  - **dataProcessing (TYPO3 14):** only TypoScript in `Configuration/TypoScript/Setup/Contentelements.typoscript` – the core processors `database-query` (FlexForm values via getText `flexform:`, sorting whitelisted with `CASE`) and `record-transformation`.
  - **Pagination – the part the core has no configuration for:** `Classes/DataProcessing/PaginationProcessor.php` (identifier `cozy-backend/pagination`) wraps the core `SlidingWindowPagination`; both variants share `Classes/Pagination/ContentElementPagination.php` and the component `molecules.pagination`.
  - The sorting options come from an items processor (`Classes/Processors/SortingItemsProcessor.php`).

**Layout variants without a new content element**
- *See it:* *Text & Media*, field *Layout*: "Tolles Layout", "Super Layout", "Ganz anderes Layout" render completely different markup.
- *Built with:* `TCEFORM.tt_content.layout.addItems` plus a TypoScript `CASE` on `layout` (`Configuration/TypoScript/Setup/CaseElement.typoscript`), templates in `Resources/Private/Templates/Shorthand/`.

### Layout module and page tree

**Backend layouts per user group**
- *See it:* page properties, *Backend Layout*: *Default* for everybody, *Sidebar* only for members of backend user group uid 1.
- *Built with:* backend layouts in page TSconfig with a condition – `Configuration/TsConfig/Page/Mod/WebLayout/BackendLayouts.tsconfig`.

**Page properties in the Layout module**
- *See it:* *Content > Layout*: cards with title, SEO data and images above the content; the buttons open only the matching fields in the contextual editor.
- *Built with:* PSR-14 `ModifyPageLayoutContentEvent` (`Classes/EventListener/PageModulePreviewEventListener.php`), `Classes/Renderer/PagePropertiesRenderer.php` and the core ViewHelper `<be:link.editRecord contextual="true">` (TYPO3 14.3.6+).

**Own preview for text elements**
- *See it:* a *Text* element in *Content > Layout* shows a custom preview with a debug dump of all available variables (intended, to show what a preview can use).
- *Built with:* backend template override via page TSconfig `templates` (`Configuration/TsConfig/Page/templates.tsconfig`) and `Resources/Private/Backend/Partials/PageLayout/Record/text/Preview.fluid.html`.

**Custom page type**
- *See it:* page tree: page type *Custom Type* (doktype 51) with its own icon, also in the drag area above the tree.
- *Built with:* a PHP enum (`Classes/Enum/Doktype.php`), TCA (`Configuration/TCA/Overrides/pages.php`), icon registration (`Configuration/Icons.php`) and a PSR-14 listener that adds the type to the drag area via user TSconfig (`Classes/EventListener/BeforeLoadedUserTsConfigEventListener.php`).

**Page tree and modules for users**
- *See it:* page ids next to the titles, coloured page labels, the *Reports* module is hidden.
- *Built with:* user TSconfig `options` – `Configuration/TsConfig/User/options.tsconfig`.

### Other modules

- **Info module:** own field sets "Custom Fields" and a translated one in the page tree overview – `mod.web_info.fieldDefinitions` (`Configuration/TsConfig/Page/Mod/WebInfo/Configuration.tsconfig`).
- **Records module:** website users and groups cannot be created – `mod.web_list.deniedNewTables` (`Configuration/TsConfig/Page/Mod/WebList/Configuration.tsconfig`).
- **Recycler:** two records per page, final deletion allowed – user TSconfig `mod.recycler` (`Configuration/TsConfig/User/Mod/Recycler/Configuration.tsconfig`).

### Branding

**Login screen and backend look**
- *See it:* login screen with own logo, background image, highlight colour and footnote; backend favicon; a different backend stylesheet in Development and Production context.
- *Built with:* extension configuration of `backend` and `BE.stylesheets` – `ext_localconf.php`, `Resources/Public/Backend/`.

### Site configuration

**Site settings instead of TypoScript constants**
- *See it:* *Sites* module, *Settings* of the site: category *Cozy Backend* with defaults for content, pages, web manifest and favicons.
- *Built with:* `Configuration/Sets/Default/settings.definitions.yaml`; values are used in TSconfig and TypoScript as `{$name}`.

**Extra field in the site configuration**
- *See it:* *Sites* module, edit the site: tab *Extended* with the field *Manifest description*.
- *Built with:* `Configuration/SiteConfiguration/Overrides/sites.php`. The field only shows how to extend the form; it is not used in the output.

**Route enhancers shipped with the set** (TYPO3 14.1+)
- *See it:* `/site.webmanifest` works on every site that uses the set, without an entry in the site's `config.yaml`.
- *Built with:* `Configuration/Sets/Default/route-enhancers.yaml`.

**Favicons maintainable in the backend**
- *See it:* change the site setting *Favicon folder* to e.g. `FAL:1:/favicons/` – favicons and web manifest icons come from fileadmin.
- *Built with:* a readable Fluid template (`Resources/Private/PageView/Head/Favicons.fluid.html`) included as `FLUIDTEMPLATE` in `page.headerData`; since TYPO3 14, `f:uri.resource` resolves `FAL:` identifiers.

### Frontend

**PAGEVIEW and Fluid components with design tokens**
- *See it:* the frontend of a page: navigation, content, buttons in the brand colour of the design tokens.
- *Built with:* `PAGEVIEW` (`Configuration/TypoScript/Setup/Page/view.typoscript`, `Resources/Private/PageView/`); components registered by configuration (`Configuration/Fluid/ComponentCollections.php`, TYPO3 14.1+) and used with the global prefix `cozybackend:`; design tokens from the Figma export (`Resources/Private/DesignTokens/designTokens.json`) via `Classes/EventListener/DesignTokensComponentListener.php`.

---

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

### Example page tree

The extension ships a page tree with one page per example (`Initialisation/data.xml`) and a
site configuration for it (`Initialisation/Site/cozy-backend/`). Every page starts with a text that
explains what you see and which file builds it. Import it once:

```bash
vendor/bin/typo3 extension:setup -e cozy_backend
```

If the pages do not appear (the automatic import is known to fail in some setups), import them directly:

```bash
vendor/bin/typo3 impexp:import EXT:cozy_backend/Initialisation/data.xml
```

Afterwards check `rootPageId` in `config/sites/cozy-backend/config.yaml`. The planned content of
every page is described in [Documentation/ExamplePages.md](Documentation/ExamplePages.md).

### Frontend assets: release vs. Git clone

The built CSS and JavaScript (`Resources/Public/Assets/`) are **not** part of the branches.
The release workflow builds them and adds them only to the tagged release commit.

| Source | Assets included | What to do |
|---|---|---|
| Composer (Packagist), from release 14.2.0 | yes | nothing |
| `git checkout <tag>`, from 14.2.0 | yes | nothing |
| Releases before 14.2.0 (incl. all 13.x releases) | **no** | build them yourself (see below) |
| `git clone` of `main` or `13.x` | **no** | build them yourself (see below) |
| Composer with a branch, e.g. `dev-main` | **no** | build them in `vendor/mblunck/cozy-backend` |

Without the build the frontend has no styling and no JavaScript; the backend examples work anyway.

Build the assets (Node.js 22):

```bash
npm ci
npm run build   # one-time build
npm run watch   # rebuild on changes while developing
```

The build also generates the SCSS variables from the design tokens
(`Resources/Private/DesignTokens/designTokens.json`, the Figma export).

---

## License

This project is licensed under the GPL-2.0-or-later (see `composer.json`).
