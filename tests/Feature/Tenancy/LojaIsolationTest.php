<?php

namespace Tests\Feature\Tenancy;

use App\Models\Loja;
use App\Models\User;
use App\Tenancy\CrossLojaWriteException;
use App\Tenancy\LojaScope;
use App\Tenancy\MissingLojaException;
use App\Tenancy\Tenancy;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Tests\Support\TenantItem;
use Tests\TestCase;

/**
 * Critério da issue #5: uma loja não lê nem altera dados de outra.
 */
class LojaIsolationTest extends TestCase
{
    use RefreshDatabase;

    private User $userA;

    private User $userB;

    private TenantItem $itemA;

    private TenantItem $itemB;

    protected function setUp(): void
    {
        parent::setUp();

        TenantItem::createTable();

        $this->userA = User::factory()->create();
        $this->userB = User::factory()->create();

        $this->itemA = $this->tenancy()->run($this->userA->loja, fn () => TenantItem::create(['nome' => 'Item da loja A']));
        $this->itemB = $this->tenancy()->run($this->userB->loja, fn () => TenantItem::create(['nome' => 'Item da loja B']));
    }

    // ---- Leitura -------------------------------------------------------

    public function test_a_store_only_reads_its_own_records(): void
    {
        $this->actingAs($this->userA);

        $this->assertSame(['Item da loja A'], TenantItem::pluck('nome')->all());
        $this->assertSame(1, TenantItem::count());
        $this->assertNull(TenantItem::find($this->itemB->id));
        $this->assertFalse(TenantItem::whereKey($this->itemB->id)->exists());
    }

    public function test_find_or_fail_on_another_store_record_throws_not_found(): void
    {
        $this->actingAs($this->userA);

        $this->expectException(ModelNotFoundException::class);

        TenantItem::findOrFail($this->itemB->id);
    }

    public function test_route_model_binding_returns_404_for_another_store_record(): void
    {
        $this->registerItemRoutes();

        $this->actingAs($this->userA)->get("/_teste/itens/{$this->itemA->id}")->assertOk()->assertSee('Item da loja A');
        $this->actingAs($this->userA)->get("/_teste/itens/{$this->itemB->id}")->assertNotFound();
    }

    // ---- Escrita -------------------------------------------------------

    public function test_a_store_can_not_update_another_store_record_over_http(): void
    {
        $this->registerItemRoutes();

        $this->actingAs($this->userA)
            ->put("/_teste/itens/{$this->itemB->id}", ['nome' => 'Invadido'])
            ->assertNotFound();

        $this->assertDatabaseHas('tenant_items', ['id' => $this->itemB->id, 'nome' => 'Item da loja B']);
    }

    public function test_a_store_can_not_delete_another_store_record_over_http(): void
    {
        $this->registerItemRoutes();

        $this->actingAs($this->userA)->delete("/_teste/itens/{$this->itemB->id}")->assertNotFound();

        $this->assertDatabaseHas('tenant_items', ['id' => $this->itemB->id]);
    }

    public function test_bulk_queries_do_not_touch_another_store(): void
    {
        $this->actingAs($this->userA);

        $this->assertSame(1, TenantItem::query()->update(['nome' => 'Atualizado']));
        $this->assertSame(0, TenantItem::whereKey($this->itemB->id)->update(['nome' => 'Invadido']));
        $this->assertSame(0, TenantItem::whereKey($this->itemB->id)->delete());

        $this->assertDatabaseHas('tenant_items', ['id' => $this->itemA->id, 'nome' => 'Atualizado']);
        $this->assertDatabaseHas('tenant_items', ['id' => $this->itemB->id, 'nome' => 'Item da loja B']);
    }

    public function test_new_records_belong_to_the_current_store(): void
    {
        $this->actingAs($this->userA);

        $item = TenantItem::create(['nome' => 'Novo']);

        $this->assertSame($this->userA->loja_id, $item->loja_id);
    }

    public function test_loja_id_can_not_be_mass_assigned_to_another_store(): void
    {
        $this->actingAs($this->userA);

        $item = TenantItem::create(['nome' => 'Novo', 'loja_id' => $this->userB->loja_id]);

        $this->assertSame($this->userA->loja_id, $item->loja_id);
    }

    public function test_creating_a_record_in_another_store_is_refused(): void
    {
        $this->actingAs($this->userA);

        $item = new TenantItem(['nome' => 'Forçado']);
        $item->loja_id = $this->userB->loja_id;

        $this->expectException(CrossLojaWriteException::class);

        $item->save();
    }

    public function test_a_record_can_not_be_moved_to_another_store(): void
    {
        $this->actingAs($this->userA);

        $item = TenantItem::findOrFail($this->itemA->id);
        $item->loja_id = $this->userB->loja_id;

        $this->expectException(CrossLojaWriteException::class);

        $item->save();
    }

    // ---- Sem loja (fail-closed) ----------------------------------------

    public function test_without_a_current_store_nothing_is_visible(): void
    {
        $this->assertFalse($this->tenancy()->has());
        $this->assertSame(0, TenantItem::count());
    }

    public function test_without_a_current_store_nothing_can_be_created(): void
    {
        $this->expectException(MissingLojaException::class);

        TenantItem::create(['nome' => 'Órfão']);
    }

    public function test_admin_code_can_explicitly_bypass_the_scope(): void
    {
        $this->assertSame(2, TenantItem::withoutGlobalScope(LojaScope::class)->count());
    }

    public function test_run_switches_the_store_and_restores_it_afterwards(): void
    {
        $this->actingAs($this->userA);

        $nomes = $this->tenancy()->run($this->userB->loja, fn () => TenantItem::pluck('nome')->all());

        $this->assertSame(['Item da loja B'], $nomes);
        $this->assertSame($this->userA->loja_id, $this->tenancy()->id());
    }

    // ---------------------------------------------------------------------

    private function tenancy(): Tenancy
    {
        return app(Tenancy::class);
    }

    private function registerItemRoutes(): void
    {
        Route::middleware(['web', 'auth'])->group(function () {
            Route::get('/_teste/itens/{item}', fn (TenantItem $item) => $item->nome);
            Route::put('/_teste/itens/{item}', function (Request $request, TenantItem $item) {
                $item->update(['nome' => $request->input('nome')]);

                return $item->nome;
            });
            Route::delete('/_teste/itens/{item}', fn (TenantItem $item) => $item->delete());
        });

        $this->withoutMiddleware(ValidateCsrfToken::class);
    }
}
