<?php

use App\Enums\AppointmentStatus;
use App\Enums\SiteSettingType;
use App\Models\Appointment;
use App\Models\Faq;
use App\Models\Post;
use App\Models\Product;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Pagination\LengthAwarePaginator;

test('la landing muestra el contenido dinámico configurado desde la base de datos', function () {
    SiteSetting::query()->create([
        'group' => 'identidad',
        'key' => 'site_name',
        'value' => 'Clínica Patitas',
        'type' => SiteSettingType::Text,
    ]);

    Service::factory()->create([
        'name' => 'Consulta integral',
        'slug' => 'consulta-integral',
        'category' => 'Consultas',
        'short_description' => 'Evaluación completa de tu mascota.',
        'price' => '75.00',
        'duration_minutes' => 40,
        'is_featured' => true,
        'is_active' => true,
    ]);
    Service::factory()->create([
        'name' => 'Servicio oculto',
        'slug' => 'servicio-oculto',
        'is_featured' => true,
        'is_active' => false,
    ]);

    Product::factory()->create([
        'name' => 'Alimento balanceado',
        'slug' => 'alimento-balanceado',
        'category' => 'Alimentos',
        'price' => '120.50',
        'stock' => 7,
        'is_featured' => true,
        'is_active' => true,
    ]);

    TeamMember::factory()->create([
        'name' => 'Dra. Ana Torres',
        'role' => 'Veterinaria general',
        'specialty' => 'Medicina interna',
        'license_number' => 'CMPV 99999',
        'bio' => 'Acompaña a las familias con cuidado cercano.',
        'is_active' => true,
    ]);

    Testimonial::factory()->create([
        'client_name' => 'Lucía Ramos',
        'pet_name' => 'Nube',
        'pet_species' => 'Perro',
        'rating' => 5,
        'comment' => 'Excelente trato y explicaciones claras.',
        'is_visible' => true,
    ]);

    Faq::factory()->create([
        'question' => '¿Atienden los domingos?',
        'answer' => 'Sí, de 9:00 a. m. a 2:00 p. m.',
        'sort_order' => 1,
        'is_active' => true,
    ]);

    Post::factory()->create([
        'title' => 'Cuidados de invierno para tu mascota',
        'slug' => 'cuidados-de-invierno-para-tu-mascota',
        'category' => 'Consejos',
        'excerpt' => 'Consejos prácticos para mantener abrigada a tu mascota.',
        'content' => 'Párrafo uno.

Párrafo dos.',
        'is_published' => true,
        'published_at' => now()->subDay(),
    ]);

    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee('Clínica Patitas')
        ->assertSee('Consulta integral')
        ->assertSee('S/ 75.00')
        ->assertSee('40 min')
        ->assertDontSee('Servicio oculto')
        ->assertSee('Alimento balanceado')
        ->assertSee('S/ 120.50')
        ->assertSee('Dra. Ana Torres')
        ->assertSee('Lucía Ramos')
        ->assertSee('¿Atienden los domingos?')
        ->assertSee('Cuidados de invierno para tu mascota')
        ->assertSee('wa.me/51999888777?text=', false)
        ->assertSee('fonts.googleapis.com/css2?family=Inter', false)
        ->assertDontSee('data-page', false);
});

test('el catálogo de servicios muestra solo servicios activos y filtra por categoría', function () {
    Service::factory()->create([
        'name' => 'Vacunación felina',
        'slug' => 'vacunacion-felina',
        'category' => 'Prevención',
        'price' => '55.00',
        'duration_minutes' => 20,
        'is_active' => true,
    ]);
    Service::factory()->create([
        'name' => 'Baño medicado',
        'slug' => 'bano-medicado',
        'category' => 'Estética',
        'is_active' => true,
    ]);
    Service::factory()->create([
        'name' => 'Servicio inactivo',
        'slug' => 'servicio-inactivo',
        'category' => 'Prevención',
        'is_active' => false,
    ]);

    $this->get(route('servicios.index'))
        ->assertOk()
        ->assertSee('Vacunación felina')
        ->assertSee('Baño medicado')
        ->assertSee('S/ 55.00')
        ->assertDontSee('Servicio inactivo');

    $this->get(route('servicios.index', ['category' => 'Prevención']))
        ->assertOk()
        ->assertSee('Vacunación felina')
        ->assertDontSee('Baño medicado')
        ->assertDontSee('Servicio inactivo');
});

test('el detalle de servicio muestra precio, duración, relacionados y CTA de reserva', function () {
    $service = Service::factory()->create([
        'name' => 'Consulta general',
        'slug' => 'consulta-general',
        'category' => 'Consultas',
        'short_description' => 'Evaluación clínica completa.',
        'description' => 'Primer párrafo de la descripción.

Segundo párrafo de la descripción.',
        'price' => '60.00',
        'duration_minutes' => 30,
        'is_active' => true,
    ]);
    $related = Service::factory()->create([
        'name' => 'Consulta dermatológica',
        'slug' => 'consulta-dermatologica',
        'category' => 'Consultas',
        'is_active' => true,
    ]);
    Service::factory()->create([
        'name' => 'Cirugía menor',
        'slug' => 'cirugia-menor',
        'category' => 'Cirugía',
        'is_active' => true,
    ]);
    Service::factory()->create([
        'name' => 'Servicio oculto',
        'slug' => 'servicio-oculto',
        'category' => 'Consultas',
        'is_active' => false,
    ]);

    $this->get(route('servicios.show', ['slug' => $service->slug]))
        ->assertOk()
        ->assertSee('Consulta general')
        ->assertSee('S/ 60.00')
        ->assertSee('30 minutos')
        ->assertSee('Primer párrafo de la descripción.')
        ->assertSee('Segundo párrafo de la descripción.')
        ->assertSee($related->name)
        ->assertDontSee('Cirugía menor')
        ->assertDontSee('Servicio oculto')
        ->assertSee('?servicio=consulta-general', false);

    $this->get(route('servicios.show', ['slug' => 'servicio-oculto']))->assertNotFound();
    $this->get(route('servicios.show', ['slug' => 'no-existe']))->assertNotFound();
});

test('la tienda permite filtrar por categoría y buscar por texto', function () {
    Product::factory()->create([
        'name' => 'Antipulgas para perros',
        'slug' => 'antipulgas-para-perros',
        'category' => 'Farmacia',
        'short_description' => 'Protección mensual contra pulgas y garrapatas.',
        'price' => '65.00',
        'stock' => 12,
        'is_active' => true,
    ]);
    Product::factory()->create([
        'name' => 'Juguete interactivo',
        'slug' => 'juguete-interactivo',
        'category' => 'Accesorios',
        'price' => '45.00',
        'stock' => 4,
        'is_active' => true,
    ]);
    Product::factory()->create([
        'name' => 'Producto inactivo',
        'slug' => 'producto-inactivo',
        'category' => 'Farmacia',
        'is_active' => false,
    ]);

    $this->get(route('tienda.index'))
        ->assertOk()
        ->assertSee('Antipulgas para perros')
        ->assertSee('Juguete interactivo')
        ->assertDontSee('Producto inactivo');

    $this->get(route('tienda.index', ['category' => 'Farmacia']))
        ->assertOk()
        ->assertSee('Antipulgas para perros')
        ->assertDontSee('Juguete interactivo');

    $this->get(route('tienda.index', ['q' => 'juguete']))
        ->assertOk()
        ->assertSee('Juguete interactivo')
        ->assertDontSee('Antipulgas para perros');
});

test('el detalle de producto muestra stock, WhatsApp prellenado y relacionados de la misma categoría', function () {
    $product = Product::factory()->create([
        'name' => 'Alimento premium para perros',
        'slug' => 'alimento-premium-para-perros',
        'category' => 'Alimentos',
        'short_description' => 'Nutrición completa para perros adultos.',
        'price' => '189.00',
        'stock' => 9,
        'is_active' => true,
    ]);
    $related = Product::factory()->create([
        'name' => 'Alimento para gatos',
        'slug' => 'alimento-para-gatos',
        'category' => 'Alimentos',
        'is_active' => true,
    ]);
    Product::factory()->create([
        'name' => 'Arena sanitaria',
        'slug' => 'arena-sanitaria',
        'category' => 'Accesorios',
        'is_active' => true,
    ]);
    Product::factory()->create([
        'name' => 'Producto inactivo',
        'slug' => 'producto-inactivo',
        'category' => 'Alimentos',
        'is_active' => false,
    ]);

    $this->get(route('tienda.show', ['slug' => $product->slug]))
        ->assertOk()
        ->assertSee('Alimento premium para perros')
        ->assertSee('S/ 189.00')
        ->assertSee('Disponible: 9 unidades')
        ->assertSee('Nutrición completa para perros adultos.')
        ->assertSee($related->name)
        ->assertDontSee('Arena sanitaria')
        ->assertDontSee('Producto inactivo')
        ->assertSee('wa.me/51999888777?text=', false)
        ->assertSee('quiero%20pedir', false);

    $this->get(route('tienda.show', ['slug' => 'producto-inactivo']))->assertNotFound();
    $this->get(route('tienda.show', ['slug' => 'no-existe']))->assertNotFound();
});

test('las noticias publicadas se listan, paginan y filtran por categoría', function () {
    $published = Post::factory()->create([
        'title' => 'Campaña antirrábica en Surco',
        'slug' => 'campana-antirrabica-en-surco',
        'category' => 'Campañas',
        'is_featured' => true,
        'is_published' => true,
        'published_at' => now()->subDays(2),
    ]);
    Post::factory()->create([
        'title' => 'Noticia futura',
        'slug' => 'noticia-futura',
        'category' => 'Campañas',
        'is_published' => true,
        'published_at' => now()->addDay(),
    ]);
    Post::factory()->create([
        'title' => 'Borrador privado',
        'slug' => 'borrador-privado',
        'category' => 'Campañas',
        'is_published' => false,
        'published_at' => now()->subDays(3),
    ]);
    Post::factory()->create([
        'title' => 'Consejo de cepillado',
        'slug' => 'consejo-de-cepillado',
        'category' => 'Consejos',
        'is_published' => true,
        'published_at' => now()->subDays(4),
    ]);

    $this->get(route('noticias.index'))
        ->assertOk()
        ->assertSee('Campaña antirrábica en Surco')
        ->assertSee('Destacada')
        ->assertSee('Consejo de cepillado')
        ->assertDontSee('Noticia futura')
        ->assertDontSee('Borrador privado');

    $this->get(route('noticias.index', ['category' => 'Consejos']))
        ->assertOk()
        ->assertSee('Consejo de cepillado')
        ->assertDontSee('Campaña antirrábica en Surco');

    expect($published->is_published)->toBeTrue();
});

test('el listado de noticias se entrega paginado', function () {
    Post::factory()->count(7)->create([
        'is_published' => true,
        'published_at' => now()->subDays(2),
    ]);

    $this->get(route('noticias.index'))
        ->assertOk()
        ->assertViewHas('posts', function (mixed $posts): bool {
            return $posts instanceof LengthAwarePaginator
                && $posts->total() === 7
                && $posts->count() === 6;
        });
});

test('el detalle de noticia muestra autor, contenido escapado, compartir y relacionadas', function () {
    $author = TeamMember::factory()->create([
        'name' => 'Dra. Marina Salazar',
        'role' => 'Veterinaria general',
        'is_active' => true,
    ]);
    $post = Post::factory()->create([
        'team_member_id' => $author->id,
        'title' => 'Cómo prevenir el golpe de calor',
        'slug' => 'como-prevenir-el-golpe-de-calor',
        'category' => 'Salud y cuidados',
        'excerpt' => 'Recomendaciones para días soleados.',
        'content' => 'Primer párrafo seguro.

<script>alert("xss")</script>',
        'is_published' => true,
        'published_at' => now()->subDay(),
    ]);
    $related = Post::factory()->create([
        'title' => 'Señales de deshidratación',
        'slug' => 'senales-de-deshidratacion',
        'category' => 'Salud y cuidados',
        'is_published' => true,
        'published_at' => now()->subDays(5),
    ]);
    Post::factory()->create([
        'title' => 'Otra categoría',
        'slug' => 'otra-categoria',
        'category' => 'Consejos',
        'is_published' => true,
        'published_at' => now()->subDays(6),
    ]);

    $this->get(route('noticias.show', ['slug' => $post->slug]))
        ->assertOk()
        ->assertSee('Cómo prevenir el golpe de calor')
        ->assertSee('Salud y cuidados')
        ->assertSee('Por Dra. Marina Salazar')
        ->assertSee('Primer párrafo seguro.')
        ->assertSee('&lt;script&gt;', false)
        ->assertDontSee('<script>alert("xss")</script>', false)
        ->assertSee('wa.me/?text=', false)
        ->assertSee($related->title)
        ->assertDontSee('Otra categoría');

    Post::factory()->create([
        'title' => 'Noticia futura',
        'slug' => 'noticia-futura',
        'is_published' => true,
        'published_at' => now()->addDay(),
    ]);
    Post::factory()->create([
        'title' => 'Borrador privado',
        'slug' => 'borrador-privado',
        'is_published' => false,
        'published_at' => now()->subDay(),
    ]);

    $this->get(route('noticias.show', ['slug' => 'noticia-futura']))->assertNotFound();
    $this->get(route('noticias.show', ['slug' => 'borrador-privado']))->assertNotFound();
    $this->get(route('noticias.show', ['slug' => 'no-existe']))->assertNotFound();
});

test('la página de equipo muestra solo veterinarios activos', function () {
    TeamMember::factory()->create([
        'name' => 'Dra. Andrea Flores',
        'role' => 'Veterinaria dermatóloga',
        'specialty' => 'Dermatología y nutrición',
        'license_number' => 'CMPV 34567',
        'bio' => 'Ayuda a resolver problemas de piel y alimentación.',
        'is_active' => true,
        'sort_order' => 1,
    ]);
    TeamMember::factory()->create([
        'name' => 'Dr. Inactivo',
        'is_active' => false,
    ]);

    $this->get(route('equipo.index'))
        ->assertOk()
        ->assertSee('Dra. Andrea Flores')
        ->assertSee('Veterinaria dermatóloga')
        ->assertSee('CMPV 34567')
        ->assertSee('Ayuda a resolver problemas de piel y alimentación.')
        ->assertDontSee('Dr. Inactivo')
        ->assertSee(route('reservar.create'), false);
});

test('la página de contacto muestra los datos configurados y accesos rápidos', function () {
    $settings = [
        ['contacto', 'phone', '+51 900 111 222', SiteSettingType::Text],
        ['contacto', 'whatsapp', '900111222', SiteSettingType::Text],
        ['contacto', 'emergency_phone', '+51 900 333 444', SiteSettingType::Text],
        ['contacto', 'email', 'hola@patitas.pe', SiteSettingType::Text],
        ['contacto', 'address', 'Av. Los Álamos 456, Surco, Lima', SiteSettingType::Textarea],
        ['contacto', 'schedule', "Lunes a viernes: 8:00 a. m. - 7:00 p. m.\nSábados: 9:00 a. m. - 1:00 p. m.", SiteSettingType::Textarea],
        ['contacto', 'maps_embed', 'https://maps.google.com/maps?q=Surco,Lima&output=embed', SiteSettingType::Textarea],
        ['redes', 'facebook', 'https://facebook.com/patitas', SiteSettingType::Text],
        ['redes', 'instagram', 'https://instagram.com/patitas', SiteSettingType::Text],
        ['redes', 'tiktok', 'https://tiktok.com/@patitas', SiteSettingType::Text],
    ];

    foreach ($settings as [$group, $key, $value, $type]) {
        SiteSetting::query()->create([
            'group' => $group,
            'key' => $key,
            'value' => $value,
            'type' => $type,
        ]);
    }

    $this->get(route('contacto.index'))
        ->assertOk()
        ->assertSee('Av. Los Álamos 456, Surco, Lima')
        ->assertSee('+51 900 111 222')
        ->assertSee('+51 900 333 444')
        ->assertSee('hola@patitas.pe')
        ->assertSee('Lunes a viernes: 8:00 a. m. - 7:00 p. m.')
        ->assertSee('maps.google.com/maps?q=Surco,Lima', false)
        ->assertSee('https://facebook.com/patitas', false)
        ->assertSee('https://instagram.com/patitas', false)
        ->assertSee('wa.me/51900111222?text=', false)
        ->assertSee(route('reservar.create'), false);
});

test('el formulario de reserva preselecciona el servicio indicado por query string', function () {
    $service = Service::factory()->create([
        'name' => 'Vacunación',
        'slug' => 'vacunacion',
        'price' => '45.00',
        'is_active' => true,
    ]);
    Service::factory()->create([
        'name' => 'Servicio inactivo',
        'slug' => 'servicio-inactivo',
        'is_active' => false,
    ]);

    $this->get(route('reservar.create', ['servicio' => $service->slug]))
        ->assertOk()
        ->assertViewHas('selectedServiceId', $service->id)
        ->assertSee('Vacunación')
        ->assertDontSee('Servicio inactivo')
        ->assertSee('value="'.$service->id.'" selected', false);
});

test('la solicitud de reserva válida se guarda como pendiente y muestra confirmación', function () {
    $service = Service::factory()->create([
        'name' => 'Consulta general',
        'slug' => 'consulta-general',
        'price' => '60.00',
        'is_active' => true,
    ]);

    $payload = [
        'owner_name' => 'Carla Mendoza',
        'owner_phone' => '+51 987 654 321',
        'owner_email' => 'carla.mendoza@example.com',
        'pet_name' => 'Milo',
        'pet_species' => 'perro',
        'service_id' => $service->id,
        'preferred_date' => now()->addDays(2)->toDateString(),
        'preferred_time' => '10:30',
        'reason' => 'Control anual y revisión de peso.',
    ];

    $response = $this->post(route('reservar.store'), $payload);

    $response
        ->assertRedirect(route('reservar.create'))
        ->assertSessionHas('appointment_confirmed')
        ->assertSessionHasNoErrors();

    $this->assertDatabaseHas('appointments', [
        'owner_name' => 'Carla Mendoza',
        'owner_phone' => '+51 987 654 321',
        'owner_email' => 'carla.mendoza@example.com',
        'pet_name' => 'Milo',
        'pet_species' => 'perro',
        'service_id' => $service->id,
        'reason' => 'Control anual y revisión de peso.',
        'status' => 'pendiente',
    ]);

    $appointment = Appointment::query()->firstOrFail();

    expect($appointment->status)->toBe(AppointmentStatus::Pendiente)
        ->and($appointment->owner_id)->toBeNull()
        ->and($appointment->pet_id)->toBeNull()
        ->and($appointment->team_member_id)->toBeNull();

    $this->get(route('reservar.create'))
        ->assertOk()
        ->assertSee('¡Solicitud recibida!')
        ->assertSee('Carla Mendoza')
        ->assertSee('Milo')
        ->assertSee('Consulta general')
        ->assertSee('Pendiente')
        ->assertSee('Confirmar por WhatsApp')
        ->assertSee('wa.me/51999888777?text=', false);
});

test('la solicitud de reserva valida los campos requeridos y no guarda registros', function () {
    $this->from(route('reservar.create'))
        ->post(route('reservar.store'), [])
        ->assertRedirect(route('reservar.create'))
        ->assertSessionHasErrors([
            'owner_name',
            'owner_phone',
            'pet_name',
            'pet_species',
            'service_id',
            'preferred_date',
        ]);

    expect(Appointment::query()->count())->toBe(0);
});

test('la solicitud de reserva rechaza datos inválidos y servicios inactivos', function () {
    $inactiveService = Service::factory()->create([
        'name' => 'Servicio inactivo',
        'slug' => 'servicio-inactivo',
        'is_active' => false,
    ]);

    $this->from(route('reservar.create'))
        ->post(route('reservar.store'), [
            'owner_name' => '',
            'owner_phone' => 'abc',
            'owner_email' => 'no-es-correo',
            'pet_name' => '',
            'pet_species' => 'dragon',
            'service_id' => $inactiveService->id,
            'preferred_date' => now()->subDay()->toDateString(),
            'preferred_time' => '25:99',
        ])
        ->assertRedirect(route('reservar.create'))
        ->assertSessionHasErrors([
            'owner_name',
            'owner_phone',
            'owner_email',
            'pet_name',
            'pet_species',
            'service_id',
            'preferred_date',
            'preferred_time',
        ]);

    expect(Appointment::query()->count())->toBe(0);
});
