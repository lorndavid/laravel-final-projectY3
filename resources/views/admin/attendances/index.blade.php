<x-admin-layout :title="'Attendance'">
  <div class="flex items-end justify-between mb-4">
    <div>
      <h1 class="text-2xl font-semibold">Attendance</h1>
      <p class="text-sm text-slate-500">Status: Present / Late / Permission. :contentReference[oaicite:16]{index=16}</p>
    </div>

    <form class="flex items-center gap-2">
      <input type="date" name="date" value="{{ $date }}" class="rounded-xl border px-3 py-2 text-sm"/>
      <button class="rounded-xl border px-4 py-2 text-sm hover:bg-slate-50">Go</button>
    </form>
  </div>

  <div class="rounded-2xl bg-white border overflow-hidden">
    <table class="w-full text-sm">
      <thead class="text-slate-500 bg-slate-50">
        <tr>
          <th class="px-4 py-3 text-left">Employee</th>
          <th class="px-4 py-3 text-left">Position</th>
          <th class="px-4 py-3 text-left">Check-in</th>
          <th class="px-4 py-3 text-left">Check-out</th>
          <th class="px-4 py-3 text-left">Status</th>
          <th class="px-4 py-3 text-right">Save</th>
        </tr>
      </thead>
      <tbody>
        @foreach($employees as $e)
          @php $a = $attendanceMap[$e->id] ?? null; @endphp
          <tr class="border-t">
            <td class="px-4 py-3 font-medium">{{ $e->name }}</td>
            <td class="px-4 py-3">{{ $e->position->name ?? '-' }}</td>

            <td class="px-4 py-3">
              <form method="POST" action="{{ route('admin.attendances.store') }}" class="flex items-center gap-2 justify-end">
                @csrf
                <input type="hidden" name="employee_id" value="{{ $e->id }}">
                <input type="hidden" name="date" value="{{ $date }}">

                <input type="time" name="check_in" value="{{ $a->check_in ?? '' }}"
                       class="rounded-xl border px-2 py-1" />
            </td>

            <td class="px-4 py-3">
                <input type="time" name="check_out" value="{{ $a->check_out ?? '' }}"
                       class="rounded-xl border px-2 py-1" />
            </td>

            <td class="px-4 py-3">
                <select name="status" class="rounded-xl border px-2 py-1">
                  @foreach(['Present','Late','Permission'] as $st)
                    <option value="{{ $st }}" @selected(($a->status ?? 'Present') === $st)>{{ $st }}</option>
                  @endforeach
                </select>
            </td>

            <td class="px-4 py-3 text-right">
                <button class="rounded-xl bg-slate-900 text-white px-4 py-2 text-sm">Save</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</x-admin-layout>
