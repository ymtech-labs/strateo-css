// First we detect the click event
document.getElementById("button-theme").addEventListener("click", function () {
  let body = document.querySelector("body");
  let colorTheme = "orange";
  if (body.classList.contains("theme-orange")) {
    // The box that we clicked has a class of bad so let's remove it and add the good class
    body.classList.remove("theme-orange");
    colorTheme = "gold";
  } else if (body.classList.contains("theme-gold")) {
    body.classList.remove("theme-gold");
    colorTheme = "orange";
  }
  body.classList.add("theme-"+colorTheme);
});
