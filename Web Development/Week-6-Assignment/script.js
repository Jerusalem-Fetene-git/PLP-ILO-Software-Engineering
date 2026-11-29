// Application State Variables
let totalBudget = 0;
let expenses = []; // Array to store multiple expense records

// DOM Elements
const budgetInput = document.getElementById("budget-input");
const setBudgetBtn = document.getElementById("set-budget-btn");
const expenseForm = document.getElementById("expense-form");
const expenseNameInput = document.getElementById("expense-name");
const expenseAmountInput = document.getElementById("expense-amount");

const displayBudget = document.getElementById("display-budget");
const displayExpenses = document.getElementById("display-expenses");
const displayBalance = document.getElementById("display-balance");
const expenseList = document.getElementById("expense-list");
const feedbackMessage = document.getElementById("feedback-message");

// Event Listener 1: Set Budget Button Click
setBudgetBtn.addEventListener("click", function() {
    const inputValue = Number(budgetInput.value);
    if (inputValue > 0) {
        totalBudget = inputValue;
        budgetInput.value = "";
        updateUI();
    } else {
        alert("Please enter a valid positive number for your budget.");
    }
});

// Event Listener 2: Add Expense Form Submission
expenseForm.addEventListener("submit", function(event) {
    event.preventDefault(); // Prevent page refresh

    const name = expenseNameInput.value.trim();
    const amount = Number(expenseAmountInput.value);

    if (name && amount > 0) {
        // Create an expense object and push it into the expenses array
        const newExpense = { name: name, amount: amount };
        expenses.push(newExpense);

        // Clear form inputs
        expenseNameInput.value = "";
        expenseAmountInput.value = "";

        updateUI();
    } else {
        alert("Please provide a valid expense name and amount.");
    }
});

// Main UI Update Function (Handles Loops, Calculations, DOM Updates, and Conditionals)
function updateUI() {
    // 1. Process Data with Loops: Calculate total expenses using a loop
    let totalExpensesSum = 0;
    
    // Clear the current list in the DOM before looping to rebuild it
    expenseList.innerHTML = "";

    for (let i = 0; i < expenses.length; i++) {
        let currentExpense = expenses[i];
        totalExpensesSum += currentExpense.amount;

        // Update DOM: Create list items for each expense record
        const li = document.createElement("li");
        li.innerHTML = `<span>${currentExpense.name}</span> <span>$${currentExpense.amount}</span>`;
        expenseList.appendChild(li);
    }

    // 2. Perform Calculations
    let balance = totalBudget - totalExpensesSum;

    // 3. Update the Dashboard dynamically via DOM manipulation
    displayBudget.textContent = `$${totalBudget}`;
    displayExpenses.textContent = `$${totalExpensesSum}`;
    displayBalance.textContent = `$${balance}`;

    // 4. Implement Decision Making (Conditional Statements)
    if (totalBudget === 0) {
        feedbackMessage.textContent = "Please set your budget to begin tracking.";
        feedbackMessage.className = "feedback";
    } else if (balance < 0) {
        feedbackMessage.textContent = "⚠️ Warning: You have exceeded your budget limit!";
        feedbackMessage.className = "feedback warning";
    } else if (balance === 0) {
        feedbackMessage.textContent = "Notice: Your budget is fully exhausted.";
        feedbackMessage.className = "feedback warning";
    } else {
        feedbackMessage.textContent = "✅ Your finances are on track!";
        feedbackMessage.className = "feedback success";
    }
}