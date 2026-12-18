<?php

namespace Tests\Feature;

use App\Filament\Pages\SiteSettings;
use App\Models\Client;
use App\Models\SiteField;
use App\Models\User;
use App\Support\Site;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class TelegramTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        SiteField::create(['key' => 'opt_tg_bot_token', 'value' => '123:abc']);
        Site::forget();
    }

    public function test_lead_message_has_button_to_client_chat(): void
    {
        SiteField::create(['key' => 'opt_tg_chat_id', 'value' => '555']);
        Site::forget();
        Http::fake(['api.telegram.org/*' => Http::response(['ok' => true])]);

        $this->postJson('/lead', ['phone' => '+375 (29) 123-45-67', 'consent' => true, 'elapsed' => 10, 'messenger' => 'Telegram'])->assertOk();

        $client = Client::firstOrFail();
        Http::assertSent(function (Request $r) use ($client) {
            $buttons = json_decode($r['reply_markup'], true)['inline_keyboard'];

            return $r['chat_id'] === '555'
                && $buttons[0][0]['url'] === 'https://t.me/+375291234567'
                && str_ends_with($buttons[1][0]['url'], '/admin/clients/'.$client->id.'/edit');
        });
    }

    public function test_check_button_finds_chat_after_start(): void
    {
        Http::fake([
            'api.telegram.org/*/getUpdates' => Http::response(['ok' => true, 'result' => [
                ['update_id' => 1, 'message' => ['chat' => ['id' => 777, 'first_name' => '20 соток', 'type' => 'private'], 'text' => '/start']],
            ]]),
            'api.telegram.org/*/sendMessage' => Http::response(['ok' => true]),
        ]);
        $this->actingAs(User::factory()->create());

        Livewire::test(SiteSettings::class)->callAction(TestAction::make('tgTest')->schemaComponent(true, 'form'))->assertNotified('Сообщение ушло в Telegram');

        $this->assertSame('777', SiteField::find('opt_tg_chat_id')?->value);
        Http::assertSent(fn (Request $r) => str_ends_with($r->url(), '/sendMessage') && $r['chat_id'] === '777');
    }
}
