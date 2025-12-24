<?php

namespace App\Http\Controllers;

use App\Models\PC;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class ReservationController extends Controller
{
    public function store(Request $request)
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return response()->json(['error' => 'You must be logged in to make a reservation'], 401);
        }

        $request->validate([
            'pc_id' => 'nullable|exists:pcs,id',
            'quantity' => 'integer|min:1',
            'start_time' => 'required|date|after:now',
            'hours' => 'required|integer|min:0|max:12',
            'minutes' => 'nullable|integer|min:0|max:59',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'reservation_phone' => 'required|string',
        ]);

        // Sanitize inputs to prevent XSS attacks
        $firstName = strip_tags(trim($request->first_name));
        $lastName = strip_tags(trim($request->last_name));

        // Normalize phone number - handle both formats
        $phone = $request->reservation_phone;
        // Remove spaces and +964 prefix if present
        $phone = preg_replace('/\s+/', '', $phone);
        $phone = preg_replace('/^\+964/', '', $phone);
        
        // Now validate the normalized format (should be 7XXXXXXXXX - 10 digits starting with 7)
        if (!preg_match('/^7[0-9]{9}$/', $phone)) {
            return response()->json([
                'errors' => ['reservation_phone' => ['Please enter a valid Iraqi mobile number (10 digits starting with 7)']]
            ], 422);
        }

        $quantity = $request->input('quantity', 1);
        $startTime = Carbon::parse($request->start_time);
        
        $hours = $request->input('hours', 0);
        $minutes = $request->input('minutes', 0);
        
        if ($hours == 0 && $minutes == 0) {
             return response()->json(['error' => 'Duration must be at least 1 minute'], 422);
        }

        // Calculate total duration in hours (float)
        $totalDurationHours = $hours + ($minutes / 60);

        $endTime = $startTime->copy()->addHours($hours)->addMinutes($minutes);

        $pcsToReserve = [];

        if ($request->pc_id) {
            // Specific PC reservation
            $pc = PC::findOrFail($request->pc_id);

            // Strict Status Check
            if ($pc->status !== 'free') {
                 return response()->json(['error' => 'The selected PC is currently ' . $pc->status . ' (Manual Override/Static). Cannot reserve.'], 400);
            }
            
            // Check availability for this specific PC
            $isOverlapping = Reservation::where('pc_id', $pc->id)
                ->where('status', '!=', 'denied')
                ->where('status', '!=', 'cancelled')
                ->where(function ($query) use ($startTime, $endTime) {
                    $query->whereBetween('start_time', [$startTime, $endTime])
                        ->orWhereBetween('end_time', [$startTime, $endTime])
                        ->orWhere(function ($q) use ($startTime, $endTime) {
                            $q->where('start_time', '<=', $startTime)
                              ->where('end_time', '>=', $endTime);
                        });
                })
                ->exists();

            if ($isOverlapping) {
                return response()->json(['error' => 'The selected PC is already reserved for this time slot'], 400);
            }
            
            $pcsToReserve[] = $pc;
        } else {
            // Group reservation - Find available PCs
            $allPcs = PC::orderBy('name')->get();
            $availablePcs = [];

            foreach ($allPcs as $pc) {
                // Strict Status Check for group reservation
                if ($pc->status !== 'free') {
                    continue;
                }

                $isOverlapping = Reservation::where('pc_id', $pc->id)
                    ->where('status', '!=', 'denied')
                    ->where('status', '!=', 'cancelled')
                    ->where(function ($query) use ($startTime, $endTime) {
                        $query->whereBetween('start_time', [$startTime, $endTime])
                            ->orWhereBetween('end_time', [$startTime, $endTime])
                            ->orWhere(function ($q) use ($startTime, $endTime) {
                                $q->where('start_time', '<=', $startTime)
                                  ->where('end_time', '>=', $endTime);
                            });
                    })
                    ->exists();
                
                if (!$isOverlapping) {
                    $availablePcs[] = $pc;
                }
            }

            if (count($availablePcs) < $quantity) {
                 return response()->json(['error' => 'Not enough PCs available for this time slot. Available: ' . count($availablePcs)], 400);
            }

            // Take the first N available PCs
            $pcsToReserve = array_slice($availablePcs, 0, $quantity);
        }

        $createdReservations = [];
        $groupId = \Illuminate\Support\Str::uuid(); // Generate a unique group ID for this batch
        
        foreach ($pcsToReserve as $pc) {
            $reservation = Reservation::create([
                'user_id' => Auth::id(),
                'pc_id' => $pc->id,
                'group_id' => $groupId,
                'start_time' => $startTime,
                'end_time' => $endTime,
                'hours' => $hours, // specific hours
                'minutes' => $minutes, // specific minutes
                'reservation_name' => $firstName . ' ' . $lastName,
                'reservation_phone' => $phone, // Use normalized phone
                'status' => 'pending',
            ]);
            
            $pc->update(['status' => 'pending']);
            
            $createdReservations[] = $reservation;
        }

        // Update timestamp for real-time updates
        Cache::put('pcs_last_update', time(), 86400);

        return response()->json([
            'message' => 'You have successfully reserved ' . count($createdReservations) . ' PC(s). Please expect a call from the Game Center soon to confirm your order.',
            'count' => count($createdReservations)
        ], 201);
    }

    public function approve($id)
    {
        $reservation = Reservation::findOrFail($id);
        
        // Approve all in the group if group_id exists
        if ($reservation->group_id) {
            $groupReservations = Reservation::where('group_id', $reservation->group_id)->get();
            foreach ($groupReservations as $res) {
                 $res->update(['status' => 'approved']);
                 $res->pc->update(['status' => 'taken']);
            }
        } else {
            $reservation->update(['status' => 'approved']);
            $reservation->pc->update(['status' => 'taken']);
        }
        
        // Update timestamp
        Cache::put('pcs_last_update', time(), 86400);

        return response()->json([
            'message' => 'Reservation(s) approved successfully',
        ]);
    }

    public function deny($id)
    {
        $reservation = Reservation::findOrFail($id);
        
         // Deny all in the group if group_id exists
        if ($reservation->group_id) {
            $groupReservations = Reservation::where('group_id', $reservation->group_id)->get();
            foreach ($groupReservations as $res) {
                 $res->update(['status' => 'denied']);
                 $res->pc->update(['status' => 'free']);
            }
        } else {
            $reservation->update(['status' => 'denied']);
            $reservation->pc->update(['status' => 'free']);
        }

        // Update timestamp
        Cache::put('pcs_last_update', time(), 86400);

        return response()->json([
            'message' => 'Reservation(s) denied',
        ]);
    }

    public function cancel($id)
    {
        $reservation = Reservation::findOrFail($id);
        
        // Cancel all in the group if group_id exists
        if ($reservation->group_id) {
            $groupReservations = Reservation::where('group_id', $reservation->group_id)->get();
            foreach ($groupReservations as $res) {
                $res->update(['status' => 'cancelled']);
                $res->pc->update(['status' => 'free']);
            }
        } else {
            $reservation->update(['status' => 'cancelled']);
            $reservation->pc->update(['status' => 'free']);
        }

        // Update timestamp
        Cache::put('pcs_last_update', time(), 86400);

        return response()->json([
            'message' => 'Reservation(s) cancelled and PCs freed',
        ]);
    }
}
