<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegistrationRequest;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Veřejný katalog a registrace návštěvníků. */
class PublicEventController extends Controller
{
    public function index(Request $request)
    {
        // Neplatné hodnoty filtru se jednoduše ignorují
        $month = $request->string('month')->toString();
        $month = preg_match('/^(\d{4})-(0[1-9]|1[0-2])$/', $month, $m) ? $month : '';
        $location = $request->string('location')->toString();

        $events = Event::visible()
            ->withCount('registrations')
            ->when($month, fn ($q) => $q->whereYear('starts_at', $m[1])->whereMonth('starts_at', $m[2]))
            ->when($location !== '', fn ($q) => $q->where('location', $location))
            ->orderBy('starts_at')
            ->paginate(9)
            ->withQueryString();

        $locations = Event::visible()->distinct()->orderBy('location')->pluck('location');

        return view('public.index', compact('events', 'locations', 'month', 'location'));
    }

    public function show(Event $event)
    {
        abort_unless($event->isVisible(), 404);

        return view('public.show', compact('event'));
    }

    public function register(RegistrationRequest $request, Event $event)
    {
        // Transakce se zámkem, aby dva lidé nezabrali poslední místo současně
        DB::transaction(function () use ($request, $event) {
            $locked = Event::lockForUpdate()->findOrFail($event->id);

            if ($locked->remaining() === 0) {
                throw ValidationException::withMessages(['capacity' => 'Kapacita akce je naplněna.']);
            }

            $locked->registrations()->create($request->validated() + ['registered_at' => now()]);
        });

        return redirect()->route('public.show', $event)->with('status', 'Registrace proběhla úspěšně.');
    }
}
