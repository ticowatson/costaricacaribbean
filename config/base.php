<?php
// config/base.php

$isLocal = (strpos($_SERVER['HTTP_HOST'] ?? '', 'localhost') !== false);

// Always absolute from domain root:
$BASE_PATH = $isLocal ? '/costaricacaribbean' : '';
// Local dev is in /costaricacaribbean
// Production is in site root
$BASE_URL = (strpos($_SERVER['HTTP_HOST'] ?? '', 'localhost') !== false) ? '/costaricacaribbean' : '';

if (!function_exists('normalize_search_query')) {
  function normalize_search_query(string $q): string {
    $q = trim(mb_strtolower($q, 'UTF-8'));

    // Remove accents (áéíóúñ -> aeioun)
    $q2 = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $q);
    if ($q2 !== false) $q = $q2;

    // Remove punctuation -> spaces
    $q = preg_replace('/[^a-z0-9\s]+/', ' ', $q);

    // Remove common stopwords (ES + EN)
    $stop = [
      'en','de','del','la','el','los','las','un','una','unos','unas','y','o','para','por','con','sin',
      'the','a','an','and','or','to','in','on','at','for','with','without','of'
    ];
    $q = preg_replace('/\b(' . implode('|', array_map('preg_quote', $stop)) . ')\b/u', ' ', $q);

    // Tiny synonym bridge
    $q = preg_replace('/\brestaurantes?\b/u', 'restaurant', $q);

    // Normalize spaces again
    $q = preg_replace('/\s+/', ' ', $q);
    return trim($q);
  }
}

if (!function_exists('normalize_like_query')) {
  // turns: "restaurant manzanillo seafood" -> "%restaurant%manzanillo%seafood%"
  function normalize_like_query(string $q): string {
    $q = trim($q);
    $q = preg_replace('/\s+/', ' ', $q);
    return '%' . str_replace(' ', '%', $q) . '%';
  }
}
