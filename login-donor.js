document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('loginDonorForm');
    
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const submitBtn = form.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Connexion...';
        
        try {
            const formData = new FormData(form);
            const response = await fetch('login-donor.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.text();
            
            if (result.startsWith('REDIRECT:')) {
                window.location.href = result.split(':')[1];
            } else {
                throw new Error(result);
            }
        } catch (error) {
            let message = 'Erreur inconnue';
            switch(error.message) {
                case 'DB_ERROR': message = 'Erreur de base de données'; break;
                case 'INVALID_METHOD': message = 'Méthode invalide'; break;
                case 'MISSING_DATA': message = 'Pseudo et mot de passe requis'; break;
                case 'INVALID_CREDENTIALS': message = 'Pseudo ou mot de passe incorrect'; break;
            }
            
            alert(message);
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Se connecter';
        }
    });
});