<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Facility;
use App\Models\Booking;
use App\Models\User;

class AdminController extends Controller 
{
    public function dashboard() 
    {
        $roomCount = Room::count();
        $facilityCount = Facility::count();
        $bookingCount = Booking::count();
        $userCount = User::where('usertype', 'user')->count();

        $recentUsers = User::latest()->take(8)->get();

        // ডেটাবেজ থেকে রিয়েল মান্থলি বুকিং কাউন্ট বের করা (জানুয়ারি থেকে ডিসেম্বর)
        $monthlyBookings = Booking::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->pluck('count', 'month')
            ->toArray();

        $chartData = [];
        for ($i = 1; $i <= 12; $i++) {
            $chartData[] = $monthlyBookings[$i] ?? 0;
        }

        return view('admin.dashboard', compact(
            'roomCount', 
            'facilityCount', 
            'bookingCount', 
            'userCount', 
            'recentUsers',
            'chartData'
        ));
    }
}