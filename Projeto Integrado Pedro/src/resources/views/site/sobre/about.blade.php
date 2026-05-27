  <!-- About Section Two -->
   @php
   $about = asset('davilla/images/img/36.jpg')
   @endphp
    <section class="about-section-two alternate" style="background-image: url('{{ $about }}');">
        <div class="auto-container">
            <div class="sec-title text-center">
                <div class="divider"><img src="{{ asset('davilla/images/icons/divider_1.png') }}" alt=""></div>
                <h2>Our Story</h2>
            </div>
            <div class="content-box">
                <span class="devider_icon_one"></span>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse nisi et dolor ornare pellentesque. Nullam porttitor, odio id facilisis dapibus, mauris dolor rhoncus elit, ultricies nulla eros at dui. In suscipit leo sagittis aliquam. Integer tristique tempus urna. et pharetra dui urna volutpat elit odio at.</p>
            </div>
            <div class="btn-box text-center">
                <a href="#" class="theme-btn btn-style-two regular"><span></span>Our Services<span></span></a>
            </div>
        </div>
    </section>
    <!--End About Section -->