// State Management
let transactions = JSON.parse(localStorage.getItem('spendwise_transactions')) || [];

// DOM Elements
const totalBalanceEl = document.getElementById('total-balance');
const totalIncomeEl = document.getElementById('total-income');
const totalExpenseEl = document.getElementById('total-expense');
const transactionForm = document.getElementById('transaction-form');
const descInput = document.getElementById('desc');
const amountInput = document.getElementById('amount');
const typeInput = document.getElementById('type');
const categoryInput = document.getElementById('category');
const dateInput = document.getElementById('date');
const transactionListEl = document.getElementById('transaction-list');
const emptyStateEl = document.getElementById('empty-state');
const filterTypeEl = document.getElementById('filter-type');
const currentYearEl = document.getElementById('current-year');

// Set default date to today
if (dateInput) {
    dateInput.value = new Date().toISOString().split('T')[0];
}

if (currentYearEl) {
    currentYearEl.textContent = new Date().getFullYear();
}

// Format numbers as currency
function formatCurrency(number) {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
    }).format(number);
}

// Update Totals (Balance, Income, Expense)
function updateSummary() {
    const income = transactions
        .filter((t) => t.type === 'income')
        .reduce((acc, t) => acc + t.amount, 0);

    const expense = transactions
        .filter((t) => t.type === 'expense')
        .reduce((acc, t) => acc + t.amount, 0);

    const balance = income - expense;

    totalBalanceEl.textContent = formatCurrency(balance);
    totalIncomeEl.textContent = `+${formatCurrency(income)}`;
    totalExpenseEl.textContent = `-${formatCurrency(expense)}`;
}

// Render Transactions to UI
function renderTransactions() {
    transactionListEl.innerHTML = '';
    const filter = filterTypeEl.value;

    const filtered = transactions.filter((t) => {
        if (filter === 'all') return true;
        return t.type === filter;
    });

    if (filtered.length === 0) {
        emptyStateEl.style.display = 'block';
    } else {
        emptyStateEl.style.display = 'none';

        filtered.forEach((t) => {
            const li = document.createElement('li');
            li.className = `transaction-item ${t.type}`;

            li.innerHTML = `
                <div class="item-info">
                    <h4>${escapeHTML(t.desc)}</h4>
                    <small>${t.category} &bull; ${t.date}</small>
                </div>
                <div class="item-actions">
                    <span class="item-amount ${t.type === 'income' ? 'positive' : 'negative'}">
                        ${t.type === 'income' ? '+' : '-'}${formatCurrency(t.amount)}
                    </span>
                    <button class="delete-btn" onclick="deleteTransaction('${t.id}')" title="Delete">&times;</button>
                </div>
            `;
            transactionListEl.appendChild(li);
        });
    }

    updateSummary();
}

// Add New Transaction
transactionForm.addEventListener('submit', (e) => {
    e.preventDefault();

    const desc = descInput.value.trim();
    const amount = parseFloat(amountInput.value);
    const type = typeInput.value;
    const category = categoryInput.value;
    const date = dateInput.value;

    if (!desc || isNaN(amount) || amount <= 0) {
        alert('Please provide a valid description and amount.');
        return;
    }

    const transaction = {
        id: Date.now().toString(),
        desc,
        amount,
        type,
        category,
        date,
    };

    transactions.unshift(transaction);
    saveToLocalStorage();
    renderTransactions();

    // Reset form inputs
    descInput.value = '';
    amountInput.value = '';
    dateInput.value = new Date().toISOString().split('T')[0];
});

// Delete Transaction
function deleteTransaction(id) {
    transactions = transactions.filter((t) => t.id !== id);
    saveToLocalStorage();
    renderTransactions();
}

// Save to LocalStorage
function saveToLocalStorage() {
    localStorage.setItem('spendwise_transactions', JSON.stringify(transactions));
}

// Filter Listener
filterTypeEl.addEventListener('change', renderTransactions);

// Prevent basic XSS
function escapeHTML(str) {
    const div = document.createElement('div');
    div.innerText = str;
    return div.innerHTML;
}

// Initial Render
renderTransactions();