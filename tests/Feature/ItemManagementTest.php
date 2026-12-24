<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ItemManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_the_item_master(): void
    {
        $this->get(route('items.index'))->assertRedirect(route('login'));
        $this->getJson(route('items.data'))->assertUnauthorized();
    }

    public function test_authenticated_user_can_view_and_search_items(): void
    {
        $this->actingAs(User::factory()->create());
        Item::create($this->itemData(['code' => 'BRG-001', 'name' => 'Kopi Arabika']));
        Item::create($this->itemData(['code' => 'BRG-002', 'name' => 'Teh Hijau']));

        $this->get(route('items.index'))
            ->assertOk()
            ->assertSee('Master Barang')
            ->assertSee('Tambah Barang');

        $this->getJson(route('items.data', ['search' => 'Arabika']))
            ->assertOk()
            ->assertJsonPath('total', 1)
            ->assertJsonPath('data.0.code', 'BRG-001');
    }

    public function test_authenticated_user_can_create_update_and_delete_an_item(): void
    {
        $this->actingAs(User::factory()->create());

        $this->postJson(route('items.store'), $this->itemData())
            ->assertCreated()
            ->assertJsonPath('item.code', 'BRG-001')
            ->assertJsonPath('item.stock', 12);

        $item = Item::where('code', 'BRG-001')->firstOrFail();

        $this->putJson(route('items.update', $item), $this->itemData([
            'name' => 'Kopi Arabika Premium',
            'stock' => 20,
        ]))
            ->assertOk()
            ->assertJsonPath('item.name', 'Kopi Arabika Premium')
            ->assertJsonPath('item.stock', 20);

        $this->deleteJson(route('items.destroy', $item))
            ->assertOk()
            ->assertJsonPath('message', 'Barang berhasil dihapus.');

        $this->assertDatabaseMissing('items', ['id' => $item->id]);
    }

    public function test_item_code_must_be_unique_and_prices_cannot_be_negative(): void
    {
        $this->actingAs(User::factory()->create());
        Item::create($this->itemData());

        $this->postJson(route('items.store'), $this->itemData([
            'name' => 'Barang duplikat',
            'selling_price' => -1,
        ]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['code', 'selling_price']);

        $this->assertDatabaseCount('items', 1);
    }

    /**
     * @return array<string, mixed>
     */
    private function itemData(array $overrides = []): array
    {
        return array_merge([
            'code' => 'BRG-001',
            'name' => 'Kopi Arabika',
            'category' => 'Minuman',
            'unit' => 'pcs',
            'purchase_price' => 12000,
            'selling_price' => 15000,
            'stock' => 12,
            'minimum_stock' => 3,
            'is_active' => true,
            'description' => 'Kopi pilihan.',
        ], $overrides);
    }
}
