<?php
$tagProduct = is_array($productTagSource ?? null) ? $productTagSource : $product;
$tag = is_array($tagProduct['tag'] ?? null) ? $tagProduct['tag'] : null;
$tagCode = strtoupper(trim((string) ($tag['code'] ?? '')));
$tagLabel = trim((string) ($tag['label'] ?? ''));

if ($tagLabel !== '' && preg_match('/^[A-Z][A-Z0-9_]{1,31}$/', $tagCode)):
    $tagModifier = strtolower(str_replace('_', '-', $tagCode));
?>
<span class="product-tag product-tag--<?php echo htmlspecialchars($tagModifier, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($tagLabel, ENT_QUOTES, 'UTF-8'); ?></span>
<?php endif; ?>
<?php unset($productTagSource, $tagProduct, $tag, $tagCode, $tagLabel, $tagModifier); ?>
