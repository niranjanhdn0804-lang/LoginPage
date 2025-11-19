// Register Form
document.getElementById("registerForm")?.addEventListener("submit", function (e) {
  e.preventDefault();

  const usernameEl = document.getElementById("username");
  const emailEl = document.getElementById("email");
  const passwordEl = document.getElementById("password");

  if (!usernameEl || !emailEl || !passwordEl) {
    // Required elements not present on the page
    return;
  }

  const username = usernameEl.value.trim();
  const email = emailEl.value.trim();
  const password = passwordEl.value;

  if (!username || !email || !password) {
    alert("Please fill all fields.");
    return;
  }

  // Simulated database insert (you’ll replace this with backend SQL later)
  // Use a simple namespaced key to avoid collisions
  const key = `user:${email}`;

  // Prevent duplicate registrations for the same email
  if (localStorage.getItem(key)) {
    alert("Email already exists.");
    return;
  }

  localStorage.setItem(key, JSON.stringify({ username, password }));

  // Show welcome message with username
  alert(`Welcome, ${username}!`);

  // Redirect to login page
  window.location.href = "index.html";
});

// Login Form
document.getElementById("loginForm")?.addEventListener("submit", function (e) {
  e.preventDefault();

  const emailEl = document.getElementById("loginEmail");
  const passwordEl = document.getElementById("loginPassword");

  if (!emailEl || !passwordEl) return;

  const email = emailEl.value.trim();
  const password = passwordEl.value;

  if (!email || !password) {
    alert("Please enter both email and password.");
    return;
  }

  const key = `user:${email}`;
  const stored = localStorage.getItem(key);
  const user = stored ? JSON.parse(stored) : null;

  if (user && user.password === password) {
    // Greet the returning user by name
    alert(`Welcome back, ${user.username}!`);
    // TODO: redirect to a protected/dashboard page if available
  } else {
    alert("Invalid credentials.");
  }
});
