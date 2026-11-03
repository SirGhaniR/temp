@extends('admin.layout')

@section('title', 'Curriculum Table')

@section('content')
  @include('admin.partials.breadcrumb', [
      'items' => [['label' => 'Admin', 'url' => route('admin.index')], ['label' => 'Curriculum Table']],
  ])

  <div class="flex items-center justify-between">
    <div>
      <h1 class="text-2xl font-semibold text-white">Curriculum Table</h1>
      <p class="mt-1 text-sm text-muted">Full 3-year program: 3 grades, 2 semesters each, and their modules.</p>
    </div>
    <a class="text-xs text-muted hover:text-white" href="{{ route('admin.index') }}">← Back</a>
  </div>

  @if (session('status'))
    <div class="mt-6 rounded-lg border border-green-500/30 bg-green-500/10 px-4 py-3 text-xs text-green-300">
      {{ session('status') }}
    </div>
  @endif

  <div class="mt-10 space-y-6">
    @foreach ($grades as $grade)
      <div class="surface-card p-6">
        <div class="flex items-start justify-between gap-4">
          <div class="flex-1">
            <p class="text-xs uppercase tracking-widest text-muted">
              Kelas {{ ['X', 'XI', 'XII'][$grade->order - 1] ?? $grade->order }}
            </p>
            <p class="mt-1 text-base font-semibold text-white">{{ $grade->title }}</p>
            @if ($grade->intro)
              <p class="mt-2 line-clamp-2 text-xs text-muted">{{ $grade->intro }}</p>
            @endif
          </div>
          <a class="rounded-lg border border-border px-3 py-1.5 text-xs text-white hover:border-white/40"
            href="{{ route('admin.curriculum-table.grades.edit', $grade) }}">
            Edit header
          </a>
        </div>

        <div class="mt-6 grid grid-cols-1 gap-3 md:grid-cols-2">
          @foreach ($grade->semesters as $semester)
            <a class="rounded-lg border border-border bg-white/2 p-4 transition hover:border-white/40"
              href="{{ route('admin.curriculum-table.semesters.edit', $semester) }}">
              <p class="text-xs font-medium text-white">{{ $semester->title }}</p>
              <p class="mt-1 text-[11px] text-muted">{{ $semester->modules->count() }} modules</p>
            </a>
          @endforeach
        </div>
      </div>
    @endforeach
  </div>
@endsection
