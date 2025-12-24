<?php

namespace App\Http\Controllers;

use App\Models\PC;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PCController extends Controller
{
    public function index()
    {
        $pcs = PC::orderBy('name')->get();
        return response()->json($pcs);
    }

    public function show($id)
    {
        $pc = PC::findOrFail($id);
        return response()->json($pc);
    }

    public function getLastUpdateTime()
    {
        $lastUpdate = Cache::get('pcs_last_update', 0);
        return response()->json(['last_update' => $lastUpdate]);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:free,pending,taken',
        ]);

        $pc = PC::findOrFail($id);
        $pc->update(['status' => $request->status]);
        
        // Update timestamp when PC status changes
        Cache::put('pcs_last_update', time(), 86400); // 24 hours

        return response()->json($pc);
    }
}
