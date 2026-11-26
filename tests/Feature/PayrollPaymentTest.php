<?php

namespace Tests\Feature;

use App\Models\Instructor;
use App\Models\InstructorSalary;
use App\Models\PayrollRecord;
use App\Models\PaymentTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PayrollPaymentTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create();

        $this->admin->role = 'admin';
        $this->admin->save();

        $this->actingAs($this->admin);
    }

    /**
     * Create an instructor and salary without a payroll record.
     */
    private function createInstructorSalary(): InstructorSalary
    {
        $instructor = Instructor::create([
            'name' => 'Test Instructor',
            'email' => 'test.instructor@example.com',
            'phone' => '+91 9876543210',
            'department' => 'Computer Science',
            'designation' => 'Professor',
            'qualification' => 'MCA',
            'joining_date' => '2022-01-01',
            'status' => 'active',
        ]);

        return InstructorSalary::create([
            'instructor_id' => $instructor->id,
            'basic_salary' => 80000,
            'currency' => 'INR',
            'allowances' => 20000,
            'deductions' => 10000,
            'effective_from' => '2026-10-01',
            'effective_to' => null,
            'is_active' => true,
            'notes' => 'Automated test salary',
        ]);
    }

    /**
     * Create an isolated instructor and payroll record for testing.
     */
    private function createPayrollRecord(): PayrollRecord
    {
        $salary = $this->createInstructorSalary();

        return PayrollRecord::create([
            'instructor_id' => $salary->instructor_id,
            'instructor_salary_id' => $salary->id,
            'payroll_year' => 2026,
            'payroll_month' => 10,
            'currency' => 'INR',
            'basic_salary' => 80000,
            'allowances' => 20000,
            'deductions' => 10000,
            'total_due' => 90000,
            'total_paid' => 0,
            'balance_due' => 90000,
            'status' => 'pending',
            'notes' => 'Automated test payroll',
        ]);
    }

    public function test_empty_payment_amount_is_rejected(): void
    {
        $record = $this->createPayrollRecord();

        $this->post(route('payroll.payment.store', $record), [
            'amount' => '',
            'payment_date' => '2026-10-30',
            'payment_method' => 'cash',
        ])->assertSessionHasErrors('amount');

        $this->assertDatabaseCount('payment_transactions', 0);

        $this->assertDatabaseHas('payroll_records', [
            'id' => $record->id,
            'total_paid' => 0,
            'balance_due' => 90000,
            'status' => 'pending',
        ]);
    }

    public function test_invalid_payment_method_is_rejected(): void
    {
        $record = $this->createPayrollRecord();

        $this->post(route('payroll.payment.store', $record), [
            'amount' => 10000,
            'payment_date' => '2026-10-30',
            'payment_method' => 'invalid_method',
        ])->assertSessionHasErrors('payment_method');

        $this->assertDatabaseCount('payment_transactions', 0);

        $this->assertDatabaseHas('payroll_records', [
            'id' => $record->id,
            'total_paid' => 0,
            'balance_due' => 90000,
            'status' => 'pending',
        ]);
    }

    public function test_payment_exceeding_outstanding_balance_is_rejected(): void
    {
        $record = $this->createPayrollRecord();

        $this->post(route('payroll.payment.store', $record), [
            'amount' => 100000,
            'payment_date' => '2026-10-30',
            'payment_method' => 'cash',
        ])->assertSessionHasErrors('amount');

        $this->assertDatabaseCount('payment_transactions', 0);

        $this->assertDatabaseHas('payroll_records', [
            'id' => $record->id,
            'total_paid' => 0,
            'balance_due' => 90000,
            'status' => 'pending',
        ]);
    }

    public function test_valid_partial_payment_updates_isolated_payroll_record(): void
    {
        $record = $this->createPayrollRecord();

        $response = $this->post(route('payroll.payment.store', $record), [
            'amount' => 10000,
            'payment_date' => '2026-10-30',
            'payment_method' => 'bank_transfer',
            'transaction_reference' => 'TEST-TRANSFER-001',
            'notes' => 'Automated test payment only',
        ]);

        $response->assertRedirect();

        $payment = PaymentTransaction::where(
            'transaction_reference',
            'TEST-TRANSFER-001'
        )->firstOrFail();

        $this->assertDatabaseHas('payment_transactions', [
            'id' => $payment->id,
            'payroll_record_id' => $record->id,
            'amount' => 10000,
            'payment_method' => 'bank_transfer',
            'recorded_by' => $this->admin->id,
        ]);

        $this->assertDatabaseHas('payroll_records', [
            'id' => $record->id,
            'total_paid' => 10000,
            'balance_due' => 80000,
            'status' => 'partially_paid',
        ]);
    }

    public function test_payment_receipt_page_renders_correctly(): void
    {
        $record = $this->createPayrollRecord();

        $payment = PaymentTransaction::create([
            'payroll_record_id' => $record->id,
            'recorded_by' => $this->admin->id,
            'receipt_number' => 'TEST-RECEIPT-001',
            'amount' => 10000,
            'currency' => 'INR',
            'payment_date' => '2026-10-30',
            'payment_method' => 'cash',
            'transaction_reference' => 'TEST-REFERENCE-001',
            'notes' => 'Automated receipt rendering test',
        ]);

        $record->update([
            'total_paid' => 10000,
            'balance_due' => 80000,
            'status' => 'partially_paid',
        ]);

        $this->get(route('payroll.receipt', $payment))
            ->assertOk()
            ->assertSee('FacultyDesk')
            ->assertSee('PAYMENT RECEIPT')
            ->assertSee('TEST-RECEIPT-001')
            ->assertSee('Test Instructor')
            ->assertSee('October 2026')
            ->assertSee('10,000.00')
            ->assertSee('80,000.00');
    }

    public function test_unauthorized_user_cannot_access_payroll(): void
    {
        $user = User::factory()->create();

        $user->role = 'student';
        $user->save();

        $this->actingAs($user)
            ->get(route('payroll.index'))
            ->assertForbidden();
    }

    // Admin salary permissions

    public function test_admin_can_open_salary_creation_and_edit_pages(): void
    {
        $salary = $this->createInstructorSalary();

        $this->actingAs($this->admin);

        $this->get(route('payroll.salary.create'))
            ->assertOk();

        $this->get(route('payroll.salary.edit', $salary))
            ->assertOk();
    }

    // Finance salary permissions

    public function test_finance_can_view_salary_list_without_modification_controls(): void
    {
        $salary = $this->createInstructorSalary();

        $finance = User::factory()->create();
        $finance->role = 'finance';
        $finance->save();

        $this->actingAs($finance);

        $this->get(route('payroll.salaries'))
            ->assertOk()
            ->assertSee('Test Instructor')
            ->assertDontSee('Add salary')
            ->assertDontSee('Add first salary')
            ->assertDontSee(route('payroll.salary.edit', $salary));
    }

    public function test_finance_cannot_open_salary_creation_page(): void
    {
        $finance = User::factory()->create();
        $finance->role = 'finance';
        $finance->save();

        $this->actingAs($finance)
            ->get(route('payroll.salary.create'))
            ->assertForbidden();
    }

    public function test_finance_cannot_submit_new_salary(): void
    {
        $finance = User::factory()->create();
        $finance->role = 'finance';
        $finance->save();

        $this->actingAs($finance)
            ->post(route('payroll.salary.store'), [])
            ->assertForbidden();
    }

    public function test_finance_cannot_open_salary_edit_page(): void
    {
        $salary = $this->createInstructorSalary();

        $finance = User::factory()->create();
        $finance->role = 'finance';
        $finance->save();

        $this->actingAs($finance)
            ->get(route('payroll.salary.edit', $salary))
            ->assertForbidden();
    }

    public function test_finance_cannot_update_salary(): void
    {
        $salary = $this->createInstructorSalary();

        $finance = User::factory()->create();
        $finance->role = 'finance';
        $finance->save();

        $this->actingAs($finance)
            ->put(route('payroll.salary.update', $salary), [])
            ->assertForbidden();
    }
}
