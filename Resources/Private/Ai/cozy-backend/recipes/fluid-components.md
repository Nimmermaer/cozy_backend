---
id: fluid-components
title: Reusable markup with Fluid components and design tokens
editor_need: "Indirect: consistent output across elements without duplicating markup."
mechanism: fluid
typo3: [13, 14]
version_notes: "Components need Fluid >= 4.3. TYPO3 v13: register an own ComponentCollection class (AbstractComponentCollection). TYPO3 v14.1: register collections in Configuration/Fluid/ComponentCollections.php without a class (Feature #108508); if a namespace is defined both ways, v14 uses the configuration and ignores the class. Variables via ProvideStaticVariablesToComponentEvent. v14.2 adds XSD autocompletion for configured collections (Feature #109114)."
examples:
  - Configuration/Fluid/ComponentCollections.php
  - Classes/EventListener/DesignTokensComponentListener.php
  - Configuration/Fluid/Namespaces.php
  - Resources/Private/Components/Atoms/Button/Button.fluid.html
  - Resources/Private/PageView/Pages/Sidebar.fluid.html
  - Resources/Private/DesignTokens/designTokens.json
anti_pattern: "Copy-pasted partials with dozens of arguments; custom ViewHelper classes for pure markup."
---
## Solution
- Component templates with `<f:argument>` and `<f:slot>`; one folder per component.
- `Configuration/Fluid/ComponentCollections.php` maps a namespace to the folder (v14.1+; v13: a class extending `AbstractComponentCollection`); register the namespace globally in `Configuration/Fluid/Namespaces.php` (no `xmlns` per template needed).
- Additional variables (e.g. design tokens) via a listener on `ProvideStaticVariablesToComponentEvent` (v13: `getAdditionalVariables()`).
- Design tokens as JSON → SCSS (Style Dictionary) and → component variables, one source.

## Pitfalls
- A wrong `xmlns:<prefix>="…"` in a template overrides the global namespace and breaks all component calls with that prefix.
- Declare every argument with `<f:argument>`; avoid `additionalArgumentsAllowed` set to true everywhere.
- The static-variables event runs on every component render: load the token JSON once (cache in the listener), not per call.
- Static variables must not depend on the request or site; use `RenderComponentEvent` for runtime values. Do not rely on `$GLOBALS['TYPO3_REQUEST']` being set (CLI, cache warmup).

## References
- https://docs.typo3.org/permalink/fluid:components
- https://docs.typo3.org/c/typo3/cms-core/main/en-us/Changelog/14.1/Feature-108508-FluidComponentsIntegration.html
