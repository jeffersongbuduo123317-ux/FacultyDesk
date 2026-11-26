<?php

namespace Tests\Feature;

use App\Models\Instructor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InstructorManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAsRole('admin');
    }

    /**
     * Authenticate a user with the requested role.
     */
    private function actingAsRole(string $role): void
    {
        $user = User::factory()->create();

        $user->forceFill([
            'role' => $role,
        ])->save();

        $this->actingAs($user);
    }

    public function test_dashboard_shows_database_backed_instructor_statistics(): void
    {
        Instructor::create($this->instructorData());

        Instructor::create($this->instructorData([
            'name' => 'Inactive Instructor',
            'email' => 'inactive@example.com',
            'department' => 'Mathematics',
            'status' => 'inactive',
        ]));

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('2')
            ->assertSee('Computer Science')
            ->assertSee('Mathematics')
            ->assertSee('Active')
            ->assertSee('Inactive Instructor');
    }

    public function test_admin_can_create_view_update_and_delete_instructors(): void
    {
        $this->post(route('instructors.store'), $this->instructorData())
            ->assertRedirect();

        $instructor = Instructor::where('email', 'maya@example.com')->firstOrFail();

        $this->assertDatabaseHas('instructors', [
            'id' => $instructor->id,
            'name' => 'Maya Patel',
        ]);

        $this->get(route('instructors.show', $instructor))
            ->assertOk()
            ->assertSee('Maya Patel')
            ->assertSee('Ph.D. Computer Science');

        $this->put(route('instructors.update', $instructor), $this->instructorData([
            'name' => 'Dr. Maya Patel',
            'email' => 'maya@example.com',
        ]))->assertRedirect(route('instructors.show', $instructor));

        $this->assertDatabaseHas('instructors', [
            'id' => $instructor->id,
            'name' => 'Dr. Maya Patel',
        ]);

        $this->delete(route('instructors.destroy', $instructor))
            ->assertRedirect(route('instructors.index'));

        $this->assertDatabaseMissing('instructors', [
            'id' => $instructor->id,
        ]);
    }

    public function test_validation_rejects_duplicate_and_invalid_email_and_phone(): void
    {
        Instructor::create($this->instructorData());

        $this->from(route('instructors.create'))
            ->post(route('instructors.store'), $this->instructorData([
                'email' => 'maya@example.com',
                'phone' => 'not-a-phone',
            ]))
            ->assertSessionHasErrors(['email', 'phone']);

        $this->from(route('instructors.create'))
            ->post(route('instructors.store'), $this->instructorData([
                'email' => 'invalid-email',
            ]))
            ->assertSessionHasErrors(['email']);

        $this->assertDatabaseCount('instructors', 1);
    }

    public function test_instructor_search_filters_and_pagination_work(): void
    {
        Instructor::create($this->instructorData());

        Instructor::create($this->instructorData([
            'name' => 'Alex Morgan',
            'email' => 'alex@example.com',
            'department' => 'Mathematics',
            'status' => 'inactive',
        ]));

        $this->get(route('instructors.index', [
            'search' => 'maya',
            'status' => 'active',
        ]))
            ->assertOk()
            ->assertSee('Maya Patel')
            ->assertDontSee('Alex Morgan');

        $this->get(route('instructors.index', [
            'department' => 'Mathematics',
            'status' => 'inactive',
        ]))
            ->assertOk()
            ->assertSee('Alex Morgan')
            ->assertDontSee('Maya Patel');
    }

    public function test_listing_paginates_instructors_ten_per_page(): void
    {
        foreach (range(1, 11) as $number) {
            Instructor::create($this->instructorData([
                'name' => "Instructor {$number}",
                'email' => "instructor{$number}@example.com",
            ]));
        }

        $this->get(route('instructors.index', ['page' => 2]))
            ->assertOk()
            ->assertViewHas('instructors', fn ($instructors) =>
                $instructors->total() === 11
                && $instructors->perPage() === 10
                && $instructors->currentPage() === 2
                && $instructors->count() === 1
            );
    }

    public function test_finance_can_view_but_cannot_modify_instructors(): void
    {
        $instructor = Instructor::create($this->instructorData());

        $this->actingAsRole('finance');

        // Finance can view instructor records.
        $this->get(route('instructors.index'))
            ->assertOk();

        $this->get(route('instructors.show', $instructor))
            ->assertOk()
            ->assertSee('Maya Patel');

        // Finance cannot create or modify instructor records.
        $this->get(route('instructors.create'))
            ->assertForbidden();

        $this->get(route('instructors.edit', $instructor))
            ->assertForbidden();

        $this->post(route('instructors.store'), $this->instructorData([
            'email' => 'new@example.com',
        ]))->assertForbidden();

        $this->put(route('instructors.update', $instructor), $this->instructorData([
            'name' => 'Unauthorized Change',
        ]))->assertForbidden();

        $this->delete(route('instructors.destroy', $instructor))
            ->assertForbidden();

        $this->assertDatabaseHas('instructors', [
            'id' => $instructor->id,
            'name' => 'Maya Patel',
        ]);
    }

    public function test_ordinary_user_cannot_access_instructor_management(): void
    {
        $instructor = Instructor::create($this->instructorData());

        $this->actingAsRole('user');

        $this->get(route('instructors.index'))
            ->assertForbidden();

        $this->get(route('instructors.show', $instructor))
            ->assertForbidden();

        $this->get(route('instructors.create'))
            ->assertForbidden();
    }

    public function test_missing_instructors_return_not_found(): void
    {
        $this->get(route('instructors.show', 9999))
            ->assertNotFound();

        $this->delete(route('instructors.destroy', 9999))
            ->assertNotFound();
    }

    private function instructorData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Maya Patel',
            'email' => 'maya@example.com',
            'phone' => '+1 (555) 123-4567',
            'department' => 'Computer Science',
            'designation' => 'Professor',
            'qualification' => 'Ph.D. Computer Science',
            'joining_date' => '2022-08-15',
            'status' => 'active',
        ], $overrides);
    }
}
