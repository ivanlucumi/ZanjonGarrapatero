<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Mail\InstitutionalBroadcastMail;
use App\Models\Activity;
use App\Models\AuditLog;
use App\Models\BoardMember;
use App\Models\CarouselSlide;
use App\Models\ContactMessage;
use App\Models\MediaItem;
use App\Models\OrganizationPillar;
use App\Models\Publication;
use App\Models\PublicationCategory;
use App\Models\SentEmail;
use App\Models\Survey;
use App\Models\SurveyResponse;
use App\Models\User;
use App\Services\FileUploadService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CommunityFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_publications_and_activities_respect_active_date_windows(): void
    {
        $admin = User::factory()->create(['role' => UserRole::SuperAdmin]);

        // Publicación activa (dentro del rango)
        $activePub = Publication::create([
            'title' => 'Noticia Vigente Hoy',
            'category' => 'Comunicado',
            'content' => 'Contenido vigente.',
            'is_visible' => true,
            'active_from' => now()->subDay(),
            'active_until' => now()->addDay(),
            'author_id' => $admin->id,
        ]);

        // Publicación futura (aún no inicia)
        $futurePub = Publication::create([
            'title' => 'Noticia Programada Futuro',
            'category' => 'Comunicado',
            'content' => 'Aún no visible.',
            'is_visible' => true,
            'active_from' => now()->addDays(2),
            'active_until' => now()->addDays(5),
            'author_id' => $admin->id,
        ]);

        // Publicación expirada
        $expiredPub = Publication::create([
            'title' => 'Noticia Expirada Ayer',
            'category' => 'Comunicado',
            'content' => 'Ya venció.',
            'is_visible' => true,
            'active_from' => now()->subDays(5),
            'active_until' => now()->subDay(),
            'author_id' => $admin->id,
        ]);

        $visiblePubs = Publication::query()->visible()->pluck('title')->toArray();
        $this->assertContains($activePub->title, $visiblePubs);
        $this->assertNotContains($futurePub->title, $visiblePubs);
        $this->assertNotContains($expiredPub->title, $visiblePubs);

        // Eventos con fechas activas
        $activeAct = Activity::create([
            'title' => 'Asamblea Vigente',
            'category' => 'Asamblea',
            'description' => 'Vigente',
            'event_date' => now()->addDays(2),
            'active_from' => now()->subHour(),
            'active_until' => now()->addDays(3),
            'status' => 'programada',
            'is_visible' => true,
            'created_by' => $admin->id,
        ]);

        $expiredAct = Activity::create([
            'title' => 'Asamblea Expirada',
            'category' => 'Asamblea',
            'description' => 'Expirada',
            'event_date' => now()->subDays(2),
            'active_from' => now()->subDays(5),
            'active_until' => now()->subHour(),
            'status' => 'finalizada',
            'is_visible' => true,
            'created_by' => $admin->id,
        ]);

        $visibleActs = Activity::query()->visible()->pluck('title')->toArray();
        $this->assertContains($activeAct->title, $visibleActs);
        $this->assertNotContains($expiredAct->title, $visibleActs);
    }

    public function test_actividades_page_renders_full_calendar_with_events(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        Activity::create([
            'title' => 'Minga Territorial FullCalendar',
            'category' => 'Minga',
            'description' => 'Evento visible en calendario',
            'location' => 'El Palmar',
            'event_date' => now()->addDays(4),
            'status' => 'programada',
            'is_visible' => true,
            'created_by' => $admin->id,
        ]);

        $response = $this->get(route('actividades'));

        $response->assertStatus(200);
        $response->assertSee('communityFullCalendar');
        $response->assertSee('fullcalendar', false);
        $response->assertSee('Minga Territorial FullCalendar');
    }

    public function test_admin_receives_unread_notifications_for_pending_requests(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $comunero = User::factory()->create(['role' => UserRole::Usuario]);

        ContactMessage::create([
            'name' => 'María Solicitante',
            'email' => 'maria@ejemplo.com',
            'territory' => 'Santa Lucía',
            'message' => 'Solicito certificado territorial urgente.',
            'status' => 'pendiente',
        ]);

        $this->actingAs($comunero)
            ->getJson(route('admin.notifications.unread'))
            ->assertStatus(403);

        $response = $this->actingAs($admin)
            ->getJson(route('admin.notifications.unread'));

        $response->assertStatus(200)
            ->assertJsonPath('unread_count', 1)
            ->assertJsonFragment(['name' => 'María Solicitante']);
    }

    public function test_admin_can_send_individual_by_role_and_massive_emails(): void
    {
        Mail::fake();

        $admin = User::factory()->create(['role' => UserRole::SuperAdmin, 'email' => 'jefe@zanjon.gov.co']);
        $user1 = User::factory()->create(['role' => UserRole::Usuario, 'email' => 'comunero1@zanjon.gov.co']);
        $user2 = User::factory()->create(['role' => UserRole::Usuario, 'email' => 'comunero2@zanjon.gov.co']);
        $staff = User::factory()->create(['role' => UserRole::Admin, 'email' => 'censo@zanjon.gov.co']);

        // 1. Individual
        $this->actingAs($admin)->post(route('admin.emails.store'), [
            'send_type' => 'individual',
            'recipient_user_id' => $user1->id,
            'subject' => 'Citación Individual',
            'body' => 'Por favor acercarse a la oficina.',
        ])->assertRedirect(route('admin.emails.index'));

        Mail::assertSent(InstitutionalBroadcastMail::class, 1);
        $this->assertDatabaseHas('sent_emails', [
            'send_type' => 'individual',
            'recipients_count' => 1,
            'subject' => 'Citación Individual',
        ]);

        // 2. Por Rol (Usuario = 2)
        Mail::fake();
        $this->actingAs($admin)->post(route('admin.emails.store'), [
            'send_type' => 'role',
            'target_role' => UserRole::Usuario->value,
            'subject' => 'Aviso para Comuneros',
            'body' => 'Convocatoria de censo para todos los comuneros.',
        ])->assertRedirect(route('admin.emails.index'));

        Mail::assertSent(InstitutionalBroadcastMail::class, 2);
        $this->assertDatabaseHas('sent_emails', [
            'send_type' => 'role',
            'target_role' => 'usuario',
            'recipients_count' => 2,
        ]);

        // 3. Masivo (Todos = 4 inscritos)
        Mail::fake();
        $this->actingAs($admin)->post(route('admin.emails.store'), [
            'send_type' => 'massive',
            'subject' => 'Comunicado Masivo General',
            'body' => 'Mensaje para toda la comunidad inscrita.',
        ])->assertRedirect(route('admin.emails.index'));

        Mail::assertSent(InstitutionalBroadcastMail::class, 4);
        $this->assertDatabaseHas('sent_emails', [
            'send_type' => 'massive',
            'recipients_count' => 4,
        ]);

        // 4. Vistas del Centro de Correos
        $latest = SentEmail::latest('id')->first();
        $this->actingAs($admin)->get(route('admin.emails.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.emails.create'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.emails.show', $latest->id))->assertStatus(200);
    }

    public function test_admin_can_send_to_multiple_selected_users_with_attachments_and_download_links(): void
    {
        Mail::fake();
        Storage::fake('public');

        $admin = User::factory()->create(['role' => UserRole::SuperAdmin]);
        $user1 = User::factory()->create(['role' => UserRole::Usuario]);
        $user2 = User::factory()->create(['role' => UserRole::Usuario]);

        // 1. Adjunto directo pequeño (<= límite)
        $smallFile = UploadedFile::fake()->create('acta.pdf', 50, 'application/pdf');
        $this->actingAs($admin)->post(route('admin.emails.store'), [
            'send_type' => 'individual',
            'recipient_user_ids' => [$user1->id, $user2->id],
            'subject' => 'Correo Multi-Selección con Adjunto',
            'body' => 'Adjuntamos el acta oficial.',
            'attachments' => [$smallFile],
        ])->assertRedirect(route('admin.emails.index'));

        Mail::assertSent(InstitutionalBroadcastMail::class, 2);
        Mail::assertSent(InstitutionalBroadcastMail::class, function (InstitutionalBroadcastMail $mail): bool {
            return count($mail->attachedFiles) === 1 && count($mail->downloadLinks) === 0;
        });

        // 2. Archivo que supera el límite -> convertido automáticamente a enlace de descarga
        Mail::fake();
        Config::set('mail.attachment_max_bytes', 1024); // 1 KB para forzar modo enlace
        $largeFile = UploadedFile::fake()->create('video-asamblea.mp4', 200, 'video/mp4');

        $this->actingAs($admin)->post(route('admin.emails.store'), [
            'send_type' => 'individual',
            'recipient_user_ids' => [$user1->id],
            'subject' => 'Correo con Enlace por Peso',
            'body' => 'Descarga el archivo pesado desde el enlace.',
            'attachments' => [$largeFile],
        ])->assertRedirect(route('admin.emails.index'));

        Mail::assertSent(InstitutionalBroadcastMail::class, function (InstitutionalBroadcastMail $mail): bool {
            return count($mail->attachedFiles) === 0
                && count($mail->downloadLinks) === 1
                && str_contains($mail->downloadLinks[0]['name'], 'video-asamblea.mp4');
        });
    }

    public function test_database_backup_command_generates_sql_file(): void
    {
        Storage::fake('local');

        $exitCode = Artisan::call('db:backup');
        $this->assertSame(0, $exitCode);

        $files = Storage::disk('local')->files('backups');
        $this->assertNotEmpty($files);
        $this->assertStringEndsWith('.sql', $files[0]);
    }

    public function test_security_headers_are_applied_and_domain_restriction_is_removed(): void
    {
        $response = $this->get('http://consejozanjondegarrapatero.org/');
        $response->assertStatus(200);
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'geolocation=(), microphone=(), camera=()');

        // Cualquier otro dominio o subdominio también responde sin bloqueo de dominio
        $this->get('http://cualquier-otro-dominio.com/')->assertStatus(200);
    }

    public function test_seo_favicon_opengraph_sitemap_and_topbar_removal(): void
    {
        $home = $this->get(route('index'));
        $home->assertStatus(200);
        $home->assertDontSee('Un territorio, muchas voces, una comunidad');
        $home->assertSee('brand-mark-lg');
        $home->assertSee('rel="icon"', false);
        $home->assertSee('og:image', false);
        $home->assertSee(asset('logo/logo.webp'), false);
        $home->assertSee('application/ld+json', false);

        $sitemap = $this->get(route('sitemap'));
        $sitemap->assertStatus(200);
        $sitemap->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $sitemap->assertSee(route('nosotros'));
        $sitemap->assertSee(route('actividades'));
    }

    public function test_login_renders_google_recaptcha_and_validates_when_enabled(): void
    {
        Config::set('services.recaptcha.enabled', true);
        Config::set('services.recaptcha.site_key', 'test-site-key');
        Config::set('services.recaptcha.secret_key', 'test-secret-key');
        Config::set('services.recaptcha.score_threshold', 0.5);

        $loginPage = $this->get(route('login'));
        $loginPage->assertStatus(200);
        $loginPage->assertSee('g-recaptcha-response');
        $loginPage->assertSee('https://www.google.com/recaptcha/api.js?render=test-site-key', false);

        $user = User::factory()->create([
            'password' => bcrypt('secret123'),
            'role' => UserRole::SuperAdmin,
        ]);

        // Sin token g-recaptcha-response debe fallar validación
        $this->post('/login', [
            'email' => $user->email,
            'password' => 'secret123',
        ])->assertSessionHasErrors('g-recaptcha-response');

        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::sequence()
                ->push([
                    'success' => true,
                    'score' => 0.2,
                    'action' => 'login',
                ], 200)
                ->push([
                    'success' => true,
                    'score' => 0.9,
                    'action' => 'login',
                ], 200),
        ]);

        // Con puntaje menor al umbral debe fallar validación
        $this->post('/login', [
            'email' => $user->email,
            'password' => 'secret123',
            'g-recaptcha-response' => 'low-score-token',
        ])->assertSessionHasErrors('g-recaptcha-response');

        // Con token válido verificado por Google API y puntaje suficiente debe iniciar sesión
        $this->post('/login', [
            'email' => $user->email,
            'password' => 'secret123',
            'g-recaptcha-response' => 'valid-token-demo',
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_media_url_normalization_and_projection_modal_fallback(): void
    {
        $this->assertNull(FileUploadService::normalizeUrl('   '));
        $this->assertSame('https://www.youtube.com/watch?v=dQw4w9WgXcQ', FileUploadService::normalizeUrl('www.youtube.com/watch?v=dQw4w9WgXcQ'));
        $this->assertSame('https://youtu.be/dQw4w9WgXcQ', FileUploadService::normalizeUrl('youtu.be/dQw4w9WgXcQ'));
        $this->assertSame('https://vimeo.com/123456', FileUploadService::normalizeUrl('https://vimeo.com/123456'));
        $this->assertSame('/nosotros', FileUploadService::normalizeUrl('nosotros'));
        $this->assertSame('/storage/videos/clip.mp4', FileUploadService::normalizeUrl('/storage/videos/clip.mp4'));
        $this->assertSame('#contacto', FileUploadService::normalizeUrl('#contacto'));

        $home = $this->get(route('index'));
        $home->assertStatus(200);
        $home->assertSee('id="mediaModal"', false);
        $home->assertSee('id="mediaEmbedWrap"', false);
        $home->assertSee('id="mediaIframe"', false);
        $home->assertSee('id="mediaFallback"', false);
        $home->assertSee('id="mediaExternalLink"', false);
    }

    public function test_admin_individual_publication_menus_and_enhanced_audit_trail(): void
    {
        $superAdmin = User::factory()->create([
            'name' => 'Coordinadora Auditada',
            'email' => 'coordinadora@zanjon.test',
            'role' => UserRole::SuperAdmin,
        ]);

        // 1. Menú izquierdo con opciones individuales para Carrusel, Videos Comunitarios y Galería Fotográfica
        $dashboard = $this->actingAs($superAdmin)->get(route('admin.dashboard'));
        $dashboard->assertStatus(200);
        $dashboard->assertSee('Carrusel Principal');
        $dashboard->assertSee('Videos Comunitarios');
        $dashboard->assertSee('Galería Fotográfica');
        $dashboard->assertSee(route('admin.media.index', ['type' => 'video']), false);
        $dashboard->assertSee(route('admin.media.index', ['type' => 'image']), false);

        // 2. Formulario exclusivo para Videos no muestra carga de fotografías
        $videoForm = $this->actingAs($superAdmin)->get(route('admin.media.create', ['type' => 'video']));
        $videoForm->assertStatus(200);
        $videoForm->assertSee('Publicar Nuevo Video Comunitario');
        $videoForm->assertSee('name="video_file"', false);
        $videoForm->assertDontSee('name="image_file"', false);

        // 3. Formulario exclusivo para Galería no muestra carga de videos
        $imageForm = $this->actingAs($superAdmin)->get(route('admin.media.create', ['type' => 'image']));
        $imageForm->assertStatus(200);
        $imageForm->assertSee('Subir Nueva Fotografía a Galería');
        $imageForm->assertSee('name="image_file"', false);
        $imageForm->assertDontSee('name="video_file"', false);

        // 4. Publicar un video y cambiar su visibilidad registra quién, cuándo, qué activa/inactiva y desde dónde
        $this->actingAs($superAdmin)
            ->withServerVariables(['REMOTE_ADDR' => '190.24.10.55', 'HTTP_USER_AGENT' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/125.0.0.0'])
            ->post(route('admin.media.store'), [
                'title' => 'Asamblea General 2026',
                'type' => 'video',
                'category' => 'Asambleas',
                'file_url' => 'www.youtube.com/watch?v=dQw4w9WgXcQ',
                'is_visible' => '1',
            ])
            ->assertRedirect(route('admin.media.index', ['type' => 'video']));

        $video = MediaItem::query()->where('title', 'Asamblea General 2026')->firstOrFail();

        // Inactivar (ocultar) mediante toggleVisibility
        $this->actingAs($superAdmin)
            ->withServerVariables(['REMOTE_ADDR' => '190.24.10.55', 'HTTP_USER_AGENT' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/125.0.0.0'])
            ->patch(route('admin.media.toggle-visibility', $video->id))
            ->assertRedirect();

        $auditCreate = AuditLog::query()->where('action', 'crear_multimedia')->latest('id')->firstOrFail();
        $this->assertSame('Coordinadora Auditada', $auditCreate->user_name);
        $this->assertSame('190.24.10.55', $auditCreate->ip_address);
        $this->assertSame('Chrome · Windows', $auditCreate->properties['origin']['device'] ?? null);
        $this->assertSame('admin.media.store', $auditCreate->properties['origin']['route'] ?? null);

        // 5. Vista de auditoría muestra quién, cuándo, qué publica/activa/inactiva y desde dónde
        $auditPage = $this->actingAs($superAdmin)->get(route('admin.audit.index'));
        $auditPage->assertStatus(200);
        $auditPage->assertSee('Quién Publica');
        $auditPage->assertSee('Cuándo Publica');
        $auditPage->assertSee('Desde Dónde lo Hace');
        $auditPage->assertSee('Coordinadora Auditada');
        $auditPage->assertSee('coordinadora@zanjon.test');
        $auditPage->assertSee('190.24.10.55');
        $auditPage->assertSee('Chrome · Windows');
        $auditPage->assertSee('Asamblea General 2026');

        // Filtro por inactivados
        $inactivatedPage = $this->actingAs($superAdmin)->get(route('admin.audit.index', ['state_group' => 'inactivated']));
        $inactivatedPage->assertStatus(200);
        $inactivatedPage->assertSee('Inactivado (Oculto)');
    }

    public function test_carousel_uses_date_order_active_dates_unlimited_and_auto_publishes(): void
    {
        $admin = User::factory()->create([
            'role' => UserRole::SuperAdmin,
        ]);

        // 1. El formulario de creación ya no muestra "03 · Interacción & Estado" ni "Botones de Enlace y Publicación"
        $createPage = $this->actingAs($admin)->get(route('admin.carousel.create'));
        $createPage->assertStatus(200);
        $createPage->assertDontSee('03 · Interacción & Estado');
        $createPage->assertDontSee('Botones de Enlace y Publicación');
        $createPage->assertSee('name="starts_at"', false);
        $createPage->assertSee('name="ends_at"', false);
        $createPage->assertSee('name="is_unlimited"', false);

        // 2. Al crear una diapositiva con archivo/enlace se publica automáticamente sin enviar is_visible
        $this->actingAs($admin)->post(route('admin.carousel.store'), [
            'title' => 'Slide Fecha Reciente Ilimitado',
            'type' => 'image',
            'media_url' => 'https://example.com/reciente.webp',
            'starts_at' => now()->toDateString(),
            'is_unlimited' => '1',
        ])->assertRedirect(route('admin.carousel.index'));

        $this->actingAs($admin)->post(route('admin.carousel.store'), [
            'title' => 'Slide Fecha Anterior Vigente',
            'type' => 'image',
            'media_url' => 'https://example.com/anterior.webp',
            'starts_at' => now()->subDays(3)->toDateString(),
            'ends_at' => now()->addDays(3)->toDateString(),
            'is_unlimited' => '0',
        ])->assertRedirect(route('admin.carousel.index'));

        $this->actingAs($admin)->post(route('admin.carousel.store'), [
            'title' => 'Slide Vencido No Visible',
            'type' => 'image',
            'media_url' => 'https://example.com/vencido.webp',
            'starts_at' => now()->subDays(10)->toDateString(),
            'ends_at' => now()->subDays(1)->toDateString(),
            'is_unlimited' => '0',
        ])->assertRedirect(route('admin.carousel.index'));

        $recentSlide = CarouselSlide::query()->where('title', 'Slide Fecha Reciente Ilimitado')->firstOrFail();
        $this->assertTrue($recentSlide->is_visible);
        $this->assertTrue($recentSlide->is_unlimited);

        // 3. El portal público ordena por fecha (más reciente primero) y oculta los vencidos
        session()->forget('success');
        $home = $this->get(route('index'));
        $home->assertStatus(200);
        $home->assertSeeInOrder([
            'Slide Fecha Reciente Ilimitado',
            'Slide Fecha Anterior Vigente',
        ]);
        $home->assertDontSee('Slide Vencido No Visible');
    }

    public function test_carousel_and_videos_autoplay_with_muted_toggle_button(): void
    {
        $admin = User::factory()->create([
            'role' => UserRole::SuperAdmin,
        ]);

        // 1. En admin, portada/poster es opcional y controlada según tipo video
        $createPage = $this->actingAs($admin)->get(route('admin.carousel.create'));
        $createPage->assertStatus(200);
        $createPage->assertSee('id="carouselPosterFileWrap"', false);
        $createPage->assertSee('Portada de Respaldo Opcional (Videos)');

        // 2. Carrusel público con video MP4 reproduce automáticamente en silencio y muestra botón "Silenciado · Clic para audio"
        CarouselSlide::query()->create([
            'title' => 'Video Territorial Autoplay',
            'type' => 'video',
            'media_url' => '/storage/carousel/territorio.mp4',
            'poster_url' => '/storage/carousel/poster.webp',
            'is_unlimited' => true,
            'is_visible' => true,
            'created_by' => $admin->id,
        ]);

        $home = $this->get(route('index'));
        $home->assertStatus(200);
        $home->assertSee('js-autoplay-video');
        $home->assertSee('autoplay muted loop playsinline', false);
        $home->assertSee('class="video-audio-toggle"', false);
        $home->assertSee('Silenciado · Clic para audio');

        // 3. Página de Videos también reproduce automáticamente y muestra el botón de silenciado en carrusel y tarjetas
        $videosPage = $this->get(route('videos'));
        $videosPage->assertStatus(200);
        $videosPage->assertSee('js-autoplay-video');
        $videosPage->assertSee('js-autoplay-video-box');
        $videosPage->assertSee('class="video-audio-toggle"', false);
        $videosPage->assertSee('Silenciado · Clic para audio');

        // 4. Formularios de Noticias y Actividades mantienen la estructura de fechas e ilimitado
        $pubCreate = $this->actingAs($admin)->get(route('admin.publications.create'));
        $pubCreate->assertStatus(200);
        $pubCreate->assertSee('Mostrar ilimitadamente');

        $actCreate = $this->actingAs($admin)->get(route('admin.activities.create'));
        $actCreate->assertStatus(200);
        $actCreate->assertSee('Mostrar ilimitadamente');
    }

    public function test_all_admin_publishing_modules_follow_carousel_minimal_auto_publish_standard(): void
    {
        $admin = User::factory()->create([
            'role' => UserRole::SuperAdmin,
        ]);

        // Ninguno de los formularios de creación muestra interruptores manuales de visibilidad ni sección 03
        $mediaCreate = $this->actingAs($admin)->get(route('admin.media.create', ['type' => 'video']));
        $mediaCreate->assertStatus(200);
        $mediaCreate->assertDontSee('03 · Difusión');
        $mediaCreate->assertDontSee('name="is_visible"', false);

        $pubCreate = $this->actingAs($admin)->get(route('admin.publications.create'));
        $pubCreate->assertStatus(200);
        $pubCreate->assertDontSee('name="is_visible"', false);

        $actCreate = $this->actingAs($admin)->get(route('admin.activities.create'));
        $actCreate->assertStatus(200);
        $actCreate->assertDontSee('name="is_visible"', false);

        $docCreate = $this->actingAs($admin)->get(route('admin.documents.create'));
        $docCreate->assertStatus(200);
        $docCreate->assertDontSee('name="is_visible"', false);

        // Al crear una noticia sin enviar is_visible, se publica automáticamente
        $this->actingAs($admin)->post(route('admin.publications.store'), [
            'title' => 'Noticia Publicación Automática',
            'category' => 'Noticia',
            'content' => 'Contenido de prueba para publicación automática.',
        ])->assertRedirect(route('admin.publications.index'));

        $pub = Publication::query()->where('title', 'Noticia Publicación Automática')->firstOrFail();
        $this->assertTrue($pub->is_visible);
    }

    public function test_galeria_removes_contribution_cta_and_supports_latest_show_all_and_scroll(): void
    {
        $galeria = $this->get(route('galeria'));
        $galeria->assertStatus(200);
        $galeria->assertDontSee('¿Tienes fotografías históricas de tu vereda o familia?');
        $galeria->assertSee('Últimas fotos');
        $galeria->assertSee('Mostrando 6 de 12 fotografías');
        $galeria->assertSee('id="galleryShowAllBtn"', false);
        $galeria->assertSee('Ver todo');
        $galeria->assertSee('id="galleryScrollSentinel"', false);

        $videos = $this->get(route('videos'));
        $videos->assertStatus(200);
        $videos->assertSee('Últimos videos');
        $videos->assertSee('Mostrando 6 de 9 videos');
        $videos->assertSee('id="videosShowAllBtn"', false);
        $videos->assertSee('id="videosScrollSentinel"', false);
    }

    public function test_organigrama_allows_assigning_people_to_governance_instances_and_displays_on_nosotros(): void
    {
        $admin = User::factory()->create([
            'role' => UserRole::SuperAdmin,
        ]);

        $boardCreate = $this->actingAs($admin)->get(route('admin.board.create'));
        $boardCreate->assertStatus(200);
        foreach (BoardMember::ORGANIGRAMA_INSTANCES as $instance) {
            $boardCreate->assertSee($instance);
        }

        $this->actingAs($admin)->post(route('admin.board.store'), [
            'name' => 'María Elena Lucumí',
            'role_title' => 'Representante Legal Titular',
            'committee' => 'Representante Legal',
            'vereda' => 'El Palmar',
        ])->assertRedirect(route('admin.board.index'));

        $this->actingAs($admin)->post(route('admin.board.store'), [
            'name' => 'Carlos Andrés Mina',
            'role_title' => 'Coordinador de Palenque',
            'committee' => 'Palenques',
            'vereda' => 'Santa Lucía',
        ])->assertRedirect(route('admin.board.index'));

        $nosotros = $this->get(route('nosotros'));
        $nosotros->assertStatus(200);
        $nosotros->assertSee('Forma de gobierno del Consejo Comunitario Zanjón de Garrapatero');
        $nosotros->assertSee('ASAMBLEA GENERAL');
        $nosotros->assertSee('REPRESENTANTE LEGAL');
        $nosotros->assertSee('JUNTA DIRECTIVA');
        $nosotros->assertSee('PALENQUES');
        $nosotros->assertSee('ORGANIZACIONES GREMIALES');
        $nosotros->assertSee('GUARDIA CIMARRONA');
        $nosotros->assertSee('María Elena Lucumí');
        $nosotros->assertSee('Carlos Andrés Mina');
    }

    public function test_pillars_crud_and_nosotros_removes_participation_cta(): void
    {
        $admin = User::factory()->create([
            'role' => UserRole::SuperAdmin,
        ]);

        // Crear pilar organizativo (publicación automática)
        $this->actingAs($admin)->post(route('admin.pillars.store'), [
            'title' => 'Comité de Educación Propia',
            'icon' => 'bi-book',
            'sort_order' => 1,
            'description' => 'Fortalecimiento de la etnoeducación y memoria histórica en las veredas.',
        ])->assertRedirect(route('admin.pillars.index'));

        $pillar = OrganizationPillar::query()->where('title', 'Comité de Educación Propia')->firstOrFail();
        $this->assertTrue($pillar->is_visible);

        // Editar pilar
        $this->actingAs($admin)->put(route('admin.pillars.update', $pillar->id), [
            'title' => 'Comité de Etnoeducación',
            'icon' => 'bi-book',
            'sort_order' => 1,
            'description' => 'Etnoeducación y transmisión de saberes ancestrales.',
        ])->assertRedirect(route('admin.pillars.index'));

        // Vista pública Nosotros refleja el pilar y ya no muestra el banner de asambleas
        $nosotros = $this->get(route('nosotros'));
        $nosotros->assertStatus(200);
        $nosotros->assertSee('¿Cómo nos organizamos?');
        $nosotros->assertSee('Comité de Etnoeducación');
        $nosotros->assertDontSee('¿Deseas participar en las asambleas o proponer un proyecto?');
    }

    public function test_surveys_dynamic_link_code_validity_all_inputs_date_parts_and_charts(): void
    {
        $admin = User::factory()->create([
            'role' => UserRole::SuperAdmin,
        ]);

        // 0. Formulario de creación usa placeholders (no datos prellenados) y selector Obligatoria/Opcional
        $surveyCreate = $this->actingAs($admin)->get(route('admin.surveys.create'));
        $surveyCreate->assertStatus(200);
        $surveyCreate->assertSee('placeholder="Ej. ¿Cuántas personas conforman su núcleo familiar?"', false);
        $surveyCreate->assertSee('name="questions[0][required]"', false);
        $surveyCreate->assertSee('Obligatoria');
        $surveyCreate->assertSee('Opcional');

        // 1. Crear encuesta con código único, vigencia y tipos mixtos (email, select, radio, checkbox)
        $this->actingAs($admin)->post(route('admin.surveys.store'), [
            'title' => 'Consulta Productiva 2026',
            'survey_code' => 'ENC-2026-PROD01',
            'category' => 'Proyectos Productivos',
            'status' => 'active',
            'is_unlimited' => '0',
            'starts_at' => now()->subDay()->toDateString(),
            'ends_at' => now()->addDays(5)->toDateString(),
            'questions' => [
                [
                    'id' => 'q_correo',
                    'label' => 'Correo de contacto',
                    'type' => 'email',
                    'required' => '1',
                ],
                [
                    'id' => 'q_actividad',
                    'label' => 'Actividad principal',
                    'type' => 'select',
                    'options_text' => 'Cacao, Café, Pesca',
                    'required' => '1',
                ],
                [
                    'id' => 'q_agua',
                    'label' => '¿Tiene acueducto?',
                    'type' => 'radio',
                    'options_text' => 'Sí, No',
                    'required' => '0',
                ],
                [
                    'id' => 'q_necesidades',
                    'label' => 'Necesidades prioritarias',
                    'type' => 'checkbox',
                    'options_text' => 'Vías, Energía, Riego',
                    'required' => '0',
                ],
            ],
        ])->assertRedirect(route('admin.surveys.index'));

        $survey = Survey::query()->where('survey_code', 'ENC-2026-PROD01')->firstOrFail();

        // 2. Ruta dinámica pública muestra código, vigencia, obligatorias marcadas en color y todos los tipos de input
        $publicView = $this->get(route('surveys.public.show', ['code' => 'ENC-2026-PROD01']));
        $publicView->assertStatus(200);
        $publicView->assertSee('ENC-2026-PROD01');
        $publicView->assertSee('Obligatoria *');
        $publicView->assertSee('Opcional');
        $publicView->assertSee('type="email"', false);
        $publicView->assertSee('type="radio"', false);
        $publicView->assertSee('type="checkbox"', false);
        $publicView->assertSee('Cacao');
        $publicView->assertSee('Riego');

        // 3. Enviar respuesta guarda año, mes, día y código de encuesta
        $this->post(route('surveys.public.submit', ['code' => 'ENC-2026-PROD01']), [
            'survey_id' => $survey->id,
            'respondent_name' => 'Lucía Velasco',
            'respondent_email' => 'lucia@zanjon.test',
            'answers' => [
                'q_correo' => 'lucia@zanjon.test',
                'q_actividad' => 'Cacao',
                'q_agua' => 'Sí',
                'q_necesidades' => ['Vías', 'Riego'],
            ],
        ])->assertRedirect(route('surveys.public.show', ['code' => 'ENC-2026-PROD01']));

        $response = SurveyResponse::query()->where('survey_code', 'ENC-2026-PROD01')->firstOrFail();
        $this->assertSame(now()->year, $response->response_year);
        $this->assertSame(now()->month, $response->response_month);
        $this->assertSame(now()->day, $response->response_day);
        $this->assertSame(['Vías', 'Riego'], $response->answers['q_necesidades']);

        // 4. Inactivar impide nuevas respuestas públicas
        $this->actingAs($admin)->patch(route('admin.surveys.toggle-status', $survey))->assertRedirect();
        $closedView = $this->get(route('surveys.public.show', ['code' => 'ENC-2026-PROD01']));
        $closedView->assertStatus(200);
        $closedView->assertSee('Encuesta cerrada o fuera de vigencia');

        // 5. Vista de resultados y gráficas muestra código, filtros Año/Mes/Día y canvas Chart.js
        $responsesPage = $this->actingAs($admin)->get(route('admin.surveys.responses', $survey));
        $responsesPage->assertStatus(200);
        $responsesPage->assertSee('ENC-2026-PROD01');
        $responsesPage->assertSee('id="surveyTimelineChart"', false);
        $responsesPage->assertSee('id="questionChart_0"', false);
        $responsesPage->assertSee('Año '.now()->year);
    }

    public function test_comunidad_informada_categories_crud_and_dynamic_public_tabs(): void
    {
        $admin = User::factory()->create([
            'role' => UserRole::SuperAdmin,
        ]);

        // 1. Categorías base existen: Noticias, Eventos, Comunicados
        $catIndex = $this->actingAs($admin)->get(route('admin.publication-categories.index'));
        $catIndex->assertStatus(200);
        $catIndex->assertSee('Noticias');
        $catIndex->assertSee('Eventos');
        $catIndex->assertSee('Comunicados');

        // 2. Crear nueva categoría desde el CRUD
        $this->actingAs($admin)->post(route('admin.publication-categories.store'), [
            'name' => 'Proyectos Productivos',
            'sort_order' => 4,
        ])->assertRedirect();

        $newCat = PublicationCategory::query()->where('name', 'Proyectos Productivos')->firstOrFail();
        $this->assertTrue($newCat->is_visible);

        // 3. Publicar información usando la nueva categoría
        $this->actingAs($admin)->post(route('admin.publications.store'), [
            'title' => 'Impulso al Cacao Comunitario',
            'category' => 'Proyectos Productivos',
            'content' => 'Nueva iniciativa productiva en nuestras veredas.',
        ])->assertRedirect(route('admin.publications.index'));

        // 4. Portada y Actualidad muestran Todas, Noticias, Eventos, Comunicados y la nueva categoría
        $home = $this->get(route('index'));
        $home->assertStatus(200);
        $home->assertSee('Todas');
        $home->assertSee('Noticias');
        $home->assertSee('Eventos');
        $home->assertSee('Comunicados');
        $home->assertSee('Proyectos Productivos');
        $home->assertSee('Impulso al Cacao Comunitario');

        $actualidad = $this->get(route('actualidad'));
        $actualidad->assertStatus(200);
        $actualidad->assertSee('Proyectos Productivos');
        $actualidad->assertSee('Impulso al Cacao Comunitario');

        // 5. Botón "Más información" enlaza a la vista ampliada /actualidad/{slug} con foto, texto y detalles
        $pub = Publication::query()->where('title', 'Impulso al Cacao Comunitario')->firstOrFail();
        $pub->update([
            'image_url' => 'https://example.com/cacao.webp',
            'summary' => 'Resumen de proyecto productivo comunitario.',
            'content' => "Primer párrafo detallado del proyecto.\nSegundo párrafo con alcance territorial.",
        ]);

        $actualidadWithLink = $this->get(route('actualidad'));
        $actualidadWithLink->assertSee(route('actualidad.show', $pub->slug), false);

        $detail = $this->get(route('actualidad.show', $pub->slug));
        $detail->assertStatus(200);
        $detail->assertSee('Impulso al Cacao Comunitario');
        $detail->assertSee('Primer párrafo detallado del proyecto.');
        $detail->assertSee('https://example.com/cacao.webp');
        $detail->assertSee('Ampliar imagen');
    }
}
