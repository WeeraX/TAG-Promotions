# TAG Promotions System Architecture

## Purpose

This repository is the central technical documentation and reference hub for the
TAG Promotions platform. It contains captured implementation artefacts from the
live WordPress systems so that the architecture can be understood, maintained,
and troubleshot without relying on undocumented knowledge.

The repository is documentation-first. The PHP snippets, Elementor exports,
WordPress data exports, screenshots, and other artefacts are evidence used to
document the live implementation; this repository is not presented as a complete
deployable copy of every website.

The platform consists of two independent systems that work together:

- **Tours Group** is the central Campaign platform.

- **Brand Sites** (Paradise Jet Boating, Aquaduck, Southern Cross Tours, Quack'R'Duck, Paradise Waterbikes, etc.) are independent Promotion platforms.

Paradise Jet Boating is included in this repository as the reference implementation because all brand websites follow the same promotion architecture.

The other brand sites share the same core Promotion system, snippet architecture,
and Elementor template architecture. Paradise Jet Boating is the reference for
understanding that shared implementation. Each child site still owns its own
Promotions, products, brand content, and live WordPress records, so its WordPress
export data may differ. Content data from Paradise Jet Boating must not be assumed
to be identical on another child site.

Each child site also has its own site-level design-system deployment. Related
patterns or shared origins do not make the Tours Group parent design system a
child-site dependency.

---

# System Overview

                 Tours Group

             (Campaign Platform)

                     │

             Requests Promotion API

                     │

      ┌──────────────┼──────────────┐

      │              │              │

 Paradise JB     Aquaduck       SCT ...

 (Promotion)    (Promotion)   (Promotion)

Brand Sites create and manage promotions.

Tours Group creates and manages campaigns.

A campaign can display promotions from one or many participating brand sites.

---

# Tours Group

Tours Group is responsible for:

- Campaign CPT

- Campaign landing pages

- Campaign modules

- Campaign API logic

- Requesting promotion data from brand sites

- Mapping promotion data into campaigns

- Displaying campaigns to customers

Tours Group does **not** own or manage promotion content.

It only consumes promotion data exposed by the brand sites.

---

# Brand Sites

Each brand website owns and manages its own promotions.

Examples include:

- Paradise Jet Boating

- Aquaduck

- Southern Cross Tours

- Quack'R'Duck

- Paradise Waterbikes

Each brand site contains its own:

- Promotion CPT

- Promotion landing pages

- Promotion modules

- Promotion API

- Elementor templates

- Supporting snippets

Each brand is completely independent.

No brand site communicates directly with another brand site.

---

# Communication

Brand sites never send or push promotion data.

Each brand site simply exposes a public Promotion API.

Tours Group acts as the client.

When a campaign is viewed, Tours Group requests promotion data from each participating brand site, receives the response, maps the returned data, and displays it within the campaign.

---

# Data Flow

Brand Site

↓

Create Promotion

↓

Publish Promotion

↓

Promotion API waits for requests

↓

Tours Group requests promotion data

↓

Brand Site returns active promotions

↓

Tours Group maps the response

↓

Campaign pages are generated

---

# Repository Structure

This repository is organised by **system**, not by programming language or file type.

Each top-level folder represents one independent system.

Cursor should understand each system independently before documenting how they communicate together.

## Current Repository Map

- `01-Docs` — the maintained, human-readable documentation library.
- `02-Prompts` — instructions for assistants contributing documentation.
- `03-Shared` — references and assets that genuinely apply across systems.
- `04-Tours-Group` — captured parent-site implementation artefacts, including
  Campaign CPT and modules, reusable Tours Group brand components, the Tours Group
  design system, an Elementor template location, and a WordPress data export.
- `05-Brand-Sites/05A-shared` — implementation material shared by child brand
  sites.
- `05-Brand-Sites/Paradise-Jet-Boating` — the reference child-site
  implementation, including the Promotion CPT, Promotion API, promotion modules,
  an Elementor template location, and a WordPress data export.

Folders containing only `.gitkeep` are placeholders for documentation or
artefacts that have not yet been captured. Elementor JSON exports are stored as
minified single-line files, so line counts alone must not be used to decide
whether an export is empty.

## Source-of-Truth Boundaries

- The live WordPress sites remain the operational systems.
- Files in `04-Tours-Group` describe the parent site only unless explicitly
  identified as shared.
- The design system under `04-Tours-Group` belongs to the Tours Group parent site.
  Reuse within Tours Group does not make it shared with child brand sites; child
  sites have their own site-level design systems.
- Files in `05-Brand-Sites/Paradise-Jet-Boating` describe the reference child
  site. Shared behaviour on other child sites must be confirmed from their live
  configuration or exports.
- Documentation must distinguish verified behaviour, inferred behaviour, and
  missing evidence.
- Existing filenames may use legacy or inconsistent terminology. Documentation
  should explain those names without assuming that they change component
  ownership.

---

# Documentation Goal

When analysing this project:

1. Understand each system independently.

2. Document each system before documenting how they interact.

3. Identify how the Promotion API connects the systems.

4. Explain the responsibility of every component.

5. Explain how Campaigns and Promotions relate to each other.

6. Explain the data flow from Brand Site to Tours Group.

7. Never assume a file belongs to both systems unless it is explicitly shared.

8. Do not restructure or rename the project while documenting it.

9. Make troubleshooting practical: record dependencies, data contracts, failure
   points, verification steps, and recovery guidance when the available evidence
   supports them.

10. Update this hub when the live implementation changes so it remains useful
    during incidents and future development.
