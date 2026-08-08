# Lexical catalog clue provider

`LexicalCatalogClueProvider` implements `AnswerClueProviderInterface` over `LexicalClueCatalogInterface`; it has no SQLite dependency. Ordinary queries identify a sense. The answer-aware method is used only after crossword placement to resolve an answer that has zero or multiple candidate senses without loading clue text into generator search.

The provider creates a stable sense key with the supplied algorithm version, obtains the sense records, sorts by stable clue ID, applies the requested exact/basic-filtering/lookup language policy, maps supported lexical clue types explicitly to clue-domain types, applies the type filter, and stops at `ClueQuery::$maximumResults`.

Stable clue IDs, language, text, sense identity, and difficulty are preserved. A missing difficulty cannot be represented by the current clue domain and therefore raises `InvalidClueValue`. Invalid IDs/text and incompatible stable-key versions fail at their owning package boundary. Storage adapters own record integrity; this adapter owns no clue-selection or assignment policy.

Answer-aware queries load the bounded sense list from the lexical answer record, merge clues in stable clue-ID order, reject duplicate IDs across senses, and fail explicitly if the aggregate exceeds `ClueQuery::MAXIMUM_RESULTS`. The deterministic assigner validates and selects a concrete clue sense after placement.
