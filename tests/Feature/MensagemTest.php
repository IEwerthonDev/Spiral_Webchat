<?php

namespace Tests\Feature;

use App\Events\Chat\EnviarMensagem;
use App\Models\Mensagem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class MensagemTest extends TestCase
{
    use RefreshDatabase;

    public function test_envia_mensagem_e_avisa_o_canal_privado_do_destinatario(): void
    {
        Event::fake([EnviarMensagem::class]);
        [$ana, $bruno] = User::factory()->count(2)->create();
        Sanctum::actingAs($ana);

        $this->postJson('/api/mensagens/store', ['para' => $bruno->id, 'conteudo' => '  oi Bruno  '])
            ->assertCreated()
            ->assertJsonPath('mensagem.conteudo', 'oi Bruno');

        $this->assertDatabaseHas('mensagems', ['de' => $ana->id, 'para' => $bruno->id, 'conteudo' => 'oi Bruno']);
        Event::assertDispatched(EnviarMensagem::class, fn (EnviarMensagem $e) => $e->broadcastOn()->name === 'private-user.' . $bruno->id);
    }

    public function test_recusa_mensagem_para_si_mesmo_vazia_ou_para_usuario_inexistente(): void
    {
        $ana = User::factory()->create();
        Sanctum::actingAs($ana);

        $this->postJson('/api/mensagens/store', ['para' => $ana->id, 'conteudo' => 'eu'])->assertStatus(422);
        $this->postJson('/api/mensagens/store', ['para' => 999, 'conteudo' => 'alguém?'])->assertStatus(422);
        $this->postJson('/api/mensagens/store', ['para' => $ana->id + 1, 'conteudo' => ''])->assertStatus(422);
    }

    public function test_lista_apenas_a_conversa_entre_os_dois_em_ordem(): void
    {
        [$ana, $bruno, $carla] = User::factory()->count(3)->create();
        Mensagem::create(['de' => $ana->id, 'para' => $bruno->id, 'conteudo' => 'primeira']);
        Mensagem::create(['de' => $bruno->id, 'para' => $ana->id, 'conteudo' => 'segunda']);
        Mensagem::create(['de' => $carla->id, 'para' => $ana->id, 'conteudo' => 'de outra conversa']);
        Sanctum::actingAs($ana);

        $this->getJson("/api/mensagens/{$bruno->id}")
            ->assertOk()
            ->assertJsonCount(2, 'mensagens')
            ->assertJsonPath('mensagens.0.conteudo', 'primeira')
            ->assertJsonPath('mensagens.1.conteudo', 'segunda');
    }

    public function test_exige_login(): void
    {
        $this->getJson('/api/contatos')->assertUnauthorized();
    }
}
