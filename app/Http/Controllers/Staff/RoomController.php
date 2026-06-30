<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Room;

class RoomController extends Controller
{
    /**
     * Daftar kamar (read-only) untuk Front Office, memakai layout staff.
     */
    public function index()
    {
        $rooms = Room::orderBy('room_number')->paginate(20);

        return view('staff.rooms.index', compact('rooms'));
    }
}
