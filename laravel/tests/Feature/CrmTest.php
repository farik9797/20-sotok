<?php

namespace Tests\Feature;

use App\Filament\Resources\Clients\Pages\CreateClient;
use App\Filament\Resources\Clients\Pages\EditClient;
use App\Models\Client;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CrmTest extends TestCase
{
    use RefreshDatabase;

    private function lead(string $phone): void
    {
        $this->postJson('/lead', ['phone' => $phone, 'consent' => true, 'elapsed' => 10, 'direction' => 'Логойское', 'messenger' => 'Viber'])
            ->assertOk()->assertJson(['ok' => true]);
    }

    public function test_lead_creates_client_and_repeat_lead_reuses_it(): void
    {
        $this->lead('+375 (29) 123-45-67');
        $this->lead('375291234567');           // тот же номер в другой записи
        $this->lead('+375 (44) 765-43-21');

        $this->assertSame(2, Client::count());
        $client = Client::where('phone', '+375 (29) 123-45-67')->firstOrFail();
        $this->assertSame(['site', 'new', 'Viber'], [$client->source, $client->status, $client->messenger]);
        $this->assertSame(2, $client->leads()->count());
        $this->assertSame(0, Lead::whereNull('client_id')->count());
    }

    public function test_client_form_saves_with_empty_optional_fields(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(CreateClient::class)
            ->fillForm(['phone' => '+375 (29) 123-45-67', 'status' => 'potential', 'source' => 'phone'])
            ->call('create')->assertHasNoFormErrors();
        $client = Client::where('phone', '+375 (29) 123-45-67')->firstOrFail();

        Livewire::test(EditClient::class, ['record' => $client->getRouteKey()])
            ->fillForm(['name' => 'Иван', 'messenger' => null, 'address' => null, 'measure_at' => '2026-12-10 10:00:00'])
            ->call('save')->assertHasNoFormErrors();
        $this->assertSame('Иван', $client->fresh()->name);
        $this->assertNotNull($client->fresh()->measure_at);
    }

    public function test_admin_crm_pages_open(): void
    {
        $this->actingAs(User::factory()->create());
        $client = Client::create(['phone' => '+375 (29) 000-00-00', 'status' => 'potential', 'source' => 'phone']);
        $client->comments()->create(['body' => 'Перезвонить в пятницу']);

        foreach (['/admin', '/admin/clients', '/admin/clients/create', '/admin/clients/'.$client->id.'/edit', '/admin/users', '/admin/analytics', '/admin/site-settings', '/admin/leads'] as $url) {
            $this->get($url)->assertOk();
        }
    }
}
