# Repository guidance

- Keep clue contracts storage-neutral and renderer-neutral.
- Assign clues only after crossword placement; never load clue text in the generator search loop.
- Keep normalization, roots, equivalence, and language matching injected from `crosseno/lexicon`.
- Make missing services, missing senses, matching boundaries, and limits explicit policies.
- Preserve deterministic ordering with clue ID as the final tie-break.
- Run `composer check` before handoff.
