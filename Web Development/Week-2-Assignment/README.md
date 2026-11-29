# Personal Budget & Expense Tracker - Week 2 Milestone

This project is the Week 2 continuation of the **Personal Budget & Expense Tracker**. Building on top of the static skeleton from Week 1, this iteration introduces data tabular structures, upgraded form components with functional dropdown select elements, embedded multimedia contents, interactive elements, and advanced CSS selector rules.

---

## 🛠️ What's New in Week 2

1. **HTML Table Structure (`<table>`)**:
   * Replaced the Week 1 placeholder text with a semantic data table (`<thead>`, `<tbody>`, `<tr>`, `<th>`, `<td>`).
   * Populated with 5 rows of hardcoded sample expense entries.

2. **Upgraded Add Expense Form (`<form>`)**:
   * Wrapped input elements inside a proper `<form>` container tag.
   * Replaced the text input category field with a native `<select>` dropdown containing 5 distinct options (*Food, Transport, Rent, Entertainment, Other*).
   * Added an explicit `<button type="button">` element with a pointer cursor state on hover.
   * Maintained clear, matching `id` attributes (`expense-name`, `expense-amount`, `expense-category`, `expense-date`) layout-ready for upcoming JavaScript integration.

3. **Multimedia Integration**:
   * Included a header logo image using the `<img>` tag with appropriate `src`, `alt`, and width configurations.
   * Embedded an external financial guidance tip video via an optimized responsive `<iframe>` tag.

4. **Interactive Elements**:
   * Incorporated a collapsible details block (`<details>` and `<summary>`) acting as a user manual section.

5. **Advanced CSS Selectors Implementation**:
   * **Direct Child Selector (`>`)**: Accurately targets immediate children inputs/selects inside the form layout block.
   * **Focus State Selector (`:focus`)**: Provides active visual feedback styling on form fields upon selection.
   * **Negation Pseudo-class (`:not()`)**: Selects elements excluding specific parameters.
   * **Positional Pseudo-class (`:nth-child(even)`)**: Applies clean alternating zebra striping colors across table rows.
   * **Descendant Hover Effects**: Smooth row-highlighting style changes when a user moves their mouse cursor over the tracker table rows.

---

## 🚀 Running the Project

1. Open `index.html` in any web browser to test the interactive elements, inspect the table layout, and view embedded media.
2. Ensure `style.css` remains in the same root directory for styles to apply successfully.