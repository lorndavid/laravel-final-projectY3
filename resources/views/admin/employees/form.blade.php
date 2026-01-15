<x-admin-layout :title="$employee->exists ? 'Edit Employee' : 'Create Employee'">
  <div class="mb-4">
    <h1 class="text-2xl font-semibold">{{ $employee->exists ? 'Edit Employee' : 'Create Employee' }}</h1>
    <p class="text-sm text-slate-500">Employee: name, position, phone, email, start date. </p>
  </div>

  <form method="POST"
        action="{{ $employee->exists ? route('admin.employees.update',$employee) : route('admin.employees.store') }}"
        class="rounded-2xl bg-white border p-5 max-w-3xl">
    @csrf
    @if($employee->exists) @method('PUT') @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div class="md:col-span-2">
        <label class="text-sm text-slate-600">Name</label>
        <input name="name" value="{{ old('name',$employee->name) }}"
               class="w-full rounded-xl border px-3 py-2" placeholder="Employee name" />
      </div>

      <div>
        <label class="text-sm text-slate-600">Position</label>
        <select name="position_id" class="w-full rounded-xl border px-3 py-2">
          @foreach($positions as $p)
            <option value="{{ $p->id }}" @selected(old('position_id',$employee->position_id)==$p->id)>
              {{ $p->name }}
            </option>
          @endforeach
        </select>
      </div>

      <div>
        <label class="text-sm text-slate-600">Start Date</label>
        <input type="date" name="start_date"
               value="{{ old('start_date',$employee->start_date) }}"
               class="w-full rounded-xl border px-3 py-2" />
      </div>

      <div>
        <label class="text-sm text-slate-600">Phone</label>
        <input name="phone" value="{{ old('phone',$employee->phone) }}"
               class="w-full rounded-xl border px-3 py-2" placeholder="e.g. 012345678" />
      </div>

      <div>
        <label class="text-sm text-slate-600">Email</label>
        <input name="email" value="{{ old('email',$employee->email) }}"
               class="w-full rounded-xl border px-3 py-2" placeholder="e.g. employee@gmail.com" />
      </div>
    </div>

    <div class="mt-5 flex gap-2">
      <button class="rounded-xl bg-slate-900 text-white px-5 py-2">Save</button>
      <a href="{{ route('admin.employees.index') }}" class="rounded-xl border px-5 py-2">Cancel</a>
    </div>
  </form>
</x-admin-layout>
