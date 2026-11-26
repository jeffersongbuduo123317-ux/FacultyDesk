<?php

namespace App\Http\Controllers;

use App\Models\AttendanceHoliday;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HolidayController extends Controller
{
    /**
     * Display all holidays.
     */
    public function index(Request $request)
    {
        $holidays = AttendanceHoliday::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('holiday_name', 'like', '%' . $request->search . '%');
            })
            ->orderBy('holiday_date', 'desc')
            ->paginate(10)
            ->withQueryString();

        $totalHolidays = AttendanceHoliday::count();

        $upcomingHolidays = AttendanceHoliday::whereDate(
            'holiday_date',
            '>=',
            today()
        )->count();

        return view('holidays.index', compact(
            'holidays',
            'totalHolidays',
            'upcomingHolidays'
        ));
    }

    /**
     * Show the form for creating a holiday.
     */
    public function create()
    {
        return view('holidays.create');
    }

    /**
     * Store a new holiday.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'holiday_name' => ['required', 'string', 'max:255'],
            'holiday_date' => [
                'required',
                'date',
                'unique:attendance_holidays,holiday_date'
            ],
            'description' => ['nullable', 'string'],
        ]);

        AttendanceHoliday::create($validated);

        return redirect()
            ->route('holidays.index')
            ->with('success', 'Holiday added successfully.');
    }

    /**
     * Show the form for editing a holiday.
     */
    public function edit(AttendanceHoliday $holiday)
    {
        return view('holidays.edit', compact('holiday'));
    }

    /**
     * Update an existing holiday.
     */
    public function update(Request $request, AttendanceHoliday $holiday)
    {
        $validated = $request->validate([
            'holiday_name' => ['required', 'string', 'max:255'],
            'holiday_date' => [
                'required',
                'date',
                Rule::unique('attendance_holidays', 'holiday_date')
                    ->ignore($holiday->id),
            ],
            'description' => ['nullable', 'string'],
        ]);

        $holiday->update($validated);

        return redirect()
            ->route('holidays.index')
            ->with('success', 'Holiday updated successfully.');
    }

    /**
     * Delete a holiday.
     */
    public function destroy(AttendanceHoliday $holiday)
    {
        $holiday->delete();

        return redirect()
            ->route('holidays.index')
            ->with('success', 'Holiday deleted successfully.');
    }
}
