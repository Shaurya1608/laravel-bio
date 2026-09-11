<div id="muti_step_model"
    style="position: fixed; inset: 0; z-index: 9999; background: rgba(0,0,0,0.85); display: none; align-items: center; justify-content: center; padding: 15px;">
    <div style="background: white; width: 100%; max-width: 650px; border-radius: 12px; overflow: hidden;">

        <div
            style="background: #1b4332; padding: 15px 20px; color: white; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin:0; font-size: 18px;" class="step_heading">Application Form</h3>
            <button onclick="toggleModal(false)"
                style="background:none; border:none; color:white; cursor:pointer; font-size:28px;">&times;</button>
        </div>

        <div style="display: flex; background: #f9fafb;">
            <div id="ind-1" class="step-indicator active">01 DETAILS</div>
            <div id="ind-2" class="step-indicator">02 CATEGORY & PAYMENT</div>
        </div>

        <div style="padding: 25px; max-height: 75vh; overflow-y: auto;">
            <form id="multi_spr_form" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="main_category" id="hidden_main_cat">
                <input type="hidden" name="lead_id" id="application_id">

                <div id="step-1" class="step-content active">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div style="grid-column: span 2;"><label style="font-size: 11px; font-weight: bold;">COMPANY
                                NAME *</label><input type="text" name="multi_company" class="input-field req"></div>
                        <div><label style="font-size: 11px; font-weight: bold;">CONTACT PERSON *</label><input
                                type="text" name="multi_contactPerson" class="input-field req"></div>
                        <div><label style="font-size: 11px; font-weight: bold;">DESIGNATION *</label><input
                                type="text" name="multi_designation" class="input-field req"></div>
                        <div>
                            <label style="font-size: 11px; font-weight: bold;">PHONE *</label>
                            <input type="text" name="multi_phone" id="phone_num" class="input-field req"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                onkeypress="return (event.charCode >= 48 && event.charCode <= 57)">
                        </div>
                        <div><label style="font-size: 11px; font-weight: bold;">EMAIL *</label><input type="email"
                                name="multi_email" class="input-field req"></div>
                        <div style="grid-column11: span 22;" class="hidden"><label
                                style="font-size: 11px; font-weight: bold;">ADDRESS
                                *</label>
                            <textarea name="multi_address" rows="2" class="input-field req1"></textarea>
                        </div>
                    </div>
                    <button type="button" id="btn_step1" onclick="handleStep1()"
                        style="width: 100%; background: #1b4332; color: white; padding: 14px; border: none; border-radius: 6px; margin-top: 20px; cursor: pointer; font-weight: bold;">NEXT</button>
                </div>

                <div id="step-2" class="step-content">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div style="grid-column: span 2;"><span id="display_main_cat" class="main-cat-badge"></span>
                        </div>
                        <div><label style="font-size: 11px; font-weight: bold;">CITY </label><input type="text"
                                name="multi_city" class="input-field req_no"></div>
                        <div><label style="font-size: 11px; font-weight: bold;">STATE </label><input type="text"
                                name="multi_state" class="input-field req_no"></div>
                        <div><label style="font-size: 11px; font-weight: bold;">GST NUMBER </label><input type="text"
                                name="multi_gst" class="input-field req_no"></div>

                        <div>
                            <label style="font-size: 11px; font-weight: bold;">UPLOAD LOGO</label>
                            <input type="file" name="multi_logo" id="logo_input" class="input-field"
                                accept="image/*">

                            <div id="logo_preview_container"
                                style="display:none; position: relative; margin-top: 10px; width: 80px; height: 80px; border: 1px solid #ddd; padding: 5px; border-radius: 5px;">
                                <img id="logo_preview" src="#" alt="Logo"
                                    style="width: 100%; height: 100%; object-fit: contain;">
                                <button type="button" id="remove_logo"
                                    style="position: absolute; top: -10px; right: -10px; background: red; color: white; border-radius: 50%; border: none; width: 22px; height: 22px; cursor: pointer; font-size: 12px; font-weight: bold;">&times;</button>
                            </div>
                        </div>

                        <div style="grid-column: span 2;">
                            @php $items = ['Regular Pass'=>1600, 'Standard Pass'=>4000, 'Premium Pass'=>6400, 'Exhibition'=>16000, 'Trading Table'=>75000, 'Meeting Room'=>100000]; @endphp
                            @foreach ($items as $name => $price)
                                @php $slug = str_replace(' ', '_', $name); @endphp
                                <div class="addon-row item-row-{{ $slug }}"
                                    style="display:none; align-items:center; justify-content:space-between; background:#f8fafc; padding:10px; border-radius:8px; margin-bottom:8px; border:1px solid #e2e8f0;">
                                    <label
                                        style="display:flex; align-items:center; gap:8px; font-size:13px; font-weight:bold;">
                                        <input type="checkbox" name="selected_items[]" value="{{ $name }}"
                                            data-price="{{ $name == 'Exhibition' ? $price * 9 : $price }}"
                                            class="item-check">
                                        @if ($name == 'Exhibition')
                                            Exibition Stall (3X3 meter) (Rs.16,000-/per Sq.Meter)
                                        @else
                                            {{ $name }} (₹{{ number_format($price) }})
                                        @endif

                                    </label>
                                    <select name="qty_{{ strtolower($slug) }}" class="qty-select input-field v-hidden"
                                        style="width:70px; margin:0;">
                                        @for ($i = 1; $i <= 19; $i++)
                                            <option value="{{ $i }}">{{ $i }}</option>
                                        @endfor
                                    </select>
                                </div>
                            @endforeach
                        </div>
                        <div style="margin-bottom: 15px;">
                            <label style="font-size: 11px; font-weight: bold; color: #374151;">COUPON CODE</label>
                            <div style="display: flex; gap: 5px; margin-top: 5px;">
                                <input type="text" id="coupon_input" class="input-field" placeholder="Enter code"
                                    style="margin-top: 0; flex: 1; height: 38px; text-transform: uppercase;">

                                <button type="button" id="btn_apply_coupon" onclick="applyCoupon()"
                                    style="background: #1b4332; color: white; border: none; padding: 0 12px; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: bold; height: 38px; transition: 0.3s;">
                                    APPLY
                                </button>

                                <button type="button" id="btn_remove_coupon" onclick="removeCoupon()"
                                    style="display: none; background: #be123c; color: white; border: none; padding: 0 12px; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: bold; height: 38px;">
                                    REMOVE
                                </button>
                            </div>
                            <small id="coupon_msg"
                                style="font-size: 10px; margin-top: 4px; display: block; font-weight: 500;"></small>
                            <input type="hidden" name="applied_coupon" id="applied_coupon_val">
                        </div>
                        <div style="grid-column: span 2;" class="bill-summary">
                            <div style="display: flex; justify-content: space-between;">
                                <span>Subtotal:</span><strong>₹<span id="txt_subtotal">0</span></strong>
                            </div>
                            <div style="display: flex; justify-content: space-between;"><span>GST
                                    (18%):</span><strong>₹<span id="txt_gst">0</span></strong></div>
                            <div id="row_discount"
                                style="display: none; justify-content: space-between; color: #dc2626; font-size: 14px;">
                                <span>Discount <span id="txt_disc_percent"></span>:</span>
                                <strong>-₹<span id="txt_discount">0</span></strong>
                            </div>
                            <hr style="margin: 8px 0; border: 0; border-top: 1px solid #bbf7d0;">
                            <div
                                style="display: flex; justify-content: space-between; font-size: 18px; color: #166534;">
                                <strong>Total:</strong><strong>₹<span id="txt_total">0</span></strong>
                            </div>
                        </div>

                    </div>
                    <div style="display: flex; gap: 10px; margin-top: 30px;">
                        <button type="button" onclick="goToStep(1)"
                            style="flex: 1; padding: 14px; border: 1px solid #ccc; border-radius: 6px; font-weight: bold;">BACK</button>
                        <button type="submit" id="btn_final"
                            style="flex: 2; background: #a47148; color: white; border: none; border-radius: 6px; font-weight: bold;">Submit
                            & Pay Now</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('css_or_link')
    <style>
        .swal2-container {
            z-index: 10000 !important;
        }

        .step-content {
            display: none;
        }

        .step-content.active {
            display: block;
        }

        .input-field {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            margin-top: 5px;
            font-size: 14px;
        }

        .input-field.is-invalid {
            border: 2px solid #e63946 !important;
            background-color: #fff1f2;
        }

        .step-indicator {
            flex: 1;
            text-align: center;
            padding: 12px;
            border-bottom: 4px solid #ddd;
            color: #aaa;
            font-weight: bold;
            font-size: 11px;
        }

        .step-indicator.active {
            border-bottom: 4px solid #1b4332;
            color: #1b4332;
        }

        .v-hidden {
            visibility: hidden;
        }

        .main-cat-badge {
            background: #1b4332;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            display: inline-block;
            margin-bottom: 10px;
        }

        .bill-summary {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            padding: 15px;
            border-radius: 8px;
        }

        .disabled-div {
            pointer-events: none;
            opacity: 0.5;
            user-select: none;
            display: none !important;
            /* Text select nahi hoga */
        }

        #display_main_cat,
        .hidden {
            display: none !important;
        }
    </style>
    <style>
        @media (max-width: 600px) {

            /* Modal ko poori width do */
            #muti_step_model>div {
                width: 95% !important;
                max-width: 95% !important;
            }

            /* Grid ko single column mein badlo */
            #step-1>div,
            #step-2>div {
                display: block !important;
            }

            /* Har input box ko full width karo */
            .input-field,
            div[style*="grid-column: span 2"] {
                width: 100% !important;
                display: block !important;
                margin-bottom: 10px;
            }

            /* Buttons ko ek ke niche ek dalo */
            div[style*="display: flex; gap: 10px"] {
                flex-direction: column-reverse !important;
            }

            #btn_final {
                padding: 14px !important;
                border-radius: 6px !important;
                min-height: 50px !important;
                background: #a47148 !important;
                color: white !important;
                font-weight: bold !important;
                border: none !important;
                cursor: pointer !important;
            }

            #display_main_cat,
            .hidden {
                display: none !important;
            }
        }
    </style>
@endpush

@push('scr')
    <script src="https://checkout.razorpay.com/v1/checkout.js" defer></script>
    <script>
        // ── Logo Preview ──────────────────────────────────────────────────────────
        $("#logo_input").change(function() {
            if (this.files && this.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#logo_preview').attr('src', e.target.result);
                    $('#logo_preview_container').show();
                }
                reader.readAsDataURL(this.files[0]);
            }
        });

        $("#remove_logo").click(function() {
            $("#logo_input").val("");
            $("#logo_preview_container").hide();
            $('#logo_preview').attr('src', '#');
        });

        // ── Step 1: Save lead, get lead_id ────────────────────────────────────────
        function handleStep1() {
            let isValid = true;
            $('#step-1 .req').each(function() {
                if (!$(this).val().trim()) {
                    $(this).addClass('is-invalid');
                    isValid = false;
                } else {
                    $(this).removeClass('is-invalid');
                }
            });
            if (!isValid) return;

            $('#btn_step1').text('Saving...').prop('disabled', true);

            $.ajax({
                url: "{{ url('/saveLeadStep1') }}",
                type: "POST",
                data: $('#multi_spr_form').serialize(),
                success: function(res) {
                    $('#application_id').val(res.id);
                    $('#btn_step1').text('NEXT').prop('disabled', false);
                    goToStep(2);
                },
                error: function() {
                    $('#btn_step1').text('NEXT').prop('disabled', false);
                    Swal.fire('Error', 'Could not save details. Try again.', 'error');
                }
            });
        }

        // ── Button Trigger: set category + show modal ─────────────────────────────
        $('.btn-trigger').on('click', function() {
            let cat = $(this).data('type');
            if (cat == 'Exhibition') {
                var heading = $(this).data('heading');
            } else {
                var heading = $(this).data('type');
            }
            let slug = cat.replace(/ /g, '_');

            $('.step_heading').text(heading);
            $('#display_main_cat').text(cat);
            $('#hidden_main_cat').val(cat);

            // Reset rows
            $('.addon-row').hide();
            $('.item-check').prop('checked', false);
            $('.qty-select').addClass('v-hidden').val(0);

            if (['Exhibition', 'Trading Table', 'Meeting Room'].includes(cat)) {
                $('.item-row-Exhibition, .item-row-Trading_Table, .item-row-Meeting_Room').css('display', 'flex');
                let row = $('.item-row-' + slug);
                row.find('.item-check').prop('checked', true);
                row.find('.qty-select').removeClass('v-hidden').val(1);
            } else {
                let row = $('.item-row-' + slug);
                row.css('display', 'flex');
                row.find('.item-check').prop('checked', true);
                row.find('.qty-select').removeClass('v-hidden').val(1);
            }

            calculateTotal();
            toggleModal(true);
        });

        // ── Form Submit → Create Razorpay Order ───────────────────────────────────
        $('#multi_spr_form').on('submit', function(e) {
            e.preventDefault();

            // Validate step-2 fields
            let isValid = true;
            $('#step-2 .req2').each(function() {
                if (!$(this).val().trim()) {
                    $(this).addClass('is-invalid');
                    isValid = false;
                } else {
                    $(this).removeClass('is-invalid');
                }
            });
            if (!isValid) {
                Swal.fire('Error', 'Please fill all required fields.', 'error');
                return;
            }

            let total = parseInt($('#txt_total').text().replace(/,/g, ''));
            if (total <= 0 && couponData.value > 100) {
                Swal.fire('Error', 'Please select at least one item.', 'error');
                return;
            }

            $('#btn_final').prop('disabled', true).text('Wait...');

            // Collect selected items + qty
            let items = [];
            $('.item-check:checked').each(function() {
                let row = $(this).closest('.addon-row');
                items.push({
                    name: $(this).val(),
                    qty: parseInt(row.find('.qty-select').val()) || 1
                });
            });

            Swal.fire({
                title: 'Creating Order...',
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => Swal.showLoading()
            });

            if(couponData.value==100)
            {
                free_amt_save_coupon();
                return;
            }
            // Step 1: Create order on server (server calculates amount)
            $.ajax({
                url: "{{ url('/razorpay/create-order') }}",
                type: "POST",
                data: {
                    _token: '{{ csrf_token() }}',
                    lead_id: $('#application_id').val(),
                    main_category: $('#hidden_main_cat').val(),
                    items: JSON.stringify(items),
                    discount: couponData.value ?? 0
                },
                success: function(res) {
                    Swal.close();
                    openRazorpay(res.order_id, res.amount);
                },
                error: function(xhr) {
                    $('#btn_final').prop('disabled', false).text('Submit & Pay Now');
                    let msg = xhr.responseJSON?.message ?? 'Could not create order. Try again.';
                    Swal.fire('Error', msg, 'error');
                }
            });
        });

        // ── Open Razorpay Checkout ────────────────────────────────────────────────
        function openRazorpay(orderId, amount) {
            var options = {
                key: "{{ config('services.razorpay.key') }}",
                amount: amount, // paise — comes from server
                currency: "INR",
                name: "Bio Agri Next 2026",
                description: "Registration Payment",
                order_id: orderId,
                prefill: {
                    name: $('input[name="multi_contactPerson"]').val(),
                    email: $('input[name="multi_email"]').val(),
                    contact: $('input[name="multi_phone"]').val()
                },
                theme: {
                    color: "#1b4332"
                },
                handler: function(response) {
                    Swal.fire({
                        title: 'Saving Details...',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => Swal.showLoading()
                    });

                    let fd = new FormData($('#multi_spr_form')[0]);
                    fd.append('razorpay_payment_id', response.razorpay_payment_id);
                    fd.append('razorpay_order_id', response.razorpay_order_id);
                    fd.append('razorpay_signature', response.razorpay_signature);

                    $.ajax({
                        url: "{{ url('/store2') }}",
                        type: "POST",
                        data: fd,
                        processData: false,
                        contentType: false,
                        success: function(res) {
                            // store2 only saves form data — success message comes from webhook email
                            Swal.fire({
                                icon: 'success',
                                title: 'Payment Successful!',
                                html: `
                                Your registration is complete. A confirmation email will be sent shortly.
                                <br><br>
                                <div style="font-size: 0.9em; color: #555; border-top: 1px solid #e0e0e0; padding-top: 12px; margin-top: 8px;">
                                    Need help? Please connect with <strong>Yashasvi Sharma</strong> at
                                    <a href="tel:+918527552425" style="color: #1b4332; text-decoration: none;">+91-8527552425</a> &nbsp;|&nbsp;
                                    <a href="mailto:marketing@snailintegral.com" style="color: #1b4332; text-decoration: none;">marketing@snailintegral.com</a>
                                </div>
                            `,
                                confirmButtonColor: '#1b4332'
                            }).then(() => location.reload());
                        },
                        error: function() {
                            // Payment was successful but form data saving failed
                            // Webhook will still mark payment as paid
                            Swal.fire({
                                icon: 'warning',
                                title: 'Payment Received!',
                                html: 'Payment successful but some details could not be saved.<br>Please contact support with Payment ID:<br><b>' +
                                    response.razorpay_payment_id + '</b>',
                                confirmButtonColor: '#1b4332'
                            }).then(() => location.reload());
                        }
                    });
                },

                // ── Modal dismissed / cancelled ───────────────────────────────────
                modal: {
                    ondismiss: function() {
                        $('#btn_final').prop('disabled', false).text('Submit & Pay Now');
                        Swal.fire('Cancelled', 'Payment was cancelled. No amount was deducted.', 'warning');
                    }
                }
            };

            var rzp = new Razorpay(options);

            // ── Payment FAILED ────────────────────────────────────────────────────
            rzp.on('payment.failed', function(response) {
                $('#btn_final').prop('disabled', false).text('Submit & Pay Now');
                Swal.fire('Payment Failed', response.error.description, 'error');
            });

            rzp.open();
        }

        // ── Item checkbox / qty change ────────────────────────────────────────────
        $('.item-check').on('change', function() {
            let sel = $(this).closest('.addon-row').find('.qty-select');
            $(this).is(':checked') ? sel.removeClass('v-hidden').val(1) : sel.addClass('v-hidden').val(0);
            calculateTotal();
        });

        $('.qty-select').on('change', calculateTotal);

        // function calculateTotal() {
        //     let sub = 0;
        //     $('.item-check:checked').each(function() {
        //         sub += parseInt($(this).data('price')) *
        //             parseInt($(this).closest('.addon-row').find('.qty-select').val());
        //     });
        //     let gst = Math.round(sub * 0.18);
        //     $('#txt_subtotal').text(sub.toLocaleString());
        //     $('#txt_gst').text(gst.toLocaleString());
        //     $('#txt_total').text((sub + gst).toLocaleString());
        // }

        function toggleModal(s) {
            $('#muti_step_model').css('display', s ? 'flex' : 'none');
            if (!s) {
                $('#multi_spr_form')[0].reset();
                // Coupon reset logic
                couponData = {
                    type: 'none',
                    value: 0
                };
                $('#coupon_input').prop('disabled', false).val('');
                $('#btn_apply_coupon').show();
                $('#btn_remove_coupon').hide();
                $('#coupon_msg').text('');
                $('#row_discount').hide();

                goToStep(1);
            }
        }

        function goToStep(s) {
            $('.step-content').removeClass('active');
            $('#step-' + s).addClass('active');
            $('.step-indicator').removeClass('active');
            for (let i = 1; i <= s; i++) $('#ind-' + i).addClass('active');
        }
        let couponData = {
            type: 'none',
            value: 0
        }; // Global variable to store coupon info

        // 1. Remove Coupon Function
        function removeCoupon() {
            // Reset Everything
            couponData = {
                type: 'none',
                value: 0
            };
            $('#coupon_input').val('').prop('disabled', false);
            $('#applied_coupon_val').val('');
            $('#coupon_msg').text('');

            // Toggle Buttons
            $('#btn_apply_coupon').show();
            $('#btn_remove_coupon').hide();

            // Recalculate Bill
            calculateTotal();

            Swal.fire({
                icon: 'error',
                title: 'Coupon Removed',
                timer: 1500,
                showConfirmButton: true
            });
        }

        // 2. Updated Apply Coupon (with Button Toggle)
        function applyCoupon() {
            let code = $('#coupon_input').val();
            let cat = $('#hidden_main_cat').val();

            if (!code) return Swal.fire('Wait', 'Please enter a code', 'warning');

            $('#btn_apply_coupon').text('Wait...').prop('disabled', true);

            $.ajax({
                url: "{{ url('/validate-coupon') }}",
                type: "POST",
                data: {
                    _token: '{{ csrf_token() }}',
                    code: code,
                    category: cat
                },
                success: function(res) {
                    $('#btn_apply_coupon').text('Apply').prop('disabled', false);

                    if (res.valid) {
                        if (res.is_free === 'yes') {
                            couponData = {
                                type: 'percent',
                                value: 100
                            };
                        } else {
                            couponData = {
                                type: 'percent',
                                value: res.discount_value
                            };
                        }

                        $('#coupon_msg').text("Coupon Applied!").css('color', 'green');
                        $('#applied_coupon_val').val(code);

                        // Input ko disable karo aur Remove button dikhao
                        $('#coupon_input').prop('disabled', true);
                        $('#btn_apply_coupon').hide();
                        $('#btn_remove_coupon').show();

                        calculateTotal();
                    } else {
                        couponData = {
                            type: 'none',
                            value: 0
                        };
                        $('#coupon_msg').text(res.message).css('color', 'red');
                        calculateTotal();
                    }
                },
                error: function() {
                    $('#btn_apply_coupon').text('Apply').prop('disabled', false);
                    Swal.fire('Error', 'Server error. Try again.', 'error');
                }
            });
        }

        function calculateTotal() {
            let sub = 0;
            $('.item-check:checked').each(function() {
                sub += parseInt($(this).data('price')) * parseInt($(this).closest('.addon-row').find('.qty-select')
                    .val());
            });

            let discountAmt = 0;

            // Percent to Rupee calculation
            if (couponData.type === 'percent' && couponData.value > 0) {
                discountAmt = Math.round((sub * couponData.value) / 100);

                $('#row_discount').css('display', 'flex');
                $('#txt_disc_percent').text('(' + couponData.value + '%)'); // Bracket me % dikhayega
                $('#txt_discount').text(discountAmt.toLocaleString());
            } else {
                $('#row_discount').hide();
            }

            let taxableAmount = Math.max(0, sub - discountAmt);
            let gst = Math.round(taxableAmount * 0.18);
            let total = taxableAmount + gst;

            $('#txt_subtotal').text(sub.toLocaleString());
            $('#txt_gst').text(gst.toLocaleString());
            $('#txt_total').text(total.toLocaleString());
        }

        function free_amt_save_coupon()
        {
            let fd = new FormData($('#multi_spr_form')[0]);
            fd.append('razorpay_payment_id', 'free_coupon_data');
            fd.append('razorpay_order_id', 'free_coupon_data');
            fd.append('razorpay_signature', 'free_coupon_data');
            fd.append('discount', couponData.value ?? 0)

            $.ajax({
                url: "{{ url('/store2') }}",
                type: "POST",
                data: fd,
                processData: false,
                contentType: false,
                success: function(res) {
                    // store2 only saves form data — success message comes from webhook email
                    Swal.fire({
                        icon: 'success',
                        title: 'Payment Successful!',
                        html: `
                        Your registration is complete. A confirmation email will be sent shortly.
                        <br><br>
                        <div style="font-size: 0.9em; color: #555; border-top: 1px solid #e0e0e0; padding-top: 12px; margin-top: 8px;">
                            Need help? Please connect with <strong>Yashasvi Sharma</strong> at
                            <a href="tel:+918527552425" style="color: #1b4332; text-decoration: none;">+91-8527552425</a> &nbsp;|&nbsp;
                            <a href="mailto:marketing@snailintegral.com" style="color: #1b4332; text-decoration: none;">marketing@snailintegral.com</a>
                        </div>
                    `,
                        confirmButtonColor: '#1b4332'
                    }).then(() => location.reload());
                },
                error: function() {
                    // Payment was successful but form data saving failed
                    // Webhook will still mark payment as paid
                    Swal.fire({
                        icon: 'warning',
                        title: 'Payment Received!',
                        html: 'Payment successful but some details could not be saved.<br>Please contact support with Payment ID:<br><b>freedatacoupon</b>',
                        confirmButtonColor: '#1b4332'
                    }).then(() => location.reload());
                }
            });
        }
        $(document).ready(function() {
            $('.item-row-Regular_Pass, .item-row-Standard_Pass, .item-row-Premium_Pass').addClass('disabled-div');

        });
    </script>
@endpush
