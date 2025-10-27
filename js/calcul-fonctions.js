// COMPTABILITE GENERALE

// Différents calculs clients douteux
function Calculerclientsdouteux() {
    let irrecouvrable = document.getElementById('irrecouvrable').value.toLowerCase();
    let creancesTTC = toFloat('creancesTTC');
    let tauxtva = toFloat('tauxtva');
    let provisionsTaux = toFloat('provisionsTaux');
    let provisionsAnt = toFloat('provisionsanterieures');

    // Calcul HT et TVA
    let creancesHT = creancesTTC / (1 + tauxtva / 100);
    let creancesTVA = creancesTTC - creancesHT;

    // Valeurs à initialiser
    let creancesIrrHT = 0, creancesIrrTVA = 0, creancesDouteusesTTC = 0, creancesDouteusesHT = 0;
    let provisionsMontant = 0, dotations = 0, reprises = 0;

    if (irrecouvrable === 'oui') {
        // Cas irrécouvrable
        creancesIrrHT = creancesHT;
        creancesIrrTVA = creancesTVA;

        if (provisionsAnt > provisionsMontant) {
            reprises = provisionsAnt - provisionsMontant;
        } else if (provisionsAnt < provisionsMontant) {
            dotations = provisionsMontant - provisionsAnt;
        }
    } else {
        // Cas douteux
        creancesDouteusesTTC = creancesTTC;
        creancesDouteusesHT = creancesHT;

        provisionsMontant = creancesDouteusesHT * (provisionsTaux / 100);

        if (provisionsMontant > provisionsAnt) {
            dotations = provisionsMontant - provisionsAnt;
        } else if (provisionsMontant < provisionsAnt) {
            reprises = provisionsAnt - provisionsMontant;
        }
    }

    // Injection dans le formulaire
    document.getElementById('creancesirrecouvrablesht').value = creancesIrrHT.toFixed(2);
    document.getElementById('creancesirrecouvrablestva').value = creancesIrrTVA.toFixed(2);
    document.getElementById('creancesdouteusesttc').value = creancesDouteusesTTC.toFixed(2);
    document.getElementById('creancesdouteusesht').value = creancesDouteusesHT.toFixed(2);
    document.getElementById('provisionsmontant').value = provisionsMontant.toFixed(2);
    document.getElementById('dotations').value = dotations.toFixed(2);
    document.getElementById('reprises').value = reprises.toFixed(2);
}
