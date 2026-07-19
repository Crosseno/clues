# Lexical catalog clue provider

`LexicalCatalogClueProvider` implements `ClueProviderInterface` over `LexicalClueCatalogInterface`; it has no SQLite dependency. Queries must identify a sense because the catalog boundary is deliberately bounded rather than offering an unbounded all-clues scan.

The provider creates a stable sense key with the supplied algorithm version, obtains the sense records, sorts by stable clue ID, applies the requested exact/basic-filtering/lookup language policy, maps supported lexical clue types explicitly to clue-domain types, applies the type filter, and stops at `ClueQuery::$maximumResults`.

Stable clue IDs, language, text, sense identity, and difficulty are preserved. A missing difficulty cannot be represented by the current clue domain and therefore raises `InvalidClueValue`. Invalid IDs/text and incompatible stable-key versions fail at their owning package boundary. Storage adapters own record integrity; this adapter owns no clue-selection or assignment policy.
