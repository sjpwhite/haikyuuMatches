const header = document.getElementById("header");

const charDiv = document.getElementById("characterDiv");
const teamDiv = document.getElementById("teamDiv");
const matchDiv = document.getElementById("matchDiv");



function redirectMain(event) {
    console.log(window.location);
    switch (event.currentTarget.id) {
        case "characterDiv":
            window.location.assign("http://127.0.0.1:8000/characters");
            break;
        case "teamDiv":
            window.location.assign("http://127.0.0.1:8000/teams");
            break;
        case "matchDiv":
            window.location.assign("http://127.0.0.1:8000/matches");
            break;
        case "header":
            window.location.assign("http://127.0.0.1:8000");
        default:
            console.log("Something went wrong, missing event target");
            break;
    }
}


header.addEventListener('click', () => redirectMain(event))

charDiv.addEventListener('click', () => redirectMain(event));
teamDiv.addEventListener('click', () => redirectMain(event));
matchDiv.addEventListener('click', () => redirectMain(event));
