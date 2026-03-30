@extends('component.main')
@section('content')
<section class="py-20 bg-gradient-to-b from-gray-50 to-white">
  <div class="max-w-7xl mx-auto px-6">

    <!-- Heading -->
    <div class="text-center mb-16" data-aos="fade-up">
      <h2 class="text-3xl md:text-5xl font-extrabold text-gray-900">
        Our <span class="text-orange-500">Services</span>
      </h2>
      <p class="text-gray-500 mt-4 max-w-2xl mx-auto">
        End-to-end software development services to transform your ideas into powerful digital products.
      </p>
    </div>

    <!-- Grid -->
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">

      <!-- Service Card -->
      <div class="group bg-white p-8 rounded-3xl shadow-md hover:shadow-2xl hover:-translate-y-1 transition duration-300 relative overflow-hidden" data-aos="fade-up">
        
        <!-- Glow -->
        <div class="absolute -top-6 -right-6 w-40 h-40 bg-orange-100 blur-3xl opacity-40 group-hover:scale-110 transition"></div>

        <div class="w-12 h-12 flex items-center justify-center bg-orange-500 text-white rounded-xl mb-5 shadow">
          💻
        </div>

        <h3 class="text-xl font-bold text-gray-900 group-hover:text-orange-500">
          Custom Web Development
        </h3>

        <p class="mt-3 text-gray-600 text-sm">
          Scalable web apps, SaaS platforms, dashboards, and enterprise systems.
        </p>

        <ul class="mt-4 text-sm text-gray-600 space-y-1">
          <li>• SaaS platforms</li>
          <li>• Dashboards</li>
          <li>• APIs</li>
          <li>• Enterprise systems</li>
        </ul>
      </div>

      <!-- Service -->
      <div class="group bg-white p-8 rounded-3xl shadow-md hover:shadow-2xl hover:-translate-y-1 transition duration-300 relative overflow-hidden" data-aos="fade-up" data-aos-delay="100">
        <div class="absolute -bottom-6 -left-6 w-40 h-40 bg-orange-100 blur-3xl opacity-40"></div>

        <div class="w-12 h-12 bg-orange-500 text-white flex items-center justify-center rounded-xl mb-5">🌐</div>

        <h3 class="text-xl font-bold text-gray-900 group-hover:text-orange-500">
          Website Design & Development
        </h3>

        <p class="mt-3 text-gray-600 text-sm">
          Responsive, SEO-optimized websites that convert visitors into customers.
        </p>

        <ul class="mt-4 text-sm text-gray-600 space-y-1">
          <li>• Corporate sites</li>
          <li>• Landing pages</li>
          <li>• CMS</li>
          <li>• Optimization</li>
        </ul>
      </div>

      <!-- SaaS -->
      <div class="group bg-white p-8 rounded-3xl shadow-md hover:shadow-2xl hover:-translate-y-1 transition duration-300 relative overflow-hidden" data-aos="fade-up" data-aos-delay="200">
        <div class="absolute -top-6 -left-6 w-40 h-40 bg-orange-100 blur-3xl opacity-40"></div>

        <div class="w-12 h-12 bg-orange-500 text-white flex items-center justify-center rounded-xl mb-5">☁️</div>

        <h3 class="text-xl font-bold text-gray-900 group-hover:text-orange-500">
          SaaS Development
        </h3>

        <p class="mt-3 text-gray-600 text-sm">
          Complete SaaS product development from idea to launch.
        </p>

        <ul class="mt-4 text-sm text-gray-600 space-y-1">
          <li>• Multi-tenant</li>
          <li>• Billing</li>
          <li>• Users</li>
          <li>• Analytics</li>
        </ul>
      </div>

      <!-- ERP -->
      <div class="group bg-white p-8 rounded-3xl shadow-md hover:shadow-2xl hover:-translate-y-1 transition duration-300 relative overflow-hidden" data-aos="fade-up" data-aos-delay="300">
        <div class="absolute -bottom-6 -right-6 w-40 h-40 bg-orange-100 blur-3xl opacity-40"></div>

        <div class="w-12 h-12 bg-orange-500 text-white flex items-center justify-center rounded-xl mb-5">🏢</div>

        <h3 class="text-xl font-bold text-gray-900 group-hover:text-orange-500">
          ERP & POS Software
        </h3>

        <p class="mt-3 text-gray-600 text-sm">
          Custom business systems tailored to your operations.
        </p>

        <ul class="mt-4 text-sm text-gray-600 space-y-1">
          <li>• Inventory</li>
          <li>• Sales tracking</li>
          <li>• Reports</li>
          <li>• Multi-location</li>
        </ul>
      </div>

      <!-- Ecommerce -->
      <div class="group bg-white p-8 rounded-3xl shadow-md hover:shadow-2xl hover:-translate-y-1 transition duration-300 relative overflow-hidden" data-aos="fade-up" data-aos-delay="400">
        <div class="absolute -top-6 -right-6 w-40 h-40 bg-orange-100 blur-3xl opacity-40"></div>

        <div class="w-12 h-12 bg-orange-500 text-white flex items-center justify-center rounded-xl mb-5">🛒</div>

        <h3 class="text-xl font-bold text-gray-900 group-hover:text-orange-500">
          E-commerce Development
        </h3>

        <p class="mt-3 text-gray-600 text-sm">
          High-converting online stores and marketplaces.
        </p>

        <ul class="mt-4 text-sm text-gray-600 space-y-1">
          <li>• Storefronts</li>
          <li>• Payments</li>
          <li>• Orders</li>
          <li>• Multi-vendor</li>
        </ul>
      </div>

      <!-- Mobile -->
      <div class="group bg-white p-8 rounded-3xl shadow-md hover:shadow-2xl hover:-translate-y-1 transition duration-300 relative overflow-hidden" data-aos="fade-up" data-aos-delay="500">
        <div class="absolute -bottom-6 -left-6 w-40 h-40 bg-orange-100 blur-3xl opacity-40"></div>

        <div class="w-12 h-12 bg-orange-500 text-white flex items-center justify-center rounded-xl mb-5">📱</div>

        <h3 class="text-xl font-bold text-gray-900 group-hover:text-orange-500">
          Mobile App Development
        </h3>

        <p class="mt-3 text-gray-600 text-sm">
          Cross-platform apps with native performance.
        </p>

        <ul class="mt-4 text-sm text-gray-600 space-y-1">
          <li>• React Native</li>
          <li>• Flutter</li>
          <li>• Push notifications</li>
          <li>• Offline support</li>
        </ul>
      </div>

    </div>

    <!-- CTA -->
    <div class="text-center mt-16" data-aos="fade-up">
      <a href="#"
         class="inline-block bg-orange-500 text-white px-8 py-3 rounded-xl font-semibold shadow-lg hover:bg-orange-600 hover:scale-105 transition">
        Discuss Your Project
      </a>
    </div>

  </div>
</section>
  @endsection