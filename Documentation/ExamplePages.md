# Example page tree

Readable plan of the page tree in `Initialisation/data.xml`. The XML is an export of the
core module *Import/Export* and is hard to review; this file says what it should contain.

**Workflow:** build or change the pages in a local TYPO3 (DDEV) with the site set active,
export the page "Cozy Backend" with all subpages (context menu of the page in the page tree,
*More options > Export*, include files), save it as `Initialisation/data.xml` (files go to
`Initialisation/data.xml.files/`) and update this plan.

Every page has a text element **"So ist es gebaut"** as its first element. It replaces the
slide for this example: what you see, which mechanism, which file. The texts below are
drafts for these elements.

---

## Cozy Backend (root page)

- Layout: *Default*. Site root.
- Elements: text "Rundgang" with the list of subpages and one sentence per page.

> Cozy Backend zeigt, wie viel sich im TYPO3-Backend nur mit Core-Konfiguration erreichen
> lässt: TSconfig, TCA, Site Sets, Fluid. Jede Unterseite ist ein Beispiel – erst das
> Ergebnis im Backend, dann die Datei dahinter.

## Formulare

- Elements: one *Text & Media* element "Bearbeite mich".

> **Was du siehst:** Öffne das Element. Bildbreite, Bildhöhe, Start/Stopp und mehrere
> Felder unter *Erscheinungsbild* fehlen, Labels sind umbenannt – manche nur für *Text & Media*.
> Lege ein neues Element an: Überschrift und Text sind schon gefüllt.
> **So ist es gebaut:** Page TSconfig `TCEFORM` und `TCAdefaults`; die vorausgefüllte
> Überschrift kommt aus einer Site-Einstellung.
> **Dateien:** `Configuration/TsConfig/Page/TCEFORM.tsconfig`, `Configuration/TsConfig/Page/TCAdefaults.tsconfig`

## Neues Inhaltselement

- Elements: only the explanation.

> **Was du siehst:** Klicke auf „+ Inhalt“. Der Reiter *Cozy Backend* bietet „Text links Bild
> rechts“ – ein *Text & Images*-Element mit fertigem Layout – und die *Element Liste* mit
> voreingestellter Sortierung.
> **So ist es gebaut:** `mod.wizards.newContentElement` mit `tt_content_defValues`.
> **Dateien:** `Configuration/TsConfig/Page/Mod/Wizard/`

## Layout-Varianten

- Elements: three *Text & Media* elements with image, header link and subheader,
  layouts "Tolles Layout", "Super Layout", "Ganz anderes Layout".

> **Was du siehst:** Dreimal dasselbe Element, dreimal anderes Markup – nur das Feld *Layout*
> unterscheidet sich.
> **So ist es gebaut:** `TCEFORM.tt_content.layout.addItems` für die Auswahl, ein TypoScript-`CASE`
> auf `layout` für das Template. Kein neues Inhaltselement nötig.
> **Dateien:** `Configuration/TypoScript/Setup/CaseElement.typoscript`, `Resources/Private/Templates/Shorthand/`

## Zwei Textblöcke

- Elements: one "Element mit zwei Textblöcken" with text in both columns.

> **Was du siehst:** Zwei Rich-Text-Felder nebeneinander in einem Element.
> **So ist es gebaut:** Ein Inhaltselement nur mit TCA und Fluid, ohne Extbase:
> `addRecordType()` mit `columnsOverrides` für den RTE.
> **Dateien:** `Configuration/TCA/Overrides/220-tt_content-content-type-doubletext.php`,
> `Resources/Private/Templates/DoubleText.fluid.html`

## Slider

- Page property *Backend Layout*: *Sidebar*. Elements: one *Slider* with three images in the
  column *Header*; content in *Sidebar* and *Main*.

> **Was du siehst:** In der Spalte *Header* lässt sich nur ein Slider anlegen.
> **So ist es gebaut:** `allowedContentTypes` im Backend-Layout; das Layout *Sidebar* sehen nur
> Mitglieder der Backend-Gruppe mit der uid 1.
> **Dateien:** `Configuration/TsConfig/Page/Mod/WebLayout/`, Components `molecules.slider`, `atoms.slide`

## Element Liste

- Elements: plugin *Element Liste* and content element *Element Liste (dataProcessing)*, both
  with sorting "Titel" and page "Layout-Varianten" (enough elements for the pagination with 3 per page).

> **Was du siehst:** Zweimal dieselbe Liste mit Seitenumschaltung – einmal als Plugin, einmal als
> einfaches Inhaltselement. Die FlexForm ist identisch.
> **So ist es gebaut:** Links der klassische Weg: ein `USER`-Objekt ruft PHP auf, das die FlexForm liest,
> die Datenbank abfragt und rendert. Rechts TYPO3 14: nur TypoScript mit den Core-Processors
> `database-query` und `record-transformation`. Nur die Pagination braucht eine kleine Klasse – der
> Core hat sie als `SlidingWindowPagination`, aber nicht als Processor.
> **Dateien:** `Classes/UserFunc/ElementListUserFunc.php`, `Configuration/TypoScript/Setup/Contentelements.typoscript`,
> `Classes/DataProcessing/PaginationProcessor.php`, `Classes/Pagination/ContentElementPagination.php`

## Seiteneigenschaften

- Page properties filled: title, navigation title, subtitle, SEO title, description, Open Graph
  title/description/image, Twitter image, media.

> **Was du siehst:** Im Layout-Modul stehen über den Inhalten Karten mit Titel, SEO-Daten und
> Bildern. Die Stift-Buttons öffnen nur die passenden Felder im Kontext-Editor.
> **So ist es gebaut:** PSR-14-Event `ModifyPageLayoutContentEvent`; die Buttons nutzen den
> Core-ViewHelper `<be:link.editRecord contextual="true">` (seit TYPO3 14.3.6).
> **Dateien:** `Classes/EventListener/PageModulePreviewEventListener.php`, `Classes/Renderer/PagePropertiesRenderer.php`

## Vorschau

- Elements: one *Text* element.

> **Was du siehst:** Das Text-Element hat im Layout-Modul eine eigene Vorschau mit einem
> Debug-Dump aller verfügbaren Variablen.
> **So ist es gebaut:** Template-Override für das Backend per Page TSconfig `templates`.
> **Dateien:** `Configuration/TsConfig/Page/templates.tsconfig`,
> `Resources/Private/Backend/Partials/PageLayout/Record/text/Preview.fluid.html`

## Custom Type

- Page type: *Custom Type* (doktype 51).

> **Was du siehst:** Eigener Seitentyp mit eigenem Icon, auch im Drag-Bereich über dem Seitenbaum.
> **So ist es gebaut:** PHP-Enum, TCA, Icon-Registrierung und ein PSR-14-Listener, der den Typ
> per User TSconfig in den Drag-Bereich bringt.
> **Dateien:** `Classes/Enum/Doktype.php`, `Configuration/TCA/Overrides/pages.php`,
> `Classes/EventListener/BeforeLoadedUserTsConfigEventListener.php`

## Components

- Elements: buttons in all variants, e.g. a *Text & Media* element per variant or one page
  template section that renders them (decide when building).

> **Was du siehst:** Buttons, Karten, Überschriften – die Primärfarbe kommt aus den Design-Tokens.
> **So ist es gebaut:** Fluid Components per Konfiguration registriert (TYPO3 14.1), Tokens aus
> dem Figma-Export über das `ProvideStaticVariablesToComponentEvent`.
> **Dateien:** `Configuration/Fluid/ComponentCollections.php`, `Resources/Private/Components/`,
> `Resources/Private/DesignTokens/designTokens.json`

## Backend-Rundgang

- Elements: only the explanation – these examples have no page of their own.

> - **Login:** Logo, Hintergrund, Farbe, Fußnote – `ext_localconf.php`
> - **Seitenbaum:** Seiten-IDs und farbige Labels – User TSconfig `options`
> - **Info-Modul:** eigene Feldgruppen in der Seitenbaum-Übersicht – `mod.web_info.fieldDefinitions`
> - **Records-Modul:** Website-Benutzer und -Gruppen lassen sich nicht anlegen – `mod.web_list.deniedNewTables`
> - **Papierkorb:** zwei Einträge pro Seite, endgültiges Löschen erlaubt – User TSconfig `mod.recycler`
> - **Sites-Modul:** Site-Einstellungen der Kategorie *Cozy Backend*, Zusatzfeld im Reiter *Extended*
> - **Favicons:** Site-Einstellung *Favicon folder*, z. B. `FAL:1:/favicons/`
