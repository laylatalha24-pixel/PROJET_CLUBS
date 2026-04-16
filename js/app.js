/**
 * PROJET CLUBS - Script par Leila
 * Features: Real-time Likes, Notifications WAW, Auto-sync
 */

// A. Fonction principale mli l'utilisateur kay-cliqui 3la Like
function likerClub(id) {
    console.log("Like envoyé pour le club ID:", id);

    fetch(`like.php?club_id=${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                // 1. Update l'affichage f l'blassa
                const element = document.getElementById(`compteur-${id}`);
                if (element) {
                    element.innerText = data.nouveau_nombre;
                    element.classList.add('pulse'); // Effet CSS
                    setTimeout(() => element.classList.remove('pulse'), 500);
                }

                // 2. L'effet WAW (Notification)
                Swal.fire({
                    title: 'Super !',
                    text: 'Votre vote a été pris en compte ❤️',
                    icon: 'success',
                    timer: 1500,
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-end'
                });
            }
        })
        .catch(err => {
            console.error("Erreur:", err);
            Swal.fire('Oups', 'Connexion impossible', 'error');
        });
}

// B. Fonction bach n-jibo l'a7dat likes (Real-time sync)
function syncAllLikes() {
    fetch('get_likes.php')
        .then(response => response.json())
        .then(data => {
            // data fiha { "1": 20, "2": 15 }
            for (const [id, count] of Object.entries(data)) {
                const element = document.getElementById(`compteur-${id}`);
                if (element) {
                    element.innerText = count;
                }
            }
        })
        .catch(err => console.log("Sync en pause..."));
}

// Khdem l'update automatique kol 3 seconds
setInterval(syncAllLikes, 3000);