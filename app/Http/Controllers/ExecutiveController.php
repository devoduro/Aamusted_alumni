<?php

namespace App\Http\Controllers;

use App\Models\Executive;
use Illuminate\Http\Request;

class ExecutiveController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $all = collect(config('executives.executives'))->map(function ($e) {
            $local = preg_replace('/\D/', '', (string) $e['phone']);
            $e['tel'] = '+233' . substr($local, 1);
            $e['wa'] = '233' . substr($local, 1);
            $e['display'] = '0' . substr($local, 1, 2) . ' ' . substr($local, 3, 3) . ' ' . substr($local, 6);
            $e['photo_url'] = ! empty($e['photo']) && file_exists(public_path('images/executives/' . $e['photo']))
                ? asset('images/executives/' . $e['photo'])
                : null;
            $parts = preg_split('/\s+/', trim(preg_replace('/^(Engr\.|Prof\.|Dr\.|Mr\.|Mrs\.|Miss|Ms\.)\s*/i', '', preg_replace('/^(Engr\.\s*)?(Prof\.\s*)?/i', '', $e['name']))));
            $e['initials'] = strtoupper(substr($parts[0] ?? '', 0, 1) . substr(end($parts) ?: '', 0, 1));
            return $e;
        });

        return view('executives.index', [
            'term' => config('executives.term'),
            'president' => $all->firstWhere('tier', 'president'),
            'officers' => $all->where('tier', 'officer')->values(),
            'coopted' => $all->where('tier', 'coopted')->values(),
            'total' => $all->count(),
        ]);
    }

    /**
     * Display leadership/executives in dashboard
     */
    public function leadership()
    {
        $executives = Executive::active()->ordered()->get();
        return view('dashboard.leadership', compact('executives'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Executive $executive)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Executive $executive)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Executive $executive)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Executive $executive)
    {
        //
    }
}
