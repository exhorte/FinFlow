<?php

namespace Tests\Feature;

use App\Models\Membre;
use App\Models\Pret;
use App\Models\ProduitFinancier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PretTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;
    protected $agent;
    protected $membre;
    protected $produit;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->agent = User::factory()->create(['role' => 'agent']);
        $this->produit = ProduitFinancier::create([
            'nom' => 'Test Produit',
            'taux_interet' => 10,
            'montant_min' => 1000,
            'montant_max' => 100000,
            'duree_min' => 1,
            'duree_max' => 12,
            'methode_calcul' => 'lineaire',
        ]);
        
        $this->membre = Membre::create([
            'user_id' => User::factory()->create(['role' => 'membre'])->id,
            'agent_id' => $this->agent->id,
            'nom' => 'Doe',
            'prenom' => 'John',
            'statut' => 'actif',
            'telephone' => '+221770000000',
        ]);
    }

    public function test_acces_refuse_sans_auth()
    {
        $response = $this->get('/prets');
        $response->assertRedirect('/login');
    }

    public function test_creation_pret_valide()
    {
        $this->withoutExceptionHandling();
        $data = [
            'membre_id' => $this->membre->id,
            'produit_id' => $this->produit->id,
            'montant_demande' => 50000,
            'duree_mois' => 6,
            'motif' => 'Investissement test',
        ];

        $response = $this->actingAs($this->agent)->post('/prets', $data);
        $response->assertRedirect();
        $this->assertDatabaseHas('prets', ['montant_demande' => 50000]);
    }

    public function test_agent_ne_peut_pas_approuver()
    {
        $pret = Pret::create([
            'reference' => 'TEST-001',
            'membre_id' => $this->membre->id,
            'produit_id' => $this->produit->id,
            'agent_id' => $this->agent->id,
            'montant_demande' => 10000,
            'duree_mois' => 3,
            'taux_interet' => 10,
            'statut' => 'en_attente',
        ]);

        $response = $this->actingAs($this->agent)->patch("/prets/{$pret->id}/approuver", [
            'montant_approuve' => 10000
        ]);
        
        $response->assertForbidden();
    }

    public function test_admin_peut_approuver()
    {
        $pret = Pret::create([
            'reference' => 'TEST-002',
            'membre_id' => $this->membre->id,
            'produit_id' => $this->produit->id,
            'agent_id' => $this->agent->id,
            'montant_demande' => 10000,
            'duree_mois' => 3,
            'taux_interet' => 10,
            'statut' => 'en_attente',
        ]);

        $response = $this->actingAs($this->admin)->patch("/prets/{$pret->id}/approuver", [
            'montant_approuve' => 10000
        ]);
        
        $response->assertRedirect();
        $this->assertEquals('approuve', $pret->fresh()->statut);
    }
}
