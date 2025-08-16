document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("DonForm");

    form.addEventListener("submit", function (event) {
        event.preventDefault();

        const formData = new FormData(form);

        fetch("DonSignup.php", {
            method: "POST",
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error("HTTP error " + response.status);
            }
            return response.text();
        })
        .then(data => {
            console.log("Full response:", data);
            
            if (data.trim() === "success") {
                alert("Inscription réussie ! Redirection...");
                setTimeout(() => {
                    window.location.href = "page1.html";
                }, 1000);
            } else {
                alert("Erreur du serveur:\n" + data);
                console.error("Server error:", data);
            }
        })
        .catch(error => {
            console.error("Fetch error:", error);
            alert("Erreur réseau: " + error.message);
        });
    });
});