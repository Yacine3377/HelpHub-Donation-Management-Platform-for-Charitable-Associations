document.addEventListener("DOMContentLoaded", function() {
    const form = document.getElementById("loginForm");

    form.addEventListener("submit", function(event) {
        event.preventDefault();
        
        const formData = new FormData(form);
        const submitBtn = form.querySelector("button[type='submit']");
        submitBtn.disabled = true;
        submitBtn.textContent = "Connexion en cours...";

        fetch("login-ass.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            if (data.trim() === "success") {
                window.location.href = "association-dashboard.php"; // ken el submit 5dem , redirection lel page win bch ta3mel projet
            } else {
                alert("Erreur: " + data);
                submitBtn.disabled = false;
                submitBtn.textContent = "Se connecter";
            }
        })
        .catch(error => {
            console.error("Error:", error);
            alert("Une erreur réseau est survenue");
            submitBtn.disabled = false;
            submitBtn.textContent = "Se connecter";
        });
    });
});
