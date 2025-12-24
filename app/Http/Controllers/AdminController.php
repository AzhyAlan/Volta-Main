<?php

namespace App\Http\Controllers;

use App\Models\PC;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!Auth::user()->isAdmin()) {
                abort(403, 'Unauthorized access');
            }
            return $next($request);
        });
    }

    public function dashboard()
    {
        $pcs = PC::orderBy('name')->get()->map(function ($pc) {
            $now = now();
            
            // Current Reservation (Approved and active now)
            $pc->current_reservation = $pc->reservations()
                ->where('status', 'approved')
                ->where('start_time', '<=', $now)
                ->where('end_time', '>', $now)
                ->first();
                
            // Next Reservation (Upcoming)
            $pc->next_reservation = $pc->reservations()
                ->whereIn('status', ['approved', 'pending'])
                ->where('start_time', '>', $now)
                ->orderBy('start_time', 'asc')
                ->first();
                
            return $pc;
        });

        $now = now();
        
        // Active Reservations: currently running (approved) + pending + upcoming approved
        $activeReservationsRaw = Reservation::with(['user', 'pc'])
            ->where(function ($query) use ($now) {
                // Currently running approved
                $query->where(function ($q) use ($now) {
                    $q->where('status', 'approved')
                      ->where('start_time', '<=', $now)
                      ->where('end_time', '>', $now);
                })
                // Or pending (any time)
                ->orWhere('status', 'pending')
                // Or approved but not started yet
                ->orWhere(function ($q) use ($now) {
                    $q->where('status', 'approved')
                      ->where('start_time', '>', $now);
                });
            })
            ->orderBy('start_time', 'asc')
            ->get();
        
        $activeReservations = $activeReservationsRaw->groupBy(function ($item) {
            return $item->group_id ?? 'single_' . $item->id;
        });

        // Recent Reservations: past/finished reservations only (ended or denied/cancelled)
        $allReservations = Reservation::with(['user', 'pc'])
            ->where(function ($query) use ($now) {
                // Finished approved (end_time passed)
                $query->where(function ($q) use ($now) {
                    $q->where('status', 'approved')
                      ->where('end_time', '<=', $now);
                })
                // Or denied/cancelled
                ->orWhereIn('status', ['denied', 'cancelled']);
            })
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get();
        
        // Group by group_id if present, otherwise use id (key will be group_id)
        $reservations = $allReservations->groupBy(function ($item) {
             return $item->group_id ?? 'single_' . $item->id;
        });

        return view('admin.dashboard', compact('pcs', 'reservations', 'activeReservations'));
    }

    public function updatePC(Request $request, $id)
    {
        $request->validate([
            'name' => 'sometimes|required|string',
            'status' => 'sometimes|required|in:free,pending,taken',
            'specifications' => 'sometimes|nullable|string',
        ]);

        $pc = PC::findOrFail($id);
        $pc->update($request->only(['name', 'status', 'specifications']));
        
        // Update timestamp when admin changes PC data
        Cache::put('pcs_last_update', time(), 86400); // 24 hours

        return response()->json($pc);
    }

    public function createPC(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:pcs,name',
            'status' => 'sometimes|in:free,pending,taken',
            'specifications' => 'sometimes|nullable|string',
        ]);

        $pc = PC::create([
            'name' => $request->name,
            'status' => $request->status ?? 'free',
            'specifications' => $request->specifications,
        ]);
        
        // Update timestamp when admin creates new PC
        Cache::put('pcs_last_update', time(), 86400); // 24 hours

        return response()->json($pc);
    }

    public function deletePC($id)
    {
        $pc = PC::findOrFail($id);
        $pc->delete();
        
        // Update timestamp when admin deletes PC
        Cache::put('pcs_last_update', time(), 86400); // 24 hours

        return response()->json(['message' => 'PC deleted successfully']);
    }
}
