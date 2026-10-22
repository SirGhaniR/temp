@extends('layouts.app')

@section('title', 'Kurikulum - PPLG SMK Prakarya Internasional')
@section('description', 'Kurikulum lengkap Program Keahlian PPLG SMK Prakarya Internasional dari kelas X hingga XII.')

@section('content')
  <section class="relative overflow-hidden py-20">
    <div class="mx-auto max-w-6xl px-6">

      <header class="mb-16 text-center">
        <h1 class="text-3xl font-semibold tracking-tight text-white sm:text-4xl md:text-5xl">
          Kurikulum Unggulan Program Keahlian PPLG Berbasis AI
        </h1>
        <h2 class="mt-4 text-lg font-medium text-muted md:text-2xl">
          SMK Prakarya Internasional
        </h2>
        <p class="mx-auto mt-6 max-w-4xl text-sm leading-relaxed text-muted md:text-base">
          Dokumen ini memuat rancangan kurikulum komprehensif untuk Program Keahlian Pengembangan Perangkat
          Lunak dan Gim (PPLG) di SMK Prakarya Internasional dari Kelas X, XI, hingga XII. Kurikulum ini
          dirancang dengan pendekatan "Beyond Curriculum" yang mengintegrasikan kecerdasan buatan (AI),
          standardisasi industri modern, serta pengembangan portofolio nyata untuk memastikan daya saing
          lulusan di tingkat global.
        </p>
      </header>

      <div class="space-y-12">
        @foreach ($grades as $grade)
          <section class="surface-card overflow-hidden">

            <div class="border-b border-border bg-white/2 px-6 py-6">
              <h3 class="text-xl font-semibold text-white md:text-2xl">
                {{ $grade->title }}
              </h3>
              @if ($grade->intro)
                <p class="mt-3 text-sm leading-relaxed text-muted">
                  {{ $grade->intro }}
                </p>
              @endif
            </div>

            <div class="space-y-10 p-6 md:p-8">
              @foreach ($grade->semesters as $semester)
                <div>
                  <h4 class="mb-4 border-b border-border pb-2 text-base font-semibold text-white">
                    {{ $semester->title }}
                  </h4>

                  <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                      <thead class="bg-white/2 text-xs uppercase text-muted">
                        <tr>
                          <th class="w-1/4 px-5 py-4 font-medium">Modul / Materi</th>
                          <th class="w-2/5 px-5 py-4 font-medium">Deskripsi Pembelajaran</th>
                          <th class="px-5 py-4 font-medium">Target Kompetensi (Goals)</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach ($semester->modules as $module)
                          <tr class="border-t border-border">
                            <td class="px-5 py-4 align-top font-medium text-white">
                              {{ $module->title }}
                            </td>
                            <td class="px-5 py-4 align-top text-xs leading-relaxed text-muted">
                              {{ $module->description }}
                            </td>
                            <td class="px-5 py-4 align-top text-xs leading-relaxed text-muted">
                              {{ $module->goal }}
                            </td>
                          </tr>
                        @endforeach
                      </tbody>
                    </table>
                  </div>
                </div>
              @endforeach
            </div>

          </section>
        @endforeach
      </div>

    </div>
  </section>
@endsection
