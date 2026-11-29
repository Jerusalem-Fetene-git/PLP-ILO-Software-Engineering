# SpendWise - Interactive Budget Tracker

## What Improvements Were Made to SpendWise This Week
In this iteration, SpendWise was transformed from a static, console-based application into a fully interactive web app. Key upgrades include replacing pop-up prompts with user-friendly form controls, rendering dynamic outputs directly on the webpage via DOM manipulation, and tracking multiple dynamic values using arrays and loops.

## How Conditionals Are Used in the Project
Conditional statements (`if...else if...else`) are used in the `updateUI()` function to evaluate financial scenarios:
- Checks if the budget hasn't been set yet.
- Displays a warning alert style if expenses exceed the budget (`balance < 0`).
- Displays a success state when the user operates safely within budget boundaries.

## How Arrays Are Used to Store Data
An array named `expenses` is initialized globally (`let expenses = []`). Whenever a user inputs a new transaction, an object containing the expense name and amount is added (`pushed`) into this array, allowing the application to scale and retain multiple records instead of a single value.

## How the DOM Is Updated
JavaScript interacts with the Document Object Model (DOM) using methods like `document.getElementById()`, `.textContent`, `.innerHTML`, and `document.createElement()`. This allows the dashboard numbers, list containers, and feedback alerts to update in real-time without requiring a page reload.

## How User Interactions Are Handled Through Events
Event listeners (`addEventListener`) are bound to user actions:
- A click event listens for when the user sets or changes their total budget.
- A submit event listens for form entries to process new expense records safely.

## Any Challenges Encountered and How They Were Resolved
- **Challenge:** Preventing the page from reloading when submitting expense inputs.
- **Resolution:** Used `event.preventDefault()` inside the form's submit event listener to intercept default HTML form submission behavior, keeping the script running smoothly.