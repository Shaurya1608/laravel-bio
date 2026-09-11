<script>
            let prototypeTargetElement = null;
            window.isPrototypeModeActive = false;

            window.addEventListener('message', event => {
                if (event.data.type === 'ENABLE_PROTOTYPE_MODE') {
                    window.isPrototypeModeActive = true;
                } else if (event.data.type === 'DISABLE_PROTOTYPE_MODE') {
                    window.isPrototypeModeActive = false;

                    if (prototypeTargetElement) {
                        prototypeTargetElement.style.outline = '';
                        prototypeTargetElement = null;
                    }
                }
            })

            document.body.addEventListener('mouseover', function(event) {
                if (event.target.dataset.id && window.isPrototypeModeActive) {
                    event.target.style.backgroundColor = '#ABBDF9';
                    event.target.style.outline = '2px dashed #3E63DD';
                }
            })

            document.body.addEventListener('mouseout', function(event) {
                if (event.target.dataset.id && event.target !== prototypeTargetElement && window
                    .isPrototypeModeActive) {
                    event.target.style.backgroundColor = '';
                    event.target.style.outline = '';
                }
            });

            document.addEventListener('click', function(event) {
                if (!window.isPrototypeModeActive) return;

                if (event.target.dataset.id) {
                    event.preventDefault();
                    event.stopPropagation();

                    if (prototypeTargetElement) {
                        prototypeTargetElement.style.outline = '';
                    }

                    prototypeTargetElement = event.target;
                    event.target.style.outline = '2px dashed #3E63DD';

                    window.parent.postMessage({
                        id: '217798c5-0427-456f-887c-8800083c3193',
                        type: 'SELECT_PROTOTYPE_TARGET',
                        elementDataId: event.target.dataset.id,
                        nodeId: '217798c5-0427-456f-887c-8800083c3193'
                    }, '*');
                }
            })
        </script>

        <script>
            document.addEventListener('click', function(event) {
                let target = event.target;

                // Traverse up the DOM tree
                while (target && target !== document) {
                    const prototypeId = target.getAttribute('data-prototypeId');
                    if (prototypeId) {
                        event.preventDefault();
                        event.stopPropagation();

                        window.parent.postMessage({
                            id: '217798c5-0427-456f-887c-8800083c3193',
                            type: 'PROTOTYPE_TARGET_CLICKED',
                            prototypeId,
                            nodeId: '217798c5-0427-456f-887c-8800083c3193'
                        }, '*');

                        break; // Exit the loop once we've found and processed a matching element
                    }
                    target = target.parentElement; // Move up to the parent element
                }
            })
        </script>

        <script>
            // Formatted as { dataId: string, innerText: string }
            let trackedElementIdentifiers = []

            function createElementIdentifierKey(dataId, innerText) {
                return dataId + '-' + innerText
            }

            function getElementText(element) {
                let elementInnerText = element.innerText
                if (!elementInnerText && ['input', 'textarea'].includes(element.tagName.toLowerCase())) {
                    // Use placeholder for input or textarea elements
                    elementInnerText = element.getAttribute('placeholder') || ''
                }

                return elementInnerText
            }

            function getElementDataIdToRects(elementIdentifiers) {
                return Object.fromEntries(elementIdentifiers.map(({
                    dataId,
                    innerText
                }) => {
                    const matchingElements = Array.from(document.querySelectorAll('[data-id="' + dataId + '"]'))

                    if (matchingElements.length > 0) {
                        const key = createElementIdentifierKey(dataId, innerText)
                        const matchedElement = matchingElements.find(element => getElementText(element) ===
                            innerText) ?? matchingElements[0]

                        return [key, matchedElement.getBoundingClientRect()]
                    }

                    return undefined
                }).filter(Boolean))
            }

            function sendElementRects() {
                if (trackedElementIdentifiers.length === 0) {
                    return
                }

                const elementDataIdToRect = getElementDataIdToRects(trackedElementIdentifiers)

                window.parent.postMessage({
                    id: '217798c5-0427-456f-887c-8800083c3193',
                    type: 'ELEMENT_RECTS',
                    elementDataIdToRect,
                }, '*')
            }

            let animationFrameId = null

            function startAnimationFrameLoop() {
                if (animationFrameId !== null) {
                    return
                }

                function loop() {
                    if (trackedElementIdentifiers.length === 0) {
                        stopAnimationFrameLoop()
                        return
                    }

                    sendElementRects()
                    animationFrameId = requestAnimationFrame(loop)
                }

                animationFrameId = requestAnimationFrame(loop)
            }

            function stopAnimationFrameLoop() {
                if (animationFrameId !== null) {
                    cancelAnimationFrame(animationFrameId)
                    animationFrameId = null
                }
            }

            window.addEventListener('message', event => {
                if (event.data.hasOwnProperty('trackedElementIdentifiers') && Array.isArray(event.data
                        .trackedElementIdentifiers)) {
                    trackedElementIdentifiers = event.data.trackedElementIdentifiers
                    if (trackedElementIdentifiers.length > 0) {
                        startAnimationFrameLoop()
                    } else {
                        stopAnimationFrameLoop()
                    }
                }
            })

            const mutationObserver = new MutationObserver(() => {
                if (trackedElementIdentifiers.length > 0) {
                    startAnimationFrameLoop()
                }
            });

            mutationObserver.observe(document.body, {
                childList: true,
                subtree: true,
            });
        </script>

        <script>
    $(document).ready(function() {
        $('.c2').addClass('hidden');
        // Sabhi buttons par click event
        $('[data-id="element-467"]').on('click', function() {

            // 1. Saare buttons ko reset karo (Normal state)
            $('[data-id="element-467"]')
                .removeClass('bg-gold text-white scale-105')
                .addClass('bg-white/10 text-gray-300');

            // 2. Click kiye gaye button ko active karo
            $(this)
                .addClass('bg-gold text-white scale-105')
                .removeClass('bg-white/10 text-gray-300');

            // 3. Tier Name uthao aur clean karo (Space wagera hatao)
            const tierName = $(this).text().trim();

            // Title update karo
            $('[data-id="element-475"]').text(tierName + " Sponsor");

            // 4. Content Switch Logic
            $('.c1, .c2, .c3, .c4').addClass('hidden'); // Pehle dono chupao

            if (tierName) {
                // Radio button select karne ke liye filter use karenge (Case Insensitive safety ke liye)
                $('input[name="category"]').each(function() {
                    if ($(this).val().trim().toLowerCase() === tierName.toLowerCase()) {
                        $(this).prop('checked', true);
                    }
                });

                // Sections toggle
                $('.c2').addClass('hidden');
                $('.c1').removeClass('hidden');
            }

            $('.qr_div').addClass('hidden');
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('sponsorship-modal');
        const closeBtn = document.getElementById('close-modal');
        const allGrabButtons = document.querySelectorAll('[data-id="element-511"]');

        // 1. Har button jo page par hai, usse popup khulega
        allGrabButtons.forEach(btn => {
            // Sirf un buttons ko target karna jo form ke andar NAHI hain
            if (!btn.closest('form')) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    modal.classList.remove('hidden');
                    document.body.style.overflow = 'hidden';
                    //$('.c1').removeClass('hidden');
                    $('.c1:first').prop('checked', true);
                    $('#modal-title').text('Sponsorship Opportunities');
                    $('.qr_div').addClass('hidden');
                });
            }
        });

        // 2. Close button
        closeBtn.onclick = function() {
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
            $('.c1,.c2,.c3').addClass('hidden');
            $('.c1').removeClass('hidden');
            $('.c1:first').prop('checked', true);
            $('#spr_form')[0].reset();
        };

        // 3. Bahar click karne par band hona
        window.onclick = function(event) {
            if (event.target == modal) {
                closeBtn.onclick();
                $('#spr_form')[0].reset();
            }
        };
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const btn = document.getElementById('hamburger-btn');
        const menu = document.getElementById('mobile-menu-list');

        if (btn && menu) {
            btn.onclick = () => menu.classList.toggle('hidden');
        }

        // Link pe click karte hi menu band ho jaye
        const links = menu.querySelectorAll('a, button');
        links.forEach(l => {
            l.onclick = () => menu.classList.add('hidden');
        });
    });
</script>
<script>
    $(document).ready(function() {
        var spr_title = $('#modal-title').text();
        $('.qr_div').addClass('hidden');
        $(document).on('click', '.pay_now', function(e) {
            e.preventDefault();

            let btn = $(this);
            let form = btn.closest('form')[0];
            let formData = new FormData(form);

            // --- Strict Mobile Validation ---
            let phone = $('input[name="phone"]').val().trim();
            let phoneRegex = /^[6-9]\d{9}$/; // Starts with 6-9 and exactly 10 digits

            // --- All required fields list ---
            let company = $('input[name="company"]').val().trim();
            let contact = $('input[name="contactPerson"]').val().trim();
            let email = $('input[name="email"]').val().trim();

            // 1. Check if empty
            if (!company || !contact || !email || !phone) {
                Swal.fire({
                    icon: 'error',
                    title: 'Required Fields',
                    text: 'Please Fill up all required details!',
                    confirmButtonColor: '#1B4332'
                });
                return false;
            }

            // 2. Strict 10 Digit Check
            //if (!phoneRegex.test(phone)) {
            //     Swal.fire({
            //         icon: 'warning',
            //         title: 'Invalid Phone Number',
            //         text: 'Please enter a valid 10-digit Indian mobile number.',
            //         confirmButtonColor: '#1B4332'
            //     });
            //     $('input[name="phone"]').focus().addClass('border-red-500');
            //     return false;
            // }

            // --- AJAX Start ---
            $.ajax({
                url: "{{ url('/save-sponsorship') }}",
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                beforeSend: function() {
                    btn.html('<span class="animate-pulse">Processing...</span>').attr(
                        'disabled', true).addClass('opacity-50');
                    $('input').removeClass('border-red-500');
                },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Thank You For Showing Interest.',
                        html: response.message,
                        showConfirmButton: true,
                        confirmButtonColor: '#1B4332'
                    }).then(() => {
                        $('#sponsorship-modal').addClass('hidden');
                        form.reset();
                        $('input[name="logo"]').val(''); // Input khali karo
                        $('#logo-preview-container').addClass(
                            'hidden'); // Preview chhupao
                        $('#logo-preview').attr('src', '#');
                        btn.text('REGISTER NOW').attr('disabled', false)
                            .removeClass(
                                'opacity-50');
                        if (response.redirect_url) window.location.href = response
                            .redirect_url;
                    });
                },
                error: function(xhr) {
                    btn.text('REGISTER NOW').attr('disabled', false).removeClass(
                        'opacity-50');

                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        let errorList = '';
                        $.each(errors, function(key, value) {
                            errorList += `• ${value[0]}<br>`;
                        });
                        Swal.fire({
                            icon: 'error',
                            title: 'Validation Error',
                            html: `<div style="text-align:left;">${errorList}</div>`,
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Something went wrong on the server.'
                        });
                    }
                }
            });
        });

        $(document).on('input', 'input[name="phone"]', function() {
            // Sirf 0-9 numbers allow karega, baki sab (spaces, symbols, letters) hata dega
            this.value = this.value.replace(/[^0-9]/g, '');
        });

    });
    $(document).ready(function() {
        // Jab user file select kare
        $('input[name="logo"]').on('change', function() {
            const file = this.files[0];
            if (file) {
                // Check karein ki file image hi hai
                if (!file.type.startsWith('image/')) {
                    Swal.fire("Bhai, sirf image file (PNG, JPG) hi upload karein!");
                    $(this).val('');
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#logo-preview').attr('src', e.target.result);
                    $('#logo-preview-container').removeClass('hidden'); // Preview dikhao
                }
                reader.readAsDataURL(file);
            }
        });

        // Logo remove karne ka logic
        $('#remove-logo').on('click', function() {
            $('input[name="logo"]').val(''); // Input khali karo
            $('#logo-preview-container').addClass('hidden'); // Preview chhupao
            $('#logo-preview').attr('src', '#');
        });

        $('.scroll-btn').on('click', function(e) {
            // Default behavior ko rokna (taki URL change na ho)
            e.preventDefault();

            // Target ID nikalna
            var target = $(this).data('target');

            // Check karna ki section maujood hai ya nahi
            if ($(target).length) {
                $('html, body').animate({
                    scrollTop: $(target).offset().top -
                        80 // -80 isliye taki upar thoda space rahe (Header ke liye)
                }, 1000); // 1000ms = 1 second ki speed
            }
        });
        $('.grab-now-btn').on('click', function() {
            // 1. Value uthao aur Clean karo (Trim space hata deta hai)
            let cat = $(this).attr('data-type') || $(this).data('type');
            cat = cat.trim();

            // Debugging ke liye alert (Check karo ki value wahi hai jo input ki value hai)
            // alert("Selecting: " + cat);

            if (cat) {
                // 2. Radio select karo (Value aur Case dono handle karega)
                $('input[name="category"]').each(function() {
                    // alert($(this).val().toLowerCase());
                    if ($(this).val().toLowerCase() === cat.toLowerCase()) {
                        $(this).prop('checked', true);

                    }
                });

                // 3. Modal aur Sections Toggle
                $('#sponsorship-modal').removeClass('hidden');

                // Pehle dono hide, phir c2 show
                $('.c1, .c2, .c3, .c4').addClass('hidden');
                $('.c2').removeClass('hidden');
                $('#modal-title').text('Delegate Registration');
                $('.qr_div').removeClass('hidden');
            }
        });
        $('.grab-now-btn1').on('click', function() {
            // 1. Value uthao aur Clean karo (Trim space hata deta hai)
            let cat = $(this).attr('data-type') || $(this).data('type');
            cat = cat.trim();

            // Debugging ke liye alert (Check karo ki value wahi hai jo input ki value hai)
            // alert("Selecting: " + cat);

            if (cat) {
                // 2. Radio select karo (Value aur Case dono handle karega)
                $('input[name="category"]').each(function() {
                    // alert($(this).val().toLowerCase());
                    if ($(this).val().toLowerCase() === cat.toLowerCase()) {
                        $(this).prop('checked', true);

                    }
                });

                // 3. Modal aur Sections Toggle
                $('#sponsorship-modal').removeClass('hidden');

                // Pehle dono hide, phir c2 show
                $('.c1, .c2, .c3, .c4').addClass('hidden');
                $('.c4').removeClass('hidden');
                $('#modal-title').text('Business Opportunities');
                $('.qr_div').addClass('hidden');
            }
        });
        $('.grab-now-btn1_ex').on('click', function() {
            // 1. Value uthao aur Clean karo (Trim space hata deta hai)
            let cat = $(this).attr('data-type') || $(this).data('type');
            cat = cat.trim();

            // Debugging ke liye alert (Check karo ki value wahi hai jo input ki value hai)
            // alert("Selecting: " + cat);

            if (cat) {
                // 2. Radio select karo (Value aur Case dono handle karega)
                $('input[name="category"]').each(function() {
                    // alert($(this).val().toLowerCase());
                    if ($(this).val().toLowerCase() === cat.toLowerCase()) {
                        $(this).prop('checked', true);

                    }
                });

                // 3. Modal aur Sections Toggle
                $('#sponsorship-modal').removeClass('hidden');

                // Pehle dono hide, phir c2 show
                $('.c1, .c2, .c3, .c4').addClass('hidden');
                $('.c3').removeClass('hidden');
                $('#modal-title').text('Exhibition Stall Booking');
                $('.qr_div').removeClass('hidden');
            }
        });
    });

    function switchCurrency(type) {
        // 1. Hidden input ki value update karo
        $('#currency_type').val(type);

        // 2. Dono buttons se active classes hatao
        $('.currency-btn').removeClass('bg-white shadow text-forest').addClass('text-gray-500 hover:text-gray-900');

        // 3. Jo select hua hai uspe active classes lagao
        if (type === 'INR') {
            $('#btn-inr').addClass('bg-white shadow text-forest').removeClass('text-gray-500 hover:text-gray-900');
        } else {
            $('#btn-usd').addClass('bg-white shadow text-forest').removeClass('text-gray-500 hover:text-gray-900');
        }

        // console.log("Currency switched to: " + type); // Check karne ke liye
    }

    document.querySelectorAll('.accordion-btn').forEach(button => {
        button.addEventListener('click', () => {
            const content = button.nextElementSibling;
            const icon = button.querySelector('.icon');

            // Close all others
            document.querySelectorAll('.accordion-content').forEach(c => {
                if (c !== content) c.classList.add('hidden');
            });
            document.querySelectorAll('.icon').forEach(i => {
                if (i !== icon) i.textContent = '+';
            });

            // Toggle current
            content.classList.toggle('hidden');
            icon.textContent = content.classList.contains('hidden') ? '+' : '−';
        });
    });
</script>
<script>
$(document).ready(function() {
    // Target Date: 14 May 2026
    const targetDate = new Date("May 14, 2026 00:00:00").getTime();

    const timer = setInterval(function() {
        const now = new Date().getTime();
        const distance = targetDate - now;

        // Time calculations for days, hours, minutes and seconds
        const d = Math.floor(distance / (1000 * 60 * 60 * 24));
        const h = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const m = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const s = Math.floor((distance % (1000 * 60)) / 1000);

        // Result output using jQuery
        $('#days').text(d < 10 ? "0" + d : d);
        $('#hours').text(h < 10 ? "0" + h : h);
        $('#minutes').text(m < 10 ? "0" + m : m);
        $('#seconds').text(s < 10 ? "0" + s : s);

        // If the countdown is finished
        if (distance < 0) {
            clearInterval(timer);
            $('#countdown-timer').html("<span class='text-white'>Event Started!</span>");
        }
    }, 1000);
});
</script>
