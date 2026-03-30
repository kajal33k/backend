

   <header class="sticky top-0 z-40 border-b border-gray-200 bg-black/95 backdrop-blur">
    
    <div class="max-w-7xl mx-auto flex h-16 items-center justify-between px-6">

    <!-- logo -->
        <a href="#hero" class="flex items-center gap-3">
             <img src="{{ asset('assets/images/bc_bg.png') }}" class="h-10 w-auto" />
        </a>

        <!-- Desktop Menu -->
        <nav class="hidden lg:flex items-center gap-2 text-sm font-medium">

            <a href="{{ route('frontend.index') }}" class="nav-link px-3 py-2 rounded-md text-white hover:bg-orange-50 hover:text-[#FD5528] transition ">
                Overview
            </a>

            <a href="{{ route('frontend.about') }}" class="nav-link px-3 py-2 rounded-md text-white hover:bg-orange-50 hover:text-[#FD5528] transition">
                Company
            </a>

            <a href="{{ route('frontend.service') }}" class="nav-link px-3 py-2 rounded-md text-white hover:bg-orange-50 hover:text-[#FD5528] transition">
                Solutions
            </a>

            <a href="{{ route('frontend.project') }}" class="nav-link px-3 py-2 rounded-md text-white hover:bg-orange-50 hover:text-[#FD5528] transition">
                Architecture
            </a>

            <a href="{{ route('frontend.process') }}" class="nav-link px-3 py-2 rounded-md text-white hover:bg-orange-50 hover:text-[#FD5528] transition">
                Case Studies
            </a>

            <a href="{{route('frontend.techstack')}}"
               class="nav-link px-3 py-2 rounded-md text-white hover:bg-orange-50 hover:text-[#FD5528] transition">
                Tech Stack
            </a>

            <a href="{{ route('frontend.career') }}" class="nav-link px-3 py-2 rounded-md text-white hover:bg-orange-50 hover:text-[#FD5528] transition">
                Insights
            </a>

            <a href="{{ route('frontend.contact') }}" class="nav-link px-3 py-2 rounded-md text-white hover:bg-orange-50 hover:text-[#FD5528] transition">
                ping us
            </a>

        </nav>

        <!-- CTA Button -->
        <div class="hidden lg:flex">
            <a href="{{ route('frontend.contact') }}"
               class="rounded-lg bg-[#FD5528] px-5 py-2 text-sm font-semibold text-white shadow-md transition hover:bg-orange-600">
                Initialize 
            </a>
        </div>

        <!-- Mobile Button -->
        <button id="mobile-menu-toggle"
            class="lg:hidden rounded-md border border-gray-300 p-2 text-white hover:bg-black transition">
            ☰
        </button>

    </div>


    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden border-t border-gray-200 bg-white lg:hidden">

        <div class="flex flex-col gap-1 px-6 py-4 text-sm">

            <a href="{{ route('frontend.index') }}" class="nav-link rounded-md px-3 py-2 text-black hover:bg-orange-50">Overview</a>
            <a href="{{ route('frontend.about') }}" class="nav-link rounded-md px-3 py-2 text-black hover:bg-orange-50">Company</a>
            <a href="{{ route('frontend.service') }}" class="nav-link rounded-md px-3 py-2 text-black hover:bg-orange-50">Solutions</a>
            <a href="{{ route('frontend.project') }}" class="nav-link rounded-md px-3 py-2 text-black hover:bg-orange-50">Architecture</a>
            <a href="{{ route('frontend.project') }}" class="nav-link rounded-md px-3 py-2 text-black hover:bg-orange-50">Case Studies</a>
            <a href="#technologies" class="nav-link rounded-md px-3 py-2 text-black hover:bg-orange-50">Tech Stack</a>
            <a href="#blog" class="nav-link rounded-md px-3 py-2 text-black hover:bg-orange-50">Insights</a>
            <a href="{{ route('frontend.contact') }}" class="nav-link rounded-md px-3 py-2 text-black hover:bg-orange-50">Ping us</a>
         <!-- CTA Button -->
        <div class=" lg:hidden md:hidden block:flex py-2">
            <a href="{{ route('frontend.contact') }}"
               class=" bg-[#FD5528] px-4 py-2 text-xs text-white hover:bg-orange-600">
                Initialize 
            </a>
        </div>

        </div>
       
    </div>

</header>

<script>
    // header

document.addEventListener("DOMContentLoaded", function () {
  const toggle = document.getElementById("mobile-menu-toggle");
  const menu = document.getElementById("mobile-menu");

  toggle.addEventListener("click", () => {
    menu.classList.toggle("hidden");
  });
});
</script>