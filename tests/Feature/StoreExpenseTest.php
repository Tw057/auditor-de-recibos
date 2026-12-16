<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Expense;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StoreExpenseTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Imagens reais de 1x1 pixel, para os testes nÃ£o dependerem da extensÃ£o GD.
     */
    private const PNG_1X1 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==';

    private const GIF_1X1 = 'R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7';

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    private function fakeReceipt(string $name = 'recibo.png', string $base64Image = self::PNG_1X1): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, base64_decode($base64Image));
    }

    public function test_receipt_is_stored_and_expense_is_created_as_pending(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();

        $response = $this->postJson(route('expenses.store'), [
            'receipt' => $this->fakeReceipt(),
            'category_id' => $category->id,
            'user_id' => $user->id,
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.user_id', $user->id)
            ->assertJsonPath('data.category_id', $category->id)
            ->assertJsonPath('data.status', Expense::STATUS_PENDING);

        $expense = Expense::sole();

        $this->assertStringStartsWith('receipts/', $expense->receipt_path);
        Storage::disk('public')->assertExists($expense->receipt_path);
        $this->assertSame(Expense::STATUS_PENDING, $expense->status);
    }

    public function test_all_fields_are_required(): void
    {
        $this->postJson(route('expenses.store'), [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['receipt', 'category_id', 'user_id']);

        $this->assertDatabaseCount('expenses', 0);
    }

    public function test_receipt_must_be_a_jpg_or_png_image(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();

        $this->postJson(route('expenses.store'), [
            'receipt' => UploadedFile::fake()->create('recibo.pdf', 100, 'application/pdf'),
            'category_id' => $category->id,
            'user_id' => $user->id,
        ])->assertUnprocessable()->assertJsonValidationErrors('receipt');

        $this->postJson(route('expenses.store'), [
            'receipt' => $this->fakeReceipt('recibo.gif', self::GIF_1X1),
            'category_id' => $category->id,
            'user_id' => $user->id,
        ])->assertUnprocessable()->assertJsonValidationErrors('receipt');

        $this->assertDatabaseCount('expenses', 0);
    }

    public function test_receipt_cannot_exceed_5_mb(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();

        $this->postJson(route('expenses.store'), [
            'receipt' => $this->fakeReceipt()->size(5121),
            'category_id' => $category->id,
            'user_id' => $user->id,
        ])->assertUnprocessable()->assertJsonValidationErrors('receipt');

        $this->assertDatabaseCount('expenses', 0);
    }

    public function test_category_and_user_must_exist(): void
    {
        $this->postJson(route('expenses.store'), [
            'receipt' => $this->fakeReceipt(),
            'category_id' => 999,
            'user_id' => 999,
        ])->assertUnprocessable()->assertJsonValidationErrors(['category_id', 'user_id']);

        $this->assertDatabaseCount('expenses', 0);
        Storage::disk('public')->assertDirectoryEmpty('receipts');
    }

    public function test_validation_errors_are_returned_as_json_even_without_accept_header(): void
    {
        $this->post(route('expenses.store'), [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['receipt', 'category_id', 'user_id']);
    }
}
