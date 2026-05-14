$(document).ready(function(){

    $('table').DataTable({

        language: {
            url:'https://cdn.datatables.net/plug-ins/1.13.8/i18n/es-ES.json'
        }

    });

});

function modoOscuro(){

    document.documentElement.classList.toggle('dark-mode');

    if(document.documentElement.classList.contains('dark-mode')){

        localStorage.setItem('modo','oscuro');

    }else{

        localStorage.setItem('modo','claro');

    }

}

window.onload = function(){

    let modo = localStorage.getItem('modo');

    if(modo == 'oscuro'){

        document.documentElement.classList.add('dark-mode');;

    }

}