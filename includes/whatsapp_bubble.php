<?php
function normalize_wa(?string $raw): ?string {
  $raw = trim((string)$raw);
  if ($raw === '') return null;

  $digits = preg_replace('/\D+/', '', $raw);
  if ($digits === '') return null;

  // If they stored 88902444 -> assume Costa Rica and prepend 506
  if (strlen($digits) === 8) $digits = '506' . $digits;

  if (strlen($digits) < 10) return null;
  return $digits;
}

$wa = normalize_wa($PAGE_WA ?? '');
if (!$wa) return;

$text = isset($PAGE_WA_TEXT) ? trim((string)$PAGE_WA_TEXT) : '';
$href = "https://wa.me/{$wa}";
if ($text !== '') $href .= '?text=' . urlencode($text);

// Optional tracking vars (safe defaults)
$etype  = isset($PAGE_WA_ENTITY_TYPE) ? (string)$PAGE_WA_ENTITY_TYPE : 'platform';
$eid    = isset($PAGE_WA_ENTITY_ID) ? (int)$PAGE_WA_ENTITY_ID : 0;
$action = isset($PAGE_WA_ACTION) ? (string)$PAGE_WA_ACTION : 'bubble';

// Only add onclick if tracker exists (prevents JS errors on pages without it)
$onclick = "if (typeof trackWhatsApp === 'function') { trackWhatsApp(event,'"
  . htmlspecialchars($etype, ENT_QUOTES) . "',"
  . (int)$eid . ",'"
  . htmlspecialchars($action, ENT_QUOTES) . "'); return false; }";
?>
<a href="<?= htmlspecialchars($href) ?>"
   class="float whatsapp-float"
   target="_blank" rel="noopener"
   aria-label="Chat on WhatsApp"
   onclick="<?= $onclick ?>">
  <i class="fa-brands fa-whatsapp my-float"></i>
</a>
