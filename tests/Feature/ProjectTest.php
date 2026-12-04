<?php

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
    Storage::fake('public');
});

test('guests cannot manage projects', function () {
    $project = Project::factory()->create();

    $this->get('/dashboard/projects')->assertRedirect('/login');
    $this->post('/dashboard/projects')->assertRedirect('/login');
    $this->put("/dashboard/projects/{$project->id}")->assertRedirect('/login');
    $this->delete("/dashboard/projects/{$project->id}")->assertRedirect('/login');
});

test('an admin can add a project with an image', function () {
    $this->actingAs(User::factory()->create())
        ->post('/dashboard/projects', [
            'title' => 'Land registry system',
            'description' => 'A full registry for regional offices.',
            'image' => UploadedFile::fake()->image('registry.jpg'),
        ])
        ->assertRedirect(route('dashboard.projects.index'));

    $project = Project::firstWhere('title', 'Land registry system');

    expect($project)->not->toBeNull();
    Storage::disk('public')->assertExists($project->image_path);
});

test('a project needs a title, description and image', function () {
    $this->actingAs(User::factory()->create())
        ->post('/dashboard/projects', [])
        ->assertSessionHasErrors(['title', 'description', 'image']);
});

test('an admin can edit a project and replace its image', function () {
    $admin = User::factory()->create();
    $oldPath = UploadedFile::fake()->image('old.jpg')->store('projects', 'public');
    $project = Project::factory()->create(['image_path' => $oldPath]);

    $this->actingAs($admin)
        ->put("/dashboard/projects/{$project->id}", [
            'title' => 'New title',
            'description' => 'New description',
            'image' => UploadedFile::fake()->image('new.png'),
        ])
        ->assertRedirect(route('dashboard.projects.index'));

    $project->refresh();

    expect($project->title)->toBe('New title')
        ->and($project->image_path)->not->toBe($oldPath);
    Storage::disk('public')->assertMissing($oldPath);
    Storage::disk('public')->assertExists($project->image_path);
});

test('editing without a new image keeps the current one', function () {
    $project = Project::factory()->create();

    $this->actingAs(User::factory()->create())
        ->put("/dashboard/projects/{$project->id}", [
            'title' => 'Renamed',
            'description' => $project->description,
        ])
        ->assertSessionDoesntHaveErrors();

    expect($project->fresh()->image_path)->toBe($project->image_path);
});

test('an admin can delete a project and its image', function () {
    $path = UploadedFile::fake()->image('gone.jpg')->store('projects', 'public');
    $project = Project::factory()->create(['image_path' => $path]);

    $this->actingAs(User::factory()->create())
        ->delete("/dashboard/projects/{$project->id}")
        ->assertRedirect(route('dashboard.projects.index'));

    $this->assertModelMissing($project);
    Storage::disk('public')->assertMissing($path);
});

test('the public site shows projects with a read more button', function () {
    $project = Project::factory()->create(['title' => 'Hospital booking app']);

    $this->get('/')
        ->assertOk()
        ->assertSee('Hospital booking app')
        ->assertSee('Read more')
        ->assertSee("project-detail-{$project->id}", false);
});

test('the public site hides the projects section when there are none', function () {
    $this->get('/')->assertOk()->assertDontSee('id="projects"', false);
});
