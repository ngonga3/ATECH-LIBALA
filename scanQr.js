let html5QrcodeScanner = new Html5Qrcode("reader");
let scanning = false;
const scanButton = document.getElementById('scanButton');
const tableBody = document.getElementById('invitesTableBody');
let inviteCount = 0;

// Fonction pour démarrer le scan
/* async function startScanning() {
    try {
        await html5QrcodeScanner.start(
            { facingMode: "environment" }, // Utilise la caméra arrière sur mobile
            {
                fps: 10,
                qrbox: { width: 250, height: 250 }
            },
            onScanSuccess,
            onScanError
        );
        scanning = true;
        scanButton.textContent = 'ARRÊTER';
    } catch (err) {
        console.error('Erreur de démarrage de la caméra:', err);
        alert('Erreur lors de l\'accès à la caméra. Veuillez vérifier les permissions.');
    }
}
*/


async function startScanning() {
try {
  // Démarrer le scanner avec la caméra frontale (webcam)
  await html5QrcodeScanner.start(
      { facingMode: "user" }, // Utilise la caméra frontale (webcam)
      {
          fps: 10,
          qrbox: { width: 150, height: 150 }
      },
      onScanSuccess,
      onScanError
  );

  scanning = true;
  scanButton.textContent = 'ARRÊTER';
} catch (err) {
  console.error('Erreur de démarrage de la caméra:', err);
  alert('Erreur lors de l\'accès à la caméra. Veuillez vérifier les permissions.');
}
}



// Fonction pour arrêter le scan
async function stopScanning() {
    try {
        await html5QrcodeScanner.stop();
        scanning = false;
        scanButton.textContent = 'SCANNER';
    } catch (err) {
        console.error('Erreur d\'arrêt du scanner:', err);
    }
}

// Gestion du succès du scan
function onScanSuccess(decodedText) {
    try {
        const data = JSON.parse(decodedText);
        document.getElementById('nom').value = data.nom || '';
        document.getElementById('appellation').value = data.appellation || '';
        document.getElementById('table').value = data.table || '';

        // Ajouter à la table des invités
        addInviteToTable(data);

        // Arrêter le scan après un succès
        stopScanning();
    } catch (e) {
        console.error('Format QR code invalide:', e);
    }
}

// Gestion des erreurs de scan
function onScanError(error) {
    // console.warn(`Code scan error = ${error}`);
}

// Ajouter un invité à la table
function addInviteToTable(data) {
    inviteCount++;
    const row = tableBody.insertRow();
    row.innerHTML = `
        <td>${inviteCount}</td>
        <td>${data.nom || ''}</td>
        <td>${data.appellation || ''}</td>
    `;
}

// Gestionnaire d'événement pour le bouton Scanner
scanButton.addEventListener('click', () => {
    if (!scanning) {
        startScanning();
    } else {
        stopScanning();
    }
});