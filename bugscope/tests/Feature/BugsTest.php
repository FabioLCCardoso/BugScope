<?php

namespace Tests\Feature;

use App\Models\Bug;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BugsTest extends TestCase
{
    use RefreshDatabase;

    private function fields(): array
    {
        return ['title' => 'Erro no pedido', 'description' => 'A página não mostra o pedido.',
            'severity' => 'high', 'priority' => 'medium', 'status' => 'open'];
    }

    public function test_creation_uses_session_author_and_records_initial_status(): void
    {
        $project = Project::factory()->create();
        $this->actingAs($project->owner)->post('/bugs', $this->fields() + ['project_id' => $project->id, 'reporter_id' => 999])
            ->assertSessionHasNoErrors();
        $bug = Bug::sole();
        $this->assertTrue($project->owner->is($bug->reporter));
        $this->assertDatabaseHas('status_changes', ['bug_id' => $bug->id, 'previous' => null, 'current' => 'open']);
        $this->get(route('bugs.show', $bug))->assertOk()->assertSeeText('Erro no pedido');
    }

    public function test_title_status_priority_and_severity_are_validated(): void
    {
        $this->actingAs(User::factory()->create())->post('/bugs', [
            'title' => '', 'severity' => 'xx', 'status' => 'inválido', 'priority' => 'top',
        ])->assertSessionHasErrors(['title', 'status', 'priority', 'severity', 'description', 'project_id']);
        $this->assertDatabaseCount('bugs', 0);
    }

    public function test_assignee_must_belong_to_project(): void
    {
        $project = Project::factory()->create();
        $this->actingAs($project->owner)->post('/bugs', $this->fields() + [
            'project_id' => $project->id, 'assignee_id' => User::factory()->create()->id,
        ])->assertSessionHasErrors('assignee_id');
        $this->assertDatabaseCount('status_changes', 0);
    }

    public function test_outsider_cannot_read_write_delete_or_comment(): void
    {
        $bug = Bug::factory()->create();
        $this->actingAs(User::factory()->create());
        $this->get(route('bugs.show', $bug))->assertForbidden();
        $this->post('/bugs', $this->fields() + ['project_id' => $bug->project_id])->assertForbidden();
        $this->put(route('bugs.update', $bug), $this->fields())->assertForbidden();
        $this->post(route('comments.store', $bug), ['content' => 'Oi'])->assertForbidden();
        $this->delete(route('bugs.destroy', $bug))->assertForbidden();
        $this->assertDatabaseCount('comments', 0);
        $this->assertModelExists($bug);
    }

    public function test_edit_cannot_move_bug_to_another_project(): void
    {
        $bug = Bug::factory()->create();
        $this->actingAs($bug->reporter)->put(route('bugs.update', $bug), $this->fields() + [
            'project_id' => Project::factory()->create()->id,
        ])->assertSessionHasErrors('project_id');
    }

    public function test_member_can_resolve_and_reopen_but_cannot_delete_others_bug(): void
    {
        $bug = Bug::factory()->create();
        $member = User::factory()->create();
        $bug->project->members()->attach($member);
        $this->actingAs($member);
        foreach (['resolved', 'resolved', 'open'] as $status) {
            $this->put(route('bugs.update', $bug), array_replace($this->fields(), compact('status')))->assertSessionHasNoErrors();
        }
        $this->assertDatabaseCount('status_changes', 2);
        $this->assertDatabaseHas('status_changes', ['previous' => 'resolved', 'current' => 'open', 'user_id' => $member->id]);
        $this->delete(route('bugs.destroy', $bug))->assertForbidden();
    }

    public function test_comment_is_escaped_and_deleted_with_the_bug(): void
    {
        $bug = Bug::factory()->create();
        $this->actingAs($bug->reporter)->post(route('comments.store', $bug), ['content' => '<b>Teste</b>'])->assertSessionHasNoErrors();
        $this->get(route('bugs.show', $bug))->assertSee('&lt;b&gt;Teste&lt;/b&gt;', false)->assertDontSee('<b>Teste</b>', false);
        $this->delete(route('bugs.destroy', $bug))->assertRedirect('/bugs');
        $this->assertDatabaseCount('comments', 0);
        $this->assertModelMissing($bug);
    }

    public function test_search_and_filters_never_include_another_projects_matches(): void
    {
        $bug = Bug::factory()->create(['title' => 'Teste de cadastro', 'severity' => 'high', 'priority' => 'low']);
        Bug::factory()->for($bug->project)->create(['title' => 'Teste secundário', 'severity' => 'medium']);
        Bug::factory()->create(['title' => 'Teste secreto', 'severity' => 'high', 'priority' => 'low']);
        $this->actingAs($bug->reporter)->get('/bugs?q=TESTE&severity=high&priority=low')
            ->assertOk()->assertSeeText($bug->title)->assertDontSeeText('Teste secundário')->assertDontSeeText('Teste secreto');
    }

    public function test_pagination_keeps_search_and_project(): void
    {
        $project = Project::factory()->create();
        Bug::factory(11)->for($project)->create(['title' => 'Travamento']);
        $this->actingAs($project->owner)->get('/bugs?q=Trava&project='.$project->id)
            ->assertOk()->assertSee('q=Trava&amp;project='.$project->id.'&amp;page=2',false);
    }
}
