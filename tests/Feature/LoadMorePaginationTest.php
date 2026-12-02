<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\InventoryTransaction;
use App\Models\Project;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoadMorePaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_paginated_inventory_lists_return_filter_preserving_load_more_fragments(): void
    {
        $staff = User::factory()->create(['admin_role' => User::ROLE_ADMIN]);
        $category = Category::create(['name' => 'Base Category']);
        $product = $category->products()->create([
            'sku' => 'BASE-001',
            'name' => 'Base Product',
            'unit' => 'Cái',
            'stock_quantity' => 0,
            'min_stock_alert' => 0,
        ]);
        $date = now()->startOfDay();

        for ($index = 1; $index <= 41; $index++) {
            $number = str_pad((string) $index, 3, '0', STR_PAD_LEFT);
            Category::create(['name' => "LoadMore Category {$number}"]);
            $category->products()->create([
                'sku' => "LOADMORE-{$number}",
                'name' => "LoadMore Product {$number}",
                'unit' => 'Cái',
                'stock_quantity' => 0,
                'min_stock_alert' => 0,
            ]);
            Supplier::create(['name' => "LoadMore Supplier {$number}"]);
            Project::create(['name' => "LoadMore Project {$number}"]);
            User::factory()->create([
                'fullname' => "LoadMore Account {$number}",
                'admin_role' => User::ROLE_CLIENT,
            ]);

            $transaction = InventoryTransaction::create([
                'transaction_code' => "PN-LOADMORE-{$number}",
                'type' => InventoryTransaction::TYPE_IMPORT,
                'project_or_supplier_name' => "LoadMore Partner {$number}",
                'user_id' => $staff->id,
                'transaction_date' => $date,
                'status' => 'completed',
            ]);
            $transaction->items()->create(['product_id' => $product->id, 'quantity' => 1]);
        }

        $this->actingAs($staff);

        $loadPageTwo = function (string $url, string $expectedFragment, int $pageSize = 20): string {
            $response = $this->withHeaders([
                'Accept' => 'application/json',
                'X-Requested-With' => 'XMLHttpRequest',
            ])->get($url);

            $response->assertOk()
                ->assertJsonStructure(['html', 'next_page_url', 'loaded_count', 'total_count'])
                ->assertJsonPath('loaded_count', $pageSize);
            $this->assertGreaterThanOrEqual(41, $response->json('total_count'));

            $this->assertStringContainsString($expectedFragment, $response->json('html'));
            $this->assertStringNotContainsString('<!DOCTYPE', $response->json('html'));

            return $response->json('next_page_url');
        };
        $assertQueryParameter = function (string $url, string $key, string $expected): void {
            parse_str((string) parse_url($url, PHP_URL_QUERY), $query);
            $this->assertSame($expected, $query[$key] ?? null);
        };

        $productNextPage = $loadPageTwo(route('admin.products.index', [
            'q' => 'LoadMore Product',
            'category_id' => $category->id,
            'page' => 2,
        ]), 'LoadMore Product');
        $assertQueryParameter($productNextPage, 'q', 'LoadMore Product');
        $assertQueryParameter($productNextPage, 'category_id', (string) $category->id);

        $transactionNextPage = $loadPageTwo(route('admin.transactions.index', [
            'q' => 'LoadMore Partner',
            'type' => 'import',
            'from' => $date->toDateString(),
            'to' => $date->toDateString(),
            'page' => 2,
        ]), 'PN-LOADMORE-');
        $assertQueryParameter($transactionNextPage, 'q', 'LoadMore Partner');
        $assertQueryParameter($transactionNextPage, 'type', 'import');
        $assertQueryParameter($transactionNextPage, 'from', $date->toDateString());
        $assertQueryParameter($transactionNextPage, 'to', $date->toDateString());

        $loadPageTwo(route('admin.categories.index', ['page' => 2]), 'LoadMore Category');
        $loadPageTwo(route('admin.suppliers.index', ['page' => 2]), 'LoadMore Supplier');
        $loadPageTwo(route('admin.projects.index', ['page' => 2]), 'LoadMore Project');

        $accountNextPage = $loadPageTwo(route('admin.accounts.index', [
            'q' => 'LoadMore Account',
            'page' => 2,
        ]), 'LoadMore Account');
        $assertQueryParameter($accountNextPage, 'q', 'LoadMore Account');

        $productTransactionsNextPage = $loadPageTwo(
            route('admin.products.show', ['product' => $product->id, 'page' => 2, 'source' => 'test']),
            'PN-LOADMORE-',
            15,
        );
        $assertQueryParameter($productTransactionsNextPage, 'source', 'test');
    }
}
