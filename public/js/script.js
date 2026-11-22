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

function loadBeers(){
    fetch('/beers/list')
        .then(response => response.text())
        .then(html => {
            document.getElementById('beerList').innerHTML = html;
        });
}

document.getElementById('reloadBeers').addEventListener('click', loadBeers);

function loadBeersJson() {
    fetch('/beers/json')
        .then(response => response.json())
        .then(beers => {
            let table = `<table>
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Avg. rating</th>
                                            <th>Alc. percent</th>
                                            <th>Country</th>
                                            <th>Type</th>
                                            <th>Pitching type</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                `;
                                beers.forEach(beer => {
                                table += `
                                    <tr>
                                        <td>${beer.name}</td>
                                        <td>${beer.average_rating}</td>
                                        <td>${beer.alc_percent}</td>
                                        <td>${beer.country}</td>
                                        <td>${beer.type}</td>
                                        <td>${beer.pitching_type}</td>
                                        <td>
                                            <a href="/beer/${beer.id}">
                                                <button>Show</button>
                                            </a>
                                        </td>
                                    </tr>
                                   `;
                                });

                                table += `
                                    </tbody>
                                </table>
                                `;

                                document.getElementById('jsonBeerList').innerHTML = table;
                            });
}

document.getElementById('reloadJsonBeers').addEventListener('click', loadBeersJson);
