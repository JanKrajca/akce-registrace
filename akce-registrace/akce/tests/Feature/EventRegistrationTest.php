<?php

namespace Tests\Feature;

use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventRegistrationTest extends TestCase
{
    use RefreshDatabase;

    private array $visitor = ['name' => 'Jana Nováková', 'email' => 'jana@example.com'];

    public function test_unpublished_event_is_hidden(): void
    {
        $event = Event::factory()->create(['published' => false, 'title' => 'Tajná akce']);

        $this->get('/')->assertOk()->assertDontSee('Tajná akce');
        $this->get(route('public.show', $event))->assertNotFound();
        $this->post(route('public.register', $event), $this->visitor)->assertNotFound();
        $this->assertDatabaseCount('registrations', 0);
    }

    public function test_same_email_cannot_register_twice(): void
    {
        $event = Event::factory()->create(['capacity' => 5]);

        $this->post(route('public.register', $event), $this->visitor)->assertSessionHasNoErrors();
        $this->post(route('public.register', $event), ['email' => 'JANA@example.com'] + $this->visitor)
            ->assertSessionHasErrors('email');

        $this->assertDatabaseCount('registrations', 1);
    }

    public function test_full_event_rejects_registration(): void
    {
        $event = Event::factory()->create(['capacity' => 1]);
        $this->post(route('public.register', $event), $this->visitor)->assertSessionHasNoErrors();

        $this->post(route('public.register', $event), ['name' => 'Petr', 'email' => 'petr@example.com'])
            ->assertSessionHasErrors('capacity');

        $this->get(route('public.show', $event))->assertSee('Registrace je uzavřena');
        $this->assertDatabaseCount('registrations', 1);
    }
}
