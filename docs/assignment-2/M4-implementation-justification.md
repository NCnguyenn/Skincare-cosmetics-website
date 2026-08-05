# M4 Context Guide — Design-to-Implementation Justification

## Exact criterion

Justify the multipage website implementation decisions against the design document. Compare matching wireframes and website screenshots, clarify similarities/differences, discuss deviations, justify changes and assess success in design consistency, user experience and functionality. The guidance names Home, Contact, Login, Register, Profile and Cart.

## What this criterion requires

M4 must be comparative and evidence-led. ChatGPT Work should not repeat P5 requirements or P6 technology descriptions. It should place each design/implementation pair together, identify observable evidence and then justify only reasons supported by code, constraints or explicit design history.

## Criterion boundary

- P5 = intended design.
- P6 = implemented result.
- M4 = comparison and decision justification.
- D2 = broader process evaluation and technical challenges.

## Comparison method

For each page, use this sequence:

1. Design intention visible in the wireframe.
2. Implemented structure visible in the screenshot/source.
3. Similarities.
4. Differences/deviations.
5. Evidence-backed reason or clearly labelled inference.
6. Effect on consistency, UX and functionality.

## Six required evidence pairs

### Home

| Evidence | Path |
|---|---|
| Wireframe | `../../images/wireframe/Usser/Home.png` |
| Implementation | `../../images/mockups/Usser/01_index.png` |
| Code | `index.php`, `header.php`, `footer.php`, `lib/home_catalog.php`, Home CSS |

**Observe:** global navigation, editorial hero, content/product modules and calls to Shop/Quiz remain. Check differences in section order, image treatment, density and responsive composition. Code-supported reasons include database-backed catalog selection, reusable shared chrome and responsive containers.

### Contact

| Evidence | Path |
|---|---|
| Wireframe | `../../images/wireframe/Usser/contact.png` |
| Implementation | `../../images/mockups/Usser/12_contact.png` |
| Code | `contact.php`, `db.php` |

**Observe:** contact channels, enquiry form and support content. Check whether implementation adds validation feedback, field details or layout spacing. `saveContactMessage()` and email validation support functionality-based deviations.

### Login

| Evidence | Path |
|---|---|
| Wireframe | `../../images/wireframe/Usser/loginlogout.png` |
| Implementation | `../../images/mockups/Usser/14_login.png` |
| Code | `login.php`, `lib/auth_service.php`, `js/auth-validation.js` |

**Observe:** split brand/form composition, short credential flow and register route. Implementation differences may reflect responsive hiding of the visual panel, CSRF, field feedback and profile-completion/Admin routing.

### Register

| Evidence | Path |
|---|---|
| Wireframe | `../../images/wireframe/Usser/createAccount.png` |
| Implementation | `../../images/mockups/Usser/register.png` |
| Code | `register.php`, `lib/auth_service.php`, `js/auth-validation.js` |

**Observe:** credential fields, confirmation, terms and Login route. Check spacing, error placement and the deliberate separation between account creation and Profile Setup.

### Profile

| Evidence | Path |
|---|---|
| Wireframe | `../../images/wireframe/Usser/Myprofile.png` |
| Implementation | `../../images/mockups/Usser/16_profile.png` |
| Code | `profile.php`, profile/address/order/avatar services |

**Privacy rule:** keep both paths non-rendering until reviewed/redacted.  
**Observe:** four account areas, summary cards, address management and order history. Code evidence can justify richer states, validation, pagination and authenticated boundaries.

### Cart

| Evidence | Path |
|---|---|
| Wireframe | `../../images/wireframe/Usser/cart.png` |
| Implementation | `../../images/mockups/Usser/04_cart.png` |
| Code | `cart.php`, `js/storage.js`, `cart-quote-api.php`, `lib/checkout_service.php` |

**Observe:** the supplied wireframe emphasises the empty state while the implementation screenshot shows the populated commerce state. This is a state difference, not necessarily a design contradiction. Explain quantity controls, promotion feedback and authoritative quote summary as functional detail added for a usable Cart.

## Cross-page decision evidence

| Decision | Evidence | Justification input |
|---|---|---|
| Shared header/footer | `header.php`, `footer.php`, all screenshots | brand and navigation consistency |
| Responsive reflow | shared CSS and browser check scripts | makes the design usable at mobile widths |
| Client + server form validation | auth JS plus PHP services | fast feedback without trusting the client |
| Database-backed content | `db.php`, migrations | realistic content and maintainable data |
| Local Cart + server quote | storage JS plus quote service | fast browser state with authoritative totals |
| Profile tabs/flows | `profile.php` and services | manages complex account functions without unrelated pages |

## What ChatGPT should explain

- Which core design intentions survived implementation.
- Which differences are visual refinements, responsive adaptations, data-driven states or functional necessities.
- Whether each change improves or weakens usability/consistency.
- Why a screenshot showing a different application state must not be mislabelled as a deviation.
- How implementation evidence supports the stated reason.

## Suggested report structure

1. Comparison method.
2. Home pair.
3. Contact pair.
4. Login pair.
5. Register pair.
6. Profile pair.
7. Cart pair.
8. Cross-page consistency and overall success.

For each page, place the wireframe and screenshot close together in the final report and use a small similarity/difference/justification table.

## Claims and mistakes to avoid

- Do not invent client/user feedback as the reason for a change.
- Do not treat populated versus empty data state as a layout failure automatically.
- Do not say a difference was caused by a technical limitation unless evidence exists.
- Label design-reason inference explicitly.
- Do not render sensitive Profile evidence before redaction.
- Do not expand M4 into the full D2 process evaluation.

## Minimal reading instructions

1. Read this guide.
2. Open only the six image pairs.
3. Use P5/P6 when exact design or implementation context is missing.
4. Open the listed page code only to justify a specific difference.

## Completion checklist

- [ ] Six required page pairs are compared.
- [ ] Similarities and differences are observable.
- [ ] Deviations are distinguished from state/responsive differences.
- [ ] Reasons are evidence-backed or labelled as inference.
- [ ] Effects on design consistency, UX and functionality are assessed.
- [ ] Sensitive evidence is redacted or omitted.
- [ ] Overall success is assessed without replacing D2.
