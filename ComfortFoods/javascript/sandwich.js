
// BOUTON ALÉATOIRE
function randomSelection(groupName) {

    // Selectionner tous les boutons radio du groupe
    const radios = document.querySelectorAll(`input[name="${groupName}"]`);

    // Convertir NodeList en Array pour pouvoir utiliser Math.random
    const radiosArray = Array.from(radios);

    //  Générer un index aléatoire pour sélectionner un bouton radio
    const randomIndex = Math.floor(Math.random() * radiosArray.length);

    // Sélectionner le bouton radio aléatoire et déclencher l'événement de changement
    radiosArray[randomIndex].checked = true;
    radiosArray[randomIndex].dispatchEvent(new Event('change'));
}

// Ajouter un écouteur d'événement au bouton "Randomizer"
document.getElementById("randomizer").addEventListener("click", function() {

    randomSelection("bread");
    randomSelection("vegetable");
    randomSelection("cheese");
    randomSelection("meat");
    randomSelection("extra");
    randomSelection("sauce");

});

// AFFICHAGE DES IMAGES
  const radios = document.querySelectorAll
  (
    // Sélectionner tous les boutons radio des groupes
    'input[name="bread"], input[name="vegetable"], input[name="cheese"], input[name="meat"], input[name="extra"], input[name="sauce"]'
  );

  // Sélectionner l'élément audio pour le son de sélection
  const sound = document.getElementById('select-sound');

  // Ajouter un écouteur d'événement à chaque bouton radio pour afficher l'image correspondante et jouer le son
  radios.forEach(radio => 
  {
    radio.addEventListener('change', () => 
    {
      
      sound.currentTime = 0;
      sound.play();
      sound.volume = 1;

      const group = radio.name;
      // Cacher toutes les images du groupe avant d'afficher la sélection
      const groupImages = document.querySelectorAll(`.${group}-image`);
      // Cacher toutes les images du groupe
      groupImages.forEach(img => img.style.display = 'none');

      const selectedImg = document.getElementById(radio.dataset.image);
      if (selectedImg) 
      {
        // Afficher l'image sélectionnée
        selectedImg.style.display = 'block';
      }
    });
});

