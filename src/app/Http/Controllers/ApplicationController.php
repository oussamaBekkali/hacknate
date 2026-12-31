<?php
namespace App\Http\Controllers;
use App\Models\Application;
use App\Models\Offer;
use Illuminate\Http\Request;
class ApplicationController extends Controller
{
    public function store(Request $r, Offer $offer)
    {
        abort_unless(auth()->user()->role === 'student', 403);
        abort_unless($offer->isOpen(), 422, 'Offre fermée ou deadline passée.');
        // unique(offer_id, student_id) in DB is the real guard; firstOrCreate keeps it friendly
        $app = Application::firstOrCreate(
            ['offer_id' => $offer->id, 'student_id' => auth()->id()],
            ['message' => $r->validate(['message' => 'nullable|string'])['message'] ?? null]
        );
        return back()->with('ok', $app->wasRecentlyCreated ? 'Candidature envoyée.' : 'Déjà postulé à cette offre.');
    }
    public function dashboard()
    {
        $u = auth()->user();
        if ($u->role === 'company') {
            return view('dashboard', ['offers' => $u->offers()->with('applications.student')->latest()->get()]);
        }
        return view('dashboard', ['applications' => $u->applications()->with('offer.company')
            ->get()->sortBy(fn ($a) => $a->offer->deadline)]);
    }
    public function updateStatus(Request $r, Application $application)
    {
        abort_unless($application->offer->company_id === auth()->id(), 403);
        $application->update($r->validate(['status' => 'required|in:' . implode(',', Application::STATUSES)]));
        return back()->with('ok', 'Statut mis à jour.');
    }
}
