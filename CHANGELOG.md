# Changelog

## 0.1.3 - 2026-12-30

- Add `SuffixStemEquivalence` validation helper and unit tests.

## 0.1.2 - 2026-11-28

- Add `ValidationCode::CrossEntryLeakage` and shared `LeakageMatcher` supporting normalized tokens, lemmas, display text, and multi-word answer spans.
- Extend `ClueValidationContext`, `LeakageClueValidator`, `ClueSetValidationContext`, `StandardClueSetValidator`, and `DeterministicClueAssigner` to detect and avoid cross-entry clue leakage.

## 0.1.0 - Unreleased

- Add clue models, storage-neutral providers, selection and scoring contracts.
- Add explicit leakage, sense, language, length, difficulty, duplicate, and coverage validation.
- Add deterministic post-placement clue assignment and canonical clue-set snapshots.
- Add the deterministic storage-neutral lexical catalog clue provider.
- Resolve polysemous answers after placement through bounded answer-aware clue providers; version the deterministic assignment algorithm as v2.
