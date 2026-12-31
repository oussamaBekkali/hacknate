<?php
namespace Database\Seeders;
use App\Models\{Offer, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $pw = Hash::make('password'); // demo only, change before real use
        User::updateOrCreate(['email' => 'admin@stagelink.ma'],
            ['name' => 'Admin', 'password' => $pw, 'role' => 'admin']);
        User::updateOrCreate(['email' => 'etudiant@stagelink.ma'],
            ['name' => 'Oussama Bekkali', 'password' => $pw, 'role' => 'student',
             'formation' => 'Développement mobile DMB101', 'skills' => 'Laravel, PHP, JavaScript', 'city' => 'Tanger']);
        $company = User::updateOrCreate(['email' => 'entreprise@stagelink.ma'],
            ['name' => 'Recrutement', 'password' => $pw, 'role' => 'company',
             'company_name' => 'TechNord', 'city' => 'Tanger']);
        $offers = [
            ['Développeur Laravel', 'Développement web', 'Tanger', '2 mois', 'PHP, Laravel, MySQL'],
            ['Développeur mobile React Native', 'Développement mobile', 'Tanger', '3 mois', 'React Native, JavaScript'],
            ['Designer UI/UX', 'Design', 'Casablanca', '2 mois', 'Figma, UI, UX'],
            ['Développeur frontend', 'Développement web', 'Rabat', '2 mois', 'HTML, CSS, JavaScript'],
            ['Assistant marketing digital', 'Marketing', 'Tanger', '1 mois', 'SEO, réseaux sociaux'],
            ['Développeur Android Kotlin', 'Développement mobile', 'Agadir', '3 mois', 'Kotlin, Android'],
            ['Intégrateur WordPress', 'Développement web', 'Tétouan', '2 mois', 'WordPress, PHP'],
            ['Data analyst junior', 'Data', 'Casablanca', '2 mois', 'SQL, Excel, Python'],
        ];
        foreach ($offers as $i => [$title, $domain, $city, $duration, $skills]) {
            Offer::updateOrCreate(['title' => $title], [
                'company_id' => $company->id, 'domain' => $domain, 'city' => $city,
                'duration' => $duration, 'skills_required' => $skills, 'status' => 'open',
                'description' => "Stage $title chez TechNord à $city. Missions encadrées, projet réel, attestation de stage.",
                'deadline' => now()->addDays(10 + $i * 5)->toDateString(),
            ]);
        }
    }
}
