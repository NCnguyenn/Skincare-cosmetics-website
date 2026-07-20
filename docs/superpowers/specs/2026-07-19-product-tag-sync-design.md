# Product Tag Synchronization Design

**Date:** 2026-07-19

## Goal

Provide one optional, manually assigned product display tag that remains consistent across Admin and every User-facing product presentation. A product may display exactly one of `NEW`, `SALE`, or `BEST SELLER`, or no tag.

## Scope

The feature covers:

- Admin product list and product editor.
- Home and Shop shared product cards.
- Product detail primary media and related-product cards.
- Article-related product cards.
- Wishlist, Quiz, and Recently Viewed cards rendered by JavaScript.
- Existing New Arrival and Best Seller selection/sorting behavior.

The feature does not add tag filtering, automatic sale detection, multiple tags per product, tag scheduling, or an Admin tag-management page.

## Data Model

### Tag catalog

Create a `product_tags` lookup table with:

- `code VARCHAR(32)` primary key: stable uppercase identifiers such as `NEW`, `SALE`, and `BEST_SELLER`.
- `label VARCHAR(64)`: User-facing text.
- `is_active TINYINT(1)`: controls whether Admin may make new assignments.
- `sort_order INT`: controls Admin dropdown order.
- standard `created_at` and `updated_at` timestamps.

Seed the three approved tag records. Tags referenced by products cannot be deleted; they can only be deactivated.

### Product assignment

Add nullable `products.display_tag_code VARCHAR(32)` with a foreign key to `product_tags.code` using `ON UPDATE CASCADE` and `ON DELETE RESTRICT`.

`NULL` means that the product has no display tag. Because the assignment is one nullable column on `products`, the database guarantees that a product has at most one display tag without a many-to-many table.

The lookup table keeps future extension inexpensive: a new tag can be introduced as another row without changing the `products` table. Presentation modifiers derive from the stable code, while future metadata such as translations, scheduling, or theme tokens can be added to the lookup table without changing the product relationship.

## Legacy Data Migration

Backfill `display_tag_code` with the current display precedence:

1. `is_new_arrival = 1` becomes `NEW`.
2. Otherwise, `is_best_seller = 1` becomes `BEST_SELLER`.
3. All other products remain `NULL`.

Products with both legacy flags set therefore become `NEW`. No existing product is automatically assigned `SALE`.

The bundled `GC-001` through `GC-018` seed requires a one-time curation exception because its legacy data marks every item as New. Keep `GC-001` as `NEW`, map the three former Best Seller fixtures (`GC-005`, `GC-006`, and `GC-009`) to `BEST_SELLER`, and clear the tag from the other bundled products. This preserves the product requirement that tags remain exceptional. Products created independently through Admin retain the general backfill rule above.

After application queries, seed data, services, and tests have moved to `display_tag_code`, remove `is_new_arrival` and `is_best_seller`. This leaves the display tag as the only source for tag presentation and New/Best Seller catalog behavior.

## Catalog Contract

The server-side normalized product shape exposes a nullable tag object:

```php
'tag' => $row['display_tag_code'] === null ? null : [
    'code' => (string) $row['display_tag_code'],
    'label' => (string) $row['display_tag_label'],
]
```

Catalog helpers determine New Arrival and Best Seller membership from `tag.code`; they do not consult legacy booleans. `window.PRODUCT_MAP` contains the same nullable `tag` object for JavaScript consumers.

If a malformed or unrecognized tag reaches a presentation boundary, the product still renders and the tag is omitted.

## Admin Experience

Replace the `Best seller` and `New arrival` checkboxes in the product editor with one `Display tag` select:

- `No tag` stores `NULL`.
- Active lookup rows are listed in `sort_order`, then label order.
- When editing a product whose assigned tag is now inactive, its existing value remains visible and can be retained or cleared, but an inactive tag cannot be newly assigned to another product.

Server normalization validates the submitted code against `product_tags`. A code is accepted when it is active, or when it is the same inactive code already assigned to the product being edited. Invalid, forged, or newly assigned inactive codes produce a field-level `display_tag_code` error and the product update is not partially saved.

The Admin product table gains a `Tag` column. Assigned tags render as compact chips; products without a tag render an em dash. Product changes, including tag changes, continue through the existing transaction and Admin audit trail.

## User Presentation

### Shared rules

- Render one non-interactive tag at the top-left corner of product media.
- Use uppercase label text, bold weight, editorial letter spacing, an oxblood background, and light text matching the supplied reference.
- Use a base class and code-derived modifier, for example `product-tag product-tag--sale`.
- Do not render tag markup or reserve space when the product tag is `NULL`.
- Keep the tag clear of the top-right wishlist control at all supported breakpoints.

### Server-rendered surfaces

The shared product card owns tag markup for Home and Shop. Remove Home's current badge-suppression override. Reuse the same rendering boundary for related products and article product cards so they cannot drift in markup or styling.

The product detail page renders the same tag component over its primary media. This keeps the label consistent when the shopper navigates from a card to the detail page.

### JavaScript-rendered surfaces

Wishlist, Quiz, and Recently Viewed cards use a shared JavaScript tag-rendering helper that consumes the normalized `tag` object. The helper escapes label/code-derived output and returns no markup for absent or invalid tags.

Wishlist normalization refreshes saved items from `window.PRODUCT_MAP`, including the current tag. A tag changed in Admin therefore replaces stale browser data on the next page load. Tag data is presentation metadata only and does not alter cart pricing or order snapshots.

## Catalog Behavior

- `NEW` is the sole condition for New Arrival membership and New-first ordering.
- `BEST_SELLER` is the sole condition for Best Seller membership and Best Seller ordering/selection.
- `SALE` is a manually assigned editorial label only; it does not infer or change price.
- `NULL` has no tag-related catalog behavior.

## Error Handling and Integrity

- The database foreign key rejects unknown tag assignments.
- Admin validates before persistence and returns a field-level error.
- Deactivation prevents new assignment without invalidating existing product data.
- Deletion is restricted while a tag is referenced.
- User rendering fails open by omitting an invalid tag while preserving the product card.

## Testing Strategy

### Database and service tests

- Verify schema, seed rows, nullable assignment, foreign key behavior, and legacy backfill for New-only, Best-only, both, and neither.
- Verify product create/update/clear operations and rejection of missing or inactive tag codes.
- Verify Admin audit snapshots include tag changes.
- Verify New Arrival and Best Seller helpers and Shop ordering use only `display_tag_code`.

### Rendering and contract tests

- Verify the shared PHP tag renderer emits escaped label text and a safe modifier for valid tags.
- Verify no tag markup is emitted for `NULL` or invalid tag data.
- Verify Home, Shop, related products, article products, and product detail consume the shared tag contract.
- Verify the Home badge-suppression override is removed.

### JavaScript tests

- Verify the tag renderer for valid, missing, and malformed tag data.
- Verify Wishlist normalization replaces stale stored tags with the current `PRODUCT_MAP` value.
- Verify Quiz and Recently Viewed render the same tag markup contract.

### Integration and visual checks

- Run the complete existing User and Admin test suites.
- Exercise Admin assignment and removal, then confirm every User surface reflects the change.
- Check desktop and mobile layouts, especially tag/wishlist separation and the primary image overlay.
- Confirm products without tags remain visually unchanged.

## Acceptance Criteria

1. Admin can assign exactly one approved tag or no tag to each product.
2. The saved tag appears consistently on every approved User surface and the product detail primary image.
3. Most products can remain untagged without empty markup or layout gaps.
4. Admin changes replace stale Wishlist presentation data on the next load.
5. `NEW` and `BEST_SELLER` drive their corresponding catalog behavior from the same canonical field.
6. `SALE` remains manual and does not alter price.
7. The design supports new tag codes without altering the `products` relationship or adding multiple-tag complexity.
