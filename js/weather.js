const currentTemp = null;

let weatherData = null;

function loadWeather() {
    fetch("/php/weatherEndpoint.php").then((response) => {
        if (response.ok) {
            weatherData = response.json();
        } else {
            console.error("Unable to fetch weather");
        }
    })
}

loadWeather();

function displayWeather() {
    if (weatherData) {

    } else {return null}
}
