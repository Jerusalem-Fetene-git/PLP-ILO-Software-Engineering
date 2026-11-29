# SpendWise Dashboard Shell

A modern, clean, and responsive dashboard layout built using CSS Grid and Flexbox.

## Features & Implementation Details
1. **CSS Grid (Macro Layout):** The root dashboard container uses CSS Grid to separate the side navigation (`260px`) and the main view area (`1fr`). The category cards also dynamically adjust using grid and `auto-fit`.
2. **Flexbox (Micro Layout):** Flexbox is implemented inside the sidebar, header alignment, and individual dashboard cards to cleanly order content elements.
3. **CSS Custom Properties:** All primary theme colors (brand, accent, surface, backgrounds, text colors) are declared in the `:root` block for seamless scalability and dark theme support via media queries.
4. **Responsiveness:** A media query at `768px` automatically switches the main dashboard structure to a single-column layout, making mobile views clean and user-friendly.
5. **Micro-interactions:** Cards feature smooth hover and keyboard focus translations (`transform` and `box-shadow`) under 250ms for optimal feedback.