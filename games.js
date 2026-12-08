// live genre filter on My Games
document.addEventListener("DOMContentLoaded", function(){

    const genreBox = document.getElementById("filterGenre");
    const statusBox = document.getElementById("filterStatus");
    const platformBox = document.getElementById("filterPlatform");
    const sortBox = document.getElementById("filterSort");
    const viewBox = document.getElementById("filterView");
    const output = document.getElementById("gameList");

    genreBox.addEventListener("keyup", async function(){
        try{
            const response = await fetch("games.php?ajax=1&genre=" + genreBox.value + "&status=" + statusBox.value + "&platform=" + platformBox.value + "&sort=" + sortBox.value + "&view=" + viewBox.value);

            if(!response.ok){
                throw new Error("Server responded with an error code.");
            }

            const data = await response.text();
            output.innerHTML = data;
        }
        catch(error){
            output.innerHTML = "Server returned error";
        }
    });

    const randomBtn = document.getElementById("randomBtn");
    const randomOutput = document.getElementById("randomOutput");

    randomBtn.addEventListener("click", async function(){
        try{
            const response = await fetch("pick_game.php?genre=" + genreBox.value + "&status=" + statusBox.value + "&platform=" + platformBox.value);

            if(!response.ok){
                throw new Error("Server responded with an error code.");
            }

            const data = await response.text();
            randomOutput.innerHTML = data;
        }
        catch(error){
            randomOutput.innerHTML = "Server returned error";
        }
    });
});