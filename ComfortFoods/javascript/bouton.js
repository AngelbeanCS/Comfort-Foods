const button = document.querySelector('.btn--action');
const sound = document.getElementById('select-sound');

// Ajouter un écouteur d'événement au bouton pour jouer le son et rediriger après un délai
button.addEventListener('click', function (e) {
    e.preventDefault();

    sound.currentTime = 0;
    sound.play();

    setTimeout(() => {
        // Rediriger vers la page de confirmation après 300ms
        window.location.href = button.href;
    }, 300); // Délai de 300ms pour laisser le son se jouer
});