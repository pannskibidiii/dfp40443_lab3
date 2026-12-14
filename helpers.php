<?php
// Tukar aksara khas HTML kepada entiti selamat bagi mencegah XSS (Langkah 7)
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}