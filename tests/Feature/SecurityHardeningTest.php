<?php

namespace Tests\Feature;

use App\Models\Tool;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_is_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->from(route('login'))->post(route('login.store'), [
                'email' => 'attacker@example.com',
                'password' => 'wrong-password',
            ])->assertRedirect(route('login'));
        }

        $this->from(route('login'))->post(route('login.store'), [
            'email' => 'attacker@example.com',
            'password' => 'wrong-password',
        ])->assertStatus(429);
    }

    public function test_non_admin_cannot_access_dashboard(): void
    {
        $user = User::factory()->create([
            'is_admin' => false,
            'password' => Hash::make('secret123'),
        ]);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_can_access_dashboard(): void
    {
        $user = User::factory()->create([
            'is_admin' => true,
            'password' => Hash::make('secret123'),
        ]);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertOk();
    }

    public function test_security_headers_are_present(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_tool_svg_script_is_sanitized(): void
    {
        $tool = new Tool([
            'name' => 'Evil',
            'icon_svg' => '<svg><script>alert(1)</script><path d="M0 0"/></svg>',
        ]);

        $this->assertStringNotContainsString('<script>', $tool->renderIcon());
    }

    public function test_safe_href_blocks_javascript_scheme(): void
    {
        $this->assertSame('#contact', safe_href('javascript:alert(1)', '#contact'));
        $this->assertSame('https://example.com', safe_href('https://example.com', '#contact'));
        $this->assertSame('#hire', safe_href('#hire', '#contact'));
    }
}
