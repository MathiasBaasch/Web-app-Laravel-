/*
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
*/


function loadBeersJson() {
    fetch('/beers')
        .then(response => response.json())
        .then(beers => {
            let table = '';

                beers.forEach(beer => {
                    table += `
                        <tr>
                            <td>${beer.name}</td>
                            <td>${Number(beer.reviews_avg_rating).toFixed(1)}</td>
                            <td>${beer.alc_percent}</td>
                            <td>${beer.country}</td>
                            <td>${beer.type}</td>
                            <td>${beer.pitching_type}</td>
                            <td>
                                <a href="/beer/${beer.id}">
                                    <button>Show</button>
                                </a>
                            </td>
                        </tr>`;
                });

                document.getElementById('beerTableBody').innerHTML = table;
        })
        .catch(error => {
            console.error('Error loading beers:', error);
        });
}

const reloadJsonBeers = document.getElementById("reloadJsonBeers");

if (reloadJsonBeers){
    reloadJsonBeers.addEventListener("click", loadBeersJson);
}

if (document.getElementById("beerTableBody")) {
    loadBeersJson();
}

const createForm = document.getElementById("createBeerForm");
const errorElement = document.getElementById("error");
const successElement = document.getElementById("success");

const beerSelect = document.getElementById("beer_id");
const newBeerFields = document.getElementById("newBeerFields");

if (beerSelect && newBeerFields) {
    beerSelect.addEventListener("change", () => {
        const isNewBeer = beerSelect.value === "new";

        newBeerFields.style.display = isNewBeer ? "block" : "none";

        newBeerFields.querySelectorAll("input, select").forEach(field => {
            if (field.id !== "image") {
                field.required = isNewBeer;
            }
        });
    });
}

if(createForm)
{
    createForm.addEventListener("submit", (e) => {

        e.preventDefault();

        const formData = new FormData(createForm);

        fetch('/beers', {
            method: 'POST',
            headers: {
                'Accept': 'application/json'
            },
            body: formData

        })
            .then(response => response.json())
            .then(data => {
                if (data.errors) {
                    errorElement.innerText = Object.values(data.errors).flat().join(", ");
                    successElement.innerText = "";
                    return;
                }

                successElement.innerText = data.message;
                errorElement.innerText = "";
                createForm.reset();

                if (newBeerFields) {
                    newBeerFields.style.display = "none";
                    newBeerFields.querySelectorAll("input, select").forEach(field => {
                        field.required = false;
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                errorElement.innerText = "Something went wrong!";
            });
    });
}

const beerInfo = document.getElementById("beerInfo");

if (beerInfo){
    const beerId = beerInfo.dataset.beerId;
    const userId = beerInfo.dataset.userId;

    fetch(`/beers/${beerId}`)
        .then(response => {
            if (!response.ok){
                throw new Error("Could not fetch beer");
            }
            return response.json();
        })
        .then(beer => {
            beerInfo.innerHTML = `
                <h2>${beer.name}</h2>
                <p>Average rating: ${Number(beer.reviews_avg_rating).toFixed(1)}</p>
                <p>Alcohol percent: ${beer.alc_percent}%</p>
                <p>Country: ${beer.country}</p>
                <p>Type: ${beer.type}</p>
                <p>Pitching type: ${beer.pitching_type}</p>
            `;

            if (beer.image_path){
                document.getElementById("beerImage").innerHTML = `
                    <img src="/storage/${beer.image_path}" alt="${beer.name}">
                `;
            }

            const reviewsElement = document.getElementById("reviews");

            if (beer.reviews.length > 0) {
                reviewsElement.innerHTML = `
                    <h3>User reviews</h3>
                    ${beer.reviews.map(review => `
                        <p>
                            ${review.user.name}: ${review.rating}/5
                        </p>
                    `).join("")}
                `;
            } else {
                reviewsElement.innerHTML = `
                    <h3>User reviews</h3>
                    <p>No reviews yet.</p>
                `;
            }

            const ownReview = beer.reviews.find(review =>
                String(review.user_id) === String(userId)
            );

            const deleteReviewButton = document.getElementById("deleteReview");

            if (deleteReviewButton) {
                deleteReviewButton.style.display = ownReview ? "inline-block" : "none";

                deleteReviewButton.addEventListener("click", () => {
                    if (!confirm("Are you sure you want to delete your review?")) {
                        return;
                    }

                        const csrfToken = document.querySelector(
                            '#csrfForm input[name="_token"]'
                        ).value;

                        fetch(`/beers/${beerId}`, {
                            method: 'DELETE',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            }
                        })
                            .then(response => {
                                if (!response.ok) {
                                    throw new Error("Could not delete review");
                                }
                                return response.json();
                            })
                            .then(data => {
                                alert(data.message);
                                window.location.href = '/';
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                alert("Could not delete your review");
                            });
                });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        beerInfo.innerText = "Could not load beer";
});

}

const updateBeerForm =document.getElementById("updateBeerForm");

if (updateBeerForm){
    updateBeerForm.addEventListener("submit", (e) => {
        e.preventDefault();

        const beerId = document.getElementById("beerId").dataset.beerId;
        const formData = new FormData(updateBeerForm);

        const reviewData = Object.fromEntries(formData.entries());

        fetch(`/beers/${beerId}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-Token': document.querySelector('input[name="_token"]').value
            },
            body: JSON.stringify(reviewData)
        })
            .then(response => response.json())
            .then(data => {
                if (data.errors){
                    document.getElementById("error").innerText =
                        Object.values(data.errors).flat().join(", ");

                    document.getElementById("success").innerText = "";
                    return;
                }

                document.getElementById("error").innerText = "";
                document.getElementById("success").innerText = data.message;
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById("error").innerText = "Could not update review.";
            });
    });
}

const deleteBeerButton = document.getElementById("deleteBeer");

if (deleteBeerButton) {
    deleteBeerButton.addEventListener("click", () => {
        const beerId = document.getElementById("beerInfo").dataset.beerId;

        if (!confirm("are you sure you want to delete this beer?")) {
            return;
        }

        fetch(`/beers/${beerId}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]')?.value
            }
        })
            .then(response => response.json())
            .then(data => {
                alert(data.message);
                window.location.href = '/';
            })
            .catch(error => console.error('Error:', error));
    })
}
