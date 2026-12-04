// Live username availability checker (research feature)
const input = document.getElementById("reg_username");
const status = document.getElementById("username-status");
let timer; // shared between keystrokes, so each new one can cancel the last

input.addEventListener("input", function () {
  clearTimeout(timer); // cancel the previous pending check

  const name = input.value.trim();
  // if no name, empty the status and return
  if (name.length === 0) {
    status.textContent = "";
    return;
  }

  timer = setTimeout(function () {
    // ask the server for input, then show the name
    fetch("check_username.php?username=" + encodeURIComponent(name))
      .then((response) => response.json())
      .then((data) => {
        status.textContent = data.message;
        // if username is available, change status color to green, otherwise red
        status.style.color = data.available ? "green" : "red";
      })
      .catch(() => {
        status.textContent = "";
      });
  }, 300);
});
