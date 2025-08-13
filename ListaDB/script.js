document.getElementById('verRegistrosBtn').addEventListener('click', function() {
    fetch('listar.php')
        .then(response => response.text())
        .then(html => {
            const contenedor = document.getElementById('listaRegistros');
            contenedor.innerHTML = html;
            contenedor.style.display = 'block';
            contenedor.scrollIntoView({ behavior: 'smooth' });
        })
        .catch(error => {
            alert('Error al cargar los registros: ' + error);
        });
});
