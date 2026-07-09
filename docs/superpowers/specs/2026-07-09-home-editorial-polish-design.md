# Lumenora Home Page — Editorial Magazine Polish

**Approach**: Magazine Spread (Approach A)
**Scope**: Polish + Editorial touches — giữ nguyên content flow, thêm art direction elements
**Goal**: Nâng home page từ 7.5/10 lên 9/10 art direction. Giao diện mang cảm giác tạp chí nghệ thuật mỹ phẩm, nhưng trên hết đây là website **BÁN** mỹ phẩm — mọi yếu tố editorial đều phục vụ conversion.

---

## Quyết Định Đã Thống Nhất

| Câu hỏi | Trả lời |
|----------|---------|
| Mức độ thay đổi | Polish + Editorial touches, KHÔNG thay đổi content flow |
| Header | **Giữ nguyên hoàn toàn** — đã rất tốt |
| Ảnh hero/banner/ritual | Giữ ảnh hiện tại, chỉ tối ưu format (WebP) + srcset |
| Product card features | Thêm rating stars + quick-view overlay modal |
| Footer | Giữ nguyên, không thêm gì |
| Đánh số trang lề trái | **KHÔNG** — bỏ, vì đây là website bán hàng, không phải tạp chí in |

---

## 1. Yếu Tố Tạp Chí Nghệ Thuật (Editorial Elements)

Thêm các chi tiết nhận diện editorial xen kẽ giữa sections hiện tại, nhưng luôn phục vụ mục đích bán hàng.

### 1.1 Dải Phân Cách Tạp Chí (Folio Strip)

Một dải mảnh ngang full-width, đặt giữa mỗi section transition:

```
─── Lumenora · The Quiet Ritual Issue ───
```

**Thông số kỹ thuật:**
- Element: `<div class="qam-folio">` chứa `<span>` text
- Font: Manrope (`--font-body`), 10px, uppercase, `letter-spacing: 0.2em`
- Color: `rgba(23, 20, 17, 0.35)`
- Border: `1px solid rgba(23, 20, 17, 0.06)` top + bottom
- Padding: `1.2rem 0`
- Text-align: center
- Vị trí: giữa Hero→Why, Why→Sale, Sale→Best Sellers, Best Sellers→Products, Products→Ritual, Ritual→Reviews, Reviews→Newsletter

**Dark mode:** border `rgba(240,236,232,0.06)`, color `rgba(240,236,232,0.3)`

### 1.2 Trích Dẫn Nghệ Thuật (Pull Quote)

Một blockquote editorial lớn giữa section "Why Choose" và "Sale Banner":

```
"Skincare is not correction. It is composition."
```

**Thông số kỹ thuật:**
- Element: `<blockquote class="qam-pull-quote">`
- Font: Cormorant Garamond, `clamp(2rem, 4vw, 3.5rem)`, italic, weight 400
- Color: `--qam-clay` (#9f6759)
- Text-align: center
- Max-width: `42ch`
- Margin: `0 auto`
- Padding: `4rem 2rem`
- Trang trí: gạch nối dài (`—`) trên và dưới quote, color `rgba(23,20,17,0.12)`, font-size 2rem
- Animation: fade-in + translateY nhẹ khi scroll vào viewport

### 1.3 Hiệu Ứng Chiều Sâu Ảnh Hero (Parallax)

Ảnh cover hero di chuyển nhẹ khi scroll, tạo chiều sâu.

**Thông số kỹ thuật:**
- JS: `requestAnimationFrame` loop set `--scroll-y` CSS custom property trên `.qam-hero-media`
- CSS: `transform: translateY(calc(var(--scroll-y, 0) * 0.12))`
- Chỉ active khi hero visible (IntersectionObserver)
- `will-change: transform` trên `.qam-hero-media`
- Tự động tắt nếu người dùng bật `prefers-reduced-motion: reduce`

---

## 2. Nâng Cấp Banner Khuyến Mãi

### 2.1 Bỏ Emoji — Thay Bằng Text Chips Tối Giản

**Hiện tại (lệch tone quiet luxury):**
```html
<span>☀️ Sunscreen SPF 50 — 18% Off</span>
<span>🍃 Deep Cleansing — 20% Off</span>
<span>💧 Moisturizing Gel — 15% Off</span>
```

**Mới (tối giản, sang trọng):**
```html
<span>SPF 50 · –18%</span>
<span>Deep Cleanse · –20%</span>
<span>Hydration · –15%</span>
```

**Thông số kỹ thuật chip:**
- Background: `rgba(255, 255, 255, 0.10)`
- Border: `1px solid rgba(255, 255, 255, 0.16)`
- Backdrop-filter: `blur(8px)`
- Font: Manrope 10.5px, weight 600, `letter-spacing: 0.08em`
- Padding: `0.4rem 0.9rem`
- Border-radius: `100px` (pill)
- Không icon, không emoji — chỉ typography thuần túy

### 2.2 Nút Lời Mời (Banner CTA)

**Hiện tại:** `"Shop The Event →"`
**Mới:** `"ENTER THE EVENT"`

- Bỏ mũi tên `→`
- Chữ in hoa, letter-spacing 0.18em
- Border: `1px solid rgba(255, 255, 255, 0.35)`
- Hover: nền kính mờ sáng lên — `background: rgba(255,255,255,0.22)`

---

## 3. Tăng Chuyển Đổi cho Thẻ Sản Phẩm (Product Cards)

### 3.1 Đánh Giá Sao & Số Lượt Review

Thêm ngay sau dòng phân loại sản phẩm, trước tên sản phẩm:

```html
<div class="qam-card-rating">
  <span class="qam-stars">★★★★★</span>
  <span class="qam-rating-text">4.8 (124)</span>
</div>
```

**Thông số kỹ thuật:**
- Màu ngôi sao: `--qam-gold` (#b79a63)
- Cỡ chữ sao: 11px
- Màu chữ rating: `--qam-muted`, 10.5px, font-weight 500
- Margin-bottom: `0.4rem`
- Dữ liệu từ: `products.json` — thêm trường `rating` và `reviews` cho mỗi sản phẩm

### 3.2 Xem Nhanh Sản Phẩm (Quick View)

**Khi di chuột vào ảnh sản phẩm (Overlay):**

```html
<div class="qam-quick-view-trigger">
  <button class="qam-quick-view-btn">QUICK VIEW</button>
</div>
```

- Lớp phủ: `rgba(23, 20, 17, 0.25)`, transition opacity 300ms
- Chỉ hiển thị trên desktop hover, ẩn trên thiết bị cảm ứng
- Nút pill: `background: rgba(255,255,255,0.85)`, `backdrop-filter: blur(8px)`
- Font: Manrope 10px, weight 700, uppercase

**Khi bấm — Modal Xem Nhanh:**

```html
<div class="qam-qv-modal" id="quickViewModal">
  <div class="qam-qv-backdrop"></div>
  <div class="qam-qv-content">
    <button class="qam-qv-close">&times;</button>
    <div class="qam-qv-image"><!-- ảnh sản phẩm lớn --></div>
    <div class="qam-qv-info">
      <!-- phân loại, đánh giá, tên, giá, mô tả, nút thêm giỏ, link xem chi tiết -->
    </div>
  </div>
</div>
```

**Thông số modal:**
- Nền phủ: `rgba(23, 20, 17, 0.5)`, `backdrop-filter: blur(12px)`
- Nội dung: max-width `900px`, nền trắng, bo góc `8px`
- Bố cục: CSS Grid 2 cột — ảnh 55% | thông tin 45%
- Ảnh: tỷ lệ 4/5, object-fit cover
- Padding thông tin: `2.5rem`
- Nút đóng: tròn `24px`, góc trên phải, hover xoay nhẹ
- Animation mở: scale(0.95) → scale(1) + opacity, 350ms ease-spring
- Phím ESC đóng modal, khóa cuộn trang khi mở

### 3.3 Tinh Chỉnh Thẻ

- Bo góc: `6px` → `8px`
- Nút Add-to-cart: bo góc dưới `0 0 8px 8px` khớp với thẻ

---

## 4. Dọn Dẹp CSS & Điều Khiển Conveyor

### 4.1 Loại Bỏ CSS Trùng Lặp

**Vấn đề:** `.qam-hero` được khai báo ở dòng 2582 VÀ bị override ở dòng 5548 với `!important`:
```css
/* Dòng 5548 — override thừa */
.qam-hero {
  background: var(--qam-ivory) !important;
}
```

**Cách sửa:** Gộp `background` vào khai báo gốc ở dòng 2582, xóa override ở dòng 5548. Quét và sửa tương tự cho tất cả `!important` overrides thừa trong phạm vi qam-*.

### 4.2 Nút Tạm Dừng Dải Best Sellers (Conveyor Belt)

Thêm nút pause/play:

```html
<button class="qam-conveyor-toggle" aria-label="Tạm dừng tự cuộn">
  <i class="fa-solid fa-pause"></i>
</button>
```

**Thông số kỹ thuật:**
- Vị trí: góc dưới phải của `.qam-best-conveyor`
- Kích thước: tròn 32px
- Style kính mờ: `background: rgba(255,255,255,0.7)`, `backdrop-filter: blur(6px)`, `border: 1px solid rgba(23,20,17,0.08)`
- Icon chuyển đổi: `fa-pause` ↔ `fa-play`
- Khi di chuột vào dải → dừng tự cuộn (CSS `animation-play-state: paused`)
- Khi bấm nút → dừng/chạy vĩnh viễn

### 4.3 Tinh Chỉnh Mobile

- **Banner overlay:** padding `2rem 1.5rem` trên mobile (giảm từ `3rem 4rem`)
- **Nút CTA:** đảm bảo chiều cao tối thiểu `48px` (chuẩn WCAG cho ngón tay chạm)
- **Thẻ sản phẩm:** full-width trên mobile (bỏ `max-width: 280px` trên màn nhỏ)

---

## 5. Tối Ưu Hình Ảnh

### 5.1 Thẻ `<picture>` cho Ảnh Hero & Ritual

**Hiện tại:**
```html
<img src="images/Editorial/quiet-cover.png" width="1536" height="2048" class="qam-cover" />
```

**Mới:**
```html
<picture>
  <source srcset="images/Editorial/quiet-cover.webp" type="image/webp">
  <img src="images/Editorial/quiet-cover.png" alt="..." width="1536" height="2048" class="qam-cover" fetchpriority="high" />
</picture>
```

Tương tự cho `ritual-edit.png` và `summer-sale-banner.png`.

### 5.2 Chiến Lược Tải Ảnh

- **Ảnh Hero:** `fetchpriority="high"`, KHÔNG dùng `loading="lazy"` (nằm ở đầu trang)
- **Tất cả ảnh khác:** `loading="lazy"` (đã có sẵn)
- **Banner sale:** thêm `decoding="async"`

### 5.3 Chuyển Đổi WebP

Tạo phiên bản WebP cho 3 ảnh editorial chính:
- `quiet-cover.png` (~1.9MB) → `quiet-cover.webp` (mục tiêu ~400KB)
- `ritual-edit.png` (~2.2MB) → `ritual-edit.webp` (mục tiêu ~500KB)
- `summer-sale-banner.png` (~700KB) → `summer-sale-banner.webp` (mục tiêu ~150KB)

---

## Các File Bị Ảnh Hưởng

| File | Hành động | Thay đổi |
|------|-----------|----------|
| `index.php` | SỬA | Folio strips, pull quote, quick-view markup, rating stars, picture elements, banner chips, conveyor toggle |
| `css/custom.css` | SỬA | CSS editorial elements mới, card enhancements, dọn CSS (gộp duplicate, xóa !important thừa), mobile refinements |
| `js/main.js` | SỬA | Hero parallax, quick-view modal logic, conveyor pause control |
| `products.json` | SỬA | Thêm trường `rating` và `reviews` cho mỗi sản phẩm |
| `images/Editorial/` | THÊM | Phiên bản WebP của 3 ảnh editorial |

---

## Ngoài Phạm Vi (Out of Scope)

- Header (đã rất tốt — giữ nguyên)
- Dark mode toggle UI (tokens có sẵn nhưng chưa có nút bật/tắt — task riêng)
- Chức năng chuyển đổi ngôn ngữ (Vietnam | English)
- Footer
- Layout trang mới
- Backend/database
- Sắp xếp lại content flow
