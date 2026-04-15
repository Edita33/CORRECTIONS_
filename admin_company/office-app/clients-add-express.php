<?php
//La connexion...
require_once 'config/connex.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    </style>
</head>
<body>


<h2>Ajouter un client express</h2>
<h4>Alias projet "CREAL"</h4>
<a href="MesDocuments/AnalyseDebogage_PropositonCorrection.pdf">Proposition de correction</a>

<p>
    NB : Tu ne peux pas tester cette partie du programme en localhost car elle contient fetch de JS !
    fetch de JS a des exigences de sécurité...<br>
    ...Sur mon PC je ne peux l'utiliser que sur le navigateur EDGE... à moins de modifier les exigences de sécurité de certains de mes navigateurs. <br>
    ...du coup j'ai choisi de le tester en réel sur un vrai serveur et ça fonctionne plutôt bien !
</p>
<hr>

 <button id="BtnAddClient">Ajouter un client</button>
    <div id="contains">
        <!-- Ici le create element -->
    </div>


    <!-- Ici temporairement j'affiche le contenu des formulaires -->
    <div id="meselements">

    </div>
    <!-- mmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmm-->


    <script>
        // --- DONNEES DE L'APPLICATION ---
        let NbElement = 0;
        let TableauElement = []; // Tableau élément...

        document.getElementById('BtnAddClient').addEventListener('click', e => {
            NbElement++;
            // alert('clic '+NbElement);

            // ----- Stock les éléments supposés... dans un tableau...
            TableauElement.push({
                id: NbElement,
                sName_: "sName_" + NbElement,
                sPrenom_: "sPrenom_" + NbElement,
                sAdresse_: "sAdresse_" + NbElement,
                sCodePostal_: "sCodePostal_" + NbElement,
                sVille_: "sVille_" + NbElement,
                sEmail_: "sEmail_" + NbElement
            });

            // -----0. container (il faut un container ?)
            const contains = document.getElementById("contains");

            // -----1. je crée l'élément
            const MaDIV = document.createElement('div');

            // ----2. j'affecte une classe
            MaDIV.className = "MaDiv";
            MaDIV.id = "form-client-" + NbElement; // Un id unique pour la div MaDiv

            // ----3. je crée des données...
            MaDIV.innerHTML = `
                <button id="BtnDeleteClient_${NbElement}" onclick="this.parentElement.remove(); RemoveElementForm(${NbElement});">Supprimer</button>
               
                <span>Mon form-${NbElement}</span>
                <!-- Formulaire UNIQUE via son id  -->
                <form id="form-${NbElement}">
                    <div class="etiquette-z-input-line">
                        <input class="etiquette-input" type="text" name="sName_${NbElement}" id="sName_${NbElement}" placeholder="Nom" required>
                        <input type="text" name="sPrenom_${NbElement}" id="sPrenom_${NbElement}" placeholder="Prénom" required>
                    </div>

                    <div class="z-input">
                        <input class="etiquette-input" type="text" name="sAdresse_${NbElement}" id="sAdresse_${NbElement}" placeholder="Adresse" required>
                    </div>

                    <div class="z-input-line">
                        <input class="etiquette-input" type="text" name="sCodePostal_${NbElement}" id="sCodePostal_${NbElement}" placeholder="Code Postal" required>
                        <input class="etiquette-input" type="text" name="sVille_${NbElement}" id="sVille_${NbElement}" placeholder="Ville" required>
                    </div>

                    <div class="z-input">
                        <input class="etiquette-input" type="email" name="sEmail_${NbElement}" id="sEmail_${NbElement}" placeholder="E-Mail" required>
                    </div>

                    <div class="z-input">
                        <button class="etiquette-btn-input" type="button" onclick="validerFormulaire(${NbElement})">Valider</button>
                    </div>

                    <!-- Zone pour afficher le message de succès/erreur -->
                    <div id="message-${NbElement}" class="message"></div>
                </form>    
            `;

            // ------4. c'est le container qui reçoit l'appendchild ?
            contains.appendChild(MaDIV); //  Ajouté au DOM AVANT de sélectionner messageDiv

            // Maintenant que MaDIV est dans le DOM, on peut sélectionner messageDiv
            // const messageDiv = document.getElementById(`message-${NbElement}`); // Optionnel ici

            VerifierPushEtiquette(); // Mettre à jour l'affichage du tableau
        });

        // Fonction temporaire pour déboguer...
        function VerifierPushEtiquette() {
            let Ligne = "";
            if (TableauElement.length > 0) {
                // alert("Il y a "+TableauElement.length+" étiquettes dans le tableau");
                TableauElement.forEach(data => {
                    Ligne += `
                        <p>
                            <span><strong>ID:</strong> ${data.id}</span><br>
                            <span><strong>Nom:</strong> ${data.sName_}</span><br>
                            <span><strong>Prénom:</strong> ${data.sPrenom_}</span><br>
                            <span><strong>Adresse:</strong> ${data.sAdresse_}</span><br>
                            <span><strong>Code Postal:</strong> ${data.sCodePostal_}</span><br>
                            <span><strong>Ville:</strong> ${data.sVille_}</span><br>
                            <span><strong>Email:</strong> ${data.sEmail_}</span><br>
                        </p>
                        <hr>
                    `;
                });
            } else {
                Ligne = "<p>Aucun élément dans le tableau.</p>";
            }
            document.getElementById('liste-elements').innerHTML = Ligne;
        }

        function RemoveElementForm(element) {
            // alert(`OK REMOVE ${element}`);
            // ---- je recherche dans le tableau l'élément...
            // iElement est le résultat de la trouvaille sinon -1
            const iElement = TableauElement.findIndex(e => e.id === element);
            if (iElement !== -1) {
                // alert("Trouvé !");
                TableauElement.splice(iElement, 1); // Je supprime l'élément 1 fois...
            } // else {alert("Pas trouvé");}
            // Refresh quoiqu'il arrive...
            VerifierPushEtiquette(); // Mettre à jour l'affichage du tableau
        }

        //---------- Je valide un des formulaires..
        function validerFormulaire(FormID) {
            // 1. Récupérer le messageDiv
            const messageDiv = document.getElementById(`message-${FormID}`); //  Déjà dans le DOM

            // 2. Vérifier que messageDiv existe
            if (!messageDiv) {
                console.error(`messageDiv avec ID message-${FormID} introuvable.`);
                return;
            }

            // 3. Je focus sur l'id unique du formulaire...
            const form = document.getElementById(`form-${FormID}`);
            if (!form) {
                console.error(`Formulaire avec ID form-${FormID} introuvable.`);
                return;
            }

            // 4. Je récupère les données du formulaire...
            const formData = new FormData(form); // Récupère toutes les données du formulaire...

            // 5. Envoyer les données via fetch (AJAX... oui, mais non, mieux que AJAX !)
            fetch('traiter_formulaire.php', {
                method: 'POST',
                body: formData // FormData gère automatiquement le format multipart/form-data
                //body: JSON.stringify(formData)
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Erreur réseau');
                }
                return response.json(); // On attend une réponse JSON
            })
            .then(data => {
                // ----OK si les data sont passées...
                if (data.success) {
                    // Formulaire sauvegardé OK
                    messageDiv.className = 'message okmessage'; //  Nom de classe
                    messageDiv.textContent = data.message;
                    messageDiv.style.display = 'block'; //  Afficher le message

                    // ---Facultatif ?
                    setTimeout(() => {
                        messageDiv.style.display = 'none'; //  Masquer après 3 secondes
                    }, 3000);
                } else {
                    messageDiv.className = 'message errormessage'; //  Nom de classe
                    messageDiv.textContent = data.message;
                    messageDiv.style.display = 'block'; //  Afficher le message
                }
            })
            .catch(error => {
                // pffff
                console.error('Erreur:', error); //  Afficher l'erreur dans la console
                messageDiv.className = 'message errormessage'; //  Définir la classe
                messageDiv.textContent = 'Une erreur est survenue lors de l\'envoi : '+error; // Message d'erreur
                messageDiv.style.display = 'block'; //  Afficher le message
            });
        }


        
    </script>
</body>
</html>