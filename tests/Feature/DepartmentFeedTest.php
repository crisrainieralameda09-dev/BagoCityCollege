<?php

namespace Tests\Feature;

use App\Models\ModuleAccess;
use App\Models\User;
use Database\Factories\DepartmentFactory;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\TestWith;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DepartmentFeedTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_public_feed_shows_only_published_updates_from_the_department_in_date_order(): void
    {
        $department = DepartmentFactory::new()->create(['description' => 'Learn about the department.']);
        $another = DepartmentFactory::new()->create();
        $department->posters()->create(['title' => 'Registration opens', 'date' => '2026-06-02']);
        $department->achievements()->create(['title' => 'Research award', 'date' => '2026-06-03']);
        $department->posters()->create(['title' => 'Private draft', 'is_active' => false]);
        $another->posters()->create(['title' => 'Another department notice']);

        $this->get(route('department', $department))
            ->assertOk()
            ->assertSeeInOrder(['Learn about the department.', 'Research award', 'Registration opens'])
            ->assertDontSee('Private draft')
            ->assertDontSee('Another department notice');
    }

    public function test_inactive_department_is_unavailable_on_the_public_route(): void
    {
        $department = DepartmentFactory::new()->create(['is_active' => false]);

        $this->get(route('department', $department))->assertNotFound();
    }

    public function test_granted_faculty_can_create_a_text_announcement_and_find_it_in_the_editor(): void
    {
        $department = DepartmentFactory::new()->create();
        $this->actingAs($this->facultyEditor($department->slug));

        $this->post(route('admin.departments.posters.store', $department), [
            'title' => 'Enrollment schedule',
            'description' => 'Registration starts Tuesday.',
            'is_active' => '1',
        ])->assertRedirect(route('admin.departments.edit', $department).'#department-updates');

        $this->assertDatabaseHas('department_posters', [
            'department_id' => $department->id,
            'title' => 'Enrollment schedule',
            'image_path' => null,
            'is_active' => true,
        ]);
        $this->get(route('admin.departments.edit', $department))
            ->assertOk()
            ->assertSee('Enrollment schedule')
            ->assertSee('Registration starts Tuesday.')
            ->assertSee('Published');
    }

    public function test_editing_an_achievement_replaces_its_photo_and_can_hide_it(): void
    {
        Storage::fake('public');
        $department = DepartmentFactory::new()->create();
        $this->actingAs($this->facultyEditor($department->slug));
        Storage::disk('public')->put('departments/achievements/old.png', 'old photo');
        $achievement = $department->achievements()->create([
            'title' => 'Original announcement',
            'image_path' => 'departments/achievements/old.png',
        ]);
        $photo = UploadedFile::fake()->createWithContent('new.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aL1sAAAAASUVORK5CYII='));

        $this->put(route('admin.departments.achievements.update', [$department, $achievement]), [
            'title' => 'Updated achievement',
            'image' => $photo,
            'is_active' => '0',
        ])->assertRedirect(route('admin.departments.edit', $department).'#department-updates');

        $achievement->refresh();
        $this->assertSame('Updated achievement', $achievement->title);
        $this->assertFalse($achievement->is_active);
        Storage::disk('public')->assertExists($achievement->image_path);
        Storage::disk('public')->assertMissing('departments/achievements/old.png');
    }

    public function test_removing_an_announcement_photo_keeps_the_text_post(): void
    {
        Storage::fake('public');
        $department = DepartmentFactory::new()->create();
        $this->actingAs($this->facultyEditor($department->slug));
        $path = 'departments/posters/old.png';
        Storage::disk('public')->put($path, 'old photo');
        $post = $department->posters()->create(['title' => 'Registration update', 'image_path' => $path]);

        $this->put(route('admin.departments.posters.update', [$department, $post]), [
            'title' => 'Registration update',
            'remove_image' => '1',
            'is_active' => '1',
        ])->assertRedirect(route('admin.departments.edit', $department).'#department-updates');

        $this->assertDatabaseHas('department_posters', [
            'id' => $post->id,
            'title' => 'Registration update',
            'image_path' => null,
            'is_active' => true,
        ]);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_renaming_a_department_preserves_its_link_and_editor_grant(): void
    {
        $department = DepartmentFactory::new()->create(['slug' => 'information-system']);
        $this->actingAs($this->facultyEditor($department->slug));

        $this->put(route('admin.departments.update', $department), [
            'name' => 'Information Systems',
            'is_active' => '1',
        ])->assertRedirect(route('admin.departments.edit', $department));

        $this->assertDatabaseHas('departments', ['id' => $department->id, 'slug' => 'information-system', 'name' => 'Information Systems']);
        $this->get(route('admin.departments.edit', $department))->assertOk();
    }

    #[TestWith(['posters', 'department_posters', 'PUT'])]
    #[TestWith(['achievements', 'department_achievements', 'DELETE'])]
    public function test_nested_edit_routes_reject_updates_belonging_to_another_department(string $relationship, string $table, string $method): void
    {
        $department = DepartmentFactory::new()->create();
        $another = DepartmentFactory::new()->create();
        $post = $another->{$relationship}()->create(['title' => 'Original department update']);
        $this->actingAs($this->facultyEditor($department->slug));
        $action = $method === 'PUT' ? 'update' : 'destroy';

        $this->call($method, route('admin.departments.'.$relationship.'.'.$action, [$department, $post]), [
            'title' => 'Changed title',
        ])->assertNotFound();

        $this->assertDatabaseHas($table, ['id' => $post->id, 'title' => 'Original department update']);
    }

    public function test_faculty_without_a_grant_cannot_publish_updates(): void
    {
        $department = DepartmentFactory::new()->create();
        $this->actingAs($this->facultyEditor());

        $this->post(route('admin.departments.posters.store', $department), [
            'title' => 'Unapproved post',
        ])->assertForbidden();

        $this->assertDatabaseMissing('department_posters', ['title' => 'Unapproved post']);
    }

    private function facultyEditor(?string $departmentSlug = null): User
    {
        $user = User::factory()->create();
        $user->assignRole(Role::findOrCreate('Faculty'));

        if ($departmentSlug !== null) {
            ModuleAccess::create(['user_id' => $user->id, 'module_key' => 'dept.'.$departmentSlug]);
        }

        return $user;
    }
}
