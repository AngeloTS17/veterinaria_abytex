<?php

use App\Support\WhatsApp;

it('genera un enlace de WhatsApp con el mensaje codificado', function () {
    expect(WhatsApp::url('+51 999 888 777', 'Hola, quisiera agendar una cita.'))
        ->toBe('https://wa.me/51999888777?text=Hola%2C%20quisiera%20agendar%20una%20cita.');
});

it('agrega el código de país cuando el número tiene nueve dígitos', function () {
    expect(WhatsApp::url('999 888 777', 'Hola'))
        ->toBe('https://wa.me/51999888777?text=Hola');
});

it('rechaza números vacíos', function () {
    expect(fn () => WhatsApp::url('', 'Hola'))
        ->toThrow(InvalidArgumentException::class);
});
