document.querySelector("form").addEventListener("submit", e => {
    let filled = 0;
    document.querySelectorAll("input").forEach(i => {
        if (i.value.trim()) filled++;
    });

    if (filled !== 1) {
        e.preventDefault();
        alert("Ingrese SOLO un criterio de búsqueda");
    }
});