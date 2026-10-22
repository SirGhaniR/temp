@extends('admin.layout')

@section('title', 'Edit Semester')

@section('content')
  <div class="flex items-center justify-between">
    <div>
      <p class="text-xs uppercase tracking-widest text-muted">{{ $semester->grade->title }}</p>
      <h1 class="mt-1 text-2xl font-semibold text-white">Edit Semester</h1>
    </div>
    <a class="text-xs text-muted hover:text-white" href="{{ route('admin.curriculum-table.index') }}">← Back</a>
  </div>

  @if (session('status'))
    <div class="mt-6 rounded-lg border border-green-500/30 bg-green-500/10 px-4 py-3 text-xs text-green-300">
      {{ session('status') }}
    </div>
  @endif

  @if ($errors->any())
    <div class="mt-6 rounded-lg border border-red-500/30 bg-red-500/10 px-4 py-3 text-xs text-red-300">
      <ul class="space-y-1">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form class="surface-card mt-6 space-y-4 p-6" method="POST"
    action="{{ route('admin.curriculum-table.semesters.update', $semester) }}">
    @csrf

    <div>
      <label class="mb-1 block text-xs text-muted" for="title">Semester Title</label>
      <input class="form-input" id="title" name="title" type="text" value="{{ old('title', $semester->title) }}"
        required>
    </div>

    <div class="flex items-center justify-end gap-3 pt-2">
      <button class="btn-primary text-sm" type="submit">Save title</button>
    </div>
  </form>

  <div class="mt-10">
    <h2 class="text-sm font-semibold uppercase tracking-widest text-muted">
      Modules ({{ $semester->modules->count() }})
    </h2>
    <p class="mt-2 text-xs text-muted">Module editing comes in the next batch.</p>
  </div>
@endsection
