// Requirement 2: Store Application Data (Default/Initial values)
const appName = "SpendWise";
console.log(`Welcome to ${appName}!`);

// Requirement 3: Collect User Input using prompt()
// Note: Number() is used to convert user input from string to number type
let userBudget = Number(prompt("Enter your total monthly budget:"));
let userExpenses = Number(prompt("Enter your total monthly expenses:"));

// Requirement 5: Create Reusable Functions
/**
 * Calculates the remaining balance.
 * @param {number} budget - The total budget amount.
 * @param {number} expenses - The total expenses amount.
 * @returns {number} The remaining balance.
 */
function calculateBalance(budget, expenses) {
    return budget - expenses;
}

/**
 * Displays budget breakdown and results cleanly in the console.
 * @param {number} budget 
 * @param {number} expenses 
 * @param {number} balance 
 */
function displayResults(budget, expenses, balance) {
    console.log("----------------------------------------");
    console.log("       SPENDWISE FINANCIAL SUMMARY      ");
    console.log("----------------------------------------");
    console.log(`-> Total Budget   : $${budget}`);
    console.log(`-> Total Expenses : $${expenses}`);
    console.log(`-> Remaining Funds: $${balance}`);
    
    if (balance < 0) {
        console.warn("⚠️ Warning: You are over budget!");
    } else {
        console.log("✅ Great job! You are within your budget.");
    }
    console.log("----------------------------------------");
}

// Requirement 4: Perform Budget Calculations
let remainingBalance = calculateBalance(userBudget, userExpenses);

// Requirement 6: Display Results in the Browser Console
displayResults(userBudget, userExpenses, remainingBalance);