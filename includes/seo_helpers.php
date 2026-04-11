<?php
// Canonical helper (non-www, https)
function cv_canonical(string $path): string {
  $host = 'costaricacaribbean.com';
  $path = '/' . ltrim($path, '/');
  return "https://{$host}{$path}";
}

// Make absolute URL for OG images and any paths
function cv_absolute(string $pathOrUrl): string {
  if (preg_match('~^https?://~i', $pathOrUrl)) return $pathOrUrl;
  return cv_canonical(ltrim($pathOrUrl, '/'));
}

