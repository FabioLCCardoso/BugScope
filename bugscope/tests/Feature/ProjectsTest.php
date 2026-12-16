<?php

namespace Tests\Feature;

use App\Models\Bug;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectsTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_creates_renames_and_deletes_project_with_its_bugs(): void
    {
        $owner = User::factory()->create();
        $this->actingAs($owner)->post('/projetos', ['name' => 'Loja Online', 'owner_id' => 987])->assertSessionHasNoErrors();
        $project = Project::sole();
        $this->assertTrue($project->owner->is($owner));
        $this->get(route('projects.show', $project))->assertOk()->assertSeeText('Loja Online');
        $this->put(route('projects.update', $project), ['name' => 'Loja Online Beta'])->assertRedirect();
        $this->assertSame('Loja Online Beta', $project->refresh()->name);
        $bug = Bug::factory()->for($project)->create();
        $this->delete(route('projects.destroy', $project))->assertRedirect('/projetos');
        $this->assertModelMissing($bug);
        $this->assertModelMissing($project);
    }

    public function test_duplicate_name_is_rejected_for_same_owner(): void
    {
        $project = Project::factory()->create();
        $this->actingAs($project->owner)->post('/projetos', ['name' => $project->name])->assertSessionHasErrors('name');
    }

    public function test_outsiders_cannot_see_or_update_projects(): void
    {
        $project = Project::factory()->create();
        $this->actingAs(User::factory()->create())->get('/projetos')->assertOk()->assertDontSeeText($project->name);
        $this->get(route('projects.show', $project))->assertForbidden();
        $this->put(route('projects.update', $project), ['name' => 'Outro'])->assertForbidden();
        $this->delete(route('projects.destroy', $project))->assertForbidden();
        $this->assertModelExists($project);
    }

    public function test_members_can_view_but_cannot_manage_team_or_delete_project(): void
    {
        $project = Project::factory()->create();
        $member = User::factory()->create();
        $this->actingAs($project->owner)->post(route('members.store', $project), ['email' => $member->email])->assertSessionHasNoErrors();
        $this->actingAs($member)->get(route('projects.show', $project))->assertOk();
        $this->post(route('members.store', $project), ['email' => 'abc@example.com'])->assertForbidden();
        $this->delete(route('projects.destroy', $project))->assertForbidden();
    }

    public function test_removing_member_revokes_access_and_clears_assignments(): void
    {
        $project = Project::factory()->create();
        $member = User::factory()->create();
        $project->members()->attach($member);
        $bug = Bug::factory()->for($project)->create(['assignee_id' => $member->id]);
        $this->actingAs($project->owner)->delete(route('members.destroy', [$project, $member]))->assertRedirect();
        $this->assertNull($bug->refresh()->assignee_id);
        $this->actingAs($member)->get(route('bugs.show',$bug))->assertForbidden();
    }
}
