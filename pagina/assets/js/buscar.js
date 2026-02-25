document.addEventListener("DOMContentLoaded", () => {

    const form = document.getElementById("formBusqueda");
    const resultado = document.getElementById("resultado");

    form.addEventListener("submit", e => {
        e.preventDefault();

        const data = new FormData(form);
        let filled = 0;

        for (let v of data.values()) {
            if (v.trim() !== "") filled++;
        }

        if (filled !== 1) {
            alert("Por favor ingrese SOLO un criterio de búsqueda");
            return;
        }

        resultado.innerHTML = `
            <tr>
                <td colspan="6" class="text-center">Buscando...</td>
            </tr>
        `;

        fetch("buscar.php", {
            method: "POST",
            body: data
        })
        .then(res => res.text())
        .then(html => {
            resultado.innerHTML = html;
        })
        .catch(err => {
            resultado.innerHTML = `
                <tr>
                    <td colspan="6" class="text-danger text-center">
                        Error en la búsqueda
                    </td>
                </tr>
            `;
            console.error(err);
        });
    });

});