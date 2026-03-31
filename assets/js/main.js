document.addEventListener('DOMContentLoaded', function () {
    var bloques = document.querySelectorAll('.reveal');
    bloques.forEach(function (bloque, index) {
        setTimeout(function () {
            bloque.classList.add('show');
        }, 120 * index);
    });

    var textarea = document.getElementById('comentario');
    var contador = document.getElementById('contadorComentario');

    if (textarea && contador) {
        var actualizarContador = function () {
            var longitud = textarea.value.length;
            if (longitud > 500) {
                textarea.value = textarea.value.slice(0, 500);
                longitud = 500;
            }
            contador.textContent = String(longitud);
        };

        textarea.addEventListener('input', actualizarContador);
        actualizarContador();
    }
});
