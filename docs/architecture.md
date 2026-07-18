# Architecture

The model layer owns immutable clue IDs, text, type, language, sense, and difficulty. Provider contracts are storage-neutral and expose only bounded `ClueQuery` objects. An in-memory catalog is the reference implementation.

Validation is split between candidate validators and set validation. Candidate validators receive explicit language, sense, length, difficulty, and leakage policies. Language-specific normalization and lexical relations are injected through lexicon contracts; no language package dependency points back from this package. Set validation owns duplicate detection, coverage, and mean-difficulty balance.

Selection is independent of validation. A scorer returns fixed-point integer scores. The deterministic selector orders by score, a SHA-256 seed tie key, and clue ID. The assigner visits entries in placement/key order, queries and validates outside crossword search, excludes already-used IDs and exact text, selects a clue, then restores entry-index ordering in `ClueSet`.

Canonical JSON snapshots use `crosseno-clue-set-v1`. Text remains plain data and is escaped only by the consuming renderer.
