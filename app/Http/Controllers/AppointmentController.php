<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index()
    {
        return view('calendar');
    }

    // Ambil data untuk FullCalendar
    public function getEvents()
    {
        $appointments = Appointment::all()->map(function ($item) {
            return [
                'id' => $item->id, // Pastikan ID terkirim
                'title' => $item->title,
                'start' => $item->start,
                'end' => $item->end,
                'allDay' => false, // Memaksa agar bisa di-resize secara presisi
            ];
        });
        return response()->json($appointments);
    }

    // Simpan appointment baru
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'start' => 'required',
            'end' => 'required',
        ]);

        $appointment = Appointment::create($request->all());
        return response()->json($appointment);
    }

    // Update (Drag & Drop)
    public function update(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);

        // Update data berdasarkan apa yang dikirim dari AJAX (title, start, atau end)
        $appointment->update([
            'title' => $request->title,
            'start' => \Carbon\Carbon::parse($request->start)->format('Y-m-d H:i:s'),
            'end'   => \Carbon\Carbon::parse($request->end)->format('Y-m-d H:i:s'),
        ]);

        return response()->json($appointment);
    }

    // Hapus
    public function destroy($id)
    {
        Appointment::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
