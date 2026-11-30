<?php

// Catàleg d'idioma en VALENCIÀ (ca) per al formulari de reserva (R3M7).
// Cada clau és un text; les vistes el criden amb __('reserves.clau').
// El nom del fitxer (reserves) és el prefix de la clau.

return [
    'title'                 => 'Nova Reserva',
    'booking_as'            => 'Reservant com a:',
    'service_label'         => 'Servei',
    'service_placeholder'   => '-- Selecciona un servei --',
    'submit_button'         => 'Confirmar reserva',
    'back_link'             => 'Tornar a l\'historial',
    'created_success'       => 'Reserva creada correctament!',
    // Missatges d'error de validació (els usa el controlador)
    'error_servei_required' => 'Has de seleccionar un servei obligatòriament.',
    'error_servei_exists'   => 'El servei seleccionat no és vàlid.',
];
