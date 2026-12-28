const homeButton = document.getElementById("homeButton");
const mapButton = document.getElementById("mapButton");
const carCleaningButton = document.getElementById("carCleaningSideButton");

/*this page is currently being viewed so disable the car cleaning selection button on the side menu*/
carCleaningButton.disabled = true;

homeButton.addEventListener("click", () => {
    /*goto home*/
    window.location = "/index.html";
})

mapButton.addEventListener("click", () => {
    window.location = "../pages/3dSpotMap.html";
})

carCleaningButton.addEventListener("click", () => {

})

