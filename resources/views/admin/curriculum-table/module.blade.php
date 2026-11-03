@extends('admin.layout')

@section('title', 'Edit Module')

@section('content')
  @include('admin.partials.breadcrumb', [
      'items' => [
          ['label' => 'Admin', 'url' => route('admin.index')],
          ['label' => 'Curriculum Table', 'url' => route('admin.curriculum-table.index')],
          ['label' => 'Semester', 'url' => route('admin.curriculum-table.semesters.edit', $module->semester)],
          ['label' => 'Module'],
      ],
  ])

  <div class="flex items-center justify-between">
    <div>
      <p class="text-xs uppercase tracking-widest text-muted">
        {{ $module->semester->grade->title }} · {{ $module->semester->title }}
      </p>
      <h1 class="mt-1 text-2xl font-semibold text-white">Edit Module</h1>
    </div>
    <a class="text-xs text-muted hover:text-white"
      href="{{ route('admin.curriculum-table.semesters.edit', $module->semester) }}">← Back</a>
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
    action="{{ route('admin.curriculum-table.modules.update', $module) }}">
    @csrf

    <div>
      <label class="mb-1 block text-xs text-muted" for="title">Title</label>
      <input class="form-input" id="title" name="title" type="text" value="{{ old('title', $module->title) }}"
        required>
    </div>

    <div>
      <label class="mb-1 block text-xs text-muted" for="description">Description</label>
      <textarea class="form-input" id="description" name="description" rows="3" required>{{ old('description', $module->description) }}</textarea>
    </div>

    <div>
      <label class="mb-1 block text-xs text-muted" for="goal">Target Kompetensi (Goals)</label>
      <textarea class="form-input" id="goal" name="goal" rows="3" required>{{ old('goal', $module->goal) }}</textarea>
    </div>

    <div>
      <label class="mb-1 block text-xs text-muted" for="order">Order (lower = earlier)</label>
      <input class="form-input w-32" id="order" name="order" type="number"
        value="{{ old('order', $module->order) }}" min="0" max="9999" required>
    </div>

    <div class="flex items-center justify-end gap-3 pt-2">
      <a class="text-xs text-muted hover:text-white"
        href="{{ route('admin.curriculum-table.semesters.edit', $module->semester) }}">Cancel</a>
      <button class="btn-primary text-sm" type="submit">Save changes</button>
    </div>
  </form>
@endsection
