@extends('front_layout.main')

@section('content')
    @push('css_or_link')
        <style>
            /* SweetAlert ko sabse upar laane ke liye */
            .swal2-container {
                z-index: 999999 !important;
            }
        </style>
    @endpush
    <div style="display: flex; justify-content: center; padding: 80px 0;">
        <button type="button" onclick="toggleModal(true)"
            style="background: #1b4332; color: white; font-weight: bold; padding: 15px 40px; border-radius: 8px; border: none; cursor: pointer; text-transform: uppercase; box-shadow: 0 10px 15px rgba(0,0,0,0.1);">
            Apply for Sponsorship
        </button>
    </div>

    <div id="sponsorship-modal"
        style="position: fixed; inset: 0; z-index: 9999; background: rgba(0,0,0,0.85); display: none; align-items: center; justify-content: center; backdrop-filter: blur(4px);">
        <div
            style="background: white; width: 95%; max-width: 650px; border-radius: 12px; overflow: hidden; position: relative; box-shadow: 0 25px 50px rgba(0,0,0,0.4);">

            <div
                style="background: #1b4332; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; color: white;">
                <h3 style="margin: 0; font-size: 18px; font-weight: bold;">Sponsorship Application</h3>
                <button onclick="toggleModal(false)"
                    style="background: none; border: none; color: white; cursor: pointer; font-size: 28px; line-height: 1;">&times;</button>
            </div>

            <div style="display: flex; background: #f9fafb; border-bottom: 1px solid #eee;">
                <div id="ind-1"
                    style="flex: 1; text-align: center; padding: 15px 0; border-bottom: 4px solid #1b4332; color: #1b4332;">
                    <b>01 PERSONAL</b>
                </div>
                <div id="ind-2"
                    style="flex: 1; text-align: center; padding: 15px 0; border-bottom: 4px solid #ddd; color: #aaa;"><b>02
                        BUSINESS</b></div>
                <div id="ind-3"
                    style="flex: 1; text-align: center; padding: 15px 0; border-bottom: 4px solid #ddd; color: #aaa;"><b>03
                        PAYMENT</b></div>
            </div>

            <div style="padding: 24px; max-height: 75vh; overflow-y: auto;">
                <form id="spr_form" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div id="step-1" class="step-content">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                            <div style="grid-column: span 2;">
                                <label style="font-size: 12px; font-weight: bold; color: #555;">COMPANY NAME *</label>
                                <input type="text" name="company" required
                                    style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
                            </div>
                            <div>
                                <label style="font-size: 12px; font-weight: bold; color: #555;">CONTACT PERSON *</label>
                                <input type="text" name="contactPerson" required
                                    style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
                            </div>
                            <div>
                                <label style="font-size: 12px; font-weight: bold; color: #555;">DESIGNATION *</label>
                                <input type="text" name="designation" required
                                    style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
                            </div>
                            <div>
                                <label style="font-size: 12px; font-weight: bold; color: #555;">PHONE *</label>
                                <input type="text" name="phone" id="user_phone" required
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                                    style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
                            </div>
                            <div>
                                <label style="font-size: 12px; font-weight: bold; color: #555;">EMAIL *</label>
                                <input type="email" name="email" id="user_email" required
                                    style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
                            </div>
                            <div style="grid-column: span 2;">
                                <label style="font-size: 12px; font-weight: bold; color: #555;">ADDRESS *</label>
                                <textarea name="address" required rows="2"
                                    style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;"></textarea>
                            </div>
                        </div>
                        <button type="button" onclick="goToStep(2)"
                            style="width: 100%; background: #1b4332; color: white; padding: 14px; border: none; border-radius: 6px; font-weight: bold; margin-top: 20px; cursor: pointer; text-transform: uppercase;">Next
                            Step</button>
                    </div>

                    <div id="step-2" class="step-content" style="display: none;">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                            <div>
                                <label style="font-size: 12px; font-weight: bold; color: #555;">CITY *</label>
                                <input type="text" name="city" required
                                    style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
                            </div>
                            <div>
                                <label style="font-size: 12px; font-weight: bold; color: #555;">STATE *</label>
                                <input type="text" name="state" required
                                    style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
                            </div>
                            <div style="grid-column: span 2;">
                                <label style="font-size: 12px; font-weight: bold; color: #555;">GST NUMBER *</label>
                                <input type="text" name="gst" required
                                    style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
                            </div>

                            <div style="grid-column: span 2; margin-top: 10px;">
                                <label
                                    style="display:block; font-size: 12px; font-weight: bold; color: #555; margin-bottom: 8px;">SELECT
                                    CATEGORY *</label>
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                                    @foreach (['Regular Pass', 'Standard Pass', 'Premium Pass', 'Exhibition', 'Trading Table', 'Meeting Room'] as $cat)
                                        <label
                                            style="display: flex; align-items: center; font-size: 13px; cursor: pointer; color: #333;">
                                            <input type="radio" name="category" value="{{ $cat }}"
                                                style="margin-right: 8px; accent-color: #1b4332;"> {{ $cat }}
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div style="grid-column: span 2; margin-top: 10px;">
                                <label style="font-size: 12px; font-weight: bold; color: #555;">UPLOAD LOGO</label>
                                <div id="upload-box"
                                    style="margin-top: 5px; border: 2px dashed #ccc; padding: 25px; text-align: center; border-radius: 8px; background: #fafafa;">
                                    <label style="cursor: pointer; color: #1b4332; font-weight: bold;">
                                        Upload File
                                        <input type="file" id="logo-input" name="logo" accept="image/*"
                                            onchange="previewLogo(this)" style="display: none;">
                                    </label>
                                </div>
                                <div id="logo-preview-container"
                                    style="display: none; margin-top: 15px; text-align: center;">
                                    <div
                                        style="position: relative; display: inline-block; padding: 10px; border: 1px dashed #1b4332; border-radius: 8px; background: #f9fafb;">
                                        <img id="logo-preview" src="#"
                                            style="height: 100px; width: 100px; object-fit: contain; background: white;">
                                        <button type="button" onclick="removeLogo()"
                                            style="position: absolute; top: -10px; right: -10px; background: #ff4d4d; color: white; border-radius: 50%; border: 2px solid white; cursor: pointer; width: 24px; height: 24px;">&times;</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div style="display: flex; gap: 10px; margin-top: 25px;">
                            <button type="button" onclick="goToStep(1)"
                                style="flex: 1; padding: 14px; border: 1px solid #ccc; border-radius: 6px; background: white; cursor: pointer;">BACK</button>
                            <button type="button" onclick="goToStep(3)"
                                style="flex: 2; background: #1b4332; color: white; border: none; border-radius: 6px; font-weight: bold; cursor: pointer;">NEXT</button>
                        </div>
                    </div>

                    <div id="step-3" class="step-content" style="display: none; text-align: center;">
                        <div style="background: #f0f7ff; padding: 30px; border-radius: 8px; border: 1px solid #dbeafe;">
                            <img src="https://cdn.razorpay.com/static/assets/logo/pay_by_razorpay.png"
                                style="height: 25px; margin-bottom: 10px;">
                            <h4 style="margin: 0; color: #1e40af;">Ready to Secure Payment?</h4>
                            <p style="font-size: 14px; color: #60a5fa; margin-top: 5px;">Please verify your data before
                                proceeding.</p>
                        </div>
                        <div style="display: flex; gap: 10px; margin-top: 25px;">
                            <button type="button" onclick="goToStep(2)"
                                style="flex: 1; padding: 14px; border: 1px solid #ccc; border-radius: 6px; background: white; cursor: pointer;">BACK</button>
                            <button type="submit" id="pay-button"
                                style="flex: 2; background: #a47148; color: white; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; text-transform: uppercase;">Pay
                                Now</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scr')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

    <script>
        function toggleModal(show) {
            $('#sponsorship-modal').css('display', show ? 'flex' : 'none');
    
            if (!show) {
                $('#spr_form')[0].reset();
                $('.step-content').hide();
                $('#step-1').show();
    
                $('[id^="ind-"]').css({ borderBottom: '4px solid #ddd', color: '#aaa' });
                $('#ind-1').css({ borderBottom: '4px solid #1b4332', color: '#1b4332' });
    
                removeLogo();
            }
        }
    
        function goToStep(s) {
            let prevStep = s - 1;
            if (prevStep > 0) {
                let valid = true;
                $('#step-' + prevStep).find('[required]').each(function () {
                    if (!$(this).val()) {
                        $(this).css('border-color', 'red');
                        valid = false;
                    } else {
                        $(this).css('border-color', '#ccc');
                    }
                });
                if (!valid) {
                    Swal.fire('Error', 'Please fill all required fields', 'error');
                    return;
                }
            }
    
            $('.step-content').hide();
            $('#step-' + s).show();
    
            $('[id^="ind-"]').css({ borderBottom: '4px solid #ddd', color: '#aaa' });
            for (let i = 1; i <= s; i++) {
                $('#ind-' + i).css({ borderBottom: '4px solid #1b4332', color: '#1b4332' });
            }
        }
    
        function previewLogo(input) {
            if (input.files && input.files[0]) {
                let reader = new FileReader();
                reader.onload = e => {
                    $('#logo-preview').attr('src', e.target.result);
                    $('#upload-box').hide();
                    $('#logo-preview-container').show();
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    
        function removeLogo() {
            $('#logo-input').val('');
            $('#logo-preview-container').hide();
            $('#upload-box').show();
        }
    
        /* ===============================
           FORM SUBMIT → CREATE ORDER
        =============================== */
        $('#spr_form').on('submit', function (e) {
            e.preventDefault();
    
            let category = $("input[name='category']:checked").val();
            if (!category) {
                Swal.fire('Error', 'Please select a category', 'error');
                return;
            }
    
            Swal.fire({
                title: 'Creating order...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });
    
            $.post("{{ url('/razorpay/create-order') }}", {
                _token: "{{ csrf_token() }}",
                category: category
            }).done(function (res) {
                Swal.close();
                openRazorpay(res.order_id, res.amount);
            }).fail(function () {
                Swal.fire('Error', 'Unable to create order', 'error');
            });
        });
    
        /* ===============================
           OPEN RAZORPAY
        =============================== */
        function openRazorpay(orderId, amount) {
    
            let options = {
                key: "{{ config('services.razorpay.key') }}",
                amount: amount,
                currency: "INR",
                name: "Bio Agri Next 2026",
                description: "Sponsorship Fee",
                order_id: orderId,
    
                prefill: {
                    email: $('#user_email').val(),
                    contact: $('#user_phone').val()
                },
    
                theme: { color: "#1b4332" },
    
                handler: function (response) {
                    saveDataToServer(response);
                }
            };
    
            new Razorpay(options).open();
        }
    
        /* ===============================
           SAVE DATA (SUCCESS ONLY)
        =============================== */
        function saveDataToServer(response) {
    
            let formData = new FormData($('#spr_form')[0]);
            formData.append('razorpay_payment_id', response.razorpay_payment_id);
            formData.append('razorpay_order_id', response.razorpay_order_id);
            formData.append('razorpay_signature', response.razorpay_signature);
    
            $.ajax({
                url: "{{ url('/save-sponsorship') }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                headers: { 'X-CSRF-TOKEN': "{{ csrf_token() }}" },
    
                success: function () {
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
    
                error: function () {
                    Swal.fire('Error', 'Submission failed. Please contact support.', 'error');
                }
            });
        }
    </script>
@endpush
