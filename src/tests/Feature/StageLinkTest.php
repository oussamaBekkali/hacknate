<?php
namespace Tests\Feature;
use App\Models\{Application, Offer, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class StageLinkTest extends TestCase
{
    use RefreshDatabase;
    private function company(): User { return User::factory()->create(['role' => 'company']); }
    private function student(): User { return User::factory()->create(['role' => 'student']); }
    private function offer(User $c, array $a = []): Offer
    {
        return Offer::create(array_merge([
            'company_id' => $c->id, 'title' => 'Stage dev', 'description' => 'x',
            'domain' => 'Dev', 'city' => 'Tanger', 'duration' => '2 mois',
            'deadline' => now()->addMonth()->toDateString(), 'status' => 'open',
        ], $a));
    }
    public function test_student_applies_once_only(): void
    {
        $s = $this->student(); $o = $this->offer($this->company());
        $this->actingAs($s)->post(route('apply', $o))->assertRedirect();
        $this->actingAs($s)->post(route('apply', $o))->assertRedirect();
        $this->assertSame(1, Application::count());
    }
    public function test_company_cannot_apply_and_closed_offer_rejects(): void
    {
        $c = $this->company();
        $this->actingAs($c)->post(route('apply', $this->offer($c)))->assertForbidden();
        $closed = $this->offer($c, ['status' => 'closed']);
        $this->actingAs($this->student())->post(route('apply', $closed))->assertStatus(422);
    }
    public function test_only_owner_edits_offer_and_changes_status(): void
    {
        $owner = $this->company(); $other = $this->company(); $s = $this->student();
        $o = $this->offer($owner);
        $this->actingAs($other)->get(route('offers.edit', $o))->assertForbidden();
        $this->actingAs($s)->post(route('apply', $o));
        $app = Application::first();
        $this->actingAs($other)->patch(route('applications.status', $app), ['status' => 'seen'])->assertForbidden();
        $this->actingAs($owner)->patch(route('applications.status', $app), ['status' => 'interview'])->assertRedirect();
        $this->assertSame('interview', $app->fresh()->status);
    }
    public function test_offers_filter_by_city(): void
    {
        $c = $this->company();
        $this->offer($c, ['title' => 'Offre Tanger']);
        $this->offer($c, ['title' => 'Offre Rabat', 'city' => 'Rabat']);
        $this->get('/?city=Rabat')->assertSee('Offre Rabat')->assertDontSee('Offre Tanger');
    }
}
