<?php

if (! function_exists('initials')) {
    /** Ambil maksimal 2 huruf awal dari sebuah nama, mis. "PT Nusantara Digital" -> "ND". */
    function initials(?string $name): string
    {
        $words = preg_split('/\s+/', trim((string) $name)) ?: [];
        // Abaikan awalan badan usaha agar inisial lebih bermakna
        $words = array_values(array_filter($words, fn ($w) => ! in_array(strtoupper($w), ['PT', 'CV', 'TBK', 'PT.', 'CV.'], true)));

        $letters = array_map(fn ($w) => mb_substr($w, 0, 1), array_slice($words, 0, 2));

        return mb_strtoupper(implode('', $letters)) ?: '?';
    }
}
