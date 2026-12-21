const carCleaningSideButton = document.getElementById("carCleaningSideButton");
const homeButton = document.getElementById("homeButton");

/*this page is currently being viewed so disable the car cleaning selection button on the side menu*/
carCleaningSideButton.disabled = true;

homeButton.addEventListener("click", () => {
    /*goto home*/
    window.location = "/index.html";
})