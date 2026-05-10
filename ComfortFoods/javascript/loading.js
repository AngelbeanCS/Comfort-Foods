window.addEventListener("load", () => {

    // Sélectionner les éléments du loader et du contenu
    const loader = document.querySelector(".loading-wrapper");
    const content = document.querySelector(".commande-container");

    setTimeout(() => {

        // Masquer le loader et afficher le contenu après 10 secondes
        loader.style.display = "none";
        // Afficher le contenu en utilisant flexbox
        content.style.display = "flex";

    }, 10000);

});