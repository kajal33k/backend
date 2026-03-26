@extends('component.main')
@section('content')

<section class="py-16 bg-gray-50">
  <div class="max-w-7xl mx-auto px-6">
    
    <div class="grid lg:grid-cols-2 gap-12 items-center">

      <!-- LEFT CONTENT -->
      <div>

        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
          About Backend Coders India
        </h2>

        <p class="text-gray-600 mb-3">
          Backend Coders India started as a small development team in 2008 with a simple mission: help businesses leverage technology to grow.
        </p>

        <p class="text-gray-600 mb-3">
          Over 17+ years, we've evolved into a full-service software development company serving clients globally.
        </p>

        <p class="text-gray-600 mb-6">
          From building enterprise ERP systems to launching startup MVPs, we've been at the forefront of digital transformation, helping businesses of all sizes build scalable, reliable technology solutions.
        </p>

        <!-- Highlights -->
        <div class="grid grid-cols-2 gap-4 mb-6">

          <div class="bg-white p-4 rounded-xl shadow-sm text-center hover:shadow-md transition">
            <h5 class="text-xl font-bold text-orange-500">17+</h5>
            <p class="text-sm text-gray-500">Years Experience</p>
          </div>

          <div class="bg-white p-4 rounded-xl shadow-sm text-center hover:shadow-md transition">
            <h5 class="text-xl font-bold text-orange-500">500+</h5>
            <p class="text-sm text-gray-500">Projects Delivered</p>
          </div>

        </div>

        <!-- Button -->
        <a href="#"
           class="inline-block bg-orange-500 text-white px-6 py-2 rounded-lg font-semibold shadow hover:bg-orange-600 transition">
          Learn More
        </a>

      </div>

      <!-- RIGHT IMAGE -->
      <div class="flex justify-center">
        <img src="https://images.pexels.com/photos/3184465/pexels-photo-3184465.jpeg"
             alt="Development Workspace"
             class="w-full max-w-md rounded-2xl shadow-lg hover:scale-105 transition duration-500">
      </div>

    </div>

  </div>
</section>

      <section class="px-4 py-16 md:py-20 bg-slate-50" data-aos="fade-up">
        <div class="max-w-6xl mx-auto grid gap-8 md:grid-cols-2">
          <article class="value-card">
            <p class="text-[0.65rem] uppercase tracking-[0.4em] text-slate-400">Mission</p>
            <h3 class="mt-3 text-2xl font-semibold text-slate-900">Build resilient systems together</h3>
            <p class="mt-2 text-sm text-slate-600 leading-relaxed">We partner deeply with your product, design, and leadership teams to blueprint and ship backend platforms that scale with your strategy.</p>
          </article>
          <article class="value-card">
            <p class="text-[0.65rem] uppercase tracking-[0.4em] text-slate-400">Vision</p>
            <h3 class="mt-3 text-2xl font-semibold text-slate-900">Trusted backend engineers for ambitious teams</h3>
            <p class="mt-2 text-sm text-slate-600 leading-relaxed">Our ambition is to keep backend and system design elegant, collaborative, and delightful for every stakeholder.</p>
          </article>
        </div>
      </section>
      <section class="px-4 py-16 md:py-20" data-aos="fade-up">
        <div class="max-w-6xl mx-auto">
          <div class="flex items-center justify-between">
            <p class="text-[0.7rem] uppercase tracking-[0.4em] text-primary font-semibold">Values & beliefs</p>
            <span class="text-xs text-slate-500">Built on long-term collaboration</span>
          </div>
          <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            
          <div class="value-card" data-aos="fade-up" data-aos-delay="0">
            <span>1</span>
            <h3 class="mt-4 text-lg font-semibold text-slate-900">Craftsmanship</h3>
            <p class="mt-2 text-sm text-slate-500 leading-relaxed">We sculpt backend systems that stay readable, testable, and ready for handover.</p>
          </div>
        
          <div class="value-card" data-aos="fade-up" data-aos-delay="70">
            <span>2</span>
            <h3 class="mt-4 text-lg font-semibold text-slate-900">Collaboration</h3>
            <p class="mt-2 text-sm text-slate-500 leading-relaxed">Cross-functional pairing, open demos, and shared decision-making keep us aligned.</p>
          </div>
        
          <div class="value-card" data-aos="fade-up" data-aos-delay="140">
            <span>3</span>
            <h3 class="mt-4 text-lg font-semibold text-slate-900">Ownership</h3>
            <p class="mt-2 text-sm text-slate-500 leading-relaxed">Engineers own predictions, releases, and long-term outcomes�not just tickets.</p>
          </div>
        
          <div class="value-card" data-aos="fade-up" data-aos-delay="210">
            <span>4</span>
            <h3 class="mt-4 text-lg font-semibold text-slate-900">Clarity</h3>
            <p class="mt-2 text-sm text-slate-500 leading-relaxed">Every initiative starts with clear goals, architecture sketches, and documentation.</p>
          </div>
        
          <div class="value-card" data-aos="fade-up" data-aos-delay="280">
            <span>5</span>
            <h3 class="mt-4 text-lg font-semibold text-slate-900">Innovation</h3>
            <p class="mt-2 text-sm text-slate-500 leading-relaxed">We research new tooling, automation, and platform experiments every quarter.</p>
          </div>
        
          <div class="value-card" data-aos="fade-up" data-aos-delay="350">
            <span>6</span>
            <h3 class="mt-4 text-lg font-semibold text-slate-900">Reliability</h3>
            <p class="mt-2 text-sm text-slate-500 leading-relaxed">Ops-first rituals keep our systems observable, recoverable, and cost-conscious.</p>
          </div>
        
          </div>
        </div>
      </section>
      <section class="px-4 py-16 md:py-20 bg-slate-50" data-aos="fade-up">
        <div class="max-w-6xl mx-auto grid gap-10 md:grid-cols-2">
          <div>
            <p class="text-xs uppercase tracking-[0.4em] text-slate-400">Engineering mindset</p>
            <h2 class="mt-3 text-3xl font-semibold text-slate-900">Engineering culture meets product thinking</h2>
            <p class="mt-3 text-sm text-slate-600 leading-relaxed">Pods blend architectural rigor, experimentation, and transparent reporting so teams can iterate confidently.</p>
            <ul class="mt-4 space-y-2 text-sm text-slate-600 list-disc pl-5">
              <li>Daily syncs with product, design, and QA.</li>
              <li>Architecture reviews with shared ownership.</li>
              <li>Cross-team learning sessions every sprint.</li>
              <li>Blameless post-mortems and safe experiments.</li>
            </ul>
          </div>
          <div>
            <p class="text-xs uppercase tracking-[0.4em] text-slate-400">Collaboration culture</p>
            <h3 class="mt-3 text-2xl font-semibold text-slate-900">We ship in close partnership</h3>
            <p class="mt-3 text-sm text-slate-600 leading-relaxed">Engineers, architects, and delivery leads embed with product teams, pairing constantly and sharing progress in transparent dashboards.</p>
            <div class="mt-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm relative overflow-hidden">
              <div class="absolute -right-6 -top-6 h-20 w-20 rounded-3xl bg-gradient-to-br from-primary to-[#182663] opacity-60 blur-2xl"></div>
              <p class="relative text-sm text-slate-600">Embedded rituals include co-planning, architecture guilds, and shared accountability for metrics.</p>
            </div>
          </div>
        </div>
      </section>
      <section class="px-4 py-16 md:py-20" data-aos="fade-up">
        <div class="max-w-6xl mx-auto">
          <div class="flex items-center justify-between">
            <p class="text-[0.7rem] uppercase tracking-[0.4em] text-primary font-semibold">Timeline</p>
            <span class="text-xs text-slate-500">Seventeen years of backend focus</span>
          </div>
          <div class="mt-8 glow-slab p-10 shadow-lg">
            <div class="timeline-line">
              
              <div class="timeline-entry" data-aos="fade-right" data-aos-delay="0">
                <div class="flex items-start gap-4">
                  <span class="timeline-icon">1</span>
                  <div>
                    <p class="text-xs uppercase tracking-[0.4em] text-slate-400">Year 1</p>
                    <p class="text-lg font-semibold text-slate-900">Company founded</p>
                    <p class="text-sm text-slate-500">Backend Coders India began as a backend consultancy guiding manufacturing ERP and integration work.</p>
                  </div>
                </div>
              </div>
            
              <div class="timeline-entry" data-aos="fade-right" data-aos-delay="80">
                <div class="flex items-start gap-4">
                  <span class="timeline-icon">2</span>
                  <div>
                    <p class="text-xs uppercase tracking-[0.4em] text-slate-400">Year 3</p>
                    <p class="text-lg font-semibold text-slate-900">First enterprise platform</p>
                    <p class="text-sm text-slate-500">Delivered a multi-country ERP stack with finance and logistics automation across eight sites.</p>
                  </div>
                </div>
              </div>
            
              <div class="timeline-entry" data-aos="fade-right" data-aos-delay="160">
                <div class="flex items-start gap-4">
                  <span class="timeline-icon">3</span>
                  <div>
                    <p class="text-xs uppercase tracking-[0.4em] text-slate-400">Year 5</p>
                    <p class="text-lg font-semibold text-slate-900">International clients</p>
                    <p class="text-sm text-slate-500">Started advising product and cloud leaders in the US, Middle East, and Europe.</p>
                  </div>
                </div>
              </div>
            
              <div class="timeline-entry" data-aos="fade-right" data-aos-delay="240">
                <div class="flex items-start gap-4">
                  <span class="timeline-icon">4</span>
                  <div>
                    <p class="text-xs uppercase tracking-[0.4em] text-slate-400">Year 10</p>
                    <p class="text-lg font-semibold text-slate-900">Scaling engineering teams</p>
                    <p class="text-sm text-slate-500">Expanded into pods pairing architects, backend engineers, and DevOps specialists.</p>
                  </div>
                </div>
              </div>
            
              <div class="timeline-entry" data-aos="fade-right" data-aos-delay="320">
                <div class="flex items-start gap-4">
                  <span class="timeline-icon">5</span>
                  <div>
                    <p class="text-xs uppercase tracking-[0.4em] text-slate-400">Year 17+</p>
                    <p class="text-lg font-semibold text-slate-900">Trusted development partner</p>
                    <p class="text-sm text-slate-500">Today we co-engineer platforms, APIs, and infrastructure for ambitious product teams.</p>
                  </div>
                </div>
              </div>
            
            </div>
          </div>
        </div>
      </section>
      <section class="px-4 py-12 md:py-16" data-aos="fade-up">
        <div class="max-w-6xl mx-auto">
          <div class="rounded-[2rem] border border-slate-100 bg-gradient-to-r from-primary via-indigo-900 to-[#1f3273] p-10 text-white relative overflow-hidden">
            <div class="absolute inset-0 opacity-30 bg-[radial-gradient(circle_at_top,_rgba(255,106,40,0.6),_transparent_55%)]"></div>
            <div class="relative space-y-4">
              <p class="text-[0.7rem] uppercase tracking-[0.4em] text-white/80">Next step</p>
              <h2 class="text-3xl font-semibold">Bring us into your backend conversations</h2>
              <p class="text-sm text-white/90 leading-relaxed">Share your architecture sketch, backlog, or sprint plan and we will map an engineering partnership with clarity.</p>
              <div class="flex flex-wrap gap-3 pt-4">
                <a href="contact.html" class="inline-flex items-center gap-2 rounded-full bg-white px-5 py-3 text-sm font-semibold text-primary">Schedule a discovery</a>
                <a href="services.html" class="inline-flex items-center gap-2 rounded-full border border-white/70 px-5 py-3 text-sm font-semibold text-white hover:bg-white/10">Review services</a>
              </div>
            </div>
          </div>
        </div>
      </section>




  @endsection