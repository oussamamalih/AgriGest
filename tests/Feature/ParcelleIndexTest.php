<?php

namespace Tests\Feature;

use App\Models\Parcelle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ParcelleIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_affiche_toutes_les_parcelles(): void
    {
        $parcelles = Parcelle::factory()->count(3)->create();

        $this->get(route('parcelles.index'))
            ->assertStatus(200)
            ->assertSee($parcelles[0]->nom)
            ->assertSee($parcelles[1]->nom)
            ->assertSee($parcelles[2]->nom);
    }

    public function test_recherche_par_nom_insensible_a_la_casse(): void
    {
        Parcelle::factory()->create(['nom' => 'Champ du Midi']);
        Parcelle::factory()->create(['nom' => 'Autre champ']);

        $this->get(route('parcelles.index', ['q' => 'champ du midi']))
            ->assertStatus(200)
            ->assertSee('Champ du Midi')
            ->assertDontSee('Autre champ');
    }

    public function test_recherche_par_culture(): void
    {
        Parcelle::factory()->create(['culture' => 'Tournesol']);
        Parcelle::factory()->create(['culture' => 'Blé']);

        $this->get(route('parcelles.index', ['q' => 'tournesol']))
            ->assertStatus(200)
            ->assertSee('Tournesol')
            ->assertDontSee('Blé');
    }

    public function test_filtre_par_statut(): void
    {
        Parcelle::factory()->create(['nom' => 'Parcelle active', 'statut' => 'en culture']);
        Parcelle::factory()->create(['nom' => 'Parcelle recoltee', 'statut' => 'récoltée']);

        $this->get(route('parcelles.index', ['statut' => 'en culture']))
            ->assertStatus(200)
            ->assertSee('Parcelle active')
            ->assertDontSee('Parcelle recoltee');
    }

    public function test_recherche_et_filtre_fonctionnent_ensemble(): void
    {
        Parcelle::factory()->create(['nom' => 'Champ de mais', 'culture' => 'Maïs', 'statut' => 'en culture']);
        Parcelle::factory()->create(['nom' => 'Champ de mais', 'culture' => 'Maïs', 'statut' => 'récoltée']);
        Parcelle::factory()->create(['nom' => 'Autre champ', 'culture' => 'Blé', 'statut' => 'en culture']);

        $this->get(route('parcelles.index', ['q' => 'champ de mais', 'statut' => 'en culture']))
            ->assertStatus(200)
            ->assertSee('Champ de mais')
            ->assertDontSee('Autre champ');
    }

    public function test_aucun_resultat_affiche_le_message(): void
    {
        Parcelle::factory()->create(['nom' => 'Champ existant']);

        $this->get(route('parcelles.index', ['q' => 'introuvable']))
            ->assertStatus(200)
            ->assertSee('Aucune parcelle trouvée');
    }

    public function test_les_criteres_sont_present_dans_la_page(): void
    {
        $this->get(route('parcelles.index', ['q' => 'maïs', 'statut' => 'récoltée']))
            ->assertStatus(200)
            ->assertSee('value="maïs"', false)
            ->assertSee('selected', false)
            ->assertSee('Réinitialiser');
    }

    public function test_la_page_create_affiche_le_formulaire(): void
    {
        $this->get(route('parcelles.create'))
            ->assertStatus(200)
            ->assertSee('Ajouter une parcelle')
            ->assertSee('Enregistrer');
    }

    public function test_une_parcelle_peut_etre_creee(): void
    {
        $this->post(route('parcelles.store'), [
            'nom' => 'Champ de la rivière',
            'culture' => 'Maïs',
            'superficie' => 12.5,
            'date_plantation' => '2026-03-10',
            'statut' => 'en culture',
        ])
            ->assertRedirect(route('parcelles.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('parcelles', [
            'nom' => 'Champ de la rivière',
            'culture' => 'Maïs',
            'statut' => 'en culture',
        ]);
    }

    public function test_la_creation_refuse_un_statut_invalide(): void
    {
        $this->post(route('parcelles.store'), [
            'nom' => 'Parcelle',
            'culture' => 'Blé',
            'superficie' => 5,
            'date_plantation' => '2026-03-10',
            'statut' => 'inconnu',
        ])
            ->assertSessionHasErrors('statut');

        $this->assertDatabaseCount('parcelles', 0);
    }

    public function test_une_parcelle_peut_etre_supprimee(): void
    {
        $parcelle = Parcelle::factory()->create();

        $this->delete(route('parcelles.destroy', $parcelle))
            ->assertRedirect(route('parcelles.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('parcelles', ['id' => $parcelle->id]);
    }

    public function test_la_page_index_affiche_les_boutons_ajout_et_suppression(): void
    {
        $parcelle = Parcelle::factory()->create();

        $this->get(route('parcelles.index'))
            ->assertStatus(200)
            ->assertSee('Ajouter une parcelle')
            ->assertSee('Supprimer');
    }
}
