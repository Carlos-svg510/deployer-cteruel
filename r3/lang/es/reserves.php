<?php

// Catàleg d'idioma en CASTELLÀ (es) per al formulari de reserva (R3M7).
// Mateixes claus que el de 'ca', però amb el text traduït.
// Laravel tria el fitxer segons l'idioma actiu (APP_LOCALE).

return [
    'title'                 => 'Nueva Reserva',
    'booking_as'            => 'Reservando como:',
    'service_label'         => 'Servicio',
    'service_placeholder'   => '-- Selecciona un servicio --',
    'submit_button'         => 'Confirmar reserva',
    'back_link'             => 'Volver al historial',
    'created_success'       => '¡Reserva creada correctamente!',
    // Mensajes de error de validación (los usa el controlador)
    'error_servei_required' => 'Debes seleccionar un servicio obligatoriamente.',
    'error_servei_exists'   => 'El servicio seleccionado no es válido.',
];
