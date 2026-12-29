<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_all_tasks_with_their_information(): void
    {
        $enCours = Task::create([
            'title' => 'Préparer la réunion',
            'description' => 'Rassembler les documents du projet.',
            'status' => Task::STATUS_EN_COURS,
        ]);

        $terminee = Task::create([
            'title' => 'Répondre aux e-mails',
            'description' => 'Traiter les demandes des clients.',
            'status' => Task::STATUS_TERMINEE,
        ]);

        $response = $this->get(route('tasks.index'));

        $response->assertOk();
        $response->assertSee('gestion des taches');
        $response->assertSee('ajouter une tache');
        $response->assertSee('Préparer la réunion');
        $response->assertSee('Rassembler les documents du projet.');
        $response->assertSee('Répondre aux e-mails');
        $response->assertSee('Traiter les demandes des clients.');
        $response->assertSee('en cours');
        $response->assertSee('terminee');
        $response->assertSee(route('tasks.edit', $enCours));
        $response->assertSee(route('tasks.terminer', $enCours));
        $response->assertSee(route('tasks.confirm-delete', $enCours));
        $response->assertSee(route('tasks.confirm-delete', $terminee));
    }

    public function test_create_page_is_displayed(): void
    {
        $this->get(route('tasks.create'))
            ->assertOk()
            ->assertSee('ajouter une tache')
            ->assertSee('enregistrer')
            ->assertSee('annuler');
    }

    public function test_task_can_be_created(): void
    {
        $response = $this->post(route('tasks.store'), [
            'title' => 'Nouvelle tâche',
            'description' => 'Description de la nouvelle tâche.',
        ]);

        $response->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', [
            'title' => 'Nouvelle tâche',
            'description' => 'Description de la nouvelle tâche.',
            'status' => Task::STATUS_EN_COURS,
        ]);
    }

    public function test_task_creation_requires_title_and_description(): void
    {
        $response = $this->post(route('tasks.store'), [
            'title' => '',
            'description' => '',
        ]);

        $response->assertSessionHasErrors(['title', 'description']);
        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_edit_page_displays_current_task_information(): void
    {
        $task = Task::create([
            'title' => 'Titre actuel',
            'description' => 'Description actuelle.',
            'status' => Task::STATUS_EN_COURS,
        ]);

        $this->get(route('tasks.edit', $task))
            ->assertOk()
            ->assertSee('modifier une tache')
            ->assertSee('Titre actuel')
            ->assertSee('Description actuelle.')
            ->assertSee('enregistrer les modifications')
            ->assertSee('annuler');
    }

    public function test_task_can_be_updated(): void
    {
        $task = Task::create([
            'title' => 'Ancien titre',
            'description' => 'Ancienne description.',
            'status' => Task::STATUS_TERMINEE,
        ]);

        $response = $this->put(route('tasks.update', $task), [
            'title' => 'Nouveau titre',
            'description' => 'Nouvelle description.',
        ]);

        $response->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Nouveau titre',
            'description' => 'Nouvelle description.',
            'status' => Task::STATUS_TERMINEE,
        ]);
    }

    public function test_task_update_requires_title_and_description(): void
    {
        $task = Task::create([
            'title' => 'Titre',
            'description' => 'Description.',
            'status' => Task::STATUS_EN_COURS,
        ]);

        $response = $this->put(route('tasks.update', $task), [
            'title' => '',
            'description' => '',
        ]);

        $response->assertSessionHasErrors(['title', 'description']);
        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Titre',
            'description' => 'Description.',
        ]);
    }

    public function test_task_can_be_marked_as_completed(): void
    {
        $task = Task::create([
            'title' => 'Tâche à terminer',
            'description' => 'Description.',
            'status' => Task::STATUS_EN_COURS,
        ]);

        $response = $this->put(route('tasks.terminer', $task));

        $response->assertRedirect(route('tasks.index'));
        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'status' => Task::STATUS_TERMINEE,
        ]);
    }

    public function test_delete_confirmation_page_is_displayed(): void
    {
        $task = Task::create([
            'title' => 'Tâche à supprimer',
            'description' => 'Description.',
            'status' => Task::STATUS_EN_COURS,
        ]);

        $this->get(route('tasks.confirm-delete', $task))
            ->assertOk()
            ->assertSee('voulez-vous vraiment supprimer cette tache ?')
            ->assertSee('confirmer')
            ->assertSee('annuler');
    }

    public function test_task_can_be_deleted(): void
    {
        $task = Task::create([
            'title' => 'Tâche à supprimer',
            'description' => 'Description.',
            'status' => Task::STATUS_EN_COURS,
        ]);

        $response = $this->delete(route('tasks.destroy', $task));

        $response->assertRedirect(route('tasks.index'));
        $this->assertDatabaseMissing('tasks', [
            'id' => $task->id,
        ]);
    }
}
