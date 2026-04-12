<?php

namespace Tests\Feature\Vendor;

use App\Models\TechPack;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ViewTechPackTest extends TestCase
{
    use RefreshDatabase;
    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_ac1_vendor_sees_full_details_when_finalized(): void
    {
        $techPack = TechPack::factory()->finalized()->create();

        $response = $this->actingAs($this->user)
            ->get("/vendor/tech-packs/{$techPack->id}");

        $response->assertStatus(200);
        $response->assertDontSee('Tech Pack is not finalized.');
    }

    public function test_ac1_vendor_sees_full_details_when_available(): void
    {
        $techPack = TechPack::factory()->available()->create();

        $response = $this->actingAs($this->user)
            ->get("/vendor/tech-packs/{$techPack->id}");

        $response->assertStatus(200);
        $response->assertDontSee('Tech Pack is not finalized.');
    }

    public function test_f1_tech_pack_not_found_returns_404(): void
    {
        $nonExistentId = '00000000-0000-0000-0000-000000000000';

        $response = $this->actingAs($this->user)
            ->get("/vendor/tech-packs/{$nonExistentId}");

        $response->assertStatus(404);
    }

    public function test_f2_vendor_sees_warning_banner_when_draft(): void
    {
        $techPack = TechPack::factory()->create(['status' => 'DRAFT']);

        $response = $this->actingAs($this->user)
            ->get("/vendor/tech-packs/{$techPack->id}");

        $response->assertStatus(200);
        $response->assertSee('Tech Pack is not finalized.');
    }

    public function test_f2_vendor_sees_warning_banner_when_incomplete(): void
    {
        $techPack = TechPack::factory()->incomplete()->create();

        $response = $this->actingAs($this->user)
            ->get("/vendor/tech-packs/{$techPack->id}");

        $response->assertStatus(200);
        $response->assertSee('Tech Pack is not finalized.');
    }

    public function test_f3_missing_bom_shows_empty_state(): void
    {
        $techPack = TechPack::factory()->finalized()->create();

        $response = $this->actingAs($this->user)
            ->get("/vendor/tech-packs/{$techPack->id}");

        $response->assertStatus(200);
        $response->assertSee('No BOM items available.');
    }

    public function test_f3_missing_measurements_shows_empty_state(): void
    {
        $techPack = TechPack::factory()->finalized()->create();

        $response = $this->actingAs($this->user)
            ->get("/vendor/tech-packs/{$techPack->id}");

        $response->assertStatus(200);
        $response->assertSee('No measurements available.');
    }

    public function test_f3_missing_design_shows_empty_state(): void
    {
        $techPack = TechPack::factory()->finalized()->create();

        $response = $this->actingAs($this->user)
            ->get("/vendor/tech-packs/{$techPack->id}");

        $response->assertStatus(200);
        $response->assertSee('No design details available.');
    }
}