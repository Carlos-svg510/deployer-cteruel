{{-- Component Blade anònim: resources/views/components/estat-badge.blade.php
     S'usa a les vistes amb: <x-estat-badge :estat="$reserva->estat" />

     @props defineix les variables que el component espera rebre.
     Si la vista pare no passa 'estat', donarà error (és obligatori).

     Els components anònims de Blade permeten reutilitzar fragments de HTML
     sense duplicar codi. En lloc d'escriure el <span> amb les condicions
     a cada vista, el cridem una sola vegada amb <x-estat-badge>. --}}

@props(['estat'])

{{-- Triem el color del badge segons el contingut de $estat.
     str_contains() comprova si el text conté la paraula buscada. --}}
@php
    // Definim la classe CSS en funció de l'estat
    if (str_contains($estat, 'Confirm')) {
        $estil = 'background:#dcfce7; color:#166534;'; // verd → confirmada
    } elseif (str_contains($estat, 'Cancel')) {
        $estil = 'background:#fee2e2; color:#991b1b;'; // roig → cancel·lada
    } else {
        $estil = 'background:#fef9c3; color:#854d0e;'; // groc → pendent
    }
@endphp

{{-- $estil s'aplica inline perquè el component funcione sense cap CSS extern --}}
<span style="{{ $estil }} padding: 2px 10px; border-radius: 999px; font-size: .8rem; font-weight: 600;">
    {{ $estat }}
</span>
