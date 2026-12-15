<?php
namespace App\Http\Controllers;

use App\Models\{Application, Building, Registrant, Stall, User};
use App\Notifications\MarketSystemNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB};
use Illuminate\Validation\ValidationException;

class LandingController extends Controller
{
    public function index()
    {
        $buildings = Building::where('is_active', true)
            ->with(['stalls' => fn ($query) => $query->with([
                'building',
                'owner',
                'leases',
                'occupants',
                'applications' => fn ($applications) => $applications->whereIn('status', ['pending', 'under_review']),
            ])->orderBy('display_order')->orderBy('stall_number')])
            ->orderBy('code')->get();
        $stalls = $buildings->flatMap->stalls;
        $selectedBuilding = request('building');
        if ($selectedBuilding && !$buildings->contains('code', $selectedBuilding)) {
            $selectedBuilding = $buildings->first()?->code;
        }

        return view('landing', [
            'buildings' => $buildings,
            'selectedBuilding' => $selectedBuilding,
            'contactSettings' => DB::table('market_contact_settings')->where('id', 1)->first(),
            'stats' => Stall::availabilityStatistics($stalls) + [
                'buildings' => Building::where('is_active', true)->count(),
                'pending' => Application::where('status', 'pending')->count(),
            ],
        ]);
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate(array_merge(RegistrantController::rules(), [
            'birthdate' => 'required|date|before_or_equal:' . now()->subYears(18)->toDateString(),
            'email' => 'required|email|unique:users,email',
            'username' => 'required|string|min:3|max:40|alpha_dash|unique:users,username',
            'password' => 'required|min:8|confirmed',
        ]), ['birthdate.before_or_equal' => 'You must be at least 18 years old to register.']);

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'], 'email' => $data['email'], 'username' => $data['username'],
                'password' => $data['password'], 'role' => 'user',
            ]);
            Registrant::create([
                'user_id' => $user->id, 'name' => $data['name'], 'status' => $data['status'],
                'citizenship' => $data['citizenship'], 'birthdate' => $data['birthdate'],
                'address' => $data['address'], 'contact_number' => $data['contact_number'],
            ]);
            DB::table('activity_logs')->insert([
                'user_id' => $user->id,
                'action' => 'registrant.registered',
                'subject_type' => Registrant::class,
                'subject_id' => $user->registrant->id,
                'details' => json_encode(['control_number' => $user->registrant->control_number]),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            return $user;
        });

        $user->notify(new MarketSystemNotification(
            'Registration successful',
            'Your applicant control number is ' . $user->registrant->control_number . '.',
            route('dashboard'),
        ));
        Auth::login($user);
        return redirect()->route('dashboard')
            ->with('success', 'Registration complete! Your control number is ' . $user->registrant->control_number);
    }

    public function contact(Request $request)
    {
        if ($request->filled('website')) {
            throw ValidationException::withMessages([
                'contact' => 'The inquiry could not be submitted. Please try again.',
            ]);
        }

        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:5000'],
        ]);
        $data = array_map(fn (string $value) => strip_tags(trim($value)), $data);
        DB::table('contact_inquiries')->insert($data + [
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with(
            'success',
            'Your inquiry has been recorded for market office review. Email notification delivery is not configured; please use the contact details listed here for urgent matters.',
        );
    }
}
