# Lumenora Use-Case Actor Layout Design

## Goal

Make the single Lumenora UML use-case diagram visually stable in both the interactive HTML and PlantUML editor output.

## Approved layout

- Keep exactly one `Lumenora E-commerce System` boundary.
- Place `Visitor` above `Customer` outside the left edge.
- Place `Admin` above `SePay` outside the right edge.
- Preserve all 39 use cases and the existing association, generalization, `include`, and `extend` semantics.
- Keep use-case colors for readability without adding internal region boundaries.

## Implementation

- In the inline SVG HTML, move the SePay actor from below the system to the lower-right side and reroute its Payment Status association through the right-side corridor.
- In PlantUML, use directional actor associations plus hidden vertical constraints so Visitor/Customer stay on the left and Admin/SePay stay on the right.
- Keep actors outside the system rectangle and avoid association paths crossing use-case ellipses.

## Acceptance

- One system boundary and zero internal group boundaries.
- Four stick-figure actors.
- Visitor and Customer appear on the left; Admin and SePay appear on the right.
- Browser render has no runtime errors in light or dark theme.
- PlantUML source remains directly pasteable into `https://editor.plantuml.com/`.
