document.getElementById("formBusqueda").addEventListener("submit", e => {
    e.preventDefault();
    const data = new FormData(e.target);

    fetch("buscar.php", {
        method: "POST",
        body: data
    })
    .then(r => r.text())
    .then(html => {
        document.getElementById("resultado").innerHTML = html;
        document.getElementById("vehiculoTabs").style.display = "flex";
        document.getElementById("vehiculoTabsContent").style.display = "block";
    });
});