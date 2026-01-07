<?php

namespace Tests\Feature;

use App\Models\Passation;
use App\Models\Salle;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VoirButtonTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create test data
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->medecin1 = User::factory()->create(['role' => 'medecin']);
        $this->medecin2 = User::factory()->create(['role' => 'medecin']);
        $this->salle = Salle::factory()->create();
    }

    public function test_voir_button_appears_in_passation_index()
    {
        $passation = Passation::factory()->create([
            'user_id' => $this->medecin1->id,
            'salle_id' => $this->salle->id,
        ]);

        $response = $this->actingAs($this->medecin1)
                         ->get(route('passations.index'));

        $response->assertStatus(200);
        // Check that the voir button with correct onclick handler exists
        $response->assertSee('onclick="event.stopPropagation(); openShowModal(' . $passation->id . ')"', false);
        $response->assertSee('title="Voir"', false);
        $response->assertSee('images/show.png', false);
    }

    public function test_show_modal_content_appears_in_index()
    {
        $passation = Passation::factory()->create([
            'nom_patient' => 'Patient Test Modal',
            'prenom' => 'Prénom Test',
            'user_id' => $this->medecin1->id,
            'salle_id' => $this->salle->id,
        ]);

        $response = $this->actingAs($this->medecin1)
                         ->get(route('passations.index'));

        $response->assertStatus(200);
        // Check that the modal exists with correct ID
        $response->assertSee('id="showModal-' . $passation->id . '"', false);
        // Check modal content
        $response->assertSee('Patient Test Modal');
        $response->assertSee('Prénom Test');
        $response->assertSee('Détails de la passation');
    }

    public function test_controller_show_route_works_for_owner()
    {
        $passation = Passation::factory()->create([
            'nom_patient' => 'Patient Test Show',
            'user_id' => $this->medecin1->id,
            'salle_id' => $this->salle->id,
        ]);

        $response = $this->actingAs($this->medecin1)
                         ->get(route('passations.show', $passation));

        $response->assertStatus(200);
        $response->assertSee('Patient Test Show');
        $response->assertSee('Détails de la passation');
    }

    public function test_controller_show_route_works_for_admin()
    {
        $passation = Passation::factory()->create([
            'nom_patient' => 'Patient Test Admin',
            'user_id' => $this->medecin1->id,
            'salle_id' => $this->salle->id,
        ]);

        $response = $this->actingAs($this->admin)
                         ->get(route('passations.show', $passation));

        $response->assertStatus(200);
        $response->assertSee('Patient Test Admin');
        $response->assertSee('Détails de la passation');
    }

    public function test_controller_show_route_denies_access_to_non_owner()
    {
        $passation = Passation::factory()->create([
            'nom_patient' => 'Patient Test Forbidden',
            'user_id' => $this->medecin1->id,
            'salle_id' => $this->salle->id,
        ]);

        $response = $this->actingAs($this->medecin2)
                         ->get(route('passations.show', $passation));

        $response->assertStatus(403);
    }

    public function test_modal_javascript_functions_present_in_index()
    {
        $passation = Passation::factory()->create([
            'user_id' => $this->medecin1->id,
            'salle_id' => $this->salle->id,
        ]);

        $response = $this->actingAs($this->medecin1)
                         ->get(route('passations.index'));

        $response->assertStatus(200);
        // Check that the openShowModal function is defined
        $response->assertSee('function openShowModal(id)', false);
        // Check that the modal close functionality exists
        $response->assertSee('closeShowModal', false);
        $response->assertSee('document.getElementById(\'showModal-\' + id)', false);
    }

    public function test_voir_button_shows_correct_passation_data_in_modal()
    {
        $passation = Passation::factory()->create([
            'nom_patient' => 'Test Patient Modal Data',
            'prenom' => 'Test Prenom',
            'cin' => '12345678',
            'ip' => '192.168.1.1',
            'description' => 'Test description for modal',
            'user_id' => $this->medecin1->id,
            'salle_id' => $this->salle->id,
        ]);

        $response = $this->actingAs($this->medecin1)
                         ->get(route('passations.index'));

        $response->assertStatus(200);
        
        // Verify all data appears in the modal content
        $response->assertSee('Test Patient Modal Data');
        $response->assertSee('Test Prenom');
        $response->assertSee('12345678');
        $response->assertSee('192.168.1.1');
        $response->assertSee('Test description for modal');
        $response->assertSee($this->medecin1->name);
        $response->assertSee($this->salle->nom);
    }

    public function test_multiple_passations_have_separate_modals()
    {
        $passation1 = Passation::factory()->create([
            'nom_patient' => 'Patient 1',
            'user_id' => $this->medecin1->id,
            'salle_id' => $this->salle->id,
        ]);
        
        $passation2 = Passation::factory()->create([
            'nom_patient' => 'Patient 2',
            'user_id' => $this->medecin1->id,
            'salle_id' => $this->salle->id,
        ]);

        $response = $this->actingAs($this->medecin1)
                         ->get(route('passations.index'));

        $response->assertStatus(200);
        
        // Check both modals exist with unique IDs
        $response->assertSee('id="showModal-' . $passation1->id . '"', false);
        $response->assertSee('id="showModal-' . $passation2->id . '"', false);
        
        // Check both voir buttons exist with correct onclick handlers
        $response->assertSee('openShowModal(' . $passation1->id . ')', false);
        $response->assertSee('openShowModal(' . $passation2->id . ')', false);
    }

    public function test_show_view_displays_all_passation_details()
    {
        $passation = Passation::factory()->create([
            'nom_patient' => 'Detailed Patient',
            'prenom' => 'Detailed Prenom',
            'cin' => '87654321',
            'ip' => '10.0.0.1',
            'description' => 'Detailed description for view',
            'user_id' => $this->medecin1->id,
            'salle_id' => $this->salle->id,
        ]);

        $response = $this->actingAs($this->medecin1)
                         ->get(route('passations.show', $passation));

        $response->assertStatus(200);
        $response->assertSee('Detailed Patient');
        $response->assertSee('Detailed Prenom');
        $response->assertSee('87654321');
        $response->assertSee('10.0.0.1');
        $response->assertSee('Detailed description for view');
        $response->assertSee($this->medecin1->name);
        $response->assertSee($this->salle->nom);
        $response->assertSee('Retour à la liste');
    }

    public function test_show_view_handles_optional_fields_gracefully()
    {
        $passation = Passation::factory()->create([
            'nom_patient' => 'Patient With Minimal Data',
            'prenom' => null,
            'cin' => null,
            'ip' => null,
            'description' => null,
            'user_id' => $this->medecin1->id,
            'salle_id' => $this->salle->id,
        ]);

        $response = $this->actingAs($this->medecin1)
                         ->get(route('passations.show', $passation));

        $response->assertStatus(200);
        $response->assertSee('Patient With Minimal Data');
        $response->assertSee($this->medecin1->name);
        $response->assertSee($this->salle->nom);
    }
}