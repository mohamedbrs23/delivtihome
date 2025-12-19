// Fonction pour géocoder une adresse avec OpenStreetMap
async function geocode(address) {
    const res = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(address)}`);
    const data = await res.json();
    if (data.length === 0) throw new Error("Adresse introuvable !");
    return { lat: data[0].lat, lon: data[0].lon };
}

// Fonction pour calculer la distance réelle (km) avec OSRM
async function getDistanceKm(start, end) {
    const url = `https://router.project-osrm.org/route/v1/driving/${start.lon},${start.lat};${end.lon},${end.lat}?overview=false`;
    const res = await fetch(url);
    const data = await res.json();
    if (!data.routes || data.routes.length === 0) throw new Error("Impossible de calculer la distance");
    return data.routes[0].distance / 1000; // km
}

// Fonction principale de calcul
async function calculerDevis() {
    const adresseDepart = document.getElementById("adresseDepart").value;
    const adresseArrivee = document.getElementById("adresseArrivee").value;
    const surface = parseInt(document.getElementById("surface").value) || 0;
    const formule = document.querySelector("select[name='formule']").value;
    const manutentionDepart = document.querySelector("select[name='manutention_depart']").value;
    const manutentionArrivee = document.querySelector("select[name='manutention_arrivee']").value;

    // Géocodage
    const start = await geocode(adresseDepart);
    const end = await geocode(adresseArrivee);

    // Distance réelle
    const km = await getDistanceKm(start, end);

    // Volume selon superficie
    let volume = 10;
    if(surface <= 20) volume = 10;
    else if(surface <= 30) volume = 15;
    else if(surface <= 45) volume = 22.5;
    else if(surface <= 60) volume = 30;
    else if(surface <= 75) volume = 35;
    else if(surface <= 90) volume = 45;
    else if(surface <= 110) volume = 55;
    else volume = 65;

    // Prix de base (€/m3/km)
    let prix = volume * km * 1.6;

    // Formule
    if (formule === "standard") prix *= 1.25;
    if (formule === "cle") prix *= 1.5;

    // Manutention
    if (manutentionDepart === "intensive") prix += 150;
    if (manutentionArrivee === "intensive") prix += 150;

    document.getElementById("result").innerHTML = `
        Distance : ${km.toFixed(1)} km<br>
        Prix estimé : ${prix.toFixed(0)} € TTC
    `;
}

// Lier le bouton
document.getElementById("calculateBtn").addEventListener("click", () => {
    calculerDevis().catch(err => alert(err.message));
});
