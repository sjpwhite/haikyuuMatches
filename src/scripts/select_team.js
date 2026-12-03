const playerSections = document.getElementById("halfCourt").children;
const playerIcons = playerSections.children;

const teamPlayers = document.getElementById("teamPlayers").children;

const courtPlayers = document.getElementById("halfCourt").children;
const courtLibero = courtPlayers[6];

const teamOutline = document.getElementById("teamInfo");

const teamBanner = document.getElementById("infoBanner")

const teamLogo = document.getElementById("logoAndRating").children[0];

const teamRating = document.getElementById("logoAndRating").children[1];

const teamLocation = document.getElementById("teamLocation").children[0];

const teamLeague = document.getElementById("teamLeague").children[0];

const teamAuthor = document.getElementById("teamAuthor").children[0];



export async function selectTeam(event) {
    const teamID = event.currentTarget.id
    console.log(event.currentTarget.id);
    fetch(`http://127.0.0.1:8000/includes/getTEAMdata.php?team_id=${teamID}`)
    .then(response => response.json())
    .then(data => {
        const teamStats = data[0];

        console.log(data);

        teamOutline.style.border = "25px solid " + teamStats['color'];
        teamBanner.style.backgroundColor = teamStats['color'];

        teamBanner.children[0].innerHTML = teamStats['team_name'];
        
        teamLogo.src = '../src/images/team_images/';
        teamLogo.src += (teamStats['author'] === 'Furudate') ?
            'preset/' :
            'custom/';
        teamLogo.src += teamStats['logo'];

        let liberoFound = false;
        let captainFound = false;
        let courtIndex = 0;
        let captainIndex = 0;

        courtPlayers[6].children[0].src = '../src/images/char_images/';
        courtPlayers[6].children[0].src += (teamStats['author'] === 'Furudate') ?
            'preset/' :
            'custom/';

        for(let i = 0; i < 7; i++) {
            const playerIcon = courtPlayers[courtIndex].children[0];
            const playerName = teamPlayers[captainIndex].children[0];

            teamPlayers[i].style.backgroundColor = teamStats['color'];

            playerIcon.src = '../src/images/char_images/';
            playerIcon.src += (teamStats['author'] === 'Furudate') ?
                'preset/' :
                'custom/';

            if (data[i]['position'] === 'Libero') {
                courtPlayers[6].children[0].src += data[i]['image'];
                teamPlayers[6].children[0].innerHTML = data[i]['name'];
            } else {
                playerIcon.src += data[i]['image'];
                playerName.innerHTML = data[i]['name'];
                courtIndex++
                captainIndex++;
            }
            }



        teamLocation.innerHTML = teamStats['nation'] + ', ' + teamStats['location'];

        teamLeague.innerHTML = teamStats['league'];

        teamAuthor.innerHTML = "©" + teamStats['author'];
    })
}


export function courtSwitch(event) {
    console.log("hi");
    if (event.currentTarget.id === 'playerSector6') {
        document.getElementById("player0").hidden = true;
        console.log("0")
        document.getElementById('player6').hidden = false;
    } else {
        document.getElementById("player6").hidden = true;
        console.log("1")
        document.getElementById('player0').hidden = false;
    }
}

export function nameSwitch(event) {

}