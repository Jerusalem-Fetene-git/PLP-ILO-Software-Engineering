# SpendWise - JavaScript Foundation

## Project Description
SpendWise is a web application designed to help users manage their finances by tracking budgets and expenses. This phase of the project introduces core programming logic using JavaScript to process user financial data dynamically.

## JavaScript Concepts Implemented
- Variables and Data Types (`let`, `const`, numbers, strings)
- User Interaction via `prompt()`
- Mathematical Operators and Calculations
- Function Declarations and Reusability
- Console Output Formatting (`console.log`)

## How Variables Are Being Used
- `const appName`: Stores the fixed title of the application which does not change.
- `let userBudget`: Dynamically stores the numerical value entered by the user representing their total income/budget.
- `let userExpenses`: Dynamically stores the numerical value entered by the user representing total expenses.
- `let remainingBalance`: Stores the evaluated result returned from budget calculations.

## How User Input Is Collected
The application utilizes JavaScript's built-in `prompt()` dialog box to request data directly from the user in real-time when the page loads. The `Number()` function wrapper is used to parse string inputs into usable numerical data types.

## How Calculations Are Performed
Calculations are handled through arithmetic expressions inside dedicated logic blocks. Specifically, the remaining balance is computed by subtracting total expenses from the total budget (`budget - expenses`).

## How Functions Help Organize Code
Functions promote modularity and reusability:
- `calculateBalance(budget, expenses)`: Isolates the mathematical logic so it can be called cleanly without cluttering the global scope.
- `displayResults(budget, expenses, balance)`: Handles the formatting and presentation logic for displaying summaries to the developer console.