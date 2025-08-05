<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Perum;
use App\Models\UnitPerum;
use App\Models\Agen;
use App\Models\Reservasi;
use App\Models\Booking;
use App\Services\ReservationService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;

class HousingController extends Controller
{
    /**
     * The reservation service instance.
     *
     * @var \App\Services\ReservationService
     */
    protected $reservationService;

    /**
     * Create a new controller instance.
     *
     * @param \App\Services\ReservationService $reservationService
     */
    public function __construct(ReservationService $reservationService)
    {
        $this->reservationService = $reservationService;
    }
    /**
     * Display the main housing page.
     */
    public function index()
    {
        $perums = Perum::with(['units' => function ($query) {
            $query->available()->take(3);
        }])->take(6)->get();

        $agents = Agen::take(8)->get();

        $stats = [
            'total_complexes' => Perum::count(),
            'available_units' => UnitPerum::available()->count(),
            'total_agents' => Agen::count(),
            'active_reservations' => Reservasi::active()->count(),
        ];

        return Inertia::render('welcome', [
            'perums' => $perums,
            'agents' => $agents,
            'stats' => $stats
        ]);
    }

    /**
     * Display a specific housing complex.
     */
    public function show($id)
    {
        $perum = Perum::with(['units' => function ($query) {
            $query->where('status_unit', 'tersedia')->with('blok');
        }])->findOrFail($id);
        $agents = Agen::all();

        return Inertia::render('housing/show', [
            'perum' => $perum,
            'agents' => $agents
        ]);
    }

    /**
     * Store a new reservation or handle time slot requests.
     */
    public function store(Request $request)
    {
        // Handle time slot availability request
        if ($request->has('date') && $request->has('unit_id') && $request->has('agent_id') && !$request->has('client_name')) {
            $request->validate([
                'date' => 'required|date',
                'unit_id' => 'required|exists:unit_perums,id_unit',
                'agent_id' => 'required|exists:agens,id_agen'
            ]);

            $date = Carbon::parse($request->date);
            $unitId = $request->unit_id;
            $agentId = $request->agent_id;

            $slots = $this->reservationService->getAvailableTimeSlots($date, $unitId, $agentId);

            return response()->json(['slots' => $slots]);
        }

        // Handle reservation creation
        $request->validate([
            'unit_id' => 'required|exists:unit_perums,id_unit',
            'agent_id' => 'required|exists:agens,id_agen',
            'client_name' => 'required|string|max:255',
            'client_email' => 'required|email',
            'client_phone' => 'required|string|max:20',
            'reservation_date' => 'required|date|after_or_equal:today',
            'reservation_time' => 'required|string',
        ]);

        // Verify the time slot is still available
        if (!$this->reservationService->isTimeSlotAvailable(
            Carbon::parse($request->reservation_date),
            $request->reservation_time,
            $request->unit_id,
            $request->agent_id
        )) {
            return back()->withErrors(['reservation_time' => 'Selected time slot is no longer available.']);
        }

        // Create or find client
        $client = \App\Models\Klien::firstOrCreate(
            ['email' => $request->client_email],
            [
                'nama_klien' => $request->client_name,
                'username' => $request->client_email,
                'password' => bcrypt('temporary123'),
                'no_hp' => $request->client_phone,
                'alamat' => 'Not provided',
            ]
        );

        // Create reservation
        $reservation = Reservasi::create([
            'id_agen' => $request->agent_id,
            'id_unit' => $request->unit_id,
            'id_klien' => $client->id_klien,
            'tgl_buat' => now(),
            'tgl_reservasi' => $request->reservation_date,
            'jam_reservasi' => $request->reservation_time,
            'status_reservasi' => 'pending',
            'keterangan_r' => 'Reservation created from public website',
        ]);

        return redirect()->back()->with('success', 'Reservation created successfully! You will be contacted by our agent soon.');
    }


}