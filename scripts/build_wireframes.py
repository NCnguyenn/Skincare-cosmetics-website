import os
import time
from playwright.sync_api import sync_playwright

OUT_DIR = r"D:\laragon\www\Lumenora\images\Anti_wwireframe"
os.makedirs(OUT_DIR, exist_ok=True)

COMMON_CSS = """
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}
body {
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    background-color: #f8fafc;
    color: #1e293b;
    line-height: 1.5;
    width: 1600px;
    margin: 0 auto;
}
.wf-container {
    width: 1400px;
    margin: 0 auto;
    padding: 0 20px;
}
/* Image Box styling with X mark */
.wf-img-box {
    background-color: #e2e8f0;
    border: 2px solid #64748b;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #334155;
    font-weight: 700;
    font-size: 13px;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    overflow: hidden;
    min-height: 80px;
}
.wf-img-box::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: linear-gradient(to top right, transparent calc(50% - 1px), #94a3b8 calc(50% - 1px), #94a3b8 calc(50% + 1px), transparent calc(50% + 1px));
}
.wf-img-box::after {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: linear-gradient(to bottom right, transparent calc(50% - 1px), #94a3b8 calc(50% - 1px), #94a3b8 calc(50% + 1px), transparent calc(50% + 1px));
}
.wf-img-label {
    position: relative;
    z-index: 2;
    background: rgba(255, 255, 255, 0.9);
    padding: 4px 10px;
    border: 1px solid #475569;
    border-radius: 4px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

/* Header */
.wf-announcement {
    background-color: #334155;
    color: #ffffff;
    text-align: center;
    padding: 8px;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 1px;
}
.wf-header {
    background: #ffffff;
    border-bottom: 2px solid #334155;
    padding: 18px 0;
}
.wf-header-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.wf-logo {
    font-size: 24px;
    font-weight: 900;
    letter-spacing: 2px;
    border: 2px solid #1e293b;
    padding: 6px 16px;
    background: #f1f5f9;
}
.wf-nav {
    display: flex;
    gap: 28px;
    font-weight: 700;
    font-size: 14px;
    color: #334155;
}
.wf-nav-item {
    border-bottom: 2px solid transparent;
    padding: 4px 0;
}
.wf-nav-item.active {
    border-bottom-color: #1e293b;
}
.wf-header-icons {
    display: flex;
    gap: 12px;
}
.wf-icon-btn {
    border: 1.5px solid #475569;
    padding: 6px 12px;
    font-size: 12px;
    font-weight: 700;
    background: #f8fafc;
    border-radius: 4px;
}

/* Footer */
.wf-newsletter {
    background: #e2e8f0;
    border-top: 2px solid #334155;
    border-bottom: 2px solid #334155;
    padding: 40px 0;
    text-align: center;
}
.wf-newsletter h3 {
    font-size: 20px;
    font-weight: 800;
    margin-bottom: 8px;
}
.wf-newsletter-form {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-top: 16px;
}
.wf-footer {
    background: #ffffff;
    padding: 50px 0 20px 0;
    border-top: 1px solid #cbd5e1;
}
.wf-footer-grid {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr 1.5fr;
    gap: 40px;
    margin-bottom: 40px;
}
.wf-footer-col h4 {
    font-size: 14px;
    font-weight: 800;
    margin-bottom: 14px;
    text-transform: uppercase;
    border-bottom: 2px solid #1e293b;
    display: inline-block;
    padding-bottom: 4px;
}
.wf-footer-col ul {
    list-style: none;
}
.wf-footer-col li {
    font-size: 13px;
    margin-bottom: 8px;
    color: #475569;
}
.wf-copyright {
    border-top: 1px solid #cbd5e1;
    padding-top: 20px;
    text-align: center;
    font-size: 12px;
    color: #64748b;
}

/* General Components */
.wf-section {
    padding: 45px 0;
}
.wf-section-title {
    text-align: center;
    font-size: 24px;
    font-weight: 800;
    margin-bottom: 24px;
    text-transform: uppercase;
    letter-spacing: 1px;
}
.wf-btn {
    display: inline-block;
    background: #334155;
    color: #ffffff;
    padding: 10px 20px;
    font-size: 13px;
    font-weight: 700;
    border: 2px solid #1e293b;
    border-radius: 4px;
    text-align: center;
}
.wf-btn-outline {
    background: #ffffff;
    color: #1e293b;
    border: 2px solid #334155;
}
.wf-card {
    background: #ffffff;
    border: 2px solid #475569;
    border-radius: 6px;
    padding: 16px;
}
.wf-input {
    width: 100%;
    padding: 10px 14px;
    border: 2px solid #64748b;
    border-radius: 4px;
    background: #ffffff;
    font-size: 13px;
    color: #475569;
}
.wf-label {
    display: block;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 6px;
    text-transform: uppercase;
    color: #334155;
}
.wf-breadcrumb {
    padding: 16px 0;
    font-size: 12px;
    font-weight: 700;
    color: #64748b;
    border-bottom: 1px solid #e2e8f0;
}
.wf-product-card {
    background: #ffffff;
    border: 2px solid #475569;
    border-radius: 6px;
    padding: 14px;
    display: flex;
    flex-direction: column;
    gap: 10px;
}
.wf-product-title {
    font-size: 14px;
    font-weight: 700;
    color: #1e293b;
}
.wf-product-price {
    font-size: 15px;
    font-weight: 800;
    color: #0f172a;
}
.wf-rating {
    font-size: 12px;
    color: #475569;
}
.wf-grid-4 {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}
.wf-grid-3 {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
}
.wf-grid-2 {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 30px;
}
.wf-badge {
    display: inline-block;
    padding: 3px 8px;
    background: #e2e8f0;
    border: 1px solid #64748b;
    font-size: 10px;
    font-weight: 800;
    border-radius: 3px;
}
.wf-stepper {
    display: flex;
    justify-content: center;
    gap: 40px;
    padding: 24px 0;
    background: #ffffff;
    border-bottom: 2px solid #e2e8f0;
}
.wf-step {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 700;
    color: #64748b;
}
.wf-step.active {
    color: #0f172a;
}
.wf-step-num {
    width: 26px;
    height: 26px;
    border-radius: 50%;
    border: 2px solid #64748b;
    display: flex;
    align-items: center;
    justify-content: center;
}
.wf-step.active .wf-step-num {
    background: #334155;
    color: #ffffff;
    border-color: #1e293b;
}
"""

def header_html(active_nav="HOME"):
    navs = ["HOME", "SHOP", "ROUTINE QUIZ", "BLOG", "ABOUT US", "CONTACT"]
    nav_items = []
    for n in navs:
        cls = "wf-nav-item active" if n == active_nav else "wf-nav-item"
        nav_items.append(f'<span class="{cls}">{n}</span>')
    return f"""
    <div class="wf-announcement">[ ANNOUNCEMENT BAR: FREE SHIPPING ON ORDERS OVER $50 ]</div>
    <div class="wf-header">
        <div class="wf-container wf-header-inner">
            <div class="wf-logo">LUMENORA</div>
            <div class="wf-nav">
                {''.join(nav_items)}
            </div>
            <div class="wf-header-icons">
                <span class="wf-icon-btn">[ 🔍 SEARCH ]</span>
                <span class="wf-icon-btn">[ ♡ WISHLIST ]</span>
                <span class="wf-icon-btn">[ 🛒 CART (2) ]</span>
                <span class="wf-icon-btn">[ 👤 ACCOUNT ]</span>
            </div>
        </div>
    </div>
    """

def footer_html():
    return """
    <div class="wf-newsletter">
        <div class="wf-container">
            <h3>[ NEWSLETTER SUBSCRIBE ]</h3>
            <p style="font-size:13px; color:#475569;">Subscribe to get special offers and skincare tips.</p>
            <div class="wf-newsletter-form">
                <input type="text" class="wf-input" style="width: 320px;" placeholder="[ Enter your email address... ]">
                <button class="wf-btn">[ SUBSCRIBE ]</button>
            </div>
        </div>
    </div>
    <div class="wf-footer">
        <div class="wf-container">
            <div class="wf-footer-grid">
                <div class="wf-footer-col">
                    <div class="wf-logo" style="display:inline-block; margin-bottom:12px;">LUMENORA</div>
                    <p style="font-size:12px; color:#475569; margin-top:8px;">Clean, organic, science-backed skincare products designed for natural radiance.</p>
                </div>
                <div class="wf-footer-col">
                    <h4>QUICK LINKS</h4>
                    <ul>
                        <li>[ Home ]</li>
                        <li>[ Shop All ]</li>
                        <li>[ Routine Quiz ]</li>
                        <li>[ About Us ]</li>
                        <li>[ Contact ]</li>
                    </ul>
                </div>
                <div class="wf-footer-col">
                    <h4>CUSTOMER CARE</h4>
                    <ul>
                        <li>[ FAQ ]</li>
                        <li>[ Shipping & Returns ]</li>
                        <li>[ Order Tracking ]</li>
                        <li>[ Privacy Policy ]</li>
                        <li>[ Terms of Service ]</li>
                    </ul>
                </div>
                <div class="wf-footer-col">
                    <h4>CONTACT INFO</h4>
                    <ul>
                        <li>[ 📍 123 Skincare Ave, HCMC ]</li>
                        <li>[ 📞 +84 123 456 789 ]</li>
                        <li>[ ✉ support@lumenora.com ]</li>
                        <li style="margin-top:10px;">[ SOCIAL: FB | IG | YT ]</li>
                    </ul>
                </div>
            </div>
            <div class="wf-copyright">
                [ COPYRIGHT © 2026 LUMENORA SKINCARE. ALL RIGHTS RESERVED. ]
            </div>
        </div>
    </div>
    """

def product_card(title="PRODUCT NAME", cat="SERUM", price="$45.00", rating="★★★★★ (24)"):
    return f"""
    <div class="wf-product-card">
        <div class="wf-img-box" style="height: 220px;">
            <span class="wf-img-label">[ PRODUCT IMAGE ]</span>
        </div>
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <span class="wf-badge">{cat}</span>
            <span style="font-size:12px; color:#64748b;">[ ♡ ]</span>
        </div>
        <div class="wf-product-title">{title}</div>
        <div class="wf-rating">{rating}</div>
        <div style="display:flex; justify-content:space-between; align-items:center; margin-top:auto;">
            <div class="wf-product-price">{price}</div>
            <div class="wf-btn" style="padding:6px 12px; font-size:11px;">[ ADD TO CART ]</div>
        </div>
    </div>
    """

pages_html = {}

# 1. INDEX / HOME
pages_html['index'] = f"""
<!DOCTYPE html>
<html>
<head><style>{COMMON_CSS}</style></head>
<body>
    {header_html("HOME")}
    
    <!-- Hero Banner -->
    <div class="wf-section" style="background:#ffffff; border-bottom:2px solid #e2e8f0; padding:60px 0;">
        <div class="wf-container wf-grid-2" style="align-items:center;">
            <div>
                <span class="wf-badge" style="margin-bottom:12px;">NEW SEASON COLLECTION</span>
                <h1 style="font-size:42px; font-weight:900; line-height:1.2; margin-bottom:16px;">RADIANT & NATURAL SKINCARE</h1>
                <p style="font-size:16px; color:#475569; margin-bottom:24px;">Discover organic, dermatologist-tested formulas for everyday glowing skin.</p>
                <div style="display:flex; gap:14px;">
                    <div class="wf-btn" style="padding:14px 28px; font-size:14px;">[ SHOP COLLECTION ]</div>
                    <div class="wf-btn wf-btn-outline" style="padding:14px 28px; font-size:14px;">[ TAKE SKIN QUIZ ]</div>
                </div>
            </div>
            <div class="wf-img-box" style="height: 420px;">
                <span class="wf-img-label">[ HERO BANNER IMAGE ]</span>
            </div>
        </div>
    </div>

    <!-- Category Grid -->
    <div class="wf-section">
        <div class="wf-container">
            <h2 class="wf-section-title">SHOP BY CATEGORY</h2>
            <div class="wf-grid-4">
                <div class="wf-card" style="text-align:center;">
                    <div class="wf-img-box" style="height: 180px; margin-bottom:12px;">
                        <span class="wf-img-label">[ CATEGORY IMAGE ]</span>
                    </div>
                    <h3 style="font-size:16px; font-weight:800;">CLEANSERS</h3>
                    <p style="font-size:12px; color:#64748b; margin-top:4px;">[ 12 Products ]</p>
                </div>
                <div class="wf-card" style="text-align:center;">
                    <div class="wf-img-box" style="height: 180px; margin-bottom:12px;">
                        <span class="wf-img-label">[ CATEGORY IMAGE ]</span>
                    </div>
                    <h3 style="font-size:16px; font-weight:800;">SERUMS & ESSENCES</h3>
                    <p style="font-size:12px; color:#64748b; margin-top:4px;">[ 18 Products ]</p>
                </div>
                <div class="wf-card" style="text-align:center;">
                    <div class="wf-img-box" style="height: 180px; margin-bottom:12px;">
                        <span class="wf-img-label">[ CATEGORY IMAGE ]</span>
                    </div>
                    <h3 style="font-size:16px; font-weight:800;">MOISTURIZERS</h3>
                    <p style="font-size:12px; color:#64748b; margin-top:4px;">[ 10 Products ]</p>
                </div>
                <div class="wf-card" style="text-align:center;">
                    <div class="wf-img-box" style="height: 180px; margin-bottom:12px;">
                        <span class="wf-img-label">[ CATEGORY IMAGE ]</span>
                    </div>
                    <h3 style="font-size:16px; font-weight:800;">SUN PROTECTION</h3>
                    <p style="font-size:12px; color:#64748b; margin-top:4px;">[ 8 Products ]</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quiz CTA Banner -->
    <div class="wf-section" style="background:#e2e8f0; border-top:2px solid #cbd5e1; border-bottom:2px solid #cbd5e1;">
        <div class="wf-container wf-grid-2" style="align-items:center;">
            <div class="wf-img-box" style="height: 280px;">
                <span class="wf-img-label">[ QUIZ BANNER IMAGE ]</span>
            </div>
            <div>
                <span class="wf-badge">PERSONALIZED CARE</span>
                <h2 style="font-size:28px; font-weight:800; margin:10px 0;">FIND YOUR PERFECT SKINCARE ROUTINE</h2>
                <p style="font-size:14px; color:#475569; margin-bottom:20px;">Answer 5 quick questions to get customized product recommendations for your skin type.</p>
                <div class="wf-btn" style="padding:12px 24px;">[ START ROUTINE QUIZ → ]</div>
            </div>
        </div>
    </div>

    <!-- Best Sellers Section -->
    <div class="wf-section">
        <div class="wf-container">
            <h2 class="wf-section-title">BEST SELLERS</h2>
            <div style="display:flex; justify-content:center; gap:16px; margin-bottom:30px;">
                <span class="wf-badge" style="padding:6px 14px; font-size:12px;">[ ALL ]</span>
                <span class="wf-badge" style="padding:6px 14px; font-size:12px; background:#fff;">[ SERUMS ]</span>
                <span class="wf-badge" style="padding:6px 14px; font-size:12px; background:#fff;">[ CREAMS ]</span>
                <span class="wf-badge" style="padding:6px 14px; font-size:12px; background:#fff;">[ CLEANSERS ]</span>
            </div>
            <div class="wf-grid-4">
                {product_card("HYDRATING HYALURONIC SERUM", "SERUM", "$45.00")}
                {product_card("GENTLE FOAMING CLEANSER", "CLEANSER", "$28.00")}
                {product_card("NOURISHING NIGHT CREAM", "CREAM", "$52.00")}
                {product_card("DAILY GLOW SUNSCREEN SPF50", "SUNSCREEN", "$34.00")}
            </div>
        </div>
    </div>

    <!-- Brand Editorial Section -->
    <div class="wf-section" style="background:#ffffff; border-top:2px solid #e2e8f0; border-bottom:2px solid #e2e8f0;">
        <div class="wf-container wf-grid-2" style="align-items:center;">
            <div>
                <h2 style="font-size:32px; font-weight:800; margin-bottom:16px;">SCIENCE MEETS NATURE</h2>
                <p style="font-size:15px; color:#475569; margin-bottom:16px;">Every Lumenora formula is crafted with sustainably sourced botanical extracts and clinically validated active ingredients.</p>
                <div style="display:flex; flex-direction:column; gap:10px; margin-bottom:24px;">
                    <div style="font-size:13px; font-weight:700;">✓ 100% Cruelty-Free & Vegan</div>
                    <div style="font-size:13px; font-weight:700;">✓ Free from Parabens & Sulfates</div>
                    <div style="font-size:13px; font-weight:700;">✓ Dermatologist Approved for Sensitive Skin</div>
                </div>
                <div class="wf-btn">[ OUR PHILOSOPHY ]</div>
            </div>
            <div class="wf-img-box" style="height: 380px;">
                <span class="wf-img-label">[ EDITORIAL STORY IMAGE ]</span>
            </div>
        </div>
    </div>

    <!-- Customer Reviews -->
    <div class="wf-section">
        <div class="wf-container">
            <h2 class="wf-section-title">WHAT OUR CUSTOMERS SAY</h2>
            <div class="wf-grid-3">
                <div class="wf-card">
                    <div style="font-size:14px; margin-bottom:8px;">★★★★★</div>
                    <p style="font-size:13px; color:#475569; font-style:italic; margin-bottom:14px;">"The Hyaluronic Serum completely transformed my dry skin in two weeks. Highly recommended!"</p>
                    <div style="display:flex; align-items:center; gap:10px;">
                        <div class="wf-img-box" style="width:40px; height:40px; min-height:40px; border-radius:50%;"></div>
                        <div>
                            <div style="font-size:13px; font-weight:700;">Sarah M.</div>
                            <div style="font-size:11px; color:#64748b;">Verified Buyer</div>
                        </div>
                    </div>
                </div>
                <div class="wf-card">
                    <div style="font-size:14px; margin-bottom:8px;">★★★★★</div>
                    <p style="font-size:13px; color:#475569; font-style:italic; margin-bottom:14px;">"Gentle cleanser that doesn't strip the skin. Smells subtle and natural."</p>
                    <div style="display:flex; align-items:center; gap:10px;">
                        <div class="wf-img-box" style="width:40px; height:40px; min-height:40px; border-radius:50%;"></div>
                        <div>
                            <div style="font-size:13px; font-weight:700;">David K.</div>
                            <div style="font-size:11px; color:#64748b;">Verified Buyer</div>
                        </div>
                    </div>
                </div>
                <div class="wf-card">
                    <div style="font-size:14px; margin-bottom:8px;">★★★★★</div>
                    <p style="font-size:13px; color:#475569; font-style:italic; margin-bottom:14px;">"The routine quiz picked the exact products my combination skin needed!"</p>
                    <div style="display:flex; align-items:center; gap:10px;">
                        <div class="wf-img-box" style="width:40px; height:40px; min-height:40px; border-radius:50%;"></div>
                        <div>
                            <div style="font-size:13px; font-weight:700;">Elena R.</div>
                            <div style="font-size:11px; color:#64748b;">Verified Buyer</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Blog Tips Section -->
    <div class="wf-section" style="background:#ffffff; border-top:2px solid #e2e8f0;">
        <div class="wf-container">
            <h2 class="wf-section-title">LATEST FROM OUR JOURNAL</h2>
            <div class="wf-grid-3">
                <div class="wf-card">
                    <div class="wf-img-box" style="height: 180px; margin-bottom:12px;">
                        <span class="wf-img-label">[ BLOG THUMBNAIL ]</span>
                    </div>
                    <span class="wf-badge">ROUTINES</span>
                    <h3 style="font-size:16px; font-weight:700; margin:8px 0;">5 Steps to Building a Morning Skincare Routine</h3>
                    <p style="font-size:12px; color:#64748b; margin-bottom:12px;">Learn how layer products correctly for maximum absorption and glowing results...</p>
                    <div style="font-size:12px; font-weight:700; color:#1e293b;">[ READ ARTICLE → ]</div>
                </div>
                <div class="wf-card">
                    <div class="wf-img-box" style="height: 180px; margin-bottom:12px;">
                        <span class="wf-img-label">[ BLOG THUMBNAIL ]</span>
                    </div>
                    <span class="wf-badge">INGREDIENTS</span>
                    <h3 style="font-size:16px; font-weight:700; margin:8px 0;">Why Hyaluronic Acid is Essential for Dehydrated Skin</h3>
                    <p style="font-size:12px; color:#64748b; margin-bottom:12px;">Discover the hydration hero ingredient that holds 1000x its weight in water...</p>
                    <div style="font-size:12px; font-weight:700; color:#1e293b;">[ READ ARTICLE → ]</div>
                </div>
                <div class="wf-card">
                    <div class="wf-img-box" style="height: 180px; margin-bottom:12px;">
                        <span class="wf-img-label">[ BLOG THUMBNAIL ]</span>
                    </div>
                    <span class="wf-badge">SUN CARE</span>
                    <h3 style="font-size:16px; font-weight:700; margin:8px 0;">The Truth About Mineral vs Chemical Sunscreen</h3>
                    <p style="font-size:12px; color:#64748b; margin-bottom:12px;">Understanding UV filters and choosing the right protection for your skin...</p>
                    <div style="font-size:12px; font-weight:700; color:#1e293b;">[ READ ARTICLE → ]</div>
                </div>
            </div>
        </div>
    </div>

    {footer_html()}
</body>
</html>
"""

# 2. SHOP
pages_html['shop'] = f"""
<!DOCTYPE html>
<html>
<head><style>{COMMON_CSS}</style></head>
<body>
    {header_html("SHOP")}
    <div class="wf-container">
        <div class="wf-breadcrumb">HOME / SHOP ALL PRODUCTS</div>
        <div style="padding: 20px 0;">
            <h1 style="font-size: 32px; font-weight: 800;">SHOP ALL PRODUCTS</h1>
            <p style="color:#64748b; font-size:14px;">Explore our full range of clean, organic skincare formulas.</p>
        </div>
        
        <div style="display: grid; grid-template-columns: 280px 1fr; gap: 30px; margin-bottom: 50px;">
            <!-- Left Sidebar Filters -->
            <div>
                <div class="wf-card" style="display:flex; flex-direction:column; gap:20px;">
                    <div>
                        <span class="wf-label">SEARCH</span>
                        <input type="text" class="wf-input" placeholder="[ 🔍 Search product... ]">
                    </div>
                    <div>
                        <span class="wf-label">CATEGORIES</span>
                        <div style="display:flex; flex-direction:column; gap:8px; font-size:13px;">
                            <label><input type="checkbox" checked> All Products (36)</label>
                            <label><input type="checkbox"> Cleansers (12)</label>
                            <label><input type="checkbox"> Serums & Essences (18)</label>
                            <label><input type="checkbox"> Moisturizers (10)</label>
                            <label><input type="checkbox"> Sunscreens (8)</label>
                            <label><input type="checkbox"> Masks & Treatments (6)</label>
                        </div>
                    </div>
                    <div>
                        <span class="wf-label">PRICE RANGE</span>
                        <div class="wf-img-box" style="height: 40px; min-height: 40px; margin-bottom: 10px;">
                            <span class="wf-img-label">[ SLIDER: $10 - $100 ]</span>
                        </div>
                        <div style="display:flex; gap:10px;">
                            <input type="text" class="wf-input" value="$10">
                            <input type="text" class="wf-input" value="$100">
                        </div>
                    </div>
                    <div>
                        <span class="wf-label">SKIN TYPE</span>
                        <div style="display:flex; flex-direction:column; gap:8px; font-size:13px;">
                            <label><input type="checkbox"> Dry Skin</label>
                            <label><input type="checkbox"> Oily Skin</label>
                            <label><input type="checkbox"> Combination Skin</label>
                            <label><input type="checkbox"> Sensitive Skin</label>
                        </div>
                    </div>
                    <div>
                        <span class="wf-label">RATING</span>
                        <div style="display:flex; flex-direction:column; gap:8px; font-size:13px;">
                            <label><input type="checkbox"> ★★★★★ (5 Stars)</label>
                            <label><input type="checkbox"> ★★★★☆ (4 Stars & Up)</label>
                        </div>
                    </div>
                    <div class="wf-btn wf-btn-outline" style="text-align:center;">[ RESET FILTERS ]</div>
                </div>
            </div>

            <!-- Right Main Product Grid -->
            <div>
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; background:#ffffff; padding:12px 16px; border:2px solid #cbd5e1; border-radius:6px;">
                    <div style="font-size:13px; font-weight:700;">Showing 1–12 of 36 results</div>
                    <div style="display:flex; gap:16px; align-items:center;">
                        <span style="font-size:12px; font-weight:700;">[ VIEW: ▦ ▤ ]</span>
                        <select class="wf-input" style="width:180px; padding:6px 10px;"><option>[ Sort by: Featured ▾ ]</option></select>
                    </div>
                </div>
                
                <div class="wf-grid-3">
                    {product_card("HYDRATING SERUM", "SERUM", "$45.00")}
                    {product_card("FOAMING CLEANSER", "CLEANSER", "$28.00")}
                    {product_card("NIGHT REPAIR CREAM", "MOISTURIZER", "$52.00")}
                    {product_card("DAILY SUNSCREEN SPF50", "SUNSCREEN", "$34.00")}
                    {product_card("VITAMIN C BRIGHTENING", "SERUM", "$48.00")}
                    {product_card("EXFOLIATING TONER", "CLEANSER", "$30.00")}
                    {product_card("CALMING SOOTHING GEL", "MOISTURIZER", "$38.00")}
                    {product_card("CLAY PURIFYING MASK", "TREATMENT", "$40.00")}
                    {product_card("EYE RECOVERY BALM", "CREAM", "$42.00")}
                    {product_card("REPLENISHING FACE OIL", "OIL", "$55.00")}
                    {product_card("LIP SLEEPING MASK", "LIP CARE", "$18.00")}
                    {product_card("GENTLE PEELING SCRUB", "EXFOLIATOR", "$32.00")}
                </div>

                <!-- Pagination -->
                <div style="display:flex; justify-content:center; gap:8px; margin-top:40px;">
                    <div class="wf-btn wf-btn-outline">[ PREV ]</div>
                    <div class="wf-btn">[ 1 ]</div>
                    <div class="wf-btn wf-btn-outline">[ 2 ]</div>
                    <div class="wf-btn wf-btn-outline">[ 3 ]</div>
                    <div class="wf-btn wf-btn-outline">[ NEXT ]</div>
                </div>
            </div>
        </div>
    </div>
    {footer_html()}
</body>
</html>
"""

# 3. PRODUCT
pages_html['product'] = f"""
<!DOCTYPE html>
<html>
<head><style>{COMMON_CSS}</style></head>
<body>
    {header_html("SHOP")}
    <div class="wf-container">
        <div class="wf-breadcrumb">HOME / SHOP / SERUMS & ESSENCES / HYDRATING HYALURONIC SERUM</div>
        
        <!-- Product Details Main 2 Columns -->
        <div class="wf-grid-2" style="margin: 30px 0;">
            <div>
                <div class="wf-img-box" style="height: 480px; margin-bottom: 16px;">
                    <span class="wf-img-label">[ MAIN PRODUCT IMAGE ]</span>
                </div>
                <div class="wf-grid-4">
                    <div class="wf-img-box" style="height: 100px;"><span class="wf-img-label">[ THUMB 1 ]</span></div>
                    <div class="wf-img-box" style="height: 100px;"><span class="wf-img-label">[ THUMB 2 ]</span></div>
                    <div class="wf-img-box" style="height: 100px;"><span class="wf-img-label">[ THUMB 3 ]</span></div>
                    <div class="wf-img-box" style="height: 100px;"><span class="wf-img-label">[ THUMB 4 ]</span></div>
                </div>
            </div>
            
            <div style="display:flex; flex-direction:column; gap:16px;">
                <div>
                    <span class="wf-badge">BEST SELLER</span>
                    <h1 style="font-size:32px; font-weight:800; margin-top:8px;">HYDRATING HYALURONIC SERUM</h1>
                    <div class="wf-rating" style="margin-top:6px;">★★★★★ (48 Customer Reviews)</div>
                </div>
                <div style="font-size:28px; font-weight:900; color:#0f172a;">$45.00 <span style="font-size:14px; color:#16a34a; font-weight:700;">[ IN STOCK ]</span></div>
                <p style="font-size:14px; color:#475569;">A lightweight, deeply penetrating serum containing triple-molecular hyaluronic acid to lock in moisture for 24 hours.</p>
                
                <div>
                    <span class="wf-label">KEY INGREDIENTS</span>
                    <div style="display:flex; gap:8px;">
                        <span class="wf-badge">HYALURONIC ACID</span>
                        <span class="wf-badge">NIACINAMIDE 5%</span>
                        <span class="wf-badge">ORGANIC ALOE VERA</span>
                    </div>
                </div>

                <div>
                    <span class="wf-label">SELECT SIZE</span>
                    <div style="display:flex; gap:10px;">
                        <div class="wf-btn" style="padding:8px 16px;">30ml ($45)</div>
                        <div class="wf-btn wf-btn-outline" style="padding:8px 16px;">50ml ($68)</div>
                    </div>
                </div>

                <div>
                    <span class="wf-label">QUANTITY</span>
                    <div style="display:flex; gap:10px; align-items:center;">
                        <div style="display:flex; border:2px solid #475569; border-radius:4px; overflow:hidden;">
                            <button style="padding:8px 14px; background:#e2e8f0; border:none; font-weight:800;">-</button>
                            <input type="text" value="1" style="width:40px; text-align:center; border:none; font-weight:800;">
                            <button style="padding:8px 14px; background:#e2e8f0; border:none; font-weight:800;">+</button>
                        </div>
                    </div>
                </div>

                <div style="display:flex; gap:14px; margin-top:10px;">
                    <div class="wf-btn" style="flex:2; padding:14px; font-size:14px; text-align:center;">[ ADD TO CART ]</div>
                    <div class="wf-btn wf-btn-outline" style="flex:1; padding:14px; font-size:14px; text-align:center;">[ BUY NOW ]</div>
                    <div class="wf-btn wf-btn-outline" style="padding:14px; font-size:14px;">[ ♡ ]</div>
                </div>

                <div class="wf-card" style="margin-top:10px; font-size:12px; color:#475569; display:flex; flex-direction:column; gap:6px;">
                    <div>✓ Free Shipping on orders over $50</div>
                    <div>✓ 30-Day Money Back Guarantee</div>
                    <div>✓ Dermatologist Tested & Cruelty-Free</div>
                </div>
            </div>
        </div>

        <!-- Product Tabs -->
        <div class="wf-card" style="margin-bottom:40px;">
            <div style="display:flex; gap:20px; border-bottom:2px solid #e2e8f0; padding-bottom:12px; margin-bottom:20px; font-weight:800; font-size:14px;">
                <span style="border-bottom:2px solid #1e293b; padding-bottom:12px;">DESCRIPTION</span>
                <span style="color:#64748b;">INGREDIENTS</span>
                <span style="color:#64748b;">HOW TO USE</span>
                <span style="color:#64748b;">REVIEWS (48)</span>
            </div>
            <div style="font-size:14px; color:#475569; display:flex; flex-direction:column; gap:12px;">
                <p>Our Hydrating Hyaluronic Serum is formulated to replenish moisture levels in dehydrated skin while restoring skin elasticity and softness.</p>
                <h4 style="font-size:14px; font-weight:700; color:#1e293b;">BENEFITS:</h4>
                <ul style="padding-left:20px;">
                    <li>Deep multi-layer hydration</li>
                    <li>Plumps fine lines and smooths skin texture</li>
                    <li>Soothes redness and strengthens skin barrier</li>
                </ul>
            </div>
        </div>

        <!-- Recommended Products -->
        <div class="wf-section">
            <h2 class="wf-section-title">YOU MAY ALSO LIKE</h2>
            <div class="wf-grid-4">
                {product_card("GENTLE CLEANSER", "CLEANSER", "$28.00")}
                {product_card("NIGHT REPAIR CREAM", "CREAM", "$52.00")}
                {product_card("DAILY SUNSCREEN", "SUNSCREEN", "$34.00")}
                {product_card("CALMING GEL", "MOISTURIZER", "$38.00")}
            </div>
        </div>
    </div>
    {footer_html()}
</body>
</html>
"""

# 4. CART
pages_html['cart'] = f"""
<!DOCTYPE html>
<html>
<head><style>{COMMON_CSS}</style></head>
<body>
    {header_html("SHOP")}
    <div class="wf-stepper">
        <div class="wf-step active"><span class="wf-step-num">1</span> SHOPPING CART</div>
        <div class="wf-step"><span class="wf-step-num">2</span> CHECKOUT</div>
        <div class="wf-step"><span class="wf-step-num">3</span> ORDER COMPLETE</div>
    </div>
    
    <div class="wf-container" style="margin: 40px auto;">
        <h1 style="font-size:28px; font-weight:800; margin-bottom:24px;">YOUR SHOPPING CART (2 ITEMS)</h1>
        
        <div style="display:grid; grid-template-columns: 2fr 1fr; gap:30px;">
            <!-- Left Items List -->
            <div>
                <div class="wf-card" style="padding:0; overflow:hidden;">
                    <table style="width:100%; border-collapse:collapse; text-align:left; font-size:13px;">
                        <thead style="background:#e2e8f0; border-bottom:2px solid #cbd5e1; font-weight:800;">
                            <tr>
                                <th style="padding:14px;">PRODUCT</th>
                                <th style="padding:14px;">PRICE</th>
                                <th style="padding:14px;">QUANTITY</th>
                                <th style="padding:14px;">TOTAL</th>
                                <th style="padding:14px;">ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr style="border-bottom:1px solid #e2e8f0;">
                                <td style="padding:14px; display:flex; gap:12px; align-items:center;">
                                    <div class="wf-img-box" style="width:60px; height:60px; min-height:60px;"></div>
                                    <div>
                                        <div style="font-weight:700;">Hydrating Hyaluronic Serum</div>
                                        <div style="font-size:11px; color:#64748b;">Size: 30ml</div>
                                    </div>
                                </td>
                                <td style="padding:14px; font-weight:700;">$45.00</td>
                                <td style="padding:14px;">
                                    <div style="display:inline-flex; border:1.5px solid #64748b; border-radius:3px;">
                                        <button style="padding:4px 8px;">-</button>
                                        <input type="text" value="1" style="width:30px; text-align:center; border:none;">
                                        <button style="padding:4px 8px;">+</button>
                                    </div>
                                </td>
                                <td style="padding:14px; font-weight:800;">$45.00</td>
                                <td style="padding:14px;"><span style="color:#ef4444; font-weight:700; cursor:pointer;">[ 🗑 ]</span></td>
                            </tr>
                            <tr style="border-bottom:1px solid #e2e8f0;">
                                <td style="padding:14px; display:flex; gap:12px; align-items:center;">
                                    <div class="wf-img-box" style="width:60px; height:60px; min-height:60px;"></div>
                                    <div>
                                        <div style="font-weight:700;">Gentle Foaming Cleanser</div>
                                        <div style="font-size:11px; color:#64748b;">Size: 150ml</div>
                                    </div>
                                </td>
                                <td style="padding:14px; font-weight:700;">$28.00</td>
                                <td style="padding:14px;">
                                    <div style="display:inline-flex; border:1.5px solid #64748b; border-radius:3px;">
                                        <button style="padding:4px 8px;">-</button>
                                        <input type="text" value="1" style="width:30px; text-align:center; border:none;">
                                        <button style="padding:4px 8px;">+</button>
                                    </div>
                                </td>
                                <td style="padding:14px; font-weight:800;">$28.00</td>
                                <td style="padding:14px;"><span style="color:#ef4444; font-weight:700; cursor:pointer;">[ 🗑 ]</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div style="display:flex; justify-content:space-between; margin-top:20px;">
                    <div class="wf-btn wf-btn-outline">[ ← CONTINUE SHOPPING ]</div>
                    <div class="wf-btn wf-btn-outline">[ CLEAR CART ]</div>
                </div>
            </div>

            <!-- Right Summary Card -->
            <div>
                <div class="wf-card" style="display:flex; flex-direction:column; gap:16px;">
                    <h3 style="font-size:18px; font-weight:800; border-bottom:2px solid #e2e8f0; padding-bottom:10px;">ORDER SUMMARY</h3>
                    <div style="display:flex; justify-content:space-between; font-size:13px;">
                        <span>Subtotal</span>
                        <span style="font-weight:700;">$73.00</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; font-size:13px;">
                        <span>Estimated Shipping</span>
                        <span style="font-weight:700;">$5.00</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; font-size:13px;">
                        <span>Tax</span>
                        <span style="font-weight:700;">$5.84</span>
                    </div>
                    
                    <div style="border-top:1px dashed #cbd5e1; padding-top:12px;">
                        <span class="wf-label">PROMO CODE</span>
                        <div style="display:flex; gap:8px;">
                            <input type="text" class="wf-input" placeholder="[ Enter code... ]">
                            <div class="wf-btn" style="padding:8px 14px;">[ APPLY ]</div>
                        </div>
                    </div>

                    <div style="border-top:2px solid #1e293b; padding-top:12px; display:flex; justify-content:space-between; font-size:18px; font-weight:900;">
                        <span>TOTAL</span>
                        <span>$83.84</span>
                    </div>

                    <div class="wf-btn" style="padding:14px; font-size:14px; text-align:center;">[ PROCEED TO CHECKOUT → ]</div>
                    <div style="text-align:center; font-size:11px; color:#64748b;">[ SECURE PAYMENT: VISA | MC | SEPAY ]</div>
                </div>
            </div>
        </div>
    </div>
    {footer_html()}
</body>
</html>
"""

# 5. CHECKOUT
pages_html['checkout'] = f"""
<!DOCTYPE html>
<html>
<head><style>{COMMON_CSS}</style></head>
<body>
    {header_html("SHOP")}
    <div class="wf-stepper">
        <div class="wf-step"><span class="wf-step-num">1</span> SHOPPING CART</div>
        <div class="wf-step active"><span class="wf-step-num">2</span> CHECKOUT</div>
        <div class="wf-step"><span class="wf-step-num">3</span> ORDER COMPLETE</div>
    </div>
    
    <div class="wf-container" style="margin: 40px auto;">
        <h1 style="font-size:28px; font-weight:800; margin-bottom:24px;">CHECKOUT DETAILS</h1>
        
        <div style="display:grid; grid-template-columns: 1.8fr 1.2fr; gap:30px;">
            <!-- Left Form Area -->
            <div style="display:flex; flex-direction:column; gap:24px;">
                <div class="wf-card">
                    <h3 style="font-size:16px; font-weight:800; margin-bottom:14px;">1. CONTACT INFORMATION</h3>
                    <div style="display:flex; flex-direction:column; gap:12px;">
                        <div>
                            <span class="wf-label">EMAIL ADDRESS</span>
                            <input type="text" class="wf-input" value="user@example.com">
                        </div>
                        <div>
                            <span class="wf-label">PHONE NUMBER</span>
                            <input type="text" class="wf-input" placeholder="[ +84 123 456 789 ]">
                        </div>
                    </div>
                </div>

                <div class="wf-card">
                    <h3 style="font-size:16px; font-weight:800; margin-bottom:14px;">2. SHIPPING ADDRESS</h3>
                    <div style="display:flex; flex-direction:column; gap:12px;">
                        <div>
                            <span class="wf-label">FULL NAME</span>
                            <input type="text" class="wf-input" placeholder="[ Enter full name ]">
                        </div>
                        <div>
                            <span class="wf-label">STREET ADDRESS</span>
                            <input type="text" class="wf-input" placeholder="[ House number & street name ]">
                        </div>
                        <div class="wf-grid-2">
                            <div>
                                <span class="wf-label">CITY / PROVINCE</span>
                                <input type="text" class="wf-input" placeholder="[ Select City ▾ ]">
                            </div>
                            <div>
                                <span class="wf-label">DISTRICT</span>
                                <input type="text" class="wf-input" placeholder="[ Select District ▾ ]">
                            </div>
                        </div>
                        <div>
                            <span class="wf-label">ORDER NOTES (OPTIONAL)</span>
                            <textarea class="wf-input" style="height:60px;" placeholder="[ Delivery instructions... ]"></textarea>
                        </div>
                    </div>
                </div>

                <div class="wf-card">
                    <h3 style="font-size:16px; font-weight:800; margin-bottom:14px;">3. PAYMENT METHOD</h3>
                    <div style="display:flex; flex-direction:column; gap:10px;">
                        <label class="wf-card" style="display:flex; align-items:center; gap:10px;">
                            <input type="radio" name="payment">
                            <span style="font-weight:700; font-size:13px;">Credit / Debit Card (Visa, MasterCard)</span>
                        </label>
                        <label class="wf-card" style="display:flex; align-items:center; gap:10px; background:#f1f5f9;">
                            <input type="radio" name="payment" checked>
                            <span style="font-weight:700; font-size:13px;">Bank Transfer / SePay QR Code</span>
                        </label>
                        <div style="padding:14px; background:#ffffff; border:1px solid #cbd5e1; border-radius:4px; text-align:center;">
                            <div class="wf-img-box" style="width:180px; height:180px; margin:0 auto 10px auto;">
                                <span class="wf-img-label">[ SEPAY QR CODE ]</span>
                            </div>
                            <div style="font-size:12px; font-weight:700;">Scan QR code with your Banking App</div>
                        </div>
                        <label class="wf-card" style="display:flex; align-items:center; gap:10px;">
                            <input type="radio" name="payment">
                            <span style="font-weight:700; font-size:13px;">Cash on Delivery (COD)</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Right Summary Area -->
            <div>
                <div class="wf-card" style="display:flex; flex-direction:column; gap:16px;">
                    <h3 style="font-size:18px; font-weight:800; border-bottom:2px solid #e2e8f0; padding-bottom:10px;">YOUR ORDER SUMMARY</h3>
                    
                    <div style="display:flex; flex-direction:column; gap:12px;">
                        <div style="display:flex; gap:10px; align-items:center;">
                            <div class="wf-img-box" style="width:50px; height:50px; min-height:50px;"></div>
                            <div style="flex:1; font-size:12px;">
                                <div style="font-weight:700;">Hydrating Serum</div>
                                <div style="color:#64748b;">Qty: 1</div>
                            </div>
                            <div style="font-weight:700; font-size:13px;">$45.00</div>
                        </div>
                        <div style="display:flex; gap:10px; align-items:center;">
                            <div class="wf-img-box" style="width:50px; height:50px; min-height:50px;"></div>
                            <div style="flex:1; font-size:12px;">
                                <div style="font-weight:700;">Foaming Cleanser</div>
                                <div style="color:#64748b;">Qty: 1</div>
                            </div>
                            <div style="font-weight:700; font-size:13px;">$28.00</div>
                        </div>
                    </div>

                    <div style="border-top:1px solid #cbd5e1; padding-top:12px; display:flex; flex-direction:column; gap:8px; font-size:13px;">
                        <div style="display:flex; justify-content:space-between;"><span>Subtotal</span><span>$73.00</span></div>
                        <div style="display:flex; justify-content:space-between;"><span>Shipping</span><span>$5.00</span></div>
                        <div style="display:flex; justify-content:space-between;"><span>Tax</span><span>$5.84</span></div>
                    </div>

                    <div style="border-top:2px solid #1e293b; padding-top:12px; display:flex; justify-content:space-between; font-size:18px; font-weight:900;">
                        <span>GRAND TOTAL</span>
                        <span>$83.84</span>
                    </div>

                    <div class="wf-btn" style="padding:14px; font-size:14px; text-align:center; margin-top:10px;">[ PLACE ORDER NOW ]</div>
                </div>
            </div>
        </div>
    </div>
    {footer_html()}
</body>
</html>
"""

print("Index, Shop, Product, Cart, Checkout HTML created.")
