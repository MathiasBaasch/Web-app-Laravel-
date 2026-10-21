//create
let beer = [];

const createForm = document.getElementById("createForm");

const table = document.getElementById("table");

const name = document.getElementById("name");
const rating = document.getElementById("rating");
const alcPercent = document.getElementById("alcohol");
const country = document.getElementById("country");
const type = document.getElementById("type");
const pitching = document.getElementById("pitching");
    

const errorElement = document.getElementById("error");

createForm.addEventListener("submit", (e) => {

    e.preventDefault();

    let messages = [];

    //inputtet valideres
    if (name.value == ""){
        messages.push("Name is required")
    }

    if (rating.value == ""){
        messages.push("Rating is required")
    }

    if (alcPercent.value == ""){
        messages.push("Alcohol percentage is required")
    }

    if (country.value == "")
    {
        messages.push("Country is required")
    }

    //viser fejlene hvis der er nogen
    if (messages.length > 0){
        errorElement.innerText = messages.join(", ");
        return;
    }

    //laver et objekt der har attributerne fra formen
    let newBeer = {
        name: name.value,
        rating: rating.value,
        alcohol: alcPercent.value,
        country: country.value,
        type: type.value,
        pitching: pitching.value
    };

    beer.push(newBeer);

    addBeerToTable(newBeer);

    createForm.reset();

    errorElement.innerText = "";
})

//funktion der tilføjer en ny række
function addBeerToTable(newBeer){
    let row = table.insertRow();

    let nameCell = row.insertCell();
    let ratingCell = row.insertCell();
    let alcoholCell = row.insertCell();
    let countryCell = row.insertCell();
    let typeCell = row.insertCell();
    let pitchingCell = row.insertCell();
    let editdelelteCell = row.insertCell();

    nameCell.innerText = newBeer.name;
    ratingCell.innerText = newBeer.rating;
    alcoholCell.innerText = newBeer.alcohol;
    countryCell.innerText = newBeer.country;
    typeCell.innerText = newBeer.type;
    pitchingCell.innerText = newBeer.pitching;

    //laver slet knappen
    let deleteButton = document.createElement("button");

    deleteButton.innerText = "Delete";
    deleteButton.classList.add("deleteButton");

    deleteButton.addEventListener("click", () => {
        row.remove();
    }); 

    editdelelteCell.appendChild(deleteButton);
}