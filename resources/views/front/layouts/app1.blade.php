<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="icon" href="{{ getFaviconUrl() }}" type="image/png">
    @if (!empty($metas))
        @if ($metas['meta_name']) <!-- Add this block -->
            <meta name="meta-name" content="{{ $metas['meta_name'] }}">
        @endif
        @if ($metas['meta_description'])
            <meta name="description" content="{{ $metas['meta_description'] }}">
        @endif
        @if ($metas['meta_keyword'])
            <meta name="keywords" content="{{ $metas['meta_keyword'] }}">
        @endif
        @if ($metas['home_title'] && $metas['site_title'])
            <title>{{ $metas['home_title'] }} | {{ $metas['site_title'] }}</title>
        @else
            <title>@yield('title') | {{ getAppName() }}</title>
        @endif
    @else
        <title>@yield('title') | {{ getAppName() }}</title>
        <meta name="description" content="">
        <meta name="keywords" content="">
    @endif

    @if (!empty(getAppLogo()))
        <meta property="og:image" content="{{ getAppLogo() }}" />
    @endif
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"
        integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    {{-- bootstrap --}}
    <link rel="stylesheet" href="{{ asset('assets/css/new_home/bootstrap.min.css') }}">
    {{-- css links --}}
    <link rel="stylesheet" href="{{ asset('assets/css/slider/css/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/slider/css/slick-theme.min.css') }}">
    <link rel="stylesheet" href="{{ mix('assets/css/new_home/slick.css') }}">
    <link rel="stylesheet" href="{{ mix('assets/css/new_home/slick-theme.css') }}">
    <link rel="stylesheet" href="{{ mix('assets/css/new_home/layout.css') }}">
    <link rel="stylesheet" href="{{ mix('assets/css/new_home/custom.css') }}">
    <link rel="stylesheet" href="{{ mix('assets/css/new_home/index.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/third-party.css') }}">
    <script src="{{ asset('messages.js?$mixID') }}"></script>
    <script src="{{ mix('assets/js/front-third-party.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/third-party.js') }}" defer></script>
    <script type="text/javascript" src="{{ asset('front/js/bootstrap.bundle.min.js') }}" defer></script>
    <script type="text/javascript" src="{{ asset('assets/js/slider/js/slick.min.js') }}"></script>
    <script src="{{ mix('assets/js/custom/helpers.js') }}" defer></script>
    <script src="{{ mix('assets/js/custom/custom.js') }}" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css" />

    @php
        $langSession = Session::get('languageName');
        $frontLanguage = !isset($langSession) ? getSuperAdminSettingValue('default_language') : $langSession;
    @endphp

    <script>
        let frontLanguage = "{{ $frontLanguage }}"
        Lang.setLocale(frontLanguage)
    </script>
    <script src="{{ mix('assets/js/front-pages.js') }}" defer></script>

    {!! getSuperAdminSettingValue('extra_js_front') !!}

    @if (!empty($metas['google_analytics']))
        <!--google analytics code-->
        {!! $metas['google_analytics'] !!}
    @endif

    @routes

    <script>
        $(document).ready(function () {
            $('html, body').animate({
                scrollTop: $('html').offset().top,
            });
        });
    </script>

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-9970995208"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());

        gtag('config', 'G-9970995208');
    </script>

    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    <script data-turbo-eval="false">
        window.getLoggedInUserLang = "{{ getCurrentLanguageName() }}"
        let lang = "{{ Illuminate\Support\Facades\Auth::user()->language ?? 'en' }}"
    </script>

    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebPage",
        "@id": "{{ url('/') }}#webpage",
        "url": "{{ url()->current() }}",
        "name": "Describe360 - Present your profile!",
        "description": "Creating your online presence is made simple and affordable. Describe360 is a digital business card that allows you to create a professional online profile in minutes.",
        "isPartOf": {
            "@type": "WebSite",
            "@id": "{{ url('/') }}#website"
        },
        "breadcrumb": {
            "@type": "BreadcrumbList",
            "itemListElement": [
                {
                    "@type": "ListItem",
                    "position": 1,
                    "name": "Home",
                    "item": "{{ url('/') }}"
                }
            ]
        },
        "publisher": {
            "@type": "Organization",
            "@id": "{{ url('/') }}#organization",
            "name": "Devsdrop Studio",
            "logo": {
                "@type": "ImageObject",
                "url": "{{ asset('assets/img/logo.png') }}",
                "width": 200,
                "height": 60
            }
        },
        "keywords": [
            "Digital Business Card",
            "E-Visiting Card",
            "Simple Website"
        ]
    }
    </script>
    <script type="application/ld+json">
{
    "@context": "http://schema.org",
    "@type": "Organization",
    "name": "Describe 360",
    "alternateName": "Vcard",
    "url": "https://springgreen-hummingbird-762646.hostingersite.com/",
    "logo": "https://springgreen-hummingbird-762646.hostingersite.com/assets/images/infyom-logo.png",
    "contactPoint": {
        "@type": "ContactPoint",
        "telephone": "9876543210",
        "contactType": "customer service",
        "areaServed": "IN",
        "availableLanguage": ["en", "Tamil"]
    },
    "sameAs": [
        "https://www.facebook.com/describe360.xyz",
        "https://x.com/describe360",
        "https://www.instagram.com/describe360/",
        "https://www.linkedin.com/company/describe360/",
        "https://www.youtube.com/channel/UCnlWqfvfK65B8ojvdzhfFuA"
    ]
}
</script>
    <style>
        .navbar-brand img {
            height: 100px;
            /* Default height for desktop */
            width: auto;
            position: unset;
        }

        @media (max-width: 991.98px) {
            .navbar-brand img {
                height: 100%;
                /* Full height for mobile */
                max-height: 80px;
                /* Cap for mobile */
                width: auto;
                position: absolute;
                top: 20px;
            }
        }
    </style>
</head>

<body>
    <div class="@if (checkFrontLanguageSession() == 'ar') home1-rtl @endif">
        @include('front.layouts.header1')
        @yield('content')
        @include('front.layouts.footer1')
    </div>

    <script>
        $("#toogler-icon").click(function () {
            $(this).toggleClass("open");
        });
        $('.nav-btn').on('click', function (e) {
            e.preventDefault();
            if ($(this).hasClass('open')) {
                $('.new-home-nav').removeClass('d-none')
            } else {
                $('.new-home-nav').addClass('d-none')
            }
        })
    </script>

    <script>
        $(".pricing-slider").slick({
            autoplay: true,
            autoplaySpeed: 5000,
            dots: true,
            slidesToShow: 3,
            slidesToScroll: 1,
            arrows: false,
            responsive: [{
                breakpoint: 1200,
                settings: {
                    slidesToShow: 2,
                    centerMode: true,
                },
            },
            {
                breakpoint: 991,
                settings: {
                    slidesToShow: 1.7,
                    centerMode: true,
                },
            },
            {
                breakpoint: 768,
                settings: {
                    slidesToShow: 1,
                },
            },
            ],
        });
    </script>
    <script>
        $('.center-slider').slick({
            autoplay: true,
            autoplaySpeed: 1000,
            slidesToShow: 5,
            slidesToScroll: 1,
            centerMode: true,
            arrows: true,
            dots: false,
            speed: 300,
            centerPadding: '20px',
            infinite: true,
            autoplaySpeed: 5000,
            prevArrow: '<button class="slide-arrow prev-arrow" aria-label="prev-btn"><i class="fa-solid fa-arrow-left"></i></button>',
            nextArrow: '<button class="slide-arrow next-arrow" aria-label="next-btn"><i class="fa-solid fa-arrow-right"></i></button>',
            responsive: [{
                breakpoint: 992,
                settings: {
                    slidesToShow: 3,
                },
            },
            {
                breakpoint: 480,
                settings: {
                    slidesToShow: 1,
                },
            },

            ],
            // autoplay: true
        });
    </script>
    <script>
        $(".feature-slider").slick({
            // autoplay: true,
            autoplaySpeed: 1000,
            speed: 600,
            draggable: true,
            infinite: true,
            dots: false,
            slidesToShow: 4,
            slidesToScroll: 1,
            arrows: true,
            prevArrow: '<button class="slide-arrow prev-arrow" aria-label="prev-btn"><i class="fa-solid fa-chevron-left"></i></button>',
            nextArrow: '<button class="slide-arrow next-arrow" aria-label="next-btn"><i class="fa-solid fa-chevron-right"></i></button>',
            responsive: [{
                breakpoint: 1199,
                settings: {
                    slidesToShow: 3,
                },
            },
            {
                breakpoint: 992,
                settings: {
                    slidesToShow: 2,
                },
            },
            {
                breakpoint: 480,
                settings: {
                    slidesToShow: 1,
                },
            },

            ],

        });
    </script>
    <script>
        $(".testimonial-slider").slick({
            autoplay: true,
            autoplaySpeed: 1000,
            speed: 600,
            draggable: true,
            infinite: true,
            dots: false,
            slidesToShow: 1,
            slidesToScroll: 1,
            arrows: true,
            prevArrow: '<button class="slide-arrow prev-arrow" aria-label="prev-btn"><i class="fa-solid fa-chevron-left"></i></button>',
            nextArrow: '<button class="slide-arrow next-arrow" aria-label="prev-btn"><i class="fa-solid fa-chevron-right"></i></button>',
        });
    </script>
    <script>
        $(document).ready(function () {
            $('form[id="addEmail"]').on('submit', function (e) {
                e.preventDefault(); // Prevent the default form submission (page reload)

                let formData = $(this).serialize();
                console.log("Form data being sent:", formData); // Log the form data being sent

                $.ajax({
                    url: $(this).attr('action'),
                    method: 'POST',
                    data: formData,
                    dataType: 'json',
                    success: function (response) {
                        console.log("Success response:", response);
                        if (response.success) {
                            showPopup(response.message, 'success');
                            $('form[id="addEmail"]')[0].reset();
                        } else {
                            showPopup(response.message, 'error');
                        }
                    },
                    error: function (xhr, status, error) {
                        console.log("Error response:", xhr);
                        console.log("Status:", status);
                        console.log("Error:", error);
                        console.log("Response text:", xhr.responseText); // Log the raw response text
                        let errorMessage = 'An error occurred. Please try again.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        } else if (xhr.status === 422) {
                            errorMessage = 'The email has already subscribed.';
                        } else if (xhr.status === 403) {
                            errorMessage = 'CSRF token mismatch. Please refresh the page and try again.';
                        }
                        showPopup(errorMessage, 'error');
                    }
                });
            });
        });

        function showPopup(message, type) {
            const popup = $('#popupMessage');
            const popupText = $('#popupText');
            popupText.text(message);
            popup.removeClass('success error').addClass(type).fadeIn();
            setTimeout(closePopup, 3000); // Auto-close after 3 seconds
        }

        function closePopup() {
            $('#popupMessage').fadeOut();
        }
    </script>
    <!-- Contact Form JS -->
    <script>
        document.getElementById('myForm').addEventListener('submit', function (e) {
            e.preventDefault();

            const form = e.target;
            const data = new FormData(form);

            // Optional: Toastr settings
            toastr.options = {
                "closeButton": true,
                "progressBar": true,
                "positionClass": "toast-top-right",
                "timeOut": "5000"
            };

            console.log('Submitting contact form...');

            fetch("{{ route('contact.store') }}", {
                method: "POST",
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: data
            })
                .then(response => {
                    console.log('Raw response:', response);
                    return response.json();
                })
                .then(response => {
                    console.log('Parsed JSON:', response);
                    if (response.success) {
                        toastr.success(response.message); // 🎉 Success toast
                        form.reset();
                        console.log('Form submitted successfully.');
                    } else {
                        toastr.error("Something went wrong."); // ❌ Generic error
                        console.error('Backend error:', response);
                    }
                })
                .catch(async (error) => {
                    console.error('Fetch error:', error);
                    const res = await error.text();
                    try {
                        const errJson = JSON.parse(res);
                        let errors = Object.values(errJson.errors).flat().join(' ');
                        toastr.error(errors); // ❌ Validation errors
                        console.log('Validation errors:', errors);
                    } catch {
                        toastr.error('Unexpected error occurred.');
                        console.error('Error response:', res);
                    }
                });
        });
    </script>
    <script>
        $(document).ready(function () {
            // Handle "Show Plan Features" click with smooth animation
            $(document).on('click', '.see-more-plan-features', function () {
                var $pricingCard = $(this).closest('.pricing-card');
                var $allFeatures = $pricingCard.find('.all-features');
                var $seeMoreBtn = $pricingCard.find('.see-more-plan-features');
                var $lessMoreBtn = $pricingCard.find('.less-more-plan-features');

                // Remove d-none and slide down the additional features
                $allFeatures.removeClass('d-none').hide().slideDown(400, function () {
                    // After animation completes, toggle the buttons
                    $seeMoreBtn.addClass('d-none');
                    $lessMoreBtn.removeClass('d-none').hide().fadeIn(200);
                });
            });

            // Handle "Less Plan Features" click with smooth animation
            $(document).on('click', '.less-more-plan-features', function () {
                var $pricingCard = $(this).closest('.pricing-card');
                var $allFeatures = $pricingCard.find('.all-features');
                var $seeMoreBtn = $pricingCard.find('.see-more-plan-features');
                var $lessMoreBtn = $pricingCard.find('.less-more-plan-features');

                // Slide up the additional features
                $allFeatures.slideUp(400, function () {
                    // After animation completes, add d-none and toggle the buttons
                    $allFeatures.addClass('d-none');
                    $lessMoreBtn.addClass('d-none');
                    $seeMoreBtn.removeClass('d-none').hide().fadeIn(200);
                });
            });
        });
    </script>


<script>
    var Lang = new LangJs();
    Lang.setMessages({
        en: <?php echo json_encode(trans('js')); ?>
    });
    Lang.setLocale('en'); // Set the current locale
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>    
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Livewire Scripts -->
@livewireScripts
<!-- CSRF Token for AJAX -->
<meta name="csrf-token" content="{{ csrf_token() }}">
</body>

</html>