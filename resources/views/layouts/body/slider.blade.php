@php
$sliders = DB::table('sliders')->get();
@endphp

<section class="hero">
  <div class="hero-slider">
      @foreach ($sliders as $slider)
          <div class="slide">
              <img src="{{ asset( $slider->image) }}" alt="{{ $slider->title }}">
              <div class="hero-content">
                  <h1>{{ $slider->title }}</h1>
                  <p>{{ $slider->description }}</p>
                  <a href="
{{ route('show.about', ['section' => 'ska']) }}" class="btn">Learn More</a>
              </div>
          </div>
      @endforeach
  </div>
</section>

