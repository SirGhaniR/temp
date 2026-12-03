<section class="relative overflow-hidden min-h-150 bg-cover bg-center bg-no-repeat md:min-h-200 lg:min-h-300"
  id="get-started" style="background-image: url('{{ asset('images/bg-top.png') }}');">
  <div class="relative mx-auto grid max-w-7xl items-center gap-14 px-6 py-24 md:grid-cols-2 md:py-32">
    <div>
      <h1 id="hero-title" class="text-3xl font-semibold leading-relaxed text-white sm:text-4xl md:text-5xl">
        Masa Depan Digital!
      </h1>

      <p class="mt-6 max-w-md text-sm leading-tight text-muted">
        Master Software and Game Development through a cutting-edge industry-oriented curriculum. Shape a generation
        of
        skilled developers ready to compete globally.
      </p>

      <form class="mt-8 flex max-w-md gap-3" action="{{ route('join.store') }}" method="POST">
        @csrf
        <input class="hidden" name="website" type="text" aria-hidden="true" tabindex="-1" autocomplete="off">
        <input class="form-input backdrop-blur-lg" name="email" type="email" value="{{ old('email') }}" required
          placeholder="Enter your email">
        <button class="btn-primary whitespace-nowrap" type="submit">Join!</button>
      </form>

      @if (session('status'))
        <p class="mt-3 text-xs text-green-400">{{ session('status') }}</p>
      @endif

      @error('email')
        <p class="mt-3 text-xs text-red-400">{{ $message }}</p>
      @enderror

      <p class="mt-4 text-xs text-muted">Limited slots available for this year's intake!</p>
    </div>

    <div class="bg-[#11111b] rounded-lg min-h-100 shadow-center">
      <div class="relative flex items-center bg-white rounded-t-lg px-4 py-3">
        <div class="absolute left-4 flex gap-2">
          <div class="terminal-dot bg-red-600 hover:bg-red-800"></div>
          <div class="terminal-dot bg-yellow-300 hover:bg-yellow-600"></div>
          <div class="terminal-dot bg-green-400 hover:bg-green-800"></div>
        </div>
        <p class="mx-auto font-mono text-sm font-extrabold text-black">project-pplg.js</p>
      </div>

      <div class="p-6 font-mono text-md">
        <p class="text-[#cba6f7]">const <span class="text-[#cdd6f4]">siswaPPLG = {</span></p>
        <p class="ml-3 text-[#cdd6f4]">status: <span class="text-[#f9e2af]">'Belajar Coding & Game'</span>,</p>
        <p class="ml-3 text-[#cdd6f4]">skill: [<span class="text-[#94e2d5]">'Web'</span>, <span
            class="text-[#94e2d5]">'Mobile'</span>, <span class="text-[#94e2d5]">'Robotika'</span>, <span
            class="text-[#94e2d5]">'AI Engineer'</span>, <span class="text-[#94e2d5]">'Cyber Security'</span>],</p>
        <p class="ml-3 text-[#cdd6f4]">future: <span class="text-[#f9e2af]">'Full-Stack Developer'</span>,</p>

        <p class="mt-3 text-[#cba6f7]">function <span class="text-[#cdd6f4]">bangunMasaDepan() {</span></p>
        <p class="ml-3 text-[#6c7086]">// Jangan cuma jadi pengguna gadget</p>
        <p class="ml-3 text-blue-300">return <span class="text-[#cdd6f4]">siswaPPLG.future;</span></p>
        <p class="text-[#cdd6f4]">}</p>
      </div>
    </div>
  </div>
</section>
