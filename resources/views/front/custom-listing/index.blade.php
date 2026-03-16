<div>
<section class="container mx-auto py-5 text-center">
    
@if(!empty($subheading))
    <h5 class="text-success font-bols fw-bold pb-0 text-center">{{ $subheading }}</h5>
@endif

@if(!empty($heading))
    <h2 class="text-2xl fw-bold text-dark mt-1 mb-2 text-center pb-0">{{ $heading }}</h2>
@endif
@if(!empty($viewMore))
@if(!empty(urlGen()->search()))
    <div class="text-dark mb-2 text-center pb-md-2">
        <a href="{{ urlGen()->search() }}" style="color: #666666" class="color-gray-1">
        {{ $viewMore }} <i class="bi bi-chevron-right"></i>
        </a>
    </div>
@endif
@endif


    <div class="relative content featured-list-row clearfix">
        <div class="large-12 columns">
            <div class="no-margin featured-list-slider owl-carousel owl-theme" id="carousel-content">
                <!-- Carousel items will be dynamically inserted here -->
            </div>
        </div>
    </div>
</section>
</div>

@section('before_scripts')
@parent
<script>
 document.addEventListener("DOMContentLoaded", function () {
    const apiUrl = "https://api.wisemarket.com.pk/api/v3/wisewheels"; 
    const carouselContent = document.getElementById('carousel-content');

    fetch(apiUrl)
        .then(response => response.json())
        .then(data => {
            console.log(data,'data')
            if (data.data.success && data.data.result && data.data.result.data) {
                const posts = data.data.result.data; 
                console.log("API Posts:", posts); 
                posts.forEach(post => {
                    const card = `
                        <div class="item" style="width: 100%; min-width:200px;">
                            <a href="${post.url}" class="p-1">
                                <div class="border rounded px-2 py-1 bg-white shadow-sm">
                                    <span class="item-carousel-thumb">
                                        <span class="photo-count" style="z-index:1">
                                            <i class="fa-solid fa-camera"></i> ${post.count_pictures || 0}
                                        </span>
                                        <img src="${post.picture?.url?.medium}" alt="${post.title}" class="img-fluid rounded">
                                    </span>
                                    <div class="text-left text-dark item-name mt-2">
                                    <h5 class="fw-bold text-truncate" style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="${post.title}">
                                        ${post.title}
                                    </h5>
                                    </div>
                                    <span class="text-left text-dark date">
                                        <i class="fa-regular fa-clock"></i> ${post.created_at_formatted}
                                    </span>
                                    <span class="text-left ww-primary-color price h5 fw-bold d-block mt-1">
                                        ${post.price_formatted}
                                    </span>
                                </div>
                            </a>
                        </div>
                    `;
                    carouselContent.innerHTML += card;
                });

                console.log("HTML Content Injected"); 

                $('.featured-list-slider').owlCarousel({
                    rtl: document.documentElement.getAttribute('dir') === 'rtl',
                    nav: false,
                    loop: true,
                    responsiveClass: true,
                    responsive: {
                        0: { items: 1, nav: true },
                        576: { items: 2, nav: false },
                        768: { items: 3, nav: false },
                        992: { items: 5, nav: false, loop: true }
                    },
                    autoWidth: true,
                    autoplay: true,
                    autoplayTimeout: 3000,
                    autoplayHoverPause: true
                });

                console.log("Carousel Initialized"); 
            } else {
                console.error("API returned no data or an error occurred.");
            }
        })
        .catch(error => console.error('Error fetching data:', error));
});

</script>
@endsection
