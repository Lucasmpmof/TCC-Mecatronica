 <!-- Our Standards -->
  @php
  $ourStandards = asset('davilla/images/img/39.jpg')
  @endphp
    <section class="our-standards" style="background-image: url('{{ $ourStandards }}');">
        <div class="auto-container">
            <div class="row">
                <div class="content-column col-lg-6 col-md-12 col-sm-12">        
                    <div class="content">
                        <div class="sec-title text-center">
                            <div class="divider"><img src="{{ asset('davilla/images/icons/divider_1.png') }}" alt=""></div>
                            <h2>Our Standarts</h2>
                        </div>
                        <div class="divider"><img src="{{ asset('davilla/images/icons/icon-devider.png') }}" alt=""></div>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit suspendisse</p>
                        <span class="icon fa fa-heart"></span>
                        <p>Nullam porttitor, odio id facilisis dapibus, mauris dolor rhoncus elit</p>
                        <span class="icon fa fa-heart"></span>
                        <p>In suscipit hendrerit leo sagittis aliquam. Integer tristique tempus urna</p>
                        <span class="icon fa fa-heart"></span>
                        <p>Proin id enim euismod ultricies magna sed ultrices mauris</p>
                        <span class="icon fa fa-heart"></span>
                        <p>Proin interdum enim ac placerat egestas mauris massa scelerisque</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Our Standards -->