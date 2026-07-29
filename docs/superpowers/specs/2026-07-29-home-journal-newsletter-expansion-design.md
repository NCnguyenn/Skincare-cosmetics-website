# Home Journal and Newsletter Expansion

## Goal

Increase the visual presence of the cream Journal section and oxblood Newsletter section without changing their copy, links, behavior, order, or shared Home container alignment.

## Journal

- Preserve the existing heading, featured article, and two supporting articles.
- Increase desktop vertical spacing and make the featured image taller.
- Increase supporting-card thumbnails and typography so the two cards distribute naturally beside the featured article.
- Keep the heading and View All link aligned and preserve the single-column responsive flow below the existing breakpoint.

## Newsletter

- Preserve the full-width oxblood background and the existing subscription form behavior.
- Expand the section to a richer three-zone desktop composition: copy, form, and a decorative editorial image.
- Reuse `images/blog/blog_hydration_1783691982659.png`; render it with an empty alt attribute because it is decorative and adjacent text already provides the section meaning.
- Apply an oxblood treatment to the image so it belongs to the existing palette and does not compete with the form.
- On tablet and mobile, stack the copy and form and convert the image to a wide strip. Inputs and buttons must remain usable and within the viewport.

## Responsive and accessibility constraints

- Preserve the Home gutters: 32px desktop, 20px tablet, 16px mobile.
- No horizontal overflow, clipped text, broken images, or Journal title/list overlap.
- Keep semantic section headings, working article links, the email label, and form controls unchanged.
- Header, Footer, Shop All, product data, and interactions remain out of scope.

## Verification

- Add browser assertions for larger Journal and Newsletter geometry at desktop while retaining safe mobile geometry.
- Verify the decorative Newsletter image loads.
- Run existing PHP contracts, Home container alignment, Header parity, and responsive render checks.
- Capture desktop and mobile screenshots for visual review.
