@extends('layouts.app')

@section('content')
    <div
        class="container-fluid d-flex flex-column align-items-center justify-content-center min-vh-100 bg-light text-center">

        <!-- Scan Barcode Label & Icon -->
        <div class="mb-3">
            <img id="barcode-icon" src="{{ url('template/img/scan-icon.png') }}" alt="Scan Barcode" class="mb-3">
            <h3 id="scan-text" class="fw-bold text-dark">{{ __('messages.scan_barcode_here') }}</h3>
        </div>

        <!-- Barcode Input -->
        <div class="input-group w-50 px-3">
            <input type="text" id="barcode-input" class="form-control text-center fs-4 py-3 shadow-sm"
                placeholder="🔍 {{ __('messages.scan_barcode_here') }}" autofocus oninput="convertToUppercase()"
                onchange="handleBarcodeChange()">
        </div>

        <!-- Store Logo -->
        <div id="store-logo" class="text-center mt-3">
            <img src="{{ url('template/img/logo-icon.png') }}" alt="Store Logo" class="img-fluid">
        </div>

        <!-- Product Display Section -->
        <div id="product-details" class="card shadow-lg p-4 text-center mt-4 w-100 mb-3 d-none">
            <div class="row g-4 align-items-center">
                <!-- Product Image -->
                <div class="col-lg-5 col-md-6 text-center">
                    <img id="product-image" class="img-fluid rounded shadow-sm"
                        style="max-width: 100%; height: auto; max-height: 400px;"
                        onerror="this.onerror=null; this.src='{{ url('template/img/no-image.png') }}';">
                </div>

                <!-- Product Details -->
                <div class="col-lg-7 col-md-6 text-start">
                    <h5 id="product-name" class="text-dark"></h5>

                    <div class="d-flex align-items-center justify-content-between">
                        <p class="fs-4 fw-bold text-blue" style="margin-bottom:0" id="price-container">
                            <strong id="discount-label">{{ __('messages.after_discount_price') }}</strong> <span
                                id="discount-price"></span>
                            <span id="currency-discount">{{ __('messages.thb') }}</span>
                        </p>

                        <!-- Discount Badge -->
                        <span id="price-tag" class="badge fs-5 py-2 px-4"
                            style="position: absolute;top:20px; right:20px"></span>
                    </div>

                    <p class="fs-5 text-secondary">
                        <strong id="price-label">{{ __('messages.tag_price') }}</strong> <span class="fw-bold"
                            id="product-price"></span> <span id="currency">{{ __('messages.thb') }}</span>
                    </p>

                    <!-- Product panels -->
                    <div class="accordion" id="productPanels">
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <a class="accordion-button" href="#productInfo" role="button" data-bs-toggle="collapse"
                                    aria-expanded="true" aria-controls="productInfo">
                                    <i class="ci-announcement text-muted fs-lg align-middle mt-n1 me-2"></i><span
                                        id="product-info">{{ __('messages.product_info') }}</span>
                                </a>
                            </h3>
                            <div class="accordion-collapse collapse show" id="productInfo" data-bs-parent="#productPanels">
                                <div class="accordion-body">
                                    <div id="product-description-container">
                                        <ul id="product-description" class="fs-sm ps-4" style="margin-bottom:0px"></ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <!-- Language Switch -->
        {{-- <div class="text-center w-100 mt-3"> --}}
        {{-- <button class="btn btn-outline-primary btn-sm me-2" onclick="switchLanguage('en')">🇬🇧 English</button>
            <button class="btn btn-outline-success btn-sm" onclick="switchLanguage('th')">🇹🇭 ภาษาไทย</button> --}}
        {{-- <a href="{{ url('/lang/en') }}" class="btn btn-outline-primary btn-sm me-2">🇬🇧 English</a>
            <a href="{{ url('/lang/th') }}" class="btn btn-outline-success btn-sm">🇹🇭 ภาษาไทย</a> --}}
        {{-- </div> --}}
        <!-- Language Switch -->
        <div class="text-center w-100 mt-3">
            <button class="btn btn-outline-primary btn-sm me-2" onclick="changeLanguage('en')">🇬🇧 English</button>
            <button class="btn btn-outline-success btn-sm" onclick="changeLanguage('th')">🇹🇭 ภาษาไทย</button>
        </div>
    </div>

    <!-- SweetAlert2 Library -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- CSS for Price Tags -->
    <style>
        .bg-greenery {
            background-color: #88b04b;
        }

        .bg-rose-quartz {
            background-color: #f7caca;
        }

        .bg-amber {
            background-color: #f5b493;
        }

        .text-blue {
            color: rgb(27 67 199) !important;
        }

        .bg-grey {
            background-color: #c1c1c1
        }

        .fadeIn {
            animation: fadeIn 0.5s;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Ensure the page content scales properly */
        .container-fluid {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        /* Responsive Barcode Icon */
        #barcode-icon {
            width: 180px;
            /* Default */
        }

        /* Responsive Product Details Width */
        #product-details {
            width: 100%;
            max-width: 1000px;
        }

        /* Default max-height for large screens */
        #product-image {
            max-width: 100%;
            height: auto;
        }

        @media (max-width: 1499px) {
            #barcode-icon {
                width: 120px;
                /* Reduce barcode icon size */
            }

            #product-details {
                max-width: 800px;
                /* Reduce product details width */
            }

            #product-image {
                max-height: 250px;
                /* Reduce image size */
            }
        }

        /* Adjust UI for screens below 1200px */
        @media (max-width: 1199px) {
            #barcode-icon {
                width: 140px;
                /* Reduce barcode icon size */
            }

            #product-details {
                max-width: 850px;
                /* Reduce product details width */
            }

            #product-image {
                max-height: 300px;
                /* Reduce image size */
            }
        }

        /* Adjust UI for tablets */
        @media (max-width: 991px) {
            #barcode-icon {
                width: 120px;
            }

            #product-details {
                max-width: 750px;
            }

            #product-image {
                max-height: 250px;
            }
        }

        /* Adjust UI for mobile phones */
        @media (max-width: 767px) {
            #barcode-icon {
                width: 100px;
            }

            #product-details {
                max-width: 90%;
            }

            #product-image {
                max-height: 200px;
            }
        }
    </style>

    <script>
        let language = '{{ app()->getLocale() }}';
        let languageText = {
            warningTitle: @json(__('messages.barcode_warning')),
            warningText: @json(__('messages.barcode_hint')),
            errorTitle: @json(__('messages.barcode_not_found')),
            errorText: @json(__('messages.barcode_not_found_text')),
            fetchErrorTitle: @json(__('messages.error_title')),
            fetchErrorText: @json(__('messages.error_text'))
        };

        function convertToUppercase() {
            let input = document.getElementById("barcode-input");
            input.value = input.value.toUpperCase(); // Convert input to uppercase
        }

        function changeLanguage(locale) {
            fetch(`/lang/${locale}`, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Now, get the current barcode and re-fetch product details with the new language
                        const barcode = document.getElementById('product-name').innerText;
                        if (barcode) {
                            fetch(`/get-product/${barcode}`)
                                .then(response => response.json())
                                .then(productData => {
                                    if (productData.success) {
                                        updateLanguageContent(locale, productData.product.details);
                                    }
                                })
                                .catch(error => console.error('Product fetch failed:', error));
                        } else {
                            updateLanguageContent(locale, []); // If no product is scanned yet
                        }
                    }
                })
                .catch(error => console.error('Language switch failed:', error));
        }


        function updateLanguageContent(locale, productDetails = null) {
            // console.log(productDetails);
            const translations = {
                'en': {
                    scan_barcode_here: "Scan Barcode Here",
                    after_discount_price: "After Discount Price",
                    tag_price: "Tag Price",
                    product_info: "Product Info",
                    details: [
                        "Material", "Plating", "Gemstone", "Size", "Height", "Width", "Depth", "Weight",
                    ]
                },
                'th': {
                    scan_barcode_here: "สแกนบาร์โค้ดที่นี่",
                    after_discount_price: "ราคาหลังหักส่วนลด",
                    tag_price: "ราคาป้าย",
                    product_info: "ข้อมูลสินค้า",
                    details: [
                        "วัสดุ", "ปลายทาง", "เพิ่มเติม", "ขนาด", "สูง", "กว้าง", "ยาว", "น้ําหนัก",
                    ]
                }
            };

            const texts = translations[locale];
            document.getElementById("scan-text").innerText = texts.scan_barcode_here;
            document.getElementById("barcode-input").placeholder = texts.scan_barcode_here;
            document.getElementById("price-label").innerText = texts.tag_price;
            document.getElementById("discount-label").innerText = texts.after_discount_price;
            document.getElementById("product-info").innerText = texts.product_info;

            const descriptionContainer = document.getElementById("product-description");
            if (!descriptionContainer) {
                console.error('Element with ID "product-description" not found.');
                return; // Stop execution if the element is not found
            }

            descriptionContainer.innerHTML = ''; // Clear existing details

            if (productDetails && productDetails.length > 0) {
                const ul = document.createElement('ul'); // Create a new <ul> element

                productDetails.forEach((detail, index) => {
                    if (detail.value) { // Ensure there is a value to display
                        const li = document.createElement('li');
                        li.innerText = `${texts.details[index]}: ${detail.value}`;
                        ul.appendChild(li);
                    }
                });

                descriptionContainer.appendChild(ul); // Add the <ul> to the container
            }
        }

        function switchLanguage(lang) {
            fetch(`/lang/${lang}`, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.lang) {
                        // Change the texts dynamically without reloading the page
                        document.getElementById("scan-text").innerText = data.lang === 'th' ? "สแกนบาร์โค้ดที่นี่" :
                            "Scan Barcode Here";
                        document.getElementById("barcode-input").placeholder = data.lang === 'th' ?
                            "🔍 กรุณาสแกนบาร์โค้ด..." : "🔍 Scan Barcode Here...";
                        document.getElementById("price-label").innerText = data.lang === 'th' ? "ราคาป้าย:" :
                            "Tag Price:";
                        document.getElementById("discount-label").innerText = data.lang === 'th' ?
                            "ราคาหลังหักส่วนลด:" : "After Discount Price:";
                        document.getElementById("currency").innerText = data.lang === 'th' ? "บาท" : "THB";
                        document.getElementById("currency-discount").innerText = data.lang === 'th' ? "บาท" : "THB";
                        document.getElementById("product-info").innerHTML = data.lang === 'th' ? "ข้อมูลสินค้า" :
                            "Product Info";
                    }
                })
                .catch(error => console.error('Error switching language:', error));
        }

        // Detect barcode input change
        function handleBarcodeChange() {
            let barcode = document.getElementById('barcode-input').value.trim();
            if (barcode) {
                fetchProduct(barcode);
            }
        }

        // Fetch Product from Laravel Backend
        async function fetchProduct(barcode) {
            if (!barcode) {
                Swal.fire({
                    icon: 'warning',
                    title: languageText.warningTitle,
                    text: languageText.warningText,
                });
                return;
            }

            try {
                let response = await fetch(`/get-product/${barcode}`);
                let data = await response.json();

                if (data.success) {
                    document.getElementById('store-logo').style.display = 'none';
                    document.getElementById('product-image').src = data.product.image ||
                        '{{ url('template/img/no-image.png') }}';
                    document.getElementById('product-name').innerText = data.product.name;
                    document.getElementById('product-price').innerText = data.product.price;
                    document.getElementById('discount-price').innerText = data.product.discounted_price;
                    document.getElementById('price-container').style.display = data.product.oneprice > 0 ? 'none' :
                        'block';

                    let discountTag = data.product.tag;
                    let priceTag = document.getElementById('price-tag');
                    priceTag.innerText = `${data.product.tag.discount_tag}% ${language === 'th' ? 'ส่วนลด' : 'OFF'}`;
                    priceTag.className = `badge fs-6 py-2 px-3 ${discountTag.color_class}`;

                    let descriptionContainer = document.getElementById("product-description");
                    descriptionContainer.innerHTML = ''; // Clear old data
                    let productPanels = document.getElementById('productPanels');

                    // Check if product details exist and are not empty
                    if (data.product.details.length > 0) {
                        // descriptionContainer.innerHTML = data.product.details.map(detail => `<li>${detail}</li>`).join(
                        //     "");
                        data.product.details.forEach(detail => {
                            let li = document.createElement('li');
                            li.innerText = `${detail.label}: ${detail.value}`;
                            descriptionContainer.appendChild(li);
                        });
                        // productPanels.style.display = 'block'; // Ensure panel is visible
                    } else {
                        descriptionContainer.innerHTML =
                            `<li>${language === 'th' ? 'ไม่มีข้อมูลสินค้า' : 'No product details available'}</li>`;
                        productPanels.style.display = 'none'; // Hide if no details
                    }

                    document.getElementById('product-details').classList.remove("d-none");
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: languageText.errorTitle,
                        text: languageText.errorText,
                        timer: 1500,
                        timerProgressBar: true,
                        showConfirmButton: false
                    });
                }
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: languageText.fetchErrorTitle,
                    text: languageText.fetchErrorText,
                    timer: 2500,
                    timerProgressBar: true,
                    showConfirmButton: false
                });
            }
            setTimeout(() => {
                document.getElementById('barcode-input').value = "";
                document.getElementById('barcode-input').focus();
            }, 1500);
        }

        // Reset Scanner for New Scan
        function resetScanner() {
            document.getElementById('barcode-input').value = "";
            document.getElementById('barcode-input').focus();
        }
    </script>
@endsection
