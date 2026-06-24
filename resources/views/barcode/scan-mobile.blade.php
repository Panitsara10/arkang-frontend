<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Scan Product</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f4f4;
        }

        video {
            width: 100%;
            height: auto;
            border-radius: 12px;
        }

        #productPage {
            display: none;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            background-color: white;
        }

        #productPage img {
            object-fit: cover;
            max-height: 300px;
            border-radius: 12px 12px 0 0;
            width: 100%;
        }

        .price-text {
            font-size: 1rem;
            color: #444;
        }

        .discount-text {
            font-size: 1.5rem;
            color: rgb(27 67 199) !important;
            font-weight: bold;
        }

        .product-title {
            font-size: 1.6rem;
            font-weight: bold;
            color: #333;
        }

        .btn-custom {
            background-color: #4a90e2;
            color: white;
            border-radius: 8px;
            transition: background-color 0.3s;
        }

        .btn-custom:hover {
            background-color: #357abd;
        }

        .details-list li {
            margin-bottom: 0.5rem;
            list-style-type: none;
            padding-left: 1rem;
            position: relative;
        }

        .details-list ul {
            padding: 0;
            list-style: none;
        }

        .details-list li::before {
            content: "•";
            color: #4a90e2;
            position: absolute;
            left: 0;
        }

        @media (max-width: 576px) {
            .product-title {
                font-size: 1.2rem;
            }

            .price-text,
            .discount-text {
                font-size: 1rem;
            }

            .btn-custom {
                padding: 0.4rem 1rem;
                font-size: 0.9rem;
            }
        }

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
    </style>
</head>

<body>
    <div class="container py-4">
        <!-- Scanner Section -->
        <div id="scannerSection" class="text-center mb-4">
            <h2 id="titleScan" class="fw-bold mb-3 text-primary">📱 Scan Product</h2>
            <button id="startScanBtn" class="btn btn-custom mb-3">🔍 Start Barcode Scanning</button>
            <div id="scannerContainer"></div>
            <div id="result" class="text-muted mt-3">Waiting to scan...</div>
        </div>

        <!-- Product Display Page -->
        <div id="productPage" class="card p-4 shadow-sm text-center">
            <img id="productImage" src="" class="img-fluid mb-3 rounded" alt="Product Image">
            <div class="p-2">
                <h4 id="productName" class="product-title text-dark mb-3"></h4>
                <div class="discount-text mb-3"><strong>Discount:</strong> <span id="productDiscount"></span> THB</div>
                <div class="price-text mb-1"><strong>Price:</strong> <span id="productPrice"></span> THB</div>
                <div id="productDescription" class="details-list"></div>
                <button class="btn btn-custom mt-3" id="scanAnotherBtn">🔄 Scan Another</button>
            </div>
        </div>
        <!-- Language Toggle -->
        {{-- <div id="langToggle" class="btn-group btn-group-sm d-flex justify-content-center mt-4">
            <button class="btn btn-outline-secondary" onclick="setLang('en')">EN</button>
            <button class="btn btn-outline-secondary" onclick="setLang('th')">TH</button>
        </div> --}}
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@ericblade/quagga2@latest/dist/quagga.min.js"></script>

    <!-- ZXing (QR Code Scanning) -->
    <script type="module">
        import {
            BrowserQRCodeReader
        }
        from 'https://cdn.jsdelivr.net/npm/@zxing/browser@0.0.10/+esm';

        let scanning = false;
        const scannerContainer = document.getElementById('scannerContainer');
        const resultText = document.getElementById('result');
        const scannerSection = document.getElementById('scannerSection');
        const productPage = document.getElementById('productPage');
        const productName = document.getElementById('productName');
        const productPrice = document.getElementById('productPrice');
        const productDiscount = document.getElementById('productDiscount');
        const productDescription = document.getElementById('productDescription');
        const productImage = document.getElementById('productImage');
        const scanAnotherBtn = document.getElementById('scanAnotherBtn');
        const translations = {
            en: {
                scanTitle: "Scan Product",
                waiting: "Waiting to scan...",
                scanAnother: "Scan Another",
                price: "Price",
                discount: "Discount",
                notFound: "Product not found"
            },
            th: {
                scanTitle: "สแกนสินค้า",
                waiting: "รอสแกนสินค้า...",
                scanAnother: "สแกนใหม่",
                price: "ราคา",
                discount: "ส่วนลด",
                notFound: "ไม่พบสินค้า"
            }
        };

        let currentLang = 'en';

        function setLang(lang) {
            currentLang = lang;
            const t = translations[lang];
            resultText.innerText = t.waiting;
        }

        window.setLang = setLang;
        setLang(currentLang);

        document.addEventListener('DOMContentLoaded', () => {
            const scanAnotherBtn = document.getElementById('scanAnotherBtn');
            if (scanAnotherBtn) {
                scanAnotherBtn.addEventListener('click', () => {
                    productPage.style.display = 'none';
                    scannerSection.style.display = 'block';
                    resultText.innerText = translations[currentLang].waiting;
                });
            }
        });

        document.getElementById('startScanBtn').addEventListener('click', () => {
            Quagga.init({
                inputStream: {
                    name: "Live",
                    type: "LiveStream",
                    target: scannerContainer,
                    constraints: {
                        facingMode: "environment"
                    }
                },
                decoder: {
                    readers: ["code_128_reader", ]
                }
            }, function(err) {
                if (err) {
                    console.error(err);
                    resultText.innerText = "Error initializing scanner.";
                    return;
                }
                Quagga.start();
                scanning = true;
            });

            Quagga.onDetected((data) => {
                const code = data.codeResult.code;
                console.log("Barcode detected: " + code);
                fetchProduct(code);
            });
        });

        function fetchProduct(code) {
            fetch(`/get-product/${code}`)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        showProduct(data.product);
                    } else {
                        alert(translations[currentLang].notFound);
                    }
                })
                .catch(err => console.error("Error fetching product:", err));
        }

        function showProduct(data) {
            scannerSection.style.display = 'none';
            productPage.style.display = 'block';
            productName.innerText = data.name;
            productPrice.innerText = data.price;
            productDiscount.innerText = data.discounted_price;
            productImage.src = data.image || 'https://via.placeholder.com/400x300?text=No+Image';

            let productDetails = data.details || [];

            const descriptionContainer = document.getElementById("productDescription");
            descriptionContainer.innerHTML = '';

            if (Array.isArray(productDetails) && productDetails.length > 0) {
                const ul = document.createElement('ul'); // Create a new <ul> element
                ul.classList.add('list-unstyled');

                productDetails.forEach((detail) => {
                    if (detail.value) { // Ensure there is a value to display
                        const li = document.createElement('li');
                        li.innerText = `${detail.label}: ${detail.value}`;
                        ul.appendChild(li);
                    }
                });

                descriptionContainer.appendChild(ul); // Add the <ul> to the container
            }
        }
    </script>

    {{-- <script type="module">
        window.resetScan = function() {
            document.getElementById('productPage').classList.remove('active');
            document.getElementById('scannerSection').style.display = 'block';
            document.getElementById('result').innerText = translations[currentLang].waiting;
        };
        document.getElementById('scanBtn').addEventListener('click', startScanning);

        import {
            BrowserMultiFormatReader
        } from 'https://cdn.jsdelivr.net/npm/@zxing/browser@0.0.10/+esm';

        const translations = {
            en: {
                scanTitle: "📱 Scan Product",
                startScan: "🔍 Start Scanning",
                waiting: "Waiting to scan...",
                notFound: "❌ Product not found.",
                error: "❌ Error fetching product.",
                discount: "After Discount:",
                scanAnother: "Scan Another",
                currency: "THB"
            },
            th: {
                scanTitle: "📱 สแกนสินค้า",
                startScan: "🔍 เริ่มสแกน",
                waiting: "รอสแกนสินค้า...",
                notFound: "❌ ไม่พบสินค้า",
                error: "❌ เกิดข้อผลพลาด",
                discount: "ราคาหลังหักส่วนลด:",
                scanAnother: "สแกนใหม่",
                currency: "บาท"
            }
        };

        let currentLang = 'en';

        function setLang(lang) {
            currentLang = lang;
            const t = translations[lang];
            document.getElementById('titleScan').innerText = t.scanTitle;
            document.getElementById('scanBtn').innerText = t.startScan;
            document.getElementById('result').innerText = t.waiting;
            document.getElementById('btnScanAgain').innerText = t.scanAnother;
            document.getElementById('currency').innerText = t.currency;
            // document.getElementById('productDiscountTag').innerHTML =
            //     `${t.discount} <span id="currency">${t.currency}</span>`;
            document.getElementById('discountLabel').innerText = t.discount;
            document.getElementById('currency').innerText = t.currency;
            document.getElementById('currency-product').innerText = t.currency;
        }


        window.setLang = setLang;
        setLang(currentLang);

        document.addEventListener('DOMContentLoaded', async () => {
            const scanBtn = document.getElementById('scanBtn');
            const videoElement = document.getElementById('video');
            const resultText = document.getElementById('result');
            const cameraSelect = document.getElementById('cameraSelect');
            const scannerSection = document.getElementById('scannerSection');
            const productPage = document.getElementById('productPage');
            const productName = document.getElementById('productName');
            const productPrice = document.getElementById('productPrice');
            const productDiscount = document.getElementById('productDiscount');
            const productDiscountPercent = document.getElementById('productDiscountPercent');
            const productDescription = document.getElementById('productDescription');
            const productImage = document.getElementById('productImage');
            const scanAgainBtn = document.getElementById('scanAgainBtn');

            let codeReader = new BrowserMultiFormatReader();
            let scanning = false;

            // Step 1: Pre-request camera access so labels can be visible
            try {
                await navigator.mediaDevices.getUserMedia({
                    video: true
                });
                const devices = await BrowserMultiFormatReader.listVideoInputDevices();
                devices.forEach((device, index) => {
                    const option = document.createElement('option');
                    option.value = device.deviceId;
                    option.text = device.label || `Camera ${index + 1}`;
                    cameraSelect.appendChild(option);
                });
                const backCam = devices.find(d => d.label.toLowerCase().includes('back'));
                if (backCam) cameraSelect.value = backCam.deviceId;
                else if (devices.length > 1) cameraSelect.selectedIndex = 1;
            } catch (e) {
                resultText.innerText = "❌ Please allow camera permission.";
                scanBtn.disabled = true;
                console.error(e);
                return;
            }

            scanBtn.addEventListener('click', () => {
                const selectedDeviceId = cameraSelect.value;
                resultText.innerText = "📷 Scanning...";
                videoElement.style.display = 'block';
                scanning = true;

                codeReader.decodeFromVideoDevice(selectedDeviceId, videoElement, async (result,
                    err) => {
                    if (result && scanning) {
                        scanning = false;
                        const code = result.text;
                        /* resultText.innerText = "✅ Scanned: " + code;
                        try {
                            codeReader.reset();
                        } catch (e) {
                            console.warn("⚠️ Error on reset():", e.message);
                        }
                        */
                        fetch('/get-product/' + code)
                            .then(res => {
                                if (!res.ok) throw new Error("HTTP error " + res
                                    .status);
                                return res.json();
                            })
                            .then(data => {
                                if (!data.success || !data.product) {
                                    resultText.innerText = translations[currentLang]
                                        .notFound;
                                    return;
                                }
                                const ribbon = document.getElementById(
                                    'discountRibbon');
                                const product = data.product;
                                const discountPercent = product.discount_percentage ??
                                    0;

                                if (discountPercent > 0) {
                                    ribbon.textContent = `-${discountPercent}%`;
                                    ribbon.className =
                                        `ribbon ${product.tag?.color_class ?? 'bg-danger'} text-white fw-bold`;
                                    ribbon.style.display = 'inline-block';
                                } else {
                                    ribbon.style.display = 'none';
                                }

                                scannerSection.style.display = 'none';
                                productPage.classList.add('active');

                                productName.innerText = product.name;
                                productPrice.innerText = product.price;

                                productDiscount.innerText = product.discounted_price ??
                                    '0.00';

                                productDescription.innerHTML = Array.isArray(product
                                        .details) ?
                                    product.details.map(d => `<li>${d}</li>`).join('') :
                                    "<li>No description available.</li>";

                                productImage.src = product.image ||
                                    'template/img/no-image.png';
                            })
                            .catch(err => {
                                // resultText.innerText = translations[currentLang].error;
                                console.error("❌ Fetch error:", err);
                            });
                    }
                });
            });
        });
    </script> --}}

</body>

</html>
