<?php
/*
Plugin Name: Libro Estético Lateral
Description: Muestra un libro en un cajón más estrecho y elegante.
Version: 1.3
Author: Aye
*/

function mostrar_libro_lateral() {
    echo '
    <div style="
        background-color: #f3e5f5; 
        padding: 30px 10%; /* He bajado de 80px a 30px para que sea más estrecho */
        margin: 0;
        display: flex;
        justify-content: flex-start; 
        align-items: center;
        border-top: 1px solid #e1bee7; /* Una línea sutil para separar */
    ">
        <div style="
            width: 150px; /* Libro un poco más pequeño */
            height: 220px;
            background-image: url(\'http://localhost:10005/wp-content/uploads/2026/02/descarga-2-169x300.jpg\');
            background-size: cover;
            border-radius: 2px 10px 10px 2px;
            box-shadow: 10px 10px 20px rgba(0,0,0,0.1);
            border-left: 7px solid #7b1fa2; 
            transform: rotate(-2deg);
        ">
        </div>
        
        <div style="margin-left: 40px; font-family: sans-serif; color: #4a148c;">
            <h2 style="margin: 0; font-size: 22px;">Tú próxima lectura será..</h2>
            <p style="font-style: italic; font-size: 15px; margin-top: 5px;">Déjate atrapar por esta historia.</p>
        </div>
    </div>
    ';
}

add_action('wp_footer', 'mostrar_libro_lateral');
?>