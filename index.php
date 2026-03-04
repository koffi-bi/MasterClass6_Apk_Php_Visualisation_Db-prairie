<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Application Météorologique Php MySql</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class=body1>

    <h1>Application Météorologique Globale</h1>

    <div class="form">
        <label for="pays">Choisir un pays :</label>
        <select id="pays"></select>

        <label for="ville">Entrer une ville :</label>
        <input type="text" id="ville" placeholder="Entrer une ville">
        <ul id="suggestions"></ul>

        <button id="btn">Voir la météo</button>
    </div>

    <div id="resultat"></div>

    <h2>Météo</h2>
    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Jour</th>
                <th>Icône</th>
                <th>Température</th>
                <th>Description</th>
            </tr>
        </thead>
        <tbody id="tableMeteo">
            <!-- Aujourd’hui & Demain -->
        </tbody>
    </table>

    <h2>Historique de Meteo:(Peut correspond a celle d'hier)</h2>
    <ul id="historique"></ul>
    
</div>
    <script>

          // Clé API OpenWeatherMap
const API_KEY = "44e0a27f3e48655b70945a3b32544b19"; 

// DOM
const selectPays = document.getElementById("pays");
const inputVille = document.getElementById("ville");
const btn = document.getElementById("btn");
const resultat = document.getElementById("resultat");
const tableMeteo = document.getElementById("tableMeteo");
const historiqueUl = document.getElementById("historique");

 // suggestion pour les villes
const suggestions = document.getElementById("suggestions");

inputVille.addEventListener("input", () => {
    const ville = inputVille.value.trim();
    const pays = selectPays.value;

    if (ville.length < 2 || !pays) {
        suggestions.innerHTML = "";
        return;
    }

    fetch(`https://api.openweathermap.org/geo/1.0/direct?q=${ville},${pays}&limit=5&appid=${API_KEY}`)
        .then(resp => resp.json())
        .then(data => {
            suggestions.innerHTML = "";

            data.forEach(city => {
                const li = document.createElement("li");
                li.textContent = city.name;
                li.addEventListener("click", () => {
                    inputVille.value = city.name;
                    suggestions.innerHTML = "";
                });
                suggestions.appendChild(li);
            });
        })
        .catch(err => console.error("Erreur autocomplétion :", err));
});

// Charger la liste des pays
fetch("https://restcountries.com/v3.1/all?fields=name,cca2")
    .then(resp => resp.json())
    .then(data => {
        data.sort((a, b) => a.name.common.localeCompare(b.name.common));
        data.forEach(country => {
            const option = document.createElement("option");
            option.value = country.cca2;
            option.textContent = country.name.common;
            selectPays.appendChild(option);
        });
    })
    .catch(err => console.error("Erreur REST Countries :", err));

// Charger historique depuis localStorage
let historique = JSON.parse(localStorage.getItem("historiqueMeteo")) || [];
afficherHistorique();

// Bouton météo
btn.addEventListener("click", () => {
    const ville = inputVille.value.trim();
    const pays = selectPays.value;

    if (!ville) {
        alert("Veuillez entrer une ville valide.");
        return;
    }

    // Ajouter à l'historique
    const recherche = `${ville}, ${pays} - ${new Date().toLocaleString()}`;
    historique.unshift(recherche);
    localStorage.setItem("historiqueMeteo", JSON.stringify(historique));
    afficherHistorique();

    // Vider le tableau
    tableMeteo.innerHTML = "";

    // Météo aujourd'hui
    fetch(`https://api.openweathermap.org/data/2.5/weather?q=${ville},${pays}&appid=${API_KEY}&units=metric&lang=fr`)
        .then(resp => resp.json())
        .then(data => {
            if (data.cod !== 200) {
                resultat.innerHTML = `<p>Ville non trouvée ou erreur API</p>`;
                return;
            }


            const iconUrl = `https://openweathermap.org/img/wn/${data.weather[0].icon}@2x.png`;

            resultat.innerHTML = `
                <h3>Météo pour ${data.name}, ${data.sys.country}</h3>
                <img src="${iconUrl}" alt="Icône météo">
                <p>Température : ${data.main.temp} °C</p>
                <p>Conditions : ${data.weather[0].description}</p>
                <p>Humidité : ${data.main.humidity} %</p>
                <p>Vent : ${data.wind.speed} m/s</p>
            `;

// Exemple : après fetch météo aujourd'hui
fetch("enregistrer-meteo.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({
        pays: data.sys.country,
        ville: data.name,
        temperature: data.main.temp,
        humidite: data.main.humidity,
        description: data.weather[0].description,
        vent: data.wind.speed
    })
})
.then(resp => resp.json())
.then(res => console.log("Météo enregistrée", res))
.catch(err => console.error("Erreur enregistrement :", err));

            // Ajouter au tableau
            tableMeteo.innerHTML += `
                <tr>
                    <td>Aujourd'hui</td>
                    <td><img src="${iconUrl}" alt="météo"></td>
                    <td>${data.main.temp} °C</td>
                    <td>${data.weather[0].description}</td>
                </tr>
            `;
        });

    // Météo demain
    fetch(`https://api.openweathermap.org/data/2.5/forecast?q=${ville},${pays}&appid=${API_KEY}&units=metric&lang=fr`)
        .then(resp => resp.json())
        .then(data => {
            if (data.cod !== "200") return;

            const today = new Date();
            const tomorrow = new Date(today);
            tomorrow.setDate(today.getDate() + 1);
            const demainStr = tomorrow.toISOString().split('T')[0];

            const demain = data.list.find(item => item.dt_txt.startsWith(demainStr) && item.dt_txt.includes("12:00:00"));
            if (!demain) return;

            const iconUrl = `https://openweathermap.org/img/wn/${demain.weather[0].icon}@2x.png`;

            tableMeteo.innerHTML += `
                <tr>
                    <td>Demain</td>
                    <td><img src="${iconUrl}" alt="météo"></td>
                    <td>${demain.main.temp} °C</td>
                    <td>${demain.weather[0].description}</td>
                </tr>
            `;
        })
        .catch(err => console.error("Erreur forecast :", err));
});

// Fonction pour afficher l'historique
function afficherHistorique() {
    historiqueUl.innerHTML = "";
    historique.forEach(item => {
        const li = document.createElement("li");
        li.textContent = item;
        historiqueUl.appendChild(li);
    });

// Fonction pour afficher le afficher le graphique chart
    fetch("recuperer-meteo.php")
.then(res => res.json())
.then(data => {

    const labels = data.map(item => item.date_enregistrement);
    const temperatures = data.map(item => item.temperature);
    const humidites = data.map(item => item.humidite);

    const ctx = document.getElementById('meteoChart').getContext('2d');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Température (°C)',
                    data: temperatures,
                    borderWidth: 2,
                    tension: 0.3
                },
                {
                    label: 'Humidité (%)',
                    data: humidites,
                    borderWidth: 2,
                    tension: 0.3
                }
            ]
        },
        options: {
            responsive: true
        }
    });
});
}

    </script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<canvas id="meteoChart"></canvas>
</body>
</html>