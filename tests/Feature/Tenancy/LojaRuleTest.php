<?php

namespace Tests\Feature\Tenancy;

use App\Models\User;
use App\Tenancy\LojaRule;
use App\Tenancy\MissingLojaException;
use App\Tenancy\Tenancy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\Support\TenantItem;
use Tests\TestCase;

class LojaRuleTest extends TestCase
{
    use RefreshDatabase;

    private User $userA;

    private TenantItem $itemB;

    protected function setUp(): void
    {
        parent::setUp();

        TenantItem::createTable();

        $this->userA = User::factory()->create();
        $userB = User::factory()->create();

        app(Tenancy::class)->run($this->userA->loja, fn () => TenantItem::create(['nome' => 'A', 'codigo' => 'COD-A']));
        $this->itemB = app(Tenancy::class)->run($userB->loja, fn () => TenantItem::create(['nome' => 'B', 'codigo' => 'COD-B']));

        $this->actingAs($this->userA);
    }

    public function test_exists_rejects_ids_from_another_store(): void
    {
        $own = TenantItem::first();

        $this->assertTrue($this->passes(['item_id' => $own->id], ['item_id' => LojaRule::exists('tenant_items')]));
        $this->assertFalse($this->passes(['item_id' => $this->itemB->id], ['item_id' => LojaRule::exists('tenant_items')]));
    }

    public function test_unique_only_considers_the_current_store(): void
    {
        $rule = ['codigo' => LojaRule::unique('tenant_items', 'codigo')];

        // Já existe na própria loja: inválido.
        $this->assertFalse($this->passes(['codigo' => 'COD-A'], $rule));
        // Existe só na outra loja: válido aqui.
        $this->assertTrue($this->passes(['codigo' => 'COD-B'], $rule));
    }

    public function test_unique_can_ignore_the_record_being_edited(): void
    {
        $own = TenantItem::first();

        $this->assertTrue($this->passes(
            ['codigo' => 'COD-A'],
            ['codigo' => LojaRule::unique('tenant_items', 'codigo')->ignore($own)],
        ));
    }

    public function test_rules_need_a_current_store(): void
    {
        auth()->logout();

        $this->expectException(MissingLojaException::class);

        LojaRule::exists('tenant_items');
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $rules
     */
    private function passes(array $data, array $rules): bool
    {
        return Validator::make($data, $rules)->passes();
    }
}
