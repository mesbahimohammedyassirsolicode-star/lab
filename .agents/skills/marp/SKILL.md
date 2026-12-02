---
name: marp
description: "Write, structure, and correct Markdown Marp presentations with readable slides and valid frontmatter."
---

# Marp Presentations

Use this skill to create or edit a Marp presentation file (`.md`).

## Structure

- Start with valid YAML frontmatter containing `marp: true`, a theme, pagination, and the `16:9` format.
- Separate each slide with `---`.
- Use the visual style below for presentations unless the user supplies a different reference style.
- On the title slide, use the OFPPT and Solicode logos when their image files are available in the workspace. Resolve image paths relative to the presentation file; do not copy or move shared logo assets.
- For a lab, follow this order:
  1. Lab title, then the student `Mohammed Yassir Mesbahi` and the supervisor `ES-SARRAJ Fouad`.
  2. Presentation plan.
  3. Introduction and technical stack.
  4. Definitions of key concepts.
  5. Real problem provided by the student.
  6. Solution and demonstrations; add practical slides if needed.
- For a lab plan, use the sections: Introduction & Technical Stack, Definitions, Problem, Solution. In French: Introduction et stack technique, Définitions, Problème, Solution.
- Do not add a conclusion or acknowledgments; end with the solution or deliverable.

## Accuracy and content

- **Pitch et Notes en Commentaires :** Chaque slide doit inclure le pitch de la présentation en exactement 3 phrases simples ainsi que les notes de l'orateur (exactement 3 phrases simples en français A1), tous deux formatés **en commentaires HTML (`<!-- ... -->`)** à l'intérieur de chaque slide et jamais en texte visible.
- Identify the student as `Mohammed Yassir Mesbahi` and the supervisor as `ES-SARRAJ Fouad` on the title slide. Never leave a `[Name]` placeholder for them.
- Do not invent the student's problem or solution. Ask for this information before drafting the corresponding slides; if unavailable, leave explicit placeholders to be completed.
- For a technical lab, include a Quick Start and a working Hello World example. Declare the language for each code block and verify that the commands and examples match the real environment.
- Clearly explain technical terms; do not assume the audience already knows them.

## Readability

- Maintain a consistent visual hierarchy, sufficient contrast, and an appropriate amount of text on each slide.
- Use a title slide with `<!-- _class: title -->`. Use `<!-- _class: dark -->` for selected emphasis slides and keep the other slides light.
- Declare the language for code blocks (`bash`, `php`, `html`, etc.) and align Markdown table columns explicitly.

## Default visual style

Put this style block in the YAML frontmatter. Use the `title` class on the cover and the `dark` class only where it improves contrast and emphasis.

```yaml
style: |
  @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Space+Grotesk:wght@500;600;700&display=swap');
  :root { --ink: #10243e; --blue: #0866c6; --aqua: #00a9b7; --lime: #c8e93a; --paper: #f6f9fc; --muted: #64748b; }
  section { font-family: 'DM Sans', Arial, sans-serif; color: var(--ink); background: var(--paper); padding: 54px 70px 50px; font-size: 24px; line-height: 1.35; }
  h1, h2, h3 { font-family: 'Space Grotesk', Arial, sans-serif; color: var(--ink); }
  h1 { font-size: 54px; letter-spacing: -1.8px; margin: 0 0 12px; }
  h2 { font-size: 36px; letter-spacing: -1px; margin: 0 0 25px; }
  h3 { font-size: 23px; margin: 0 0 9px; color: var(--blue); }
  h2::after { content: ''; display: block; width: 56px; height: 5px; margin-top: 11px; background: var(--lime); border-radius: 4px; }
  p, li { font-size: 23px; }
  ul { padding-left: 1.15em; }
  li { margin: 9px 0; }
  strong { color: var(--blue); }
  table { width: 100%; border-collapse: separate; border-spacing: 0; overflow: hidden; border-radius: 12px; font-size: 20px; }
  th { background: var(--blue); color: white; padding: 12px 16px; text-align: left; }
  td { padding: 13px 16px; background: white; border-bottom: 2px solid var(--paper); }
  tr:last-child td { border-bottom: 0; }
  code { font-size: 17px; }
  a { color: var(--blue); }
  section::after { color: var(--blue); font-weight: 700; }
  section.title { color: white; background: linear-gradient(125deg, #06264a 0%, #0866c6 62%, #00a9b7 100%); }
  section.title h1, section.title h2, section.title strong { color: white; }
  section.title h2::after { background: var(--lime); }
  section.title::before { content: ''; position: absolute; width: 520px; height: 520px; border: 70px solid rgba(200,233,58,.22); border-radius: 50%; right: -210px; top: -260px; }
  section.dark { color: #eef7ff; background: #10243e; }
  section.dark h1, section.dark h2, section.dark h3, section.dark strong { color: white; }
  section.dark h2::after { background: var(--lime); }
  section.dark td { color: var(--ink); }
  .logos { position: absolute; top: 44px; right: 65px; display: flex; gap: 18px; align-items: center; }
  .logos img { height: 46px; max-width: 130px; object-fit: contain; }
```

Add the logo element to the title slide when both logo files are available, adjusting paths relative to the presentation file:

```html
<div class="logos"><img src="PATH_TO_OFPPT_LOGO" alt="Logo OFPPT"><img src="PATH_TO_SOLICODE_LOGO" alt="Logo Solicode"></div>
```