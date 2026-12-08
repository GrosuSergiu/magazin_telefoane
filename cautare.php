<?php function cauta(array $catalog, string $text): array { return array_filter($catalog, fn($model) => stripos($model, $text) !== false, ARRAY_FILTER_USE_KEY); }
