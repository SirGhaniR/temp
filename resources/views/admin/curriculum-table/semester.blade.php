@extends('admin.layout')

@section('title', 'Edit Semester')

@section('content')
  @include('admin.partials.breadcrumb', [
      'items' => [
          ['label' => 'Admin', 'url' => route('admin.index')],
          ['label' => 'Curriculum Table', 'url' => route('admin.curriculum-table.index')],
          ['label' => 'Semester'],
      ],
  ])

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

  <div class="mt-10 flex items-center justify-between">
    <h2 class="text-sm font-semibold uppercase tracking-widest text-muted">
      Modules ({{ $semester->modules->count() }})
    </h2>

    <form method="POST" action="{{ route('admin.curriculum-table.modules.store', $semester) }}">
      @csrf
      <button class="rounded-lg border border-border px-3 py-1.5 text-xs text-white transition hover:border-white/40"
        type="submit">
        + Add module
      </button>
    </form>
  </div>

  <div class="mt-4 space-y-3">
    @forelse ($semester->modules as $module)
      <div class="surface-card flex items-start gap-4 p-5">
        <div class="flex-1">
          <p class="text-sm font-semibold text-white">{{ $module->title }}</p>
          @if ($module->description)
            <p class="mt-1 line-clamp-2 text-xs text-muted">{{ $module->description }}</p>
          @endif
        </div>

        <p class="text-xs text-muted">Order {{ $module->order }}</p>

        <div class="flex items-center gap-2">
          <a class="rounded-lg border border-border px-3 py-1.5 text-xs text-white hover:border-white/40"
            href="{{ route('admin.curriculum-table.modules.edit', $module) }}">
            Edit
          </a>

          <form method="POST" action="{{ route('admin.curriculum-table.modules.destroy', $module) }}"
            onsubmit="return confirm('Delete this module?');">
            @csrf
            @method('DELETE')
            <button
              class="rounded-lg border border-red-500/40 px-3 py-1.5 text-xs text-red-300 hover:border-red-400 hover:bg-red-500/10"
              type="submit">
              Delete
            </button>
          </form>
        </div>
      </div>
    @empty
      <div class="surface-card p-6 text-sm text-muted">
        No modules yet. Click "+ Add module" to create one.
      </div>
    @endforelse
  </div>
@endsection
