<?php
require_once __DIR__ . '/seo_helpers.php';

// expects (optional) variables from the page:
// $seoTitle, $seoDesc, $canonical, $ogImage, $ogType

$seoTitle  = trim($seoTitle  ?? 'Costa Rica Caribbean');
$seoDesc   = trim($seoDesc   ?? 'Discover the South Caribbean of Costa Rica: beaches, tours, restaurants, and local services.');
$canonical = trim($canonical ?? cv_canonical(''));
$ogImage   = trim($ogImage   ?? cv_absolute('/images/og-default.jpg'));
$ogType    = trim($ogType    ?? 'website');

// clean desc
$seoDesc = preg_replace('/\s+/', ' ', strip_tags($seoDesc));
$seoDesc = trim($seoDesc);
if (mb_strlen($seoDesc) > 160) $seoDesc = mb_substr($seoDesc, 0, 157) . '...';
?>

<title><?php echo htmlspecialchars($seoTitle); ?></title>
<meta name="description" content="<?php echo htmlspecialchars($seoDesc); ?>"> 
<link rel="canonical" href="<?php echo htmlspecialchars($canonical); ?>">
<meta property="og:title" content="<?php echo htmlspecialchars($seoTitle); ?>">
<meta property="og:description" content="<?php echo htmlspecialchars($seoDesc); ?>">
<meta property="og:type" content="<?php echo htmlspecialchars($ogType); ?>">
<meta property="og:url" content="<?php echo htmlspecialchars($canonical); ?>">
<meta property="og:image" content="<?php echo htmlspecialchars($ogImage); ?>">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?php echo htmlspecialchars($seoTitle); ?>">
<meta name="twitter:description" content="<?php echo htmlspecialchars($seoDesc); ?>">
<meta name="twitter:image" content="<?php echo htmlspecialchars($ogImage); ?>">


<meta property="og:image:type" content="image/png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">