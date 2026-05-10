const radios = document.querySelectorAll('input[name="drink"]');

radios.forEach(radio => {
  radio.addEventListener('change', () => {

    // Jouer le son de sélection
    const sound = document.getElementById('select-sound');
    if (sound) {
      sound.currentTime = 0;
      sound.play();
    }

    // Cacher toutes les images de boissons avant d'afficher la sélection
    document.querySelectorAll('.drink-image')
    // Cacher toutes les images de boissons
      .forEach(img => img.style.display = 'none');

    // Afficher l'image de la boisson sélectionnée
    const selectedImg = document.getElementById(radio.dataset.image);
    if (selectedImg) {
      
      // Afficher l'image sélectionnée
      selectedImg.style.display = 'block';
    }
  });
});