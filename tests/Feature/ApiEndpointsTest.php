<?php

namespace Tests\Feature;

use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiEndpointsTest extends TestCase
{
    use RefreshDatabase;

    private function createAdminWithToken(): array
    {
        $rol = Rol::create([
            'nombre' => 'Administrador',
            'description' => 'Rol admin total',
        ]);

        $usuario = Usuario::create([
            'rol_id' => $rol->id,
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => 'secret123',
        ]);

        $token = auth('api')->login($usuario);

        return [$usuario, $token, $rol];
    }

    public function test_unauthenticated_requests_are_rejected(): void
    {
        // Sin token debe devolver 401
        $this->getJson('/api/v1/roles')->assertStatus(401);
        $this->getJson('/api/v1/usuarios')->assertStatus(401);
        $this->getJson('/api/v1/productos')->assertStatus(401);
    }

    public function test_forbidden_requests_for_insufficient_permissions(): void
    {
        $rol = Rol::create([
            'nombre' => 'Usuario',
            'description' => 'Rol limitado',
        ]);

        $usuario = Usuario::create([
            'rol_id' => $rol->id,
            'name' => 'Cliente Test',
            'email' => 'cliente@test.com',
            'password' => 'secret123',
        ]);

        $token = auth('api')->login($usuario);

        // Rol Usuario no tiene permisos para borrar roles
        $this->withHeader('Authorization', "Bearer {$token}")
            ->deleteJson('/api/v1/roles/1')
            ->assertStatus(403);
    }

    public function test_roles_crud_v1_with_auth(): void
    {
        [$admin, $token] = $this->createAdminWithToken();
        $headers = ['Authorization' => "Bearer {$token}"];

        // 1. Crear rol
        $response = $this->withHeaders($headers)->postJson('/api/v1/roles', [
            'nombre' => 'Supervisor',
            'description' => 'Rol supervisor',
        ]);
        $response->assertStatus(201)
            ->assertJsonPath('datosRegistrados.nombre', 'Supervisor');

        $rolId = $response->json('datosRegistrados.id');

        // 2. Listar roles (traer todo)
        $response = $this->withHeaders($headers)->getJson('/api/v1/roles');
        $response->assertStatus(200)
            ->assertJsonCount(2, 'data'); // Administrador + Supervisor

        // 3. Ver rol por ID
        $response = $this->withHeaders($headers)->getJson("/api/v1/roles/{$rolId}");
        $response->assertStatus(200)
            ->assertJsonPath('data.nombre', 'Supervisor');

        // 4. Actualizar rol
        $response = $this->withHeaders($headers)->putJson("/api/v1/roles/{$rolId}", [
            'nombre' => 'Supervisor General',
            'description' => 'Actualizado',
        ]);
        $response->assertStatus(200)
            ->assertJsonPath('data.nombre', 'Supervisor General');

        // 5. Eliminar rol
        $response = $this->withHeaders($headers)->deleteJson("/api/v1/roles/{$rolId}");
        $response->assertStatus(200);

        // 6. Verificar que ya no existe
        $response = $this->withHeaders($headers)->getJson("/api/v1/roles/{$rolId}");
        $response->assertStatus(404);
    }

    public function test_auth_and_usuarios_crud_v1(): void
    {
        $rol = Rol::create([
            'nombre' => 'Administrador',
            'description' => 'Rol admin',
        ]);

        // 1. Registro público con RegisterRequest
        $registerResponse = $this->postJson('/api/v1/auth/register', [
            'rol_id' => $rol->id,
            'name' => 'Juan Pérez',
            'email' => 'juan@example.com',
            'password' => 'password123',
        ]);
        $registerResponse->assertStatus(200)
            ->assertJsonStructure(['access_token', 'token_type', 'user']);

        $token = $registerResponse->json('access_token');
        $usuarioId = $registerResponse->json('user.id');
        $headers = ['Authorization' => "Bearer {$token}"];

        // 2. Validación de RegisterRequest con campos faltantes
        $this->postJson('/api/v1/auth/register', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['rol_id', 'name', 'email', 'password']);

        // 3. Login público con LoginRequest
        $loginResponse = $this->postJson('/api/v1/auth/login', [
            'email' => 'juan@example.com',
            'password' => 'password123',
        ]);
        $loginResponse->assertStatus(200)
            ->assertJsonStructure(['access_token']);

        // 4. Validación de LoginRequest con credenciales vacías
        $this->postJson('/api/v1/auth/login', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['email', 'password']);

        // 5. Perfil autenticado
        $meResponse = $this->withHeaders($headers)->getJson('/api/v1/auth/me');
        $meResponse->assertStatus(200)
            ->assertJsonPath('user.email', 'juan@example.com')
            ->assertJsonPath('rol', 'Administrador');

        // 6. Listar usuarios (traer todo)
        $response = $this->withHeaders($headers)->getJson('/api/v1/usuarios');
        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');

        // 7. Actualizar usuario
        $updateResponse = $this->withHeaders($headers)->putJson("/api/v1/usuarios/{$usuarioId}", [
            'name' => 'Juan Carlos Pérez',
        ]);
        $updateResponse->assertStatus(200)
            ->assertJsonPath('data.name', 'Juan Carlos Pérez');

        // 8. Endpoint de usuario autenticado
        $userResponse = $this->withHeaders($headers)->getJson('/api/v1/usuario');
        $userResponse->assertStatus(200)
            ->assertJsonPath('email', 'juan@example.com');

        // 9. Logout
        $logoutResponse = $this->withHeaders($headers)->postJson('/api/v1/auth/logout');
        $logoutResponse->assertStatus(200);
    }

    public function test_productos_crud_v1_with_auth(): void
    {
        [$admin, $token] = $this->createAdminWithToken();
        $headers = ['Authorization' => "Bearer {$token}"];

        // 1. Crear producto
        $response = $this->withHeaders($headers)->postJson('/api/v1/productos', [
            'user_id' => $admin->id,
            'codigo' => 'PROD-001',
            'nombre' => 'Laptop Gamer',
            'descripcion' => 'Laptop de alta gama',
            'precio' => 1500.50,
            'stock' => 10,
            'estado' => true,
        ]);
        $response->assertStatus(201)
            ->assertJsonPath('data.codigo', 'PROD-001');

        $productoId = $response->json('data.id');

        // 2. Listar productos (traer todo)
        $response = $this->withHeaders($headers)->getJson('/api/v1/productos');
        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');

        // 3. Ver producto por ID
        $response = $this->withHeaders($headers)->getJson("/api/v1/productos/{$productoId}");
        $response->assertStatus(200)
            ->assertJsonPath('data.codigo', 'PROD-001');

        // 4. Actualizar producto
        $response = $this->withHeaders($headers)->putJson("/api/v1/productos/{$productoId}", [
            'nombre' => 'Laptop Gamer Pro',
            'precio' => 1700.00,
        ]);
        $response->assertStatus(200)
            ->assertJsonPath('data.nombre', 'Laptop Gamer Pro');

        // 5. Eliminar producto
        $response = $this->withHeaders($headers)->deleteJson("/api/v1/productos/{$productoId}");
        $response->assertStatus(200);

        // 6. Verificar que ya no existe
        $response = $this->withHeaders($headers)->getJson("/api/v1/productos/{$productoId}");
        $response->assertStatus(404);
    }
}
