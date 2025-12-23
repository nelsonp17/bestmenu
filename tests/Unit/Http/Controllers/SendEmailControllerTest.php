<?php

namespace Tests\Unit\Http\Controllers;

use App\Http\Controllers\Central\TemplateEmailActionsController;
use App\Http\Controllers\SendEmailController;
use App\Services\EmailMicroservice; // Asegúrate de importar el servicio de email
use Illuminate\Http\Request;
use Mockery; // Importa Mockery
use Mockery\MockInterface;
use Tests\TestCase;

class SendEmailControllerTest extends TestCase
{
    // Limpia los mocks después de cada prueba
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /**
     * Prueba que el método testRecoveryPassword devuelve el template cuando se encuentra.
     *
     * @return void
     */
    public function test_testRecoveryPassword_returns_template_when_found(): void
    {
        // 1. Mock de las dependencias
        $mockEmailService = Mockery::mock(EmailMicroservice::class);
        $mockTemplateController = Mockery::mock(TemplateEmailActionsController::class, function (MockInterface $mock) {
            // Configura el mock para que getTemplate devuelva un valor simulado
            $mock->shouldReceive('getTemplate')
                 ->once() // Espera que se llame una vez
                 ->with(SendEmailController::class, 'testRecoveryPassword') // Con estos argumentos específicos
                 ->andReturn(['subject' => 'Recuperación de contraseña', 'body' => 'Contenido del template...']); // Devuelve un array simulado
        });

        // 2. Inyectar el mock en el constructor (manualmente o usando el contenedor de servicios si es posible)
        // Aquí lo hacemos manualmente para la prueba unitaria específica
        // Nota: Necesitamos instanciar el controlador real, pero le pasamos los mocks
        $controller = new SendEmailController($mockEmailService);

        // Sobrescribimos la propiedad privada/protegida usando Reflection (o hazla pública temporalmente para facilitar la prueba si prefieres)
        $reflection = new \ReflectionClass($controller);
        $property = $reflection->getProperty('templateEmailActionsController');
        $property->setAccessible(true); // Permite modificar propiedades no públicas
        $property->setValue($controller, $mockTemplateController);

        // 3. Crear un mock de Request (aunque no se use directamente en la lógica del método, es un parámetro)
        $mockRequest = Mockery::mock(Request::class);

        // 4. Llamar al método a probar
        $response = $controller->testRecoveryPassword($mockRequest);

        // 5. Afirmaciones (Asserts)
        $this->assertEquals(200, $response->getStatusCode()); // Verifica el código de estado HTTP

        // Verifica el contenido del JSON
        $responseData = $response->getData(true); // Obtiene los datos como array asociativo
        $this->assertArrayHasKey('mensaje', $responseData);
        $this->assertEquals('Template encontrado', $responseData['mensaje']);
        $this->assertArrayHasKey('data', $responseData);
        $this->assertEquals(['subject' => 'Recuperación de contraseña', 'body' => 'Contenido del template...'], $responseData['data']);
    }

    /**
     * Prueba que el método testRecoveryPassword devuelve mensaje de no encontrado cuando el template no existe.
     *
     * @return void
     */
    public function test_testRecoveryPassword_returns_not_found_when_template_is_missing(): void
    {
        // 1. Mock de las dependencias
        $mockEmailService = Mockery::mock(EmailMicroservice::class);
        $mockTemplateController = Mockery::mock(TemplateEmailActionsController::class, function (MockInterface $mock) {
            // Configura el mock para que getTemplate devuelva null
            $mock->shouldReceive('getTemplate')
                 ->once()
                 ->with(SendEmailController::class, 'testRecoveryPassword')
                 ->andReturn(null); // Devuelve null para simular que no se encontró
        });

        // 2. Inyectar el mock
        $controller = new SendEmailController($mockEmailService);
        $reflection = new \ReflectionClass($controller);
        $property = $reflection->getProperty('templateEmailActionsController');
        $property->setAccessible(true);
        $property->setValue($controller, $mockTemplateController);

        // 3. Crear un mock de Request
        $mockRequest = Mockery::mock(Request::class);

        // 4. Llamar al método
        $response = $controller->testRecoveryPassword($mockRequest);

        // 5. Afirmaciones
        $this->assertEquals(200, $response->getStatusCode()); // Sigue siendo 200 OK según tu lógica

        // Verifica el contenido del JSON
        $responseData = $response->getData(true);
        $this->assertArrayHasKey('mensaje', $responseData);
        $this->assertEquals('Template no encontrado', $responseData['mensaje']);
        $this->assertArrayNotHasKey('data', $responseData); // Verifica que no exista la clave 'data'
    }
}
