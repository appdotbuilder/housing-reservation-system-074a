<?php

namespace App\Services;

use App\Models\Reservasi;
use Carbon\Carbon;

class ReservationService
{
    /**
     * Check if a time slot is available.
     */
    public function isTimeSlotAvailable($date, $timeSlot, $unitId, $agentId): bool
    {
        // Check if the exact same slot is already booked for this unit
        $existingReservation = Reservasi::where('tgl_reservasi', $date->format('Y-m-d'))
            ->where('jam_reservasi', $timeSlot)
            ->where('id_unit', $unitId)
            ->where('status_reservasi', '!=', 'cancelled')
            ->exists();

        if ($existingReservation) {
            return false;
        }

        // Check global time slot conflict (same agent, same date, same time)
        $globalConflict = Reservasi::where('tgl_reservasi', $date->format('Y-m-d'))
            ->where('jam_reservasi', $timeSlot)
            ->where('id_agen', $agentId)
            ->where('status_reservasi', '!=', 'cancelled')
            ->exists();

        if ($globalConflict) {
            return false;
        }

        // Check 1.5-hour gap requirement for the same unit and date
        $timeSlotCarbon = Carbon::parse($date->format('Y-m-d') . ' ' . $timeSlot);
        $gapStart = $timeSlotCarbon->copy()->subMinutes(90);
        $gapEnd = $timeSlotCarbon->copy()->addMinutes(90);

        $conflictingReservations = Reservasi::where('tgl_reservasi', $date->format('Y-m-d'))
            ->where('id_unit', $unitId)
            ->where('status_reservasi', '!=', 'cancelled')
            ->get();

        foreach ($conflictingReservations as $reservation) {
            $reservationTime = Carbon::parse($date->format('Y-m-d') . ' ' . $reservation->jam_reservasi);
            
            if ($reservationTime->between($gapStart, $gapEnd) && !$reservationTime->eq($timeSlotCarbon)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Generate available time slots for a date.
     */
    public function getAvailableTimeSlots($date, $unitId, $agentId): array
    {
        // Check if date is not in the past
        if ($date->isPast()) {
            return [];
        }

        // Generate time slots from 09:00 to 17:00 with 15-minute intervals
        $slots = [];
        $startTime = Carbon::parse($date->format('Y-m-d') . ' 09:00:00');
        $endTime = Carbon::parse($date->format('Y-m-d') . ' 17:00:00');

        while ($startTime->lte($endTime)) {
            $timeSlot = $startTime->format('H:i');
            
            // Check if this time slot is available
            if ($this->isTimeSlotAvailable($date, $timeSlot, $unitId, $agentId)) {
                $slots[] = $timeSlot;
            }
            
            $startTime->addMinutes(15);
        }

        return $slots;
    }
}