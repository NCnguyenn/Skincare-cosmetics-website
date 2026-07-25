<?php
/**
 * Generate low-fidelity wireframe PNGs for Lumenora P5 documentation.
 * Structure mirrors live User pages + images/mockups/*.png inventory.
 * Output: images/Grok_wireframe/*_wireframe.png
 */
declare(strict_types=1);

$root = dirname(__DIR__);
$outDir = $root . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . 'Grok_wireframe';
$htmlDir = $outDir . DIRECTORY_SEPARATOR . '_html';
@mkdir($outDir, 0777, true);
@mkdir($htmlDir, 0777, true);

$css = <<<'CSS'
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:Arial,Helvetica,sans-serif;background:#fff;color:#222;width:1440px;margin:0 auto;line-height:1.4}
.wrap{width:1280px;margin:0 auto;padding:0 24px}
.ann{background:#333;color:#fff;text-align:center;padding:8px;font-size:11px;letter-spacing:1px}
.hdr{border-bottom:2px solid #222;padding:16px 0;background:#fff}
.hdr-top{display:flex;align-items:center;justify-content:space-between}
.logo{font-size:22px;font-weight:900;letter-spacing:3px;border:2px solid #222;padding:6px 14px}
.nav{display:flex;gap:28px;font-size:13px;font-weight:700}
.nav span{border-bottom:2px solid transparent;padding:2px 0}
.nav .on{border-bottom-color:#222}
.icons{display:flex;gap:10px}
.icon{border:1.5px solid #555;padding:5px 10px;font-size:11px;font-weight:700}
.navrow{display:flex;justify-content:center;gap:36px;padding:10px 0 4px;font-size:12px;font-weight:700;border-top:1px solid #ddd}
.imgx{background:#e8e8e8;border:2px solid #666;position:relative;display:flex;align-items:center;justify-content:center;min-height:60px;color:#333;font-size:12px;font-weight:700;text-transform:uppercase}
.imgx:before,.imgx:after{content:'';position:absolute;inset:0;background:linear-gradient(to top right,transparent calc(50% - 1px),#999 calc(50% - 1px),#999 calc(50% + 1px),transparent calc(50% + 1px))}
.imgx:after{background:linear-gradient(to bottom right,transparent calc(50% - 1px),#999 calc(50% - 1px),#999 calc(50% + 1px),transparent calc(50% + 1px))}
.imgx span{position:relative;z-index:2;background:rgba(255,255,255,.92);border:1px solid #666;padding:3px 8px}
.sec{padding:40px 0}
.stitle{text-align:center;font-size:22px;font-weight:800;letter-spacing:1px;margin-bottom:22px;text-transform:uppercase}
.btn{display:inline-block;background:#333;color:#fff;border:2px solid #111;padding:10px 18px;font-size:12px;font-weight:700;text-align:center}
.btn-o{background:#fff;color:#111}
.card{border:2px solid #555;background:#fff;padding:14px}
.input{width:100%;border:2px solid #666;padding:10px 12px;font-size:13px;background:#fff;color:#555}
.label{display:block;font-size:11px;font-weight:700;text-transform:uppercase;margin-bottom:6px;color:#333}
.g2{display:grid;grid-template-columns:1fr 1fr;gap:28px}
.g3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:20px}
.g4{display:grid;grid-template-columns:1fr 1fr 1fr 1fr;gap:18px}
.pcard{border:2px solid #555;padding:12px;display:flex;flex-direction:column;gap:8px}
.badge{display:inline-block;border:1px solid #666;background:#eee;padding:2px 8px;font-size:10px;font-weight:800}
.crumb{padding:14px 0;font-size:11px;font-weight:700;color:#666;border-bottom:1px solid #eee}
.news{background:#ececec;border-top:2px solid #333;border-bottom:2px solid #333;padding:36px 0;text-align:center}
.ft{padding:44px 0 20px;border-top:1px solid #ccc}
.ftg{display:grid;grid-template-columns:2fr 1fr 1fr 1fr 1fr;gap:28px;margin-bottom:28px}
.ft h4{font-size:12px;font-weight:800;border-bottom:2px solid #222;display:inline-block;padding-bottom:4px;margin-bottom:10px}
.ft li{list-style:none;font-size:12px;color:#555;margin-bottom:6px}
.copy{border-top:1px solid #ddd;padding-top:16px;text-align:center;font-size:11px;color:#666}
.stepper{display:flex;justify-content:center;gap:36px;padding:20px 0;border-bottom:2px solid #eee;font-size:12px;font-weight:700}
.step{display:flex;align-items:center;gap:8px;color:#888}
.step.on{color:#111}
.sn{width:24px;height:24px;border:2px solid #666;border-radius:50%;display:flex;align-items:center;justify-content:center}
.step.on .sn{background:#333;color:#fff;border-color:#111}
.muted{color:#666;font-size:13px}
CSS;

function header_html(string $active = 'HOME'): string {
    $items = ['HOME','SHOP ALL','QUIZ','BLOG'];
    $nav = '';
    foreach ($items as $n) {
        $cls = ($n === $active || ($active === 'SHOP' && $n === 'SHOP ALL')) ? 'on' : '';
        $nav .= "<span class=\"{$cls}\">{$n}</span>";
    }
    return <<<HTML
<div class="ann">[ ANNOUNCEMENT / PROMO BAR ]</div>
<div class="hdr"><div class="wrap">
  <div class="hdr-top">
    <div class="icons"><span class="icon">VN | EN</span></div>
    <div class="logo">LUMENORA</div>
    <div class="icons">
      <span class="icon">[ SEARCH ]</span>
      <span class="icon">[ WISHLIST ]</span>
      <span class="icon">[ CART ]</span>
      <span class="icon">[ ACCOUNT ]</span>
    </div>
  </div>
  <div class="navrow">{$nav}</div>
</div></div>
HTML;
}

function footer_html(): string {
    return <<<'HTML'
<div class="news"><div class="wrap">
  <h3 style="font-size:18px;font-weight:800;margin-bottom:6px">[ NEWSLETTER ]</h3>
  <p class="muted">Be the first to know — early access & offers.</p>
  <div style="display:flex;justify-content:center;gap:10px;margin-top:14px">
    <input class="input" style="width:300px" placeholder="[ Email address ]">
    <div class="btn">[ SUBSCRIBE ]</div>
  </div>
</div></div>
<div class="ft"><div class="wrap">
  <div class="ftg">
    <div><div class="logo" style="display:inline-block;margin-bottom:10px">LUMENORA</div><p class="muted">Botanical skincare, thoughtfully sourced.</p></div>
    <div><h4>SHOP</h4><ul><li>[ Best Sellers ]</li><li>[ Skincare ]</li><li>[ Ritual Sets ]</li><li>[ New Arrivals ]</li></ul></div>
    <div><h4>THE EDIT</h4><ul><li>[ Journal ]</li><li>[ Ingredients ]</li><li>[ Skin Guide ]</li><li>[ Sustainability ]</li></ul></div>
    <div><h4>CUSTOMER CARE</h4><ul><li>[ Help Center ]</li><li>[ Shipping ]</li><li>[ Orders ]</li><li>[ Contact ]</li></ul></div>
    <div><h4>ABOUT</h4><ul><li>[ Our Story ]</li><li>[ Standards ]</li><li>[ Partners ]</li><li>[ Careers ]</li></ul></div>
  </div>
  <div class="copy">[ © 2026 LUMENORA — TERMS | PRIVACY | ACCESSIBILITY ] · [ IG | FB | PIN | EMAIL ]</div>
</div></div>
HTML;
}

function pcard(string $name = 'PRODUCT NAME', string $meta = 'BRAND', string $price = '$45.00'): string {
    return <<<HTML
<div class="pcard">
  <div class="imgx" style="height:180px"><span>[ PRODUCT IMAGE ]</span></div>
  <div style="display:flex;justify-content:space-between"><span class="badge">{$meta}</span><span style="font-size:12px">[ ♡ ]</span></div>
  <div style="font-size:13px;font-weight:700">{$name}</div>
  <div class="muted" style="font-size:11px">★★★★★ Rating</div>
  <div style="display:flex;justify-content:space-between;align-items:center;margin-top:auto">
    <strong>{$price}</strong><div class="btn" style="padding:6px 10px;font-size:10px">[ ADD TO BAG ]</div>
  </div>
</div>
HTML;
}

function page(string $css, string $body): string {
    return "<!DOCTYPE html><html><head><meta charset='utf-8'><style>{$css}</style></head><body>{$body}</body></html>";
}

$pages = [];

// INDEX — matches index.php editorial structure + mockup
$cards = pcard('Serum Name','SKINCARE','$38.00').pcard('Cream Name','SKINCARE','$42.00').pcard('SPF Name','SUNCARE','$34.00').pcard('Wash Name','BODYCARE','$28.00');
$cards8 = $cards.pcard('Toner Name','SKINCARE','$30.00').pcard('Essence Name','SKINCARE','$48.00').pcard('Mask Name','SKINCARE','$36.00').pcard('Lotion Name','BODYCARE','$32.00');
$pages['index'] = page($css, header_html('HOME').<<<HTML
<div class="sec" style="padding:0">
  <div class="imgx" style="height:420px;border:none;border-bottom:2px solid #333"><span>[ HERO BANNER IMAGE ]</span></div>
  <div class="wrap" style="margin-top:-100px;position:relative;z-index:2;padding-bottom:40px">
    <h1 style="font-size:40px;font-weight:900;line-height:1.1;margin-bottom:16px">SKIN, EDITED<br>WITH LIGHT.</h1>
    <div style="display:flex;gap:12px">
      <div class="btn">[ SHOP THE EDIT ]</div>
      <div class="btn btn-o">[ TAKE THE QUIZ ]</div>
    </div>
  </div>
</div>
<div class="sec" style="padding-top:20px;border-top:1px solid #eee">
  <div class="wrap">
    <h2 class="stitle">DISCOVER THE BRANDS</h2>
    <div style="display:flex;justify-content:center;gap:24px;flex-wrap:wrap;border:2px solid #666;padding:16px">
      <span class="badge">[ BRAND 1 ]</span><span class="badge">[ BRAND 2 ]</span><span class="badge">[ BRAND 3 ]</span>
      <span class="badge">[ BRAND 4 ]</span><span class="badge">[ BRAND 5 ]</span><span class="badge">[ BRAND 6 ]</span>
    </div>
  </div>
</div>
<div class="sec"><div class="wrap">
  <h2 class="stitle">BEST SELLERS</h2>
  <div class="g4">{$cards}</div>
</div></div>
<div class="sec" style="background:#f5f5f5;border-top:2px solid #ddd;border-bottom:2px solid #ddd">
  <div class="wrap g2" style="align-items:center">
    <div>
      <span class="badge">THE EDIT</span>
      <h2 style="font-size:28px;font-weight:800;margin:12px 0">COVER STORY: RITUALS OF RADIANCE</h2>
      <p class="muted" style="margin-bottom:16px">Description text for editorial cover story.</p>
      <div class="btn">[ READ THE EDIT ]</div>
    </div>
    <div class="imgx" style="height:320px"><span>[ EDITORIAL IMAGE ]</span></div>
  </div>
</div>
<div class="sec"><div class="wrap">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
    <h2 style="font-size:22px;font-weight:800">SHOP BY CATEGORY</h2>
    <span style="font-size:12px;font-weight:700">[ SHOP ALL → ]</span>
  </div>
  <div class="g3">
    <div class="card" style="text-align:center;padding:0;overflow:hidden"><div class="imgx" style="height:200px;border:none"><span>[ CATEGORY IMAGE ]</span></div><div style="padding:12px;font-weight:800">SUNCARE</div></div>
    <div class="card" style="text-align:center;padding:0;overflow:hidden"><div class="imgx" style="height:200px;border:none"><span>[ CATEGORY IMAGE ]</span></div><div style="padding:12px;font-weight:800">SKINCARE</div></div>
    <div class="card" style="text-align:center;padding:0;overflow:hidden"><div class="imgx" style="height:200px;border:none"><span>[ CATEGORY IMAGE ]</span></div><div style="padding:12px;font-weight:800">BODYCARE</div></div>
  </div>
  <div class="g4" style="margin-top:32px">{$cards8}</div>
</div></div>
<div class="sec" style="border-top:1px solid #eee"><div class="wrap">
  <h2 class="stitle">THE RITUAL</h2>
  <div class="g3">
    <div class="card" style="text-align:center"><div class="imgx" style="height:140px;margin-bottom:12px"><span>[ RITUAL ICON ]</span></div><div class="badge">01</div><h3 style="margin:8px 0;font-weight:800">CLEANSE</h3><p class="muted">Purify and prep with intention.</p></div>
    <div class="card" style="text-align:center"><div class="imgx" style="height:140px;margin-bottom:12px"><span>[ RITUAL ICON ]</span></div><div class="badge">02</div><h3 style="margin:8px 0;font-weight:800">TREAT</h3><p class="muted">Deliver botanicals where skin needs it.</p></div>
    <div class="card" style="text-align:center"><div class="imgx" style="height:140px;margin-bottom:12px"><span>[ RITUAL ICON ]</span></div><div class="badge">03</div><h3 style="margin:8px 0;font-weight:800">MOISTURIZE</h3><p class="muted">Seal in nourishment and protect.</p></div>
  </div>
</div></div>
<div class="sec" style="background:#fafafa;border-top:2px solid #ddd"><div class="wrap">
  <h2 class="stitle">LOVED BY OUR COMMUNITY</h2>
  <div style="display:grid;grid-template-columns:1fr 1fr 1fr 200px;gap:18px">
    <div class="card"><div>★★★★★</div><p class="muted" style="margin:10px 0;font-style:italic">"Testimonial quote text."</p><strong style="font-size:12px">— AVA L.</strong></div>
    <div class="card"><div>★★★★★</div><p class="muted" style="margin:10px 0;font-style:italic">"Testimonial quote text."</p><strong style="font-size:12px">— MIA R.</strong></div>
    <div class="card"><div>★★★★★</div><p class="muted" style="margin:10px 0;font-style:italic">"Testimonial quote text."</p><strong style="font-size:12px">— SOPHIE T.</strong></div>
    <div style="display:flex;flex-direction:column;gap:10px">
      <div class="card" style="text-align:center;font-size:11px;font-weight:800">CLEAN<br>INGREDIENTS</div>
      <div class="card" style="text-align:center;font-size:11px;font-weight:800">CLINICALLY<br>THOUGHTFUL</div>
      <div class="card" style="text-align:center;font-size:11px;font-weight:800">CONSCIOUS<br>BY CHOICE</div>
    </div>
  </div>
</div></div>
HTML.footer_html());

// SHOP — intro banner + tabs + grid (editorial shop)
$shopGrid = '';
for ($i = 1; $i <= 12; $i++) {
    $shopGrid .= pcard("Product {$i}", 'CATEGORY', '$' . (20 + $i) . '.00');
}
$pages['shop'] = page($css, header_html('SHOP ALL').<<<HTML
<div class="wrap"><div class="crumb">HOME / SHOP ALL</div></div>
<div class="sec" style="padding:30px 0"><div class="wrap g2" style="align-items:center">
  <div>
    <span class="badge">THE COMPLETE SELECTION</span>
    <h1 style="font-size:32px;font-weight:900;margin:10px 0">SHOP ALL</h1>
    <p class="muted">Independent and established beauty selected across skin, body and sun.</p>
    <div style="display:flex;gap:20px;margin-top:16px"><div><strong>36</strong><div class="muted" style="font-size:11px">Products</div></div><div><strong>8</strong><div class="muted" style="font-size:11px">Brands</div></div>
  </div>
  <div class="imgx" style="height:260px"><span>[ SHOP BANNER IMAGE ]</span></div>
</div></div>
<div class="wrap" style="display:flex;justify-content:space-between;align-items:center;border:2px solid #666;padding:12px 16px;margin-bottom:20px">
  <div style="display:flex;gap:10px"><span class="badge" style="background:#333;color:#fff">ALL</span><span class="badge">SKIN</span><span class="badge">BODY</span><span class="badge">SUN</span></div>
  <div style="display:flex;gap:12px;align-items:center">
    <select class="input" style="width:180px;padding:6px"><option>[ Sort by ▾ ]</option></select>
    <div class="btn btn-o" style="padding:8px 12px">[ FILTERS ]</div>
  </div>
</div>
<div class="wrap" style="margin-bottom:40px"><div class="g4">{$shopGrid}</div>
  <div style="display:flex;justify-content:center;gap:8px;margin-top:32px">
    <div class="btn btn-o">[ PREV ]</div><div class="btn">[ 1 ]</div><div class="btn btn-o">[ 2 ]</div><div class="btn btn-o">[ 3 ]</div><div class="btn btn-o">[ NEXT ]</div>
  </div>
</div>
HTML.footer_html());

// PRODUCT
$related = pcard().pcard('Related 2').pcard('Related 3').pcard('Related 4');
$pages['product'] = page($css, header_html('SHOP ALL').<<<HTML
<div class="wrap"><div class="crumb">HOME / SHOP ALL / PRODUCT NAME</div>
<div class="g2" style="margin:28px 0;align-items:start">
  <div>
    <div class="imgx" style="height:480px;margin-bottom:12px"><span>[ MAIN PRODUCT IMAGE ]</span></div>
    <div class="g4">
      <div class="imgx" style="height:90px"><span>[ T1 ]</span></div>
      <div class="imgx" style="height:90px"><span>[ T2 ]</span></div>
      <div class="imgx" style="height:90px"><span>[ T3 ]</span></div>
      <div class="imgx" style="height:90px"><span>[ T4 ]</span></div>
    </div>
  </div>
  <div style="display:flex;flex-direction:column;gap:14px">
    <span class="badge">BRAND</span>
    <h1 style="font-size:30px;font-weight:800">PRODUCT TITLE</h1>
    <div class="muted">★★★★★ 4.8 (48 reviews)</div>
    <div style="font-size:26px;font-weight:900">\$45.00 <span class="badge">IN STOCK</span></div>
    <p class="muted">Short product description text placeholder.</p>
    <div><span class="label">QUANTITY</span>
      <div style="display:inline-flex;border:2px solid #555"><div style="padding:8px 12px;background:#eee">-</div><div style="padding:8px 16px;font-weight:800">1</div><div style="padding:8px 12px;background:#eee">+</div></div>
    </div>
    <div style="display:flex;gap:10px">
      <div class="btn" style="flex:2;padding:14px">[ ADD TO BAG ]</div>
      <div class="btn btn-o" style="padding:14px">[ ♡ ]</div>
    </div>
    <div class="card muted" style="font-size:12px">✓ Free shipping over \$50<br>✓ Returns policy note<br>✓ Clean formula note</div>
  </div>
</div>
<div class="card" style="margin-bottom:36px">
  <div style="display:flex;gap:22px;border-bottom:2px solid #eee;padding-bottom:10px;margin-bottom:14px;font-weight:800;font-size:13px">
    <span style="border-bottom:2px solid #111;padding-bottom:10px">DESCRIPTION</span><span class="muted">INGREDIENTS</span><span class="muted">HOW TO USE</span><span class="muted">REVIEWS</span>
  </div>
  <p class="muted">Long description block placeholder for product details.</p>
</div>
<div class="sec" style="padding-top:0"><h2 class="stitle">YOU MAY ALSO LIKE</h2>
<div class="g4">{$related}</div></div></div>
HTML.footer_html());

// CART
$pages['cart'] = page($css, header_html('SHOP ALL').<<<'HTML'
<div class="stepper">
  <div class="step on"><span class="sn">1</span> CART</div>
  <div class="step"><span class="sn">2</span> CHECKOUT</div>
  <div class="step"><span class="sn">3</span> COMPLETE</div>
</div>
<div class="wrap" style="padding:36px 0">
  <h1 style="font-size:26px;font-weight:800;margin-bottom:20px;border-bottom:1px solid #ddd;padding-bottom:12px">Shopping Cart (2)</h1>
  <div style="display:grid;grid-template-columns:2fr 1fr;gap:28px">
    <div>
      <div class="card" style="padding:0">
        <div style="display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:8px;background:#eee;padding:12px;font-size:11px;font-weight:800">
          <div>PRODUCT</div><div>PRICE</div><div>QTY</div><div>TOTAL</div>
        </div>
        <div style="display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:8px;padding:14px;align-items:center;border-bottom:1px solid #eee">
          <div style="display:flex;gap:10px;align-items:center"><div class="imgx" style="width:64px;height:80px;min-height:80px"><span style="font-size:9px">IMG</span></div><div><strong style="font-size:13px">Product Name</strong><div class="muted" style="font-size:11px">Brand</div></div></div>
          <div style="font-weight:700">$45.00</div>
          <div style="display:inline-flex;border:1.5px solid #666"><span style="padding:4px 8px">-</span><span style="padding:4px 10px">1</span><span style="padding:4px 8px">+</span></div>
          <div style="font-weight:800">$45.00</div>
        </div>
        <div style="display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:8px;padding:14px;align-items:center">
          <div style="display:flex;gap:10px;align-items:center"><div class="imgx" style="width:64px;height:80px;min-height:80px"><span style="font-size:9px">IMG</span></div><div><strong style="font-size:13px">Product Name</strong><div class="muted" style="font-size:11px">Brand</div></div></div>
          <div style="font-weight:700">$28.00</div>
          <div style="display:inline-flex;border:1.5px solid #666"><span style="padding:4px 8px">-</span><span style="padding:4px 10px">1</span><span style="padding:4px 8px">+</span></div>
          <div style="font-weight:800">$28.00</div>
        </div>
      </div>
      <div style="margin-top:16px"><span class="btn btn-o">[ ← CONTINUE SHOPPING ]</span></div>
    </div>
    <div class="card">
      <h3 style="font-weight:800;border-bottom:2px solid #eee;padding-bottom:10px;margin-bottom:14px">ORDER SUMMARY</h3>
      <div style="display:flex;justify-content:space-between;margin-bottom:8px;font-size:13px"><span>Subtotal</span><strong>$73.00</strong></div>
      <div style="display:flex;justify-content:space-between;margin-bottom:8px;font-size:13px"><span>Shipping</span><strong>$5.00</strong></div>
      <div style="display:flex;justify-content:space-between;margin-bottom:14px;font-size:13px"><span>Tax</span><strong>$5.84</strong></div>
      <span class="label">PROMO CODE</span>
      <div style="display:flex;gap:8px;margin-bottom:14px"><input class="input" placeholder="[ Code ]"><div class="btn" style="padding:10px">[ APPLY ]</div></div>
      <div style="border-top:2px solid #111;padding-top:12px;display:flex;justify-content:space-between;font-size:18px;font-weight:900;margin-bottom:14px"><span>TOTAL</span><span>$83.84</span></div>
      <div class="btn" style="width:100%;padding:14px">[ PROCEED TO CHECKOUT ]</div>
    </div>
  </div>
</div>
HTML.footer_html());

// CHECKOUT
$pages['checkout'] = page($css, header_html('SHOP ALL').<<<'HTML'
<div class="stepper">
  <div class="step"><span class="sn">1</span> CART</div>
  <div class="step on"><span class="sn">2</span> CHECKOUT</div>
  <div class="step"><span class="sn">3</span> COMPLETE</div>
</div>
<div class="wrap" style="padding:36px 0">
  <h1 style="font-size:26px;font-weight:800;margin-bottom:20px">Checkout Details</h1>
  <div style="display:grid;grid-template-columns:1.7fr 1.1fr;gap:24px">
    <div style="display:flex;flex-direction:column;gap:16px">
      <div class="card"><h3 style="font-weight:800;margin-bottom:12px">1. CONTACT</h3>
        <span class="label">Email</span><input class="input" style="margin-bottom:10px" value="user@example.com">
        <span class="label">Phone</span><input class="input" placeholder="[ Phone ]">
      </div>
      <div class="card"><h3 style="font-weight:800;margin-bottom:12px">2. SHIPPING ADDRESS</h3>
        <span class="label">Full name</span><input class="input" style="margin-bottom:10px" placeholder="[ Full name ]">
        <span class="label">Address</span><input class="input" style="margin-bottom:10px" placeholder="[ Street address ]">
        <div class="g2"><div><span class="label">Province</span><input class="input" placeholder="[ Select ▾ ]"></div><div><span class="label">District</span><input class="input" placeholder="[ Select ▾ ]"></div></div>
        <span class="label" style="margin-top:10px">Notes</span><textarea class="input" style="height:60px" placeholder="[ Optional notes ]"></textarea>
      </div>
      <div class="card"><h3 style="font-weight:800;margin-bottom:12px">3. PAYMENT</h3>
        <div class="card" style="margin-bottom:8px;background:#f7f7f7"><label style="font-size:13px;font-weight:700"><input type="radio" name="p"> Card</label></div>
        <div class="card" style="margin-bottom:8px;background:#eee"><label style="font-size:13px;font-weight:700"><input type="radio" name="p" checked> Bank Transfer / SePay QR</label>
          <div class="imgx" style="width:160px;height:160px;margin:12px auto"><span>[ SEPAY QR ]</span></div>
        </div>
        <div class="card"><label style="font-size:13px;font-weight:700"><input type="radio" name="p"> COD</label></div>
      </div>
    </div>
    <div class="card">
      <h3 style="font-weight:800;border-bottom:2px solid #eee;padding-bottom:10px;margin-bottom:14px">ORDER SUMMARY</h3>
      <div style="display:flex;gap:10px;margin-bottom:10px;align-items:center"><div class="imgx" style="width:48px;height:48px;min-height:48px"></div><div style="flex:1;font-size:12px"><strong>Product 1</strong><div class="muted">Qty 1</div></div><strong>$45</strong></div>
      <div style="display:flex;gap:10px;margin-bottom:14px;align-items:center"><div class="imgx" style="width:48px;height:48px;min-height:48px"></div><div style="flex:1;font-size:12px"><strong>Product 2</strong><div class="muted">Qty 1</div></div><strong>$28</strong></div>
      <div style="border-top:1px solid #ddd;padding-top:10px;font-size:13px">
        <div style="display:flex;justify-content:space-between;margin-bottom:6px"><span>Subtotal</span><span>$73</span></div>
        <div style="display:flex;justify-content:space-between;margin-bottom:6px"><span>Shipping</span><span>$5</span></div>
        <div style="display:flex;justify-content:space-between;margin-bottom:10px"><span>Tax</span><span>$5.84</span></div>
      </div>
      <div style="border-top:2px solid #111;padding-top:10px;display:flex;justify-content:space-between;font-weight:900;font-size:16px;margin-bottom:14px"><span>TOTAL</span><span>$83.84</span></div>
      <div class="btn" style="width:100%;padding:14px">[ PLACE ORDER ]</div>
    </div>
  </div>
</div>
HTML.footer_html());

// LOGIN — split layout matching login.php
$pages['login'] = page($css, header_html().<<<'HTML'
<div class="wrap"><div class="crumb">HOME / ACCOUNT LOGIN</div></div>
<div class="g2" style="min-height:640px">
  <div class="imgx" style="min-height:640px;border:none;border-right:2px solid #333"><span>[ LOGIN BRAND IMAGE ]</span>
    <div style="position:absolute;z-index:3;text-align:center;color:#111">
      <div style="font-size:28px;font-weight:900;letter-spacing:4px;background:#fff;padding:8px 16px;border:2px solid #111">LUMENORA</div>
      <p style="margin-top:12px;background:#fff;padding:6px 10px;border:1px solid #666">Brand tagline</p>
    </div>
  </div>
  <div style="display:flex;align-items:center;justify-content:center;padding:40px">
    <div style="width:100%;max-width:400px">
      <h1 style="font-size:26px;font-weight:800;margin-bottom:6px;text-align:center">Welcome Back</h1>
      <p class="muted" style="text-align:center;margin-bottom:20px">Sign in to your Lumenora account.</p>
      <div class="card" style="display:flex;flex-direction:column;gap:14px">
        <div><span class="label">Email Address</span><input class="input" placeholder="you@email.com"></div>
        <div><span class="label">Password</span><input class="input" placeholder="••••••••"></div>
        <div class="btn" style="width:100%;padding:12px">[ SIGN IN ]</div>
      </div>
      <p class="muted" style="text-align:center;margin-top:18px">Don't have an account? <strong>[ Create one ]</strong></p>
    </div>
  </div>
</div>
HTML.footer_html());

// REGISTER
$pages['register'] = page($css, header_html().<<<'HTML'
<div class="wrap"><div class="crumb">HOME / REGISTER</div></div>
<div class="g2" style="min-height:700px">
  <div class="imgx" style="min-height:700px;border:none;border-right:2px solid #333"><span>[ REGISTER BRAND IMAGE ]</span></div>
  <div style="display:flex;align-items:center;justify-content:center;padding:40px">
    <div style="width:100%;max-width:420px">
      <h1 style="font-size:26px;font-weight:800;margin-bottom:6px;text-align:center">Create Account</h1>
      <p class="muted" style="text-align:center;margin-bottom:20px">Join Lumenora for a personalized ritual.</p>
      <div class="card" style="display:flex;flex-direction:column;gap:12px">
        <div><span class="label">Full Name</span><input class="input" placeholder="[ Full name ]"></div>
        <div><span class="label">Email</span><input class="input" placeholder="[ Email ]"></div>
        <div><span class="label">Phone</span><input class="input" placeholder="[ Phone ]"></div>
        <div><span class="label">Password</span><input class="input" placeholder="[ Password ]"></div>
        <div><span class="label">Confirm Password</span><input class="input" placeholder="[ Confirm ]"></div>
        <label style="font-size:12px"><input type="checkbox"> I agree to Terms & Privacy</label>
        <div class="btn" style="width:100%;padding:12px">[ CREATE ACCOUNT ]</div>
      </div>
      <p class="muted" style="text-align:center;margin-top:16px">Already have an account? <strong>[ Sign in ]</strong></p>
    </div>
  </div>
</div>
HTML.footer_html());

// PROFILE
$pages['profile'] = page($css, header_html().<<<'HTML'
<div class="wrap"><div class="crumb">HOME / MY ACCOUNT</div>
<div style="display:grid;grid-template-columns:280px 1fr;gap:24px;padding:28px 0 48px">
  <div class="card">
    <div style="text-align:center;margin-bottom:16px">
      <div class="imgx" style="width:80px;height:80px;min-height:80px;border-radius:50%;margin:0 auto 10px"><span style="font-size:9px">AVATAR</span></div>
      <strong>User Name</strong><div class="muted" style="font-size:12px">user@email.com</div>
    </div>
    <div style="display:flex;flex-direction:column;gap:8px;font-size:13px;font-weight:700">
      <div class="badge" style="background:#333;color:#fff">Personal Info</div>
      <div class="badge">Addresses</div>
      <div class="badge">Orders</div>
      <div class="badge">Wishlist</div>
      <div class="badge">Preferences</div>
      <div class="badge">Logout</div>
    </div>
  </div>
  <div class="card">
    <h2 style="font-weight:800;margin-bottom:16px">Personal Information</h2>
    <div style="display:flex;gap:16px;align-items:center;margin-bottom:18px">
      <div class="imgx" style="width:72px;height:72px;min-height:72px;border-radius:50%"><span style="font-size:9px">PHOTO</span></div>
      <div class="btn btn-o">[ Upload Photo ]</div>
    </div>
    <div class="g2" style="gap:14px">
      <div><span class="label">Full Name</span><input class="input"></div>
      <div><span class="label">Email</span><input class="input"></div>
      <div><span class="label">Phone</span><input class="input"></div>
      <div><span class="label">Date of Birth</span><input class="input"></div>
      <div><span class="label">Skin Type</span><input class="input" placeholder="[ Select ▾ ]"></div>
      <div><span class="label">Gender</span><input class="input" placeholder="[ Select ▾ ]"></div>
    </div>
    <div style="display:flex;gap:10px;margin-top:18px">
      <div class="btn">[ SAVE CHANGES ]</div>
      <div class="btn btn-o">[ CANCEL ]</div>
    </div>
  </div>
</div></div>
HTML.footer_html());

// PROFILE SETUP
$pages['profile-setup'] = page($css, header_html().<<<'HTML'
<div class="stepper">
  <div class="step on"><span class="sn">1</span> SKIN TYPE</div>
  <div class="step"><span class="sn">2</span> CONCERNS</div>
  <div class="step"><span class="sn">3</span> COMPLETE</div>
</div>
<div class="wrap" style="padding:40px 0;max-width:800px;margin:0 auto">
  <div class="card" style="padding:28px">
    <h1 style="font-size:24px;font-weight:800;text-align:center;margin-bottom:6px">Complete Your Profile</h1>
    <p class="muted" style="text-align:center;margin-bottom:22px">Tell us about your skin for better recommendations.</p>
    <h3 style="font-weight:800;margin-bottom:12px">Select your skin type</h3>
    <div class="g4" style="margin-bottom:20px">
      <div class="card" style="text-align:center"><div class="imgx" style="height:70px;margin-bottom:8px"><span style="font-size:9px">ICON</span></div><strong style="font-size:12px">DRY</strong></div>
      <div class="card" style="text-align:center;background:#eee"><div class="imgx" style="height:70px;margin-bottom:8px"><span style="font-size:9px">ICON</span></div><strong style="font-size:12px">OILY</strong></div>
      <div class="card" style="text-align:center"><div class="imgx" style="height:70px;margin-bottom:8px"><span style="font-size:9px">ICON</span></div><strong style="font-size:12px">COMBINATION</strong></div>
      <div class="card" style="text-align:center"><div class="imgx" style="height:70px;margin-bottom:8px"><span style="font-size:9px">ICON</span></div><strong style="font-size:12px">SENSITIVE</strong></div>
    </div>
    <h3 style="font-weight:800;margin-bottom:10px">Skin concerns</h3>
    <div style="display:flex;flex-direction:column;gap:8px;font-size:13px;margin-bottom:18px">
      <label><input type="checkbox"> Hydration</label>
      <label><input type="checkbox"> Brightening</label>
      <label><input type="checkbox"> Anti-aging</label>
      <label><input type="checkbox"> Sensitivity</label>
    </div>
    <div style="display:flex;justify-content:space-between">
      <div class="btn btn-o">[ BACK ]</div>
      <div class="btn">[ COMPLETE PROFILE ]</div>
    </div>
  </div>
</div>
HTML.footer_html());

// QUIZ
$pages['quiz'] = page($css, header_html('QUIZ').<<<'HTML'
<div class="wrap"><div class="crumb">HOME / SKIN CONSULTATION QUIZ</div>
<div style="padding:36px 0;max-width:900px;margin:0 auto">
  <h1 style="font-size:28px;font-weight:800;text-align:center;margin-bottom:8px">Skin Consultation Quiz</h1>
  <p class="muted" style="text-align:center;margin-bottom:18px">Question 1 of 5</p>
  <div style="height:10px;background:#eee;border:1px solid #666;margin-bottom:28px"><div style="width:20%;height:100%;background:#333"></div></div>
  <div class="card" style="padding:28px">
    <h2 style="font-size:20px;font-weight:800;margin-bottom:8px;text-align:center">What is your skin type?</h2>
    <p class="muted" style="text-align:center;margin-bottom:20px">Select the option that best describes your skin.</p>
    <div class="g2">
      <div class="card" style="text-align:center"><div class="imgx" style="height:64px;width:64px;min-height:64px;border-radius:50%;margin:0 auto 10px"></div><strong>Dry</strong></div>
      <div class="card" style="text-align:center;background:#eee"><div class="imgx" style="height:64px;width:64px;min-height:64px;border-radius:50%;margin:0 auto 10px"></div><strong>Oily</strong></div>
      <div class="card" style="text-align:center"><div class="imgx" style="height:64px;width:64px;min-height:64px;border-radius:50%;margin:0 auto 10px"></div><strong>Combination</strong></div>
      <div class="card" style="text-align:center"><div class="imgx" style="height:64px;width:64px;min-height:64px;border-radius:50%;margin:0 auto 10px"></div><strong>Sensitive</strong></div>
    </div>
    <div style="display:flex;justify-content:space-between;margin-top:24px">
      <div class="btn btn-o">[ PREVIOUS ]</div>
      <div class="btn">[ NEXT QUESTION → ]</div>
    </div>
  </div>
</div></div>
HTML.footer_html());

// BLOG
$pages['blog'] = page($css, header_html('BLOG').<<<'HTML'
<div class="wrap"><div class="crumb">HOME / EDITORIAL BLOG</div></div>
<div class="imgx" style="height:360px;border-left:none;border-right:none"><span>[ FEATURED ARTICLE HERO IMAGE ]</span>
  <div style="position:absolute;z-index:3;left:80px;bottom:40px;color:#111;max-width:500px;background:rgba(255,255,255,.9);padding:16px;border:2px solid #333">
    <span class="badge">FEATURED</span>
    <h1 style="font-size:26px;font-weight:800;margin:8px 0">Featured Article Title</h1>
    <p class="muted">Short excerpt for featured journal story.</p>
    <div class="btn" style="margin-top:10px">[ READ ARTICLE ]</div>
  </div>
</div>
<div class="wrap" style="padding:36px 0">
  <div style="display:flex;gap:10px;margin-bottom:24px;flex-wrap:wrap">
    <span class="badge" style="background:#333;color:#fff">ALL</span><span class="badge">ROUTINES</span><span class="badge">INGREDIENTS</span><span class="badge">SUN CARE</span>
    <input class="input" style="width:220px;margin-left:auto" placeholder="[ Search articles ]">
  </div>
  <div class="g3">
    <div class="card"><div class="imgx" style="height:160px;margin-bottom:10px"><span>[ BLOG THUMB ]</span></div><span class="badge">ROUTINES</span><h3 style="font-size:15px;font-weight:800;margin:8px 0">Article Title One</h3><p class="muted" style="font-size:12px">Excerpt text…</p><div style="margin-top:10px;font-weight:700;font-size:12px">[ READ → ]</div></div>
    <div class="card"><div class="imgx" style="height:160px;margin-bottom:10px"><span>[ BLOG THUMB ]</span></div><span class="badge">INGREDIENTS</span><h3 style="font-size:15px;font-weight:800;margin:8px 0">Article Title Two</h3><p class="muted" style="font-size:12px">Excerpt text…</p><div style="margin-top:10px;font-weight:700;font-size:12px">[ READ → ]</div></div>
    <div class="card"><div class="imgx" style="height:160px;margin-bottom:10px"><span>[ BLOG THUMB ]</span></div><span class="badge">SUN CARE</span><h3 style="font-size:15px;font-weight:800;margin:8px 0">Article Title Three</h3><p class="muted" style="font-size:12px">Excerpt text…</p><div style="margin-top:10px;font-weight:700;font-size:12px">[ READ → ]</div></div>
    <div class="card"><div class="imgx" style="height:160px;margin-bottom:10px"><span>[ BLOG THUMB ]</span></div><span class="badge">ROUTINES</span><h3 style="font-size:15px;font-weight:800;margin:8px 0">Article Title Four</h3><p class="muted" style="font-size:12px">Excerpt text…</p><div style="margin-top:10px;font-weight:700;font-size:12px">[ READ → ]</div></div>
    <div class="card"><div class="imgx" style="height:160px;margin-bottom:10px"><span>[ BLOG THUMB ]</span></div><span class="badge">INGREDIENTS</span><h3 style="font-size:15px;font-weight:800;margin:8px 0">Article Title Five</h3><p class="muted" style="font-size:12px">Excerpt text…</p><div style="margin-top:10px;font-weight:700;font-size:12px">[ READ → ]</div></div>
    <div class="card"><div class="imgx" style="height:160px;margin-bottom:10px"><span>[ BLOG THUMB ]</span></div><span class="badge">BODY</span><h3 style="font-size:15px;font-weight:800;margin:8px 0">Article Title Six</h3><p class="muted" style="font-size:12px">Excerpt text…</p><div style="margin-top:10px;font-weight:700;font-size:12px">[ READ → ]</div></div>
  </div>
</div>
HTML.footer_html());

// ARTICLE
$pages['article'] = page($css, header_html('BLOG').<<<'HTML'
<div class="wrap"><div class="crumb">HOME / BLOG / ARTICLE TITLE</div>
<div style="padding:28px 0 48px">
  <span class="badge">ROUTINES</span>
  <h1 style="font-size:34px;font-weight:900;margin:12px 0 8px;max-width:800px">Article Headline Placeholder</h1>
  <div class="muted" style="margin-bottom:18px">By Author Name · Date · 5 min read</div>
  <div class="imgx" style="height:360px;margin-bottom:28px"><span>[ ARTICLE COVER IMAGE ]</span></div>
  <div style="display:grid;grid-template-columns:1fr 300px;gap:28px">
    <div class="card">
      <p class="muted" style="margin-bottom:12px">Paragraph block 1 — article body text placeholder.</p>
      <h2 style="font-size:18px;font-weight:800;margin:16px 0 8px">Section Heading</h2>
      <p class="muted" style="margin-bottom:12px">Paragraph block 2 — supporting content.</p>
      <div class="imgx" style="height:200px;margin:16px 0"><span>[ INLINE EDITORIAL IMAGE ]</span></div>
      <div class="card" style="background:#f4f4f4;margin:16px 0"><strong>TIP</strong><p class="muted" style="margin-top:6px">Callout tip box placeholder.</p></div>
      <ol class="muted" style="padding-left:18px"><li>Step one</li><li>Step two</li><li>Step three</li></ol>
      <div style="margin-top:18px;font-size:12px;font-weight:700">[ SHARE: FB | IG | TW | COPY ]</div>
    </div>
    <div>
      <div class="card" style="margin-bottom:16px"><h3 style="font-weight:800;margin-bottom:10px">TABLE OF CONTENTS</h3>
        <div class="muted" style="font-size:12px;line-height:1.8">[ Intro ]<br>[ Section 1 ]<br>[ Section 2 ]<br>[ Conclusion ]</div>
      </div>
      <div class="card" style="margin-bottom:16px"><h3 style="font-weight:800;margin-bottom:10px">RELATED</h3>
        <div class="muted" style="font-size:12px;margin-bottom:8px">[ Related article 1 ]</div>
        <div class="muted" style="font-size:12px">[ Related article 2 ]</div>
      </div>
      <div class="card" style="text-align:center"><div class="imgx" style="height:100px;margin-bottom:10px"><span>[ PROMO ]</span></div><div class="btn">[ SHOP EDIT ]</div></div>
    </div>
  </div>
</div></div>
HTML.footer_html());

// ABOUT
$pages['about'] = page($css, header_html().<<<'HTML'
<div class="imgx" style="height:320px;border-left:none;border-right:none"><span>[ ABOUT HERO BANNER ]</span>
  <div style="position:absolute;z-index:3;text-align:center;background:rgba(255,255,255,.92);padding:16px 28px;border:2px solid #333">
    <h1 style="font-size:32px;font-weight:900">Our Story</h1>
    <p class="muted">About Lumenora brand narrative.</p>
  </div>
</div>
<div class="wrap" style="padding:40px 0">
  <div class="g2" style="margin-bottom:36px;align-items:center">
    <div><h2 style="font-weight:800;margin-bottom:10px">Mission</h2><p class="muted">Mission description text placeholder.</p></div>
    <div><h2 style="font-weight:800;margin-bottom:10px">Vision</h2><p class="muted">Vision description text placeholder.</p></div>
  </div>
  <h2 class="stitle">Our Standards</h2>
  <div class="g4" style="margin-bottom:36px">
    <div class="card" style="text-align:center"><div class="imgx" style="height:80px;margin-bottom:10px"></div><strong>Clean</strong><p class="muted" style="font-size:12px;margin-top:6px">Value note</p></div>
    <div class="card" style="text-align:center"><div class="imgx" style="height:80px;margin-bottom:10px"></div><strong>Science</strong><p class="muted" style="font-size:12px;margin-top:6px">Value note</p></div>
    <div class="card" style="text-align:center"><div class="imgx" style="height:80px;margin-bottom:10px"></div><strong>Ethical</strong><p class="muted" style="font-size:12px;margin-top:6px">Value note</p></div>
    <div class="card" style="text-align:center"><div class="imgx" style="height:80px;margin-bottom:10px"></div><strong>Sustainable</strong><p class="muted" style="font-size:12px;margin-top:6px">Value note</p></div>
  </div>
  <h2 class="stitle">Partners</h2>
  <div class="g3">
    <div class="card" style="text-align:center"><div class="imgx" style="height:100px;margin-bottom:10px"><span>[ PARTNER ]</span></div><strong>Partner 1</strong></div>
    <div class="card" style="text-align:center"><div class="imgx" style="height:100px;margin-bottom:10px"><span>[ PARTNER ]</span></div><strong>Partner 2</strong></div>
    <div class="card" style="text-align:center"><div class="imgx" style="height:100px;margin-bottom:10px"><span>[ PARTNER ]</span></div><strong>Partner 3</strong></div>
  </div>
</div>
HTML.footer_html());

// CONTACT
$pages['contact'] = page($css, header_html().<<<'HTML'
<div class="wrap"><div class="crumb">HOME / CONTACT US</div>
<div style="text-align:center;padding:28px 0 10px">
  <span class="badge">GET IN TOUCH</span>
  <h1 style="font-size:30px;font-weight:800;margin:10px 0">Contact Lumenora</h1>
  <p class="muted">Questions about ingredients, orders, or rituals.</p>
</div>
<div class="g2" style="padding:20px 0 40px;align-items:start">
  <div style="display:flex;flex-direction:column;gap:12px">
    <div class="card"><strong>Address</strong><p class="muted" style="margin-top:6px">[ 123 Skincare Ave, HCMC ]</p></div>
    <div class="card"><strong>Phone</strong><p class="muted" style="margin-top:6px">[ +84 123 456 789 ]</p></div>
    <div class="card"><strong>Email</strong><p class="muted" style="margin-top:6px">[ support@lumenora.com ]</p></div>
    <div class="card"><strong>Hours</strong><p class="muted" style="margin-top:6px">[ Mon–Fri 9:00–18:00 ]</p></div>
    <div class="card"><strong>Social</strong><p class="muted" style="margin-top:6px">[ IG | FB | PIN ]</p></div>
  </div>
  <div class="card">
    <h2 style="font-weight:800;margin-bottom:14px">Send a Message</h2>
    <span class="label">Full Name</span><input class="input" style="margin-bottom:10px">
    <span class="label">Email</span><input class="input" style="margin-bottom:10px">
    <span class="label">Subject</span><input class="input" style="margin-bottom:10px">
    <span class="label">Message</span><textarea class="input" style="height:120px;margin-bottom:14px"></textarea>
    <div class="btn" style="width:100%;padding:12px">[ SEND MESSAGE ]</div>
  </div>
</div>
<div class="imgx" style="height:220px;margin-bottom:36px"><span>[ MAP / LOCATION IMAGE ]</span></div>
</div>
HTML.footer_html());

// WISHLIST
$wl = pcard('Saved Product 1').pcard('Saved Product 2').pcard('Saved Product 3')
    .pcard('Saved Product 4').pcard('Saved Product 5').pcard('Saved Product 6');
$pages['wishlist'] = page($css, header_html().<<<HTML
<div class="wrap"><div class="crumb">HOME / WISHLIST</div>
<div style="padding:28px 0 48px">
  <h1 style="font-size:26px;font-weight:800;margin-bottom:6px">Wishlist <span class="muted">(6 items)</span></h1>
  <div class="g3" style="margin:24px 0">{$wl}</div>
  <div style="display:flex;justify-content:space-between">
    <div class="btn btn-o">[ ← CONTINUE SHOPPING ]</div>
    <div class="btn btn-o">[ CLEAR WISHLIST ]</div>
  </div>
</div></div>
HTML.footer_html());

// ORDER DETAIL
$pages['order-detail'] = page($css, header_html().<<<'HTML'
<div class="wrap"><div class="crumb">HOME / PROFILE / ORDERS / ORDER #10023</div>
<div style="padding:28px 0 48px">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
    <div><div class="muted" style="font-size:12px;font-weight:700">[ ← Back to orders ]</div>
      <h1 style="font-size:24px;font-weight:800">Order #10023</h1></div>
    <div style="display:flex;gap:8px"><span class="badge">PAID</span><span class="badge">SHIPPED</span></div>
  </div>
  <div style="display:grid;grid-template-columns:1.6fr 1fr;gap:20px">
    <div class="card">
      <h2 style="font-weight:800;margin-bottom:12px">Items</h2>
      <div style="display:flex;gap:12px;border-top:1px solid #eee;padding:12px 0;align-items:center"><div class="imgx" style="width:64px;height:72px;min-height:72px"></div><div style="flex:1"><strong>Product Name</strong><div class="muted" style="font-size:12px">Qty 1 · $45.00</div></div><strong>$45.00</strong></div>
      <div style="display:flex;gap:12px;border-top:1px solid #eee;padding:12px 0;align-items:center"><div class="imgx" style="width:64px;height:72px;min-height:72px"></div><div style="flex:1"><strong>Product Name</strong><div class="muted" style="font-size:12px">Qty 1 · $28.00</div></div><strong>$28.00</strong></div>
      <div class="card" style="margin-top:16px;background:#f7f7f7"><h3 style="font-weight:800;margin-bottom:8px">Status timeline</h3>
        <div class="muted" style="font-size:12px;line-height:1.8">• Placed<br>• Paid<br>• Shipped<br>• Delivered (pending)</div>
      </div>
    </div>
    <div>
      <div class="card" style="margin-bottom:14px"><h3 style="font-weight:800;margin-bottom:10px">Summary</h3>
        <div style="font-size:13px;display:flex;justify-content:space-between;margin-bottom:6px"><span>Subtotal</span><span>$73</span></div>
        <div style="font-size:13px;display:flex;justify-content:space-between;margin-bottom:6px"><span>Shipping</span><span>$5</span></div>
        <div style="font-size:13px;display:flex;justify-content:space-between;margin-bottom:6px"><span>Tax</span><span>$5.84</span></div>
        <div style="font-weight:900;display:flex;justify-content:space-between;border-top:2px solid #111;padding-top:8px"><span>Total</span><span>$83.84</span></div>
      </div>
      <div class="card" style="margin-bottom:14px"><h3 style="font-weight:800;margin-bottom:8px">Delivery address</h3><p class="muted" style="font-size:12px">Recipient<br>Phone<br>Full address lines</p></div>
      <div class="btn" style="width:100%;margin-bottom:8px">[ DOWNLOAD INVOICE ]</div>
      <div class="btn btn-o" style="width:100%">[ REORDER ]</div>
    </div>
  </div>
</div></div>
HTML.footer_html());

// ORDER SUCCESS
$pages['order-success'] = page($css, header_html().<<<'HTML'
<div class="stepper">
  <div class="step"><span class="sn">1</span> CART</div>
  <div class="step"><span class="sn">2</span> CHECKOUT</div>
  <div class="step on"><span class="sn">3</span> COMPLETE</div>
</div>
<div class="wrap" style="padding:48px 0;max-width:720px;margin:0 auto">
  <div class="card" style="padding:36px;text-align:center">
    <div class="imgx" style="width:80px;height:80px;min-height:80px;border-radius:50%;margin:0 auto 16px"><span style="font-size:20px">✓</span></div>
    <p class="badge" style="margin-bottom:10px">ORDER CONFIRMED</p>
    <h1 style="font-size:28px;font-weight:900;margin-bottom:8px">Thank you for your order</h1>
    <p class="muted" style="margin-bottom:20px">Confirmation message and order reference.</p>
    <div class="card" style="text-align:left;background:#f7f7f7;margin-bottom:16px">
      <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:6px"><span>Order ID</span><strong>#10023</strong></div>
      <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:6px"><span>Date</span><strong>2026-07-25</strong></div>
      <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:6px"><span>Payment</span><strong>SePay / Bank</strong></div>
      <div style="display:flex;justify-content:space-between;font-size:13px"><span>Total</span><strong>$83.84</strong></div>
    </div>
    <div class="card" style="text-align:left;margin-bottom:20px"><h3 style="font-weight:800;margin-bottom:8px">Delivery address</h3><p class="muted" style="font-size:12px">Address summary placeholder</p></div>
    <div style="display:flex;gap:12px;justify-content:center">
      <div class="btn">[ VIEW ORDER ]</div>
      <div class="btn btn-o">[ CONTINUE SHOPPING ]</div>
    </div>
  </div>
</div>
HTML.footer_html());

// 404
$pages['404'] = page($css, header_html().<<<'HTML'
<div class="wrap"><div class="crumb">HOME / PAGE NOT FOUND</div>
<div style="min-height:520px;display:flex;align-items:center;justify-content:center;padding:48px 0">
  <div style="text-align:center;max-width:480px">
    <span class="badge">ERROR 404</span>
    <h1 style="font-size:36px;font-weight:900;margin:14px 0">Page Not Found</h1>
    <p class="muted" style="margin-bottom:22px">The page you are looking for doesn't exist or has been moved.</p>
    <div style="display:flex;gap:12px;justify-content:center">
      <div class="btn">[ RETURN HOME ]</div>
      <div class="btn btn-o">[ BROWSE SHOP ]</div>
    </div>
  </div>
</div></div>
HTML.footer_html());

// Write HTML files
foreach ($pages as $key => $html) {
    file_put_contents($htmlDir . DIRECTORY_SEPARATOR . $key . '.html', $html);
}

if (getenv('WIREFRAME_HTML_ONLY') === '1') {
    echo json_encode(['html_only' => true, 'pages' => array_keys($pages), 'htmlDir' => $htmlDir], JSON_PRETTY_PRINT);
    exit(0);
}

// Find Chrome/Edge/Chromium
$candidates = [
    getenv('CHROME_PATH') ?: '',
    'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe',
    'C:\\Program Files (x86)\\Google\\Chrome\\Application\\chrome.exe',
    'C:\\Program Files\\Microsoft\\Edge\\Application\\msedge.exe',
    'C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe',
    getenv('LOCALAPPDATA') . '\\Google\\Chrome\\Application\\chrome.exe',
    getenv('LOCALAPPDATA') . '\\Microsoft\\Edge\\Application\\msedge.exe',
];
$chrome = null;
foreach ($candidates as $c) {
    if ($c && is_file($c)) {
        $chrome = $c;
        break;
    }
}

if ($chrome === null) {
    fwrite(STDERR, "No Chrome/Edge found. HTML written to {$htmlDir}. Cannot screenshot.\n");
    exit(2);
}

$fileMap = [
    'index' => ['index_wireframe.png', 'home_wireframe.png'],
    'shop' => ['shop_wireframe.png'],
    'product' => ['product_wireframe.png'],
    'cart' => ['cart_wireframe.png'],
    'checkout' => ['checkout_wireframe.png'],
    'login' => ['login_wireframe.png'],
    'register' => ['register_wireframe.png'],
    'profile' => ['profile_wireframe.png'],
    'profile-setup' => ['profile-setup_wireframe.png'],
    'quiz' => ['quiz_wireframe.png'],
    'blog' => ['blog_wireframe.png'],
    'article' => ['article_wireframe.png'],
    'about' => ['about_wireframe.png'],
    'contact' => ['contact_wireframe.png'],
    'wishlist' => ['wishlist_wireframe.png'],
    'order-detail' => ['order-detail_wireframe.png'],
    'order-success' => ['order-success_wireframe.png'],
    '404' => ['404_wireframe.png'],
];

$results = [];
foreach ($fileMap as $key => $outs) {
    $htmlPath = $htmlDir . DIRECTORY_SEPARATOR . $key . '.html';
    $primary = $outDir . DIRECTORY_SEPARATOR . $outs[0];
    $fileUrl = 'file:///' . str_replace('\\', '/', $htmlPath);

    $cmd = '"' . $chrome . '"'
        . ' --headless=new --disable-gpu --hide-scrollbars'
        . ' --window-size=1440,900'
        . ' --screenshot="' . $primary . '"'
        . ' --default-background-color=FFFFFFFF'
        . ' --virtual-time-budget=5000'
        . ' "' . $fileUrl . '"';

    // Prefer full-page via CDP-less approach: use --screenshot only captures viewport.
    // Use chrome headless dump with run_all_compositor_stages - still viewport.
    // For full page, use puppeteer-like protocol via --print-to-pdf then convert? Keep viewport+tall window.

    // Measure height via a second pass is hard; use large window height.
    $cmd = '"' . $chrome . '"'
        . ' --headless=new --disable-gpu --hide-scrollbars --force-device-scale-factor=1'
        . ' --window-size=1440,5000'
        . ' --screenshot="' . $primary . '"'
        . ' "' . $fileUrl . '"';

    exec($cmd . ' 2>&1', $output, $code);

    if (!is_file($primary) || filesize($primary) < 1000) {
        // Fallback: try edge-style
        $results[] = ['key' => $key, 'ok' => false, 'error' => 'screenshot missing', 'cmd' => $cmd, 'out' => implode("\n", array_slice($output, -10))];
        continue;
    }

    // Crop whitespace bottom using GD if available for cleaner wireframes
    if (function_exists('imagecreatefrompng')) {
        $im = @imagecreatefrompng($primary);
        if ($im) {
            // keep as-is; headless may pad
            imagedestroy($im);
        }
    }

    foreach (array_slice($outs, 1) as $alias) {
        copy($primary, $outDir . DIRECTORY_SEPARATOR . $alias);
    }
    $results[] = [
        'key' => $key,
        'ok' => true,
        'file' => $outs[0],
        'bytes' => filesize($primary),
        'size' => @getimagesize($primary) ?: null,
    ];
}

echo json_encode([
    'chrome' => $chrome,
    'outDir' => $outDir,
    'count_ok' => count(array_filter($results, fn($r) => $r['ok'])),
    'count_fail' => count(array_filter($results, fn($r) => !$r['ok'])),
    'results' => $results,
], JSON_PRETTY_PRINT);
