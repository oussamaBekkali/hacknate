<?php
namespace App\Http\Controllers;
use App\Models\Offer;
use Illuminate\Http\Request;
class OfferController extends Controller
{
    public function index(Request $r)
    {
        $offers = Offer::with('company')->withCount('applications')
            ->when($r->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('title','like',"%$v%")->orWhere('description','like',"%$v%")))
            ->when($r->domain, fn ($q, $v) => $q->where('domain', $v))
            ->when($r->city, fn ($q, $v) => $q->where('city', $v))
            ->latest()->get();
        return view('offers.index', [
            'offers' => $offers,
            'domains' => Offer::distinct()->pluck('domain'),
            'cities' => Offer::distinct()->pluck('city'),
        ]);
    }
    public function show(Offer $offer)
    {
        $applied = auth()->check() && $offer->applications()->where('student_id', auth()->id())->exists();
        return view('offers.show', compact('offer', 'applied'));
    }
    public function create() { $this->companyOnly(); return view('offers.form', ['offer' => new Offer]); }
    public function store(Request $r)
    {
        $this->companyOnly();
        auth()->user()->offers()->create($this->validated($r));
        return redirect()->route('dashboard')->with('ok', 'Offre publiée.');
    }
    public function edit(Offer $offer) { $this->own($offer); return view('offers.form', compact('offer')); }
    public function update(Request $r, Offer $offer)
    {
        $this->own($offer); $offer->update($this->validated($r));
        return redirect()->route('dashboard')->with('ok', 'Offre mise à jour.');
    }
    public function destroy(Offer $offer)
    {
        $this->own($offer); $offer->delete();
        return redirect()->route('dashboard')->with('ok', 'Offre supprimée.');
    }
    private function validated(Request $r): array
    {
        return $r->validate([
            'title' => 'required|string|max:255', 'description' => 'required|string',
            'domain' => 'required|string', 'city' => 'required|string',
            'duration' => 'required|string', 'skills_required' => 'nullable|string',
            'deadline' => 'required|date', 'status' => 'required|in:open,closed',
        ]);
    }
    private function companyOnly(): void { abort_unless(auth()->user()->role === 'company', 403); }
    private function own(Offer $offer): void { abort_unless($offer->company_id === auth()->id(), 403); }
}
