@php
$carouselEl = '_' . createRandomString(6);
@endphp
<style>
    .featured-list-slider img{
        height: 100px;
        max-width: 100%!important;
        width: 100%!important;
    }
</style>
<div class="container-fluid" style="background:#F5F5F5">
<section class="container mx-auto py-5 text-center">
    <h5 class="text-success font-bols fw-bold pb-0 text-center">Car Financing Banks</h5>
    <h2 style="font-weight: 700 !important;" class="text-2xl fw-700 text-black mt-1 mb-2 text-center pb-0">Our trusted finance partners in Pakistan</h2>
    <div class="relative content featured-list-row clearfix">
        <div class="large-12 columns">
            <div id="featured-list-slider" class="no-margin featured-list-slider {{ $carouselEl }} owl-carousel owl-theme">
                <!-- Dynamic content will be injected here -->
            </div>
        </div>
    </div>
</section>
</div>

@section('before_scripts')
@parent
<script>
    document.addEventListener("DOMContentLoaded", function () {
        let isRTLEnabled = document.documentElement.getAttribute('dir') === 'rtl';
        let carouselObject = $('.featured-list-slider.{{ $carouselEl }}');

        // Fetch data from API
        fetch('https://api.wisemarket.com.pk/api/v3/banks')
            .then(response => response.json())
            .then(data => {
                if (data.data && Array.isArray(data.data)) {
                    const sliderContainer = document.getElementById('featured-list-slider');
                    sliderContainer.innerHTML = ''; // Clear any existing content
                    
                    data.data.forEach(bank => {
                        const item = document.createElement('div');
                        item.className = 'item';
                        item.style.cssText = 'width: 100%; min-width:190px;';
                        
                        const anchor = document.createElement('a');
                        anchor.href = '#'; // You can set a relevant link if needed
                        
                        const imageWrapper = document.createElement('div');
                        imageWrapper.className = 'm-auto flex items-center justify-center rounded-lg bg-white';
                        
                        const img = document.createElement('img');
                        img.src = bank.media.full_path; // Assuming 'icon' is the image URL from API
                        img.alt = bank.title; // Assuming 'title' is the name of the bank
                        img.className = 'h-12 sm:h-12';
                        
                        // Append image to wrapper, wrapper to anchor, and anchor to item
                        imageWrapper.appendChild(img);
                        anchor.appendChild(imageWrapper);
                        item.appendChild(anchor);
                        
                        // Append item to the slider container
                        sliderContainer.appendChild(item);
                    });

                    // Reinitialize Owl Carousel after injecting new content
                    carouselObject.owlCarousel({
                        rtl: isRTLEnabled,
                        nav: false,
                        loop: true,
                        responsiveClass: true,
                        responsive: {
                            0: { items: 1, nav: true },
                            576: { items: 2, nav: false },
                            768: { items: 3, nav: false },
                            992: { items: 4, nav: false, loop: true }
                        },
                        autoWidth: true,
                        autoplay: true,
                        autoplayTimeout: 3000,
                        autoplayHoverPause: true
                    });
                }
            })
            .catch(error => console.error('Error fetching bank data:', error));
    });
</script>
@endsection
