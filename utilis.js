document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("associationForm");

    form.addEventListener("submit", function (event) {
        event.preventDefault();

        const formData = new FormData(form);

        // Envoi des données au fichier PHP
        fetch("signup.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            console.log("Donnée reçue:", data); // Pour debug

            if (data.trim() === "success") {
                alert("Inscription réussie ! Redirection...");
                setTimeout(() => {
                    window.location.href = "page1.html";
                }, 1000); // Redirection après 1 seconde
            } else {
                alert("Erreur : " + data);
                console.error("Erreur serveur :", data);
            }
        })
        .catch(error => {
            console.error("Erreur lors de l'envoi du formulaire :", error);
            alert("Une erreur est survenue lors de l'inscription.");
        });
    });
});


