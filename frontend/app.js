const API = "http://localhost:8080/online/CRUD-JWT/backend";

// ================= LOGIN =================
async function login() {
    let username = document.getElementById("loginUser").value;
    let password = document.getElementById("loginPass").value;

    let res = await fetch(API + "/auth/login.php", {
        method: "POST",
        body: JSON.stringify({ username, password })
    });

    let data = await res.json();
    

    if (data.token) {
        localStorage.setItem("token", data.token);
        window.location = "dashboard.html";
    } else {
        alert(data.message);
    }
}

// ================= SIGNUP =================
async function signup() {
    let username = document.getElementById("signupUser").value;
    let password = document.getElementById("signupPass").value;

    await fetch(API + "/auth/signup.php", {
        method: "POST",
        body: JSON.stringify({ username, password })
    });

    alert("User created");
}

// ================= LOAD TASKS =================
async function loadTasks() {
    let res = await fetch(API + "/tasks/index.php", {
        headers: {
            Authorization: "Bearer " + localStorage.getItem("token")
        }
    });

    let tasks = await res.json();

    let list = document.getElementById("tasks");
    list.innerHTML = "";

    tasks.forEach(task => {
        list.innerHTML += `
            <li>
                ${task.title}
                <button onclick="deleteTask(${task.id})">Delete</button>
            </li>
        `;
    });
}

// ================= CREATE =================
async function createTask() {
    let title = document.getElementById("title").value;
    let description = document.getElementById("desc").value;

    await fetch(API + "/tasks/create.php", {
        method: "POST",
        headers: {
            Authorization: "Bearer " + localStorage.getItem("token")
        },
        body: JSON.stringify({ title, description })
    });

    loadTasks();
}

// ================= DELETE =================
async function deleteTask(id) {
    await fetch(API + "/tasks/delete.php", {
        method: "POST",
        headers: {
            Authorization: "Bearer " + localStorage.getItem("token")
        },
        body: JSON.stringify({ id })
    });

    loadTasks();
}

// ================= LOGOUT =================
function logout() {
    localStorage.removeItem("token");
    window.location = "index.html";
}

// تحميل التاسكات أول ما الصفحة تفتح
if (window.location.pathname.includes("dashboard.html")) {
    loadTasks();
}