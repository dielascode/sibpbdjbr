<?php

namespace Tests\Feature;

use App\Models\BatchStock;
use App\Models\ReceiptHistory;
use App\Models\ReceiptHistoryDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ReceiptHistoryDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_detail_edit_page_renders_and_updates_unused_batch_stock(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin_gudang']));
        $data = $this->createReceiptWithDetail();

        $this->get(route('receipts.details.edit', [$data['receipt']->id, $data['detail']->id]))
            ->assertOk()
            ->assertSee('Ubah Barang Penerimaan');

        $this->get(route('receipts.show', $data['receipt']->id))
            ->assertOk()
            ->assertSee('Hapus');

        $response = $this->put(
            route('receipts.details.update', [$data['receipt']->id, $data['detail']->id]),
            [
                'item_id' => $data['detail']->item_id,
                'qty' => 8,
                'unit_id' => $data['detail']->unit_id,
                'batch_number' => 'BATCH-UPDATED',
                'date_exp' => '2027-12-31',
            ]
        );

        $response->assertRedirect(route('receipts.show', $data['receipt']->id));
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('receipt_history_details', [
            'id' => $data['detail']->id,
            'qty' => 8,
        ]);
        $this->assertDatabaseHas('batch_stocks', [
            'id' => $data['batch']->id,
            'batch_number' => 'BATCH-UPDATED',
            'qty_in' => 8,
            'qty_avb' => 8,
        ]);
    }

    public function test_used_receipt_detail_is_not_updated(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin_gudang']));
        $data = $this->createReceiptWithDetail(5, 3);

        $updateResponse = $this->put(
            route('receipts.details.update', [$data['receipt']->id, $data['detail']->id]),
            [
                'item_id' => $data['detail']->item_id,
                'qty' => 8,
                'unit_id' => $data['detail']->unit_id,
                'batch_number' => 'BATCH-UPDATED',
                'date_exp' => '2027-12-31',
            ]
        );

        $updateResponse->assertSessionHasErrors([
            'qty' => 'Barang tidak dapat diubah karena stok batch sudah digunakan.',
        ]);
        $this->assertDatabaseHas('batch_stocks', [
            'id' => $data['batch']->id,
            'batch_number' => 'BATCH-001',
            'qty_in' => 5,
            'qty_avb' => 3,
        ]);
        $this->assertDatabaseHas('receipt_history_details', [
            'id' => $data['detail']->id,
            'qty' => 5,
        ]);
    }

    public function test_used_receipt_detail_is_not_deleted(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin_gudang']));
        $data = $this->createReceiptWithDetail(5, 3);

        $deleteResponse = $this->delete(
            route('receipts.details.destroy', [$data['receipt']->id, $data['detail']->id])
        );

        $deleteResponse->assertRedirect(route('receipts.show', $data['receipt']->id));
        $deleteResponse->assertSessionHas(
            'error',
            'Barang tidak dapat dihapus karena stok batch sudah digunakan.'
        );
        $this->assertDatabaseHas('receipt_history_details', ['id' => $data['detail']->id]);
        $this->assertDatabaseHas('batch_stocks', ['id' => $data['batch']->id]);
    }

    public function test_detail_from_another_receipt_is_not_found(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin_gudang']));
        $data = $this->createReceiptWithDetail();
        $otherReceipt = $data['receipt']->replicate();
        $otherReceipt->rec_number = 'RC-TEST-002';
        $otherReceipt->save();

        $this->get(route('receipts.details.edit', [$otherReceipt->id, $data['detail']->id]))
            ->assertNotFound();
    }

    public function test_receipt_date_update_synchronizes_batch_date_in(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin_gudang']));
        $data = $this->createReceiptWithDetail();
        $newDate = '2026-10-02';

        $response = $this->put(route('receipts.update', $data['receipt']->id), [
            'rec_number' => $data['receipt']->rec_number,
            'date' => $newDate,
            'source_id' => $data['receipt']->source_id,
            'storage_id' => $data['receipt']->storage_id,
            'desc' => $data['receipt']->desc,
        ]);

        $response->assertRedirect(route('receipts.show', $data['receipt']->id));
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('batch_stocks', [
            'id' => $data['batch']->id,
            'date_in' => $newDate,
        ]);
    }

    public function test_future_receipt_date_is_rejected(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin_gudang']));
        $timestamp = Carbon::parse('2026-10-01 12:00:00');
        $sourceId = DB::table('sources')->insertGetId([
            'name' => 'Source Future',
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);
        $storageId = DB::table('storages')->insertGetId([
            'name' => 'Storage Future',
            'position' => 'F-1',
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);

        $response = $this->post(route('receipts.store'), [
            'date' => '2030-01-01',
            'source_id' => $sourceId,
            'storage_id' => $storageId,
            'desc' => 'Future date should fail',
        ]);

        $response->assertSessionHasErrors([
            'date' => 'Tanggal penerimaan tidak boleh lebih dari hari ini.',
        ]);
    }

    public function test_receipt_delete_removes_unused_batch_stock_and_details(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin_gudang']));
        $data = $this->createReceiptWithDetail();

        $response = $this->delete(route('receipts.destroy', $data['receipt']->id));

        $response->assertRedirect(route('receipts.index'));
        $this->assertDatabaseMissing('receipt_histories', ['id' => $data['receipt']->id]);
        $this->assertDatabaseMissing('receipt_history_details', ['id' => $data['detail']->id]);
        $this->assertDatabaseMissing('batch_stocks', ['id' => $data['batch']->id]);
    }

    public function test_unused_receipt_detail_delete_removes_its_batch_stock(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin_gudang']));
        $data = $this->createReceiptWithDetail();

        $response = $this->delete(
            route('receipts.details.destroy', [$data['receipt']->id, $data['detail']->id])
        );

        $response->assertRedirect(route('receipts.show', $data['receipt']->id));
        $this->assertDatabaseMissing('receipt_history_details', ['id' => $data['detail']->id]);
        $this->assertDatabaseMissing('batch_stocks', ['id' => $data['batch']->id]);
    }

    public function test_receipt_with_used_stock_is_not_deleted(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin_gudang']));
        $data = $this->createReceiptWithDetail(5, 3);

        $response = $this->delete(route('receipts.destroy', $data['receipt']->id));

        $response->assertRedirect(route('receipts.show', $data['receipt']->id));
        $response->assertSessionHas(
            'error',
            'Penerimaan tidak dapat dihapus karena sebagian stok batch sudah digunakan.'
        );
        $this->assertDatabaseHas('receipt_histories', ['id' => $data['receipt']->id]);
        $this->assertDatabaseHas('receipt_history_details', ['id' => $data['detail']->id]);
        $this->assertDatabaseHas('batch_stocks', ['id' => $data['batch']->id]);
    }

    /**
     * @return array{
     *     receipt: ReceiptHistory,
     *     detail: ReceiptHistoryDetail,
     *     batch: BatchStock
     * }
     */
    private function createReceiptWithDetail(int $quantity = 5, ?int $availableQuantity = null): array
    {
        $timestamp = Carbon::parse('2026-10-01 12:00:00');
        $unitId = DB::table('units')->insertGetId([
            'name' => 'Unit A',
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);
        $categoryId = DB::table('category_items')->insertGetId([
            'name' => 'Category A',
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);
        $itemId = DB::table('items')->insertGetId([
            'item_code' => 'ITEM-001',
            'category_id' => $categoryId,
            'unit_id' => $unitId,
            'name' => 'Item A',
            'is_active' => true,
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);
        $sourceId = DB::table('sources')->insertGetId([
            'name' => 'Source A',
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);
        $storageId = DB::table('storages')->insertGetId([
            'name' => 'Storage A',
            'position' => 'A-1',
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);
        $user = User::factory()->create(['role' => 'admin_gudang']);
        $receipt = ReceiptHistory::create([
            'rec_number' => 'RC-TEST-001',
            'date' => $timestamp->toDateString(),
            'source_id' => $sourceId,
            'storage_id' => $storageId,
            'user_id' => $user->id,
            'desc' => null,
        ]);
        $detail = ReceiptHistoryDetail::create([
            'receipt_id' => $receipt->id,
            'item_id' => $itemId,
            'qty' => $quantity,
            'unit_id' => $unitId,
        ]);
        $batch = BatchStock::create([
            'item_id' => $itemId,
            'receipt_detail_id' => $detail->id,
            'package_detail_id' => null,
            'batch_number' => 'BATCH-001',
            'date_in' => $receipt->date->toDateString(),
            'date_exp' => '2027-12-31',
            'qty_in' => $quantity,
            'qty_avb' => $availableQuantity ?? $quantity,
        ]);

        return compact('receipt', 'detail', 'batch');
    }
}
