<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CreateAdministratorCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_first_administrator_can_be_created_with_an_interactive_password(): void
    {
        $this->artisan('app:create-admin')
            ->expectsQuestion('Admin name', 'Initial administrator')
            ->expectsQuestion('Admin email', 'admin@example.test')
            ->expectsQuestion('Password (minimum 12 characters)', 'SecureAdminPassword42')
            ->assertExitCode(0);

        $user = User::where('email', 'admin@example.test')->firstOrFail();

        $this->assertSame('administrador', $user->perfil);
        $this->assertTrue(Hash::check('SecureAdminPassword42', $user->password));
    }
}
