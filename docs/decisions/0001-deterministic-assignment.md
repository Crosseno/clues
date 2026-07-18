# ADR 0001: Deterministic post-placement assignment

Status: accepted.

Clue selection occurs after a crossword has been generated. It must not add catalog or rich-text reads to backtracking. Entries are ordered by placement signature, answer key, then original index. Candidates are scored with integers. Equal scores use `SHA-256(algorithm ID, seed, canonical constraints, answer key, clue ID)` ordering and clue ID as the final tie-break.

This provides stable behavior without PHP ambient randomness. Algorithm identifiers are serialized so a future ordering change can use a new version rather than silently changing existing output.
