<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QrCodeGenerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_qr_code_page_requires_authentication(): void
    {
        $this->get(route('qr-code.index'))->assertRedirect(route('login'));
        $this->postJson(route('qr-code.generate'), ['text' => 'Hello'])->assertUnauthorized();
    }

    public function test_authenticated_user_can_generate_a_png_with_high_error_correction(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('qr-code.index'))
            ->assertOk()
            ->assertSee('Generator QR Code')
            ->assertSee('PT JAKPRO');

        $response = $this->postJson(route('qr-code.generate'), ['text' => 'Tulisan QR untuk PT JAKPRO']);

        $response
            ->assertOk()
            ->assertJsonPath('error_correction_level', 'H')
            ->assertJsonPath('filename', 'jakpro-qr-code.png');

        $this->assertStringStartsWith('data:image/png;base64,', $response->json('image'));
    }

    public function test_qr_code_generation_validates_empty_and_oversized_text(): void
    {
        $this->actingAs(User::factory()->create());

        $this->postJson(route('qr-code.generate'), ['text' => ''])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('text');

        $this->postJson(route('qr-code.generate'), ['text' => str_repeat('é', 601)])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('text');
    }
}
