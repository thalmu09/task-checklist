<?php
require_once __DIR__ . "/../includes/auth.php";
requireLogin();

$pageTitle = "Task Checklist";
include __DIR__ . "/../includes/header.php";
?>

<style>
.checklist-container {
    max-width: 850px;
    margin: 30px auto;
}

.checklist-heading {
    margin-bottom: 25px;
}

.task-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
    margin-bottom: 25px;
}

.stat-card {
    background: var(--card-bg, #ffffff);
    border: 1px solid #ddd;
    border-radius: 10px;
    padding: 18px;
}

.stat-card h3 {
    margin: 0 0 8px;
    font-size: 14px;
    color: #666;
}

.stat-card strong {
    font-size: 25px;
}

.task-form {
    display: flex;
    gap: 10px;
    margin-bottom: 25px;
}

.task-form input {
    flex: 1;
    min-width: 0;
    padding: 13px;
    border: 1px solid #ccc;
    border-radius: 7px;
    font-size: 15px;
}

.task-form button,
.clear-button {
    padding: 12px 18px;
    border: none;
    border-radius: 7px;
    cursor: pointer;
    background: #2563eb;
    color: white;
}

.progress-section {
    margin-bottom: 25px;
}

.progress-track {
    height: 12px;
    background: #e5e7eb;
    border-radius: 20px;
    overflow: hidden;
    margin-top: 10px;
}

.progress-fill {
    height: 100%;
    width: 0%;
    background: #16a34a;
    transition: width 0.25s ease;
}

.task-filters {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 15px;
}

.filter-button {
    padding: 8px 14px;
    border: 1px solid #ccc;
    border-radius: 6px;
    background: transparent;
    cursor: pointer;
}

.filter-button.active {
    background: #2563eb;
    color: white;
    border-color: #2563eb;
}

.task-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.task-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 15px;
    border: 1px solid #ddd;
    border-radius: 8px;
}

.task-item input {
    width: 18px;
    height: 18px;
    cursor: pointer;
}

.task-name {
    flex: 1;
    overflow-wrap: anywhere;
}

.task-item.completed .task-name {
    text-decoration: line-through;
    color: #888;
}

.delete-task {
    border: none;
    background: transparent;
    color: #dc2626;
    cursor: pointer;
    font-size: 18px;
}

.empty-message {
    text-align: center;
    padding: 30px;
    color: #777;
}

.clear-button {
    background: #dc2626;
    margin-top: 20px;
}

@media(max-width: 550px) {
    .task-stats {
        gap: 8px;
    }

    .stat-card {
        padding: 12px;
    }

    .stat-card strong {
        font-size: 20px;
    }

    .task-form {
        flex-direction: column;
    }
}
</style>

<div class="checklist-container">

    <div class="checklist-heading">
        <h1>Task Checklist</h1>
        <p>Add tasks, track your progress and complete your work.</p>
    </div>

    <div class="task-stats">
        <div class="stat-card">
            <h3>Total Tasks</h3>
            <strong id="totalTasks">0</strong>
        </div>

        <div class="stat-card">
            <h3>Completed</h3>
            <strong id="completedTasks">0</strong>
        </div>

        <div class="stat-card">
            <h3>Remaining</h3>
            <strong id="remainingTasks">0</strong>
        </div>
    </div>

    <form class="task-form" id="taskForm">
        <input
            type="text"
            id="taskInput"
            placeholder="Enter a new task..."
            maxlength="200"
            required
        >
        <button type="submit">Add Task</button>
    </form>

    <div class="progress-section">
        <div>
            <strong>Overall Progress</strong>
            <span id="progressText">0%</span>
        </div>

        <div class="progress-track">
            <div class="progress-fill" id="progressBar"></div>
        </div>
    </div>

    <div class="task-filters">
        <button class="filter-button active" data-filter="all">All</button>
        <button class="filter-button" data-filter="active">Active</button>
        <button class="filter-button" data-filter="completed">Completed</button>
    </div>

    <div class="task-list" id="taskList"></div>

    <button class="clear-button" id="clearCompleted">
        Clear Completed
    </button>

</div>

<script>
const STORAGE_KEY = "personal_hub_checklist_v1";

// Guests use sessionStorage.
// Administrators use localStorage.
const storage = document.body.dataset.role === "guest"
    ? sessionStorage
    : localStorage;

let tasks = [];

try {
    tasks = JSON.parse(storage.getItem(STORAGE_KEY)) || [];
    if (!Array.isArray(tasks)) tasks = [];
} catch {
    tasks = [];
}

let currentFilter = "all";

const taskForm = document.getElementById("taskForm");
const taskInput = document.getElementById("taskInput");
const taskList = document.getElementById("taskList");

function saveTasks() {
    storage.setItem(STORAGE_KEY, JSON.stringify(tasks));
}

function updateStats() {
    const total = tasks.length;
    const completed = tasks.filter(task => task.completed).length;
    const remaining = total - completed;

    const percentage = total === 0
        ? 0
        : Math.round((completed / total) * 100);

    document.getElementById("totalTasks").textContent = total;
    document.getElementById("completedTasks").textContent = completed;
    document.getElementById("remainingTasks").textContent = remaining;
    document.getElementById("progressText").textContent = percentage + "%";
    document.getElementById("progressBar").style.width = percentage + "%";
}

function renderTasks() {
    taskList.replaceChildren();

    const filteredTasks = tasks.filter(task => {
        if (currentFilter === "active") return !task.completed;
        if (currentFilter === "completed") return task.completed;
        return true;
    });

    if (filteredTasks.length === 0) {
        const message = document.createElement("p");
        message.className = "empty-message";
        message.textContent = tasks.length === 0
            ? "No tasks yet. Add your first task!"
            : "No tasks in this category.";

        taskList.appendChild(message);
    }

    filteredTasks.forEach(task => {
        const item = document.createElement("div");
        item.className = "task-item";

        if (task.completed) {
            item.classList.add("completed");
        }

        const checkbox = document.createElement("input");
        checkbox.type = "checkbox";
        checkbox.checked = task.completed;

        checkbox.addEventListener("change", () => {
            task.completed = checkbox.checked;
            saveTasks();
            renderTasks();
        });

        const name = document.createElement("span");
        name.className = "task-name";
        name.textContent = task.name;

        const deleteButton = document.createElement("button");
        deleteButton.className = "delete-task";
        deleteButton.type = "button";
        deleteButton.textContent = "×";
        deleteButton.setAttribute("aria-label", "Delete task");

        deleteButton.addEventListener("click", () => {
            tasks = tasks.filter(t => t.id !== task.id);
            saveTasks();
            renderTasks();
        });

        item.append(checkbox, name, deleteButton);
        taskList.appendChild(item);
    });

    updateStats();
}

taskForm.addEventListener("submit", event => {
    event.preventDefault();

    const name = taskInput.value.trim();

    if (!name) return;

    tasks.push({
        id: Date.now().toString() + Math.random().toString(16).slice(2),
        name: name,
        completed: false
    });

    saveTasks();
    taskInput.value = "";
    currentFilter = "all";

    document.querySelectorAll(".filter-button").forEach(button => {
        button.classList.toggle("active", button.dataset.filter === "all");
    });

    renderTasks();
    taskInput.focus();
});

document.querySelectorAll(".filter-button").forEach(button => {
    button.addEventListener("click", () => {
        currentFilter = button.dataset.filter;

        document.querySelectorAll(".filter-button").forEach(item => {
            item.classList.toggle("active", item === button);
        });

        renderTasks();
    });
});

document.getElementById("clearCompleted").addEventListener("click", () => {
    tasks = tasks.filter(task => !task.completed);
    saveTasks();
    renderTasks();
});

renderTasks();
</script>

<?php include __DIR__ . "/../includes/footer.php"; ?>
