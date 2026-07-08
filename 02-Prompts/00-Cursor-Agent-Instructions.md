# Cursor Instructions

Before analysing any code, read
[`01-Docs/Architecture/01-System-Overview.md`](../01-Docs/Architecture/01-System-Overview.md)
to understand how this project is organised.

This repository exists to build and maintain complete technical documentation for the TAG Promotions platform.

Your primary objective is to document the existing system—not redesign, refactor, rename, or restructure it. Treat implementation files and exports as captured evidence from the live systems, not automatically as a complete deployable source tree.

When analysing the repository:

1. Read the architecture documentation first.

2. Understand each system independently before documenting how they interact.

3. Follow the existing project structure and terminology.

4. Explain how components work, how they relate to each other, and how data flows through the system.

5. Cross-reference snippets, Elementor templates, APIs, CPTs, CSS and JavaScript where appropriate.

6. Produce clear Markdown documentation inside the **01-Docs** folder.

7. Update existing documentation when it becomes outdated instead of creating duplicate documents.

8. If something is unclear, document the uncertainty rather than making assumptions.

9. For troubleshooting documentation, identify dependencies, likely failure
   points, verification steps, and recovery guidance only where supported by the
   available evidence.

10. Preserve legacy and inconsistent implementation names in references, while
    explaining the system responsibility they represent.

The documentation produced from this repository will become:

- The primary developer reference for future maintenance and feature development.

- The first internal reference during live-system investigation and incident
  recovery.

- Internal technical documentation for the Tours Group development team.

- The knowledge base used by Claude Business for understanding the platform, websites, architecture and implementation details.

The long-term goal is to create a complete, accurate and maintainable documentation library that allows any future developer or AI assistant to understand and work on the TAG Promotions platform with minimal onboarding.
