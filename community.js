// live title and genre filter on the Community page
document.addEventListener("DOMContentLoaded", function(){

    const searchBox = document.getElementById("search");
    const genreBox = document.getElementById("genre");
    const sortBox = document.getElementById("sort");
    const output = document.getElementById("communityList");

    async function loadGames(){
        try{
            const response = await fetch("community.php?ajax=1&search=" + searchBox.value + "&genre=" + genreBox.value + "&sort=" + sortBox.value);

            if(!response.ok){
                throw new Error("Server responded with an error code.");
            }

            const data = await response.text();
            output.innerHTML = data;
        }
        catch(error){
            output.innerHTML = "Server returned error";
        }
    }

    searchBox.addEventListener("keyup", loadGames);
    genreBox.addEventListener("keyup", loadGames);

    const randomBtn = document.getElementById("randomBtn");
    const randomOutput = document.getElementById("randomOutput");

    randomBtn.addEventListener("click", async function(){
        try{
            const response = await fetch("pick_community_game.php?search=" + searchBox.value + "&genre=" + genreBox.value);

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