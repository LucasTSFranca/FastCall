<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\QueueCall;
use App\Models\RestaurantTable;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QueueAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_managers_and_administrators_can_clear_the_queue(): void
    {
        $company = $this->createCompany('restaurante-de-teste');
        $otherCompany = $this->createCompany('outro-restaurante');
        $attendant = User::factory()->create([
            'empresa_id' => $company->id,
            'perfil' => 'atendente',
            'ativo' => true,
        ]);
        $manager = User::factory()->create([
            'empresa_id' => $company->id,
            'perfil' => 'gerente',
            'ativo' => true,
        ]);
        $call = $this->createCallForCompany($company);
        $otherCall = $this->createCallForCompany($otherCompany);

        $this->actingAs($attendant)
            ->delete(route('queue.clear.all'), ['confirm' => 'CONFIRMAR'])
            ->assertForbidden();

        $this->assertSame('aguardando', $call->fresh()->situacao);

        $this->actingAs($manager)
            ->delete(route('queue.clear.all'), ['confirm' => 'CONFIRMAR'])
            ->assertRedirect();

        $this->assertSame('concluido', $call->fresh()->situacao);
        $this->assertSame('aguardando', $otherCall->fresh()->situacao);
    }

    public function test_manager_without_a_company_cannot_clear_the_queue(): void
    {
        $company = $this->createCompany('restaurante-de-teste');
        $manager = User::factory()->create([
            'empresa_id' => null,
            'perfil' => 'gerente',
            'ativo' => true,
        ]);
        $call = $this->createCallForCompany($company);

        $this->actingAs($manager)
            ->delete(route('queue.clear.all'), ['confirm' => 'CONFIRMAR'])
            ->assertForbidden();

        $this->assertSame('aguardando', $call->fresh()->situacao);
    }

    public function test_administrator_can_clear_queues_across_companies(): void
    {
        $company = $this->createCompany('restaurante-de-teste');
        $otherCompany = $this->createCompany('outro-restaurante');
        $administrator = User::factory()->create([
            'empresa_id' => $company->id,
            'perfil' => 'administrador',
            'ativo' => true,
        ]);
        $call = $this->createCallForCompany($company);
        $otherCall = $this->createCallForCompany($otherCompany);

        $this->actingAs($administrator)
            ->delete(route('queue.clear.all'), ['confirm' => 'CONFIRMAR'])
            ->assertRedirect();

        $this->assertSame('concluido', $call->fresh()->situacao);
        $this->assertSame('concluido', $otherCall->fresh()->situacao);
    }

    private function createCompany(string $identifier): Company
    {
        return Company::create([
            'nome' => $identifier,
            'identificador' => $identifier,
            'tema' => 'dark',
            'ativo' => true,
        ]);
    }

    private function createCallForCompany(Company $company): QueueCall
    {
        $table = RestaurantTable::create([
            'empresa_id' => $company->id,
            'identificador' => '01',
            'ativo' => true,
        ]);

        return QueueCall::create([
            'empresa_id' => $company->id,
            'mesa_id' => $table->id,
            'posicao' => 1,
            'tipo_servico' => 'atendimento',
            'situacao' => 'aguardando',
            'chamado_em' => now(),
        ]);
    }
}
