@include('Admin.partials.head')


@include('Admin.partials.navbar')


<div class="h-screen flex flex-row flex-wrap">
  
  @include('admin.partials.sidebar')

    <div class="bg-gray-100 flex-1 p-6 md:mt-16"> 

        <nav class="flex mb-4 text-sm text-gray-600" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li>
                <a href="{{ route('admin.produk.index') }}" class="flex items-center text-dark-600 hover:text-blue-800">
                <svg class="w-4 h-4 mr-1 mb-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10.707 2.293a1 1 0 00-1.414 0L3 8.586V17a1 1 0 001 1h4a1 1 0 001-1v-4h2v4a1 1 0 001 1h4a1 1 0 001-1V8.586l-6.293-6.293z"></path>
                </svg>
                Home
                </a>
            </li>
            <li>
                <div class="flex items-center">
                <svg class="w-4 h-4 text-gray-400 mx-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v12a1 1 0 11-2 0V4a1 1 0 011-1z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-gray-800">Statistic</span>
                </div>
            </li>
            </ol>
        </nav>

        @include('Admin.dashboard.generator')
        @include('Admin.dashboard.analytic')

    </div>
</div>

@include('Admin.partials.footer')
