@extends('admin.layout')

@section('title', 'Edit Grade Header')

@section('content')
  @include('admin.partials.breadcrumb', [
      'items' => [
          ['label' => 'Admin', 'url' => route('admin.index')],
          ['label' => 'Curriculum Table', 'url' => route('admin.curriculum-table.index')],
          ['label' => 'Edit Grade Header'],
      ],
  ])

  <div class="flex items-center justify-between">
    <h1 class="text-2xl font-semibold text-white">Edit Grade Header</h1>
    <a class="text-xs text-muted hover:text-white" href="{{ route('admin.curriculum-table.index') }}">← Back</a>
  </div>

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
    action="{{ route('admin.curriculum-table.grades.update', $grade) }}">
    @csrf

    <div>
      <label class="mb-1 block text-xs text-muted" for="title">Grade Title</label>
      <input class="form-input" id="title" name="title" type="text" value="{{ old('title', $grade->title) }}"
        required>
    </div>

    <div>
      <label class="mb-1 block text-xs text-muted" for="intro">Intro / Description</label>
      <textarea class="form-input" id="intro" name="intro" rows="4">{{ old('intro', $grade->intro) }}</textarea>
    </div>

    <div class="flex items-center justify-end gap-3 pt-2">
      <a class="text-xs text-muted hover:text-white" href="{{ route('admin.curriculum-table.index') }}">Cancel</a>
      <button class="btn-primary text-sm" type="submit">Save changes</button>
    </div>
  </form>
@endsection
