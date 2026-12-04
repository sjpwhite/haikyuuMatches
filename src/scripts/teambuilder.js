
const liberoDiv = document.getElementById("liberoPosition");
const libImage = liberoDiv.children[0];

let liberoSpot = false;
let teamSpots = -1;

function addCharacter(event) {
    if (teamSpots === 5) {
        console.log("Team is full!");
    } else {
    console.log("Hello");
    const newImage = event.currentTarget.children[0].src
    const charID = event.currentTarget.id
    fetch(`http://127.0.0.1:8000/includes/getCHARdata.php?char_id=${charID}`)
    .then(response => response.json())
    .then(data => {
        if(data['position'] === 'Libero') {
            libImage.src = newImage;
            liberoSpot = true;
        } else {
            document.getElementById(`spot${teamSpots}`).children[0].src = newImage;
            teamSpots += 1;
        }
    })}
}

function removeCharacter(event) {

}

document.querySelectorAll('.charIcon').forEach(button => {
    button.addEventListener('click', addCharacter);
});