const bgMusic = document.getElementById('bg-music');

// Jouer la musique de fond lorsque l'utilisateur interagit pour la première fois avec la page
    document.addEventListener('click', () => {
  if (bgMusic.paused) {
    bgMusic.play();
    bgMusic.volume = 0.45;
  }
}, { once: true });