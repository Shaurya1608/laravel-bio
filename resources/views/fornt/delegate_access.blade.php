@extends('front_layout_new.main')
@section('content')
<div id="muti_step_model"
    style="position: fixed; inset: 0; z-index: 9999; background: rgba(0,0,0,0.85); align-items: center; justify-content: center; padding: 15px;">
    <div style="background: white; width: 100%; max-width: 650px; border-radius: 12px; overflow: hidden;">

        <div style="background: #1b4332; padding: 15px 20px; color: white; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin:0; font-size: 18px;" class="step_heading">Delegate Registration</h3>
            <button onclick="closeModal()" style="background:none; border:none; color:white; cursor:pointer; font-size:28px;">&times;</button>
        </div>

        <div style="display: flex; background: #f9fafb;">
            <div id="ind-1" class="step-indicator active">01 DETAILS</div>
            <div id="ind-2" class="step-indicator">02 PASS SELECTION & PAYMENT</div>
        </div>

        <div style="padding: 25px; max-height: 75vh; overflow-y: auto;">
            <form id="multi_spr_form" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="main_category" id="hidden_main_cat" value="Delegate">
                <input type="hidden" name="lead_id" id="application_id">
                <input type="hidden" name="applied_coupon" id="applied_coupon_val">

                {{-- ══════════ STEP 1 ══════════ --}}
                <div id="step-1" class="step-content active">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div style="grid-column: span 2;">
                            <label style="font-size: 11px; font-weight: bold;">COMPANY NAME *</label>
                            <input type="text" name="multi_company" class="input-field req">
                        </div>
                        <div>
                            <label style="font-size: 11px; font-weight: bold;">CONTACT PERSON *</label>
                            <input type="text" name="multi_contactPerson" class="input-field req">
                        </div>
                        <div>
                            <label style="font-size: 11px; font-weight: bold;">DESIGNATION *</label>
                            <input type="text" name="multi_designation" class="input-field req">
                        </div>
                        <div>
                            <label style="font-size: 11px; font-weight: bold;">PHONE *</label>
                            <input type="text" name="multi_phone" id="phone_num" class="input-field req"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                onkeypress="return (event.charCode >= 48 && event.charCode <= 57)">
                        </div>
                        <div>
                            <label style="font-size: 11px; font-weight: bold;">EMAIL *</label>
                            <input type="email" name="multi_email" class="input-field req">
                        </div>
                    </div>
                    <button type="button" id="btn_step1" onclick="handleStep1()"
                        style="width: 100%; background: #1b4332; color: white; padding: 14px; border: none; border-radius: 6px; margin-top: 20px; cursor: pointer; font-weight: bold;">
                        NEXT
                    </button>
                </div>

                {{-- ══════════ STEP 2 ══════════ --}}
                <div id="step-2" class="step-content">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">

                        <div style="grid-column: span 2;">
                            <label style="font-size: 13px; font-weight: bold; color: #1b4332; display: block; margin-bottom: 12px;">
                                SELECT YOUR DELEGATE PASS *
                            </label>

                            {{-- Regular Pass --}}
                            <label class="delegate-pass-option" id="opt_Regular_Pass">
                                <input type="radio" name="selected_delegate_pass" value="Regular Pass"
                                    data-price-early="1600" data-price-regular="2000"
                                    class="delegate-radio" style="display:none;">
                                <div class="pass-card">
                                    <div class="pass-card-inner">
                                        <div class="pass-info">
                                            <span class="pass-name">Regular Delegate Pass</span>
                                            <span class="pass-desc">Access Exhibition &amp; Conference Only. Food Not Included.</span>
                                        </div>
                                        <div class="pass-pricing">
                                            <span class="pass-price" id="price_Regular_Pass"></span>
                                            <span class="pass-price-note" id="note_Regular_Pass"></span>
                                            <span class="pass-price-orig" id="orig_Regular_Pass"></span>
                                        </div>
                                    </div>
                                    <div class="pass-check-icon">✓</div>
                                </div>
                            </label>

                            {{-- Standard Pass --}}
                            <label class="delegate-pass-option" id="opt_Standard_Pass">
                                <input type="radio" name="selected_delegate_pass" value="Standard Pass"
                                    data-price-early="4000" data-price-regular="5000"
                                    class="delegate-radio" style="display:none;">
                                <div class="pass-card">
                                    <div class="pass-card-inner">
                                        <div class="pass-info">
                                            <span class="pass-name">Standard Delegate Pass</span>
                                            <span class="pass-desc">Exhibition &amp; Conference + Lunch For Both Days</span>
                                        </div>
                                        <div class="pass-pricing">
                                            <span class="pass-price" id="price_Standard_Pass"></span>
                                            <span class="pass-price-note" id="note_Standard_Pass"></span>
                                            <span class="pass-price-orig" id="orig_Standard_Pass"></span>
                                        </div>
                                    </div>
                                    <div class="pass-check-icon">✓</div>
                                </div>
                            </label>

                            {{-- Premium Pass --}}
                            <label class="delegate-pass-option" id="opt_Premium_Pass">
                                <input type="radio" name="selected_delegate_pass" value="Premium Pass"
                                    data-price-early="6400" data-price-regular="8000"
                                    class="delegate-radio" style="display:none;">
                                <div class="pass-card pass-card--recommended">
                                    <div class="pass-recommended-badge">⭐ Recommended</div>
                                    <div class="pass-card-inner">
                                        <div class="pass-info">
                                            <span class="pass-name">Premium Delegate Pass</span>
                                            <span class="pass-desc">Full Access Exhibition &amp; Conference + Lunch + Gala Dinner</span>
                                        </div>
                                        <div class="pass-pricing">
                                            <span class="pass-price" id="price_Premium_Pass"></span>
                                            <span class="pass-price-note" id="note_Premium_Pass"></span>
                                            <span class="pass-price-orig" id="orig_Premium_Pass"></span>
                                        </div>
                                    </div>
                                    <div class="pass-check-icon">✓</div>
                                </div>
                            </label>
                        </div>

                        <div style="grid-column: span 2;">
                            <label style="font-size: 11px; font-weight: bold;">CITY</label>
                            <input type="text" name="multi_city" class="input-field">
                        </div>
                        <div>
                            <label style="font-size: 11px; font-weight: bold;">STATE</label>
                            <input type="text" name="multi_state" class="input-field">
                        </div>
                        <div>
                            <label style="font-size: 11px; font-weight: bold;">GST NUMBER</label>
                            <input type="text" name="multi_gst" class="input-field">
                        </div>

                        <div style="grid-column: span 2; margin-bottom: 5px;">
                            <label style="font-size: 11px; font-weight: bold; color: #374151;">COUPON CODE</label>
                            <div style="display: flex; gap: 5px; margin-top: 5px;">
                                <input type="text" id="coupon_input" class="input-field"
                                    placeholder="Enter coupon code"
                                    style="margin-top: 0; flex: 1; height: 38px; text-transform: uppercase;">
                                <button type="button" id="btn_apply_coupon" onclick="applyCoupon()"
                                    style="background: #1b4332; color: white; border: none; padding: 0 14px; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: bold; height: 38px; white-space: nowrap;">
                                    APPLY
                                </button>
                                <button type="button" id="btn_remove_coupon" onclick="removeCoupon()"
                                    style="display: none; background: #be123c; color: white; border: none; padding: 0 14px; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: bold; height: 38px; white-space: nowrap;">
                                    REMOVE
                                </button>
                            </div>
                            <small id="coupon_msg" style="font-size: 10px; margin-top: 4px; display: block; font-weight: 500; min-height: 16px;"></small>
                        </div>

                        <div style="grid-column: span 2;" class="bill-summary" id="delegate_bill_summary" style="display:none;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 6px;">
                                <span>Subtotal:</span><strong>₹<span id="txt_subtotal">0</span></strong>
                            </div>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 6px;">
                                <span>GST (18%):</span><strong>₹<span id="txt_gst">0</span></strong>
                            </div>
                            <div id="row_discount"
                                style="display: none; justify-content: space-between; color: #dc2626; font-size: 14px; margin-bottom: 6px;">
                                <span>Discount <span id="txt_disc_percent"></span>:</span>
                                <strong>-₹<span id="txt_discount">0</span></strong>
                            </div>
                            <hr style="margin: 8px 0; border: 0; border-top: 1px solid #bbf7d0;">
                            <div style="display: flex; justify-content: space-between; font-size: 18px; color: #166534;">
                                <strong>Total:</strong><strong>₹<span id="txt_total">0</span></strong>
                            </div>
                            {{-- Early bird note: only shown when early bird is active --}}
                            <p id="early_bird_note" style="font-size: 11px; color: #888; margin-top: 6px; display: none;">
                                * Early Bird 20% discount valid till 10 April 2026
                            </p>
                        </div>

                    </div>

                    <div style="display: flex; gap: 10px; margin-top: 30px;">
                        <button type="button" id="btn_back"  onclick="goToStep(1)"
                            style="flex: 1; padding: 14px; border: 1px solid #ccc; border-radius: 6px; font-weight: bold; cursor: pointer; background: white;">
                            BACK
                        </button>
                        <button type="submit" id="btn_final"
                            style="flex: 2; background: #a47148; color: white; border: none; border-radius: 6px; font-weight: bold; padding: 14px; cursor: pointer;">
                            Submit &amp; Pay Now
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection

@push('css_or_link')
<style>
    footer, nav, .fixed { display: none; }
    .swal2-container { z-index: 10000 !important; }

    .step-content { display: none; }
    .step-content.active { display: block; }

    .input-field {
        width: 100%; padding: 10px; border: 1px solid #ccc;
        border-radius: 6px; margin-top: 5px; font-size: 14px; box-sizing: border-box;
    }
    .input-field.is-invalid { border: 2px solid #e63946 !important; background-color: #fff1f2; }

    .step-indicator {
        flex: 1; text-align: center; padding: 12px;
        border-bottom: 4px solid #ddd; color: #aaa; font-weight: bold; font-size: 11px;
    }
    .step-indicator.active { border-bottom: 4px solid #1b4332; color: #1b4332; }

    .bill-summary { background: #f0fdf4; border: 1px solid #bbf7d0; padding: 15px; border-radius: 8px; }

    .delegate-pass-option { display: block; cursor: pointer; margin-bottom: 10px; }
    .pass-card {
        border: 2px solid #e2e8f0; border-radius: 10px; padding: 14px 16px;
        background: #fafafa; transition: all 0.2s ease; position: relative; overflow: hidden;
    }
    .pass-card:hover { border-color: #1b4332; background: #f0fdf4; }
    .pass-card-inner { display: flex; justify-content: space-between; align-items: center; gap: 12px; }
    .pass-info { display: flex; flex-direction: column; gap: 3px; }
    .pass-name { font-size: 14px; font-weight: 700; color: #1a1a1a; }
    .pass-desc { font-size: 11px; color: #666; }
    .pass-pricing { text-align: right; flex-shrink: 0; }
    .pass-price { display: block; font-size: 18px; font-weight: 800; color: #1b4332; }
    .pass-price-note { font-size: 10px; color: #16a34a; font-weight: 600; }
    .pass-price-orig { font-size: 10px; color: #999; text-decoration: line-through; }
    .pass-check-icon {
        display: none; position: absolute; top: 10px; right: 12px;
        width: 22px; height: 22px; background: #1b4332; color: white;
        border-radius: 50%; font-size: 13px; align-items: center; justify-content: center; font-weight: bold;
    }
    .delegate-pass-option.selected .pass-card { border-color: #1b4332; background: #f0fdf4; box-shadow: 0 0 0 3px rgba(27,67,50,.12); }
    .delegate-pass-option.selected .pass-check-icon { display: flex; }
    .delegate-pass-option.selected .pass-card-inner { padding-right: 30px; }
    .pass-card--recommended { border-color: #d4a847; background: #fffbeb; }
    .pass-card--recommended:hover { border-color: #b8860b; background: #fef9c3; }
    .pass-recommended-badge {
        font-size: 10px; font-weight: 800; color: #92400e; background: #fde68a;
        display: inline-block; padding: 2px 8px; border-radius: 20px; margin-bottom: 8px; letter-spacing: 0.5px;
    }
    .delegate-pass-option.selected .pass-card--recommended { border-color: #d4a847; box-shadow: 0 0 0 3px rgba(212,168,71,.2); }

    .field-loading { animation: pulse .9s ease-in-out infinite; background: #e2e8f0; color: transparent; border-radius: 4px; }
    @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.4} }

    @media (max-width: 600px) {
        #muti_step_model > div { width: 95% !important; max-width: 95% !important; }
        #step-1 > div, #step-2 > div { display: block !important; }
        .input-field { width: 100% !important; display: block !important; margin-bottom: 10px; }
        div[style*="display: flex; gap: 10px"] { flex-direction: column-reverse !important; }
        #btn_final {
            padding: 14px !important; border-radius: 6px !important; min-height: 50px !important;
            background: #a47148 !important; color: white !important;
            font-weight: bold !important; border: none !important; cursor: pointer !important;
        }
        .pass-card-inner { flex-direction: column; align-items: flex-start; }
        .pass-pricing { text-align: left; }
    }
</style>
@endpush

@push('scr')
<script src="https://checkout.razorpay.com/v1/checkout.js" defer></script>
<script>

    // ── Early Bird cutoff: active on or before 10 April 2026 ─────────────────
    var EARLY_BIRD_CUTOFF = new Date('2026-04-10T23:59:59');
    var isEarlyBird       = new Date() <= EARLY_BIRD_CUTOFF;

    let couponData  = { type: 'none', value: 0 };
    let isLinkVisit = false;

    // ── Render pass prices based on early bird status ─────────────────────────
    function renderPassPrices() {
        document.querySelectorAll('.delegate-radio').forEach(function(radio) {
            var key        = radio.value.replace(/ /g, '_');
            var earlyPrice = parseInt(radio.dataset.priceEarly);
            var regPrice   = parseInt(radio.dataset.priceRegular);

            var priceEl = document.getElementById('price_' + key);
            var noteEl  = document.getElementById('note_'  + key);
            var origEl  = document.getElementById('orig_'  + key);

            if (isEarlyBird) {
                // Show early bird discounted price + strikethrough regular
                radio.dataset.price = earlyPrice;
                if (priceEl) priceEl.textContent = '₹' + earlyPrice.toLocaleString('en-IN');
                if (noteEl)  { noteEl.textContent = 'Early Bird'; noteEl.style.display = 'inline'; }
                if (origEl)  { origEl.textContent = '(₹' + regPrice.toLocaleString('en-IN') + ')'; origEl.style.display = 'inline'; }
            } else {
                // Show regular price only, no early bird labels
                radio.dataset.price = regPrice;
                if (priceEl) priceEl.textContent = '₹' + regPrice.toLocaleString('en-IN');
                if (noteEl)  noteEl.style.display = 'none';
                if (origEl)  origEl.style.display = 'none';
            }
        });

        // Show/hide the early bird note in the bill summary
        var noteEl = document.getElementById('early_bird_note');
        if (noteEl) noteEl.style.display = isEarlyBird ? 'block' : 'none';
    }

    // ── Auto-open + handle ?id and ?pn params ─────────────────────────────────
    document.addEventListener('DOMContentLoaded', function () {
        var REGISTRATION_CLOSE_DATE = new Date('2026-05-11T00:00:00');
        if (new Date() > REGISTRATION_CLOSE_DATE) {
            toggleModal(false); // keep modal hidden
            Swal.fire({
                icon: 'info',
                title: 'Online Registration Closed',
                html: `Online booking for <strong>Bio Agri Next 2026</strong> closed on 10th May.<br><br>` +
                      `Don't worry! You can still register in person on <strong>14th May 2026</strong> directly at the venue.`,
                confirmButtonColor: '#1b4332',
                confirmButtonText: 'Ok',
                allowOutsideClick: false,
                allowEscapeKey: false
            }).then(() => {
                window.location.href = '{{ URL::to("/") }}';
            });
            return; // ← stops rest of DOMContentLoaded from running
        }
        renderPassPrices();
        toggleModal(true);

        const params = new URLSearchParams(window.location.search);
        const leadId = params.get('id');
        const pn     = params.get('pn');
        const status = "{{ $paymentStatus }}";

        if (status === 'paid') {
            Swal.fire({
                icon: 'success',
                title: 'Already Paid!',
                html: 'You have already completed your payment.<br>Thank you!',
                confirmButtonColor: '#1b4332',
                confirmButtonText: 'Go to Website',
                allowOutsideClick: false,
                allowEscapeKey: false
            }).then(() => {
                window.location.href = '{{ URL::to("/") }}';
            });
            return;
        }

        if (leadId && pn == 2) {
            isLinkVisit = true;
            document.getElementById('application_id').value = leadId;
            document.getElementById('btn_back').style.display = 'none';

            fetch("{{ url('/api/get-lead') }}?id=" + leadId)
            .then(r => r.json())
            .then(data => {
                document.querySelector('[name="multi_company"]').value       = data.company_name   ?? '';
                document.querySelector('[name="multi_contactPerson"]').value = data.contact_person ?? '';
                document.querySelector('[name="multi_designation"]').value   = data.designation    ?? '';
                document.querySelector('[name="multi_phone"]').value         = data.phone          ?? '';
                document.querySelector('[name="multi_email"]').value         = data.email          ?? '';
            })
            .catch(function() {});

            goToStep(2);
        }
    });

    // ── Delegate pass radio selection ─────────────────────────────────────────
    document.querySelectorAll('.delegate-radio').forEach(function(radio) {
        radio.addEventListener('change', function() {
            document.querySelectorAll('.delegate-pass-option').forEach(function(opt) {
                opt.classList.remove('selected');
            });
            this.closest('.delegate-pass-option').classList.add('selected');
            calculateTotal();
            document.getElementById('delegate_bill_summary').style.display = 'block';
        });
    });

    function closeModal() {
        Swal.fire({
            title: 'Are you sure?',
            text: 'Any unsaved changes will be lost.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, close it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '{{ URL::to('/') }}';
            }
        });
    }

    // ── Step 1: Save lead ─────────────────────────────────────────────────────
    function handleStep1() {
        let isValid = true;
        document.querySelectorAll('#step-1 .req').forEach(function(el) {
            if (!el.value.trim()) { el.classList.add('is-invalid'); isValid = false; }
            else el.classList.remove('is-invalid');
        });
        if (!isValid) return;

        let btn = document.getElementById('btn_step1');
        btn.textContent = 'Saving...';
        btn.disabled    = true;

        fetch("{{ url('/saveLeadStep1') }}", {
            method: 'POST',
            body: new FormData(document.getElementById('multi_spr_form'))
        })
        .then(r => r.json())
        .then(res => {
            document.getElementById('application_id').value = res.id;
            btn.textContent = 'NEXT';
            btn.disabled    = false;
            goToStep(2);
        })
        .catch(() => {
            btn.textContent = 'NEXT';
            btn.disabled    = false;
            Swal.fire('Error', 'Could not save details. Try again.', 'error');
        });
    }

    // ── Register Now buttons on main page ─────────────────────────────────────
    document.querySelectorAll('.btn-trigger').forEach(function(el) {
        el.addEventListener('click', function() {
            let cat = this.dataset.type;
            document.querySelector('.step_heading').textContent   = cat;
            document.getElementById('hidden_main_cat').value      = cat;

            if (['Regular Pass', 'Standard Pass', 'Premium Pass'].includes(cat)) {
                document.querySelectorAll('.delegate-pass-option').forEach(function(opt) {
                    opt.classList.remove('selected');
                });
                let targetOpt = document.getElementById('opt_' + cat.replace(/ /g, '_'));
                if (targetOpt) {
                    targetOpt.querySelector('.delegate-radio').checked = true;
                    targetOpt.classList.add('selected');
                    calculateTotal();
                    document.getElementById('delegate_bill_summary').style.display = 'block';
                }
            }

            toggleModal(true);
        });
    });

    // ── Apply Coupon ──────────────────────────────────────────────────────────
    function applyCoupon() {
        const code = document.getElementById('coupon_input').value.trim();
        const cat  = document.querySelector('[name="selected_delegate_pass"]:checked')?.value || '';

        if (!code) { Swal.fire('Wait', 'Please enter a coupon code.', 'warning'); return; }

        let btn = document.getElementById('btn_apply_coupon');
        btn.textContent = 'Wait...';
        btn.disabled    = true;

        fetch("{{ url('/validate-coupon') }}", {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({ _token: '{{ csrf_token() }}', code, category: cat })
        })
        .then(r => r.json())
        .then(res => {
            btn.textContent = 'APPLY';
            btn.disabled    = false;

            if (res.valid) {
                couponData = { type: 'percent', value: res.is_free === 'yes' ? 100 : res.discount_value };
                document.getElementById('coupon_msg').style.color          = '#16a34a';
                document.getElementById('coupon_msg').textContent           = '✓ Coupon Applied!';
                document.getElementById('applied_coupon_val').value         = code;
                document.getElementById('coupon_input').disabled            = true;
                document.getElementById('btn_apply_coupon').style.display   = 'none';
                document.getElementById('btn_remove_coupon').style.display  = 'inline-block';
            } else {
                couponData = { type: 'none', value: 0 };
                document.getElementById('coupon_msg').style.color = '#dc2626';
                document.getElementById('coupon_msg').textContent  = res.message;
            }
            calculateTotal();
        })
        .catch(() => {
            btn.textContent = 'APPLY';
            btn.disabled    = false;
            Swal.fire('Error', 'Server error. Please try again.', 'error');
        });
    }

    // ── Remove Coupon ─────────────────────────────────────────────────────────
    function removeCoupon() {
        resetCouponUI();
        calculateTotal();
        Swal.fire({ icon: 'info', title: 'Coupon Removed', timer: 1500, showConfirmButton: false });
    }

    function resetCouponUI() {
        couponData = { type: 'none', value: 0 };
        document.getElementById('coupon_input').value              = '';
        document.getElementById('coupon_input').disabled           = false;
        document.getElementById('applied_coupon_val').value        = '';
        document.getElementById('coupon_msg').textContent          = '';
        document.getElementById('row_discount').style.display      = 'none';
        document.getElementById('btn_apply_coupon').style.display  = 'inline-block';
        document.getElementById('btn_remove_coupon').style.display = 'none';
    }

    // ── Calculate Total ───────────────────────────────────────────────────────
    function calculateTotal() {
        let selected = document.querySelector('.delegate-radio:checked');
        let sub = selected ? parseInt(selected.dataset.price) : 0;

        let discountAmt = 0;
        if (couponData.type === 'percent' && couponData.value > 0) {
            discountAmt = Math.round((sub * couponData.value) / 100);
            document.getElementById('row_discount').style.display   = 'flex';
            document.getElementById('txt_disc_percent').textContent = '(' + couponData.value + '%)';
            document.getElementById('txt_discount').textContent     = discountAmt.toLocaleString('en-IN');
        } else {
            document.getElementById('row_discount').style.display   = 'none';
        }

        const taxable = Math.max(0, sub - discountAmt);
        const gst     = Math.round(taxable * 0.18);
        const total   = taxable + gst;

        document.getElementById('txt_subtotal').textContent = sub.toLocaleString('en-IN');
        document.getElementById('txt_gst').textContent      = gst.toLocaleString('en-IN');
        document.getElementById('txt_total').textContent    = total.toLocaleString('en-IN');

        const btnFinal = document.getElementById('btn_final');
        if (couponData.value === 100) {
            btnFinal.textContent = 'Submit Registration';
        } else {
            btnFinal.innerHTML = 'Submit &amp; Pay Now';
        }
    }

    // ── Form Submit ───────────────────────────────────────────────────────────
    document.getElementById('multi_spr_form').addEventListener('submit', function(e) {
        e.preventDefault();

        let selected = document.querySelector('.delegate-radio:checked');
        if (!selected) {
            Swal.fire('Error', 'Please select a delegate pass.', 'error');
            return;
        }

        let total = parseInt(document.getElementById('txt_total').textContent.replace(/,/g, ''));
        let btn   = document.getElementById('btn_final');
        btn.disabled    = true;
        btn.textContent = 'Wait...';

        let items = JSON.stringify([{ name: selected.value, qty: 1 }]);

        // ── Free coupon — skip Razorpay ───────────────────────────────────────
        if (couponData.value === 100) {
            Swal.fire({ title: 'Saving Details...', allowOutsideClick: false, showConfirmButton: false, didOpen: () => Swal.showLoading() });

            let fd = new FormData(document.getElementById('multi_spr_form'));
            fd.append('razorpay_payment_id', 'free_coupon_data');
            fd.append('razorpay_order_id',   'free_coupon_data');
            fd.append('razorpay_signature',  'free_coupon_data');
            fd.append('discount',            couponData.value);

            fetch("{{ url('/store2') }}", { method: 'POST', body: fd })
            .then(() => {
                Swal.fire({ icon: 'success', title: 'Registration Complete!', html: successHtml(), confirmButtonColor: '#1b4332' })
                    .then(() => window.location.href = '{{ URL::to('/') }}');
            })
            .catch(() => {
                btn.disabled    = false;
                btn.textContent = 'Submit Registration';
                Swal.fire({ icon: 'warning', title: 'Saved!',
                    html: 'Registration saved. Contact support with ID: <b>freedatacoupon</b>',
                    confirmButtonColor: '#1b4332'
                }).then(() => window.location.href = '{{ URL::to('/') }}');
            });
            return;
        }

        // ── Paid registration ─────────────────────────────────────────────────
        if (total <= 0) {
            Swal.fire('Error', 'Invalid total amount.', 'error');
            btn.disabled  = false;
            btn.innerHTML = 'Submit &amp; Pay Now';
            return;
        }

        Swal.fire({ title: 'Creating Order...', allowOutsideClick: false, showConfirmButton: false, didOpen: () => Swal.showLoading() });

        fetch("{{ url('/razorpay/create-order') }}", {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({
                _token:        '{{ csrf_token() }}',
                lead_id:       document.getElementById('application_id').value,
                main_category: document.getElementById('hidden_main_cat').value,
                items:         items,
                discount:      couponData.value ?? 0
            })
        })
        .then(r => r.json())
        .then(res => { Swal.close(); openRazorpay(res.order_id, res.amount); })
        .catch(() => {
            btn.disabled  = false;
            btn.innerHTML = 'Submit &amp; Pay Now';
            Swal.fire('Error', 'Could not create order. Try again.', 'error');
        });
    });

    function successHtml() {
        return `Your registration is complete. A confirmation email will be sent shortly.
            <br><br>
            <div style="font-size:0.9em; color:#555; border-top:1px solid #e0e0e0; padding-top:12px; margin-top:8px;">
                Need help? Connect with <strong>Yashasvi Sharma</strong> at
                <a href="tel:+918527552425" style="color:#1b4332;">+91-8527552425</a> &nbsp;|&nbsp;
                <a href="mailto:marketing@snailintegral.com" style="color:#1b4332;">marketing@snailintegral.com</a>
            </div>`;
    }

    // ── Open Razorpay ─────────────────────────────────────────────────────────
    function openRazorpay(orderId, amount) {
        var rzp = new Razorpay({
            key:         "{{ config('services.razorpay.key') }}",
            amount:      amount,
            currency:    "INR",
            name:        "Bio Agri Next 2026",
            description: "Delegate Registration",
            order_id:    orderId,
            prefill: {
                name:    document.querySelector('[name="multi_contactPerson"]').value,
                email:   document.querySelector('[name="multi_email"]').value,
                contact: document.querySelector('[name="multi_phone"]').value
            },
            theme: { color: "#1b4332" },
            handler: function(response) {
                Swal.fire({ title: 'Saving Details...', allowOutsideClick: false, showConfirmButton: false, didOpen: () => Swal.showLoading() });

                let fd = new FormData(document.getElementById('multi_spr_form'));
                fd.append('razorpay_payment_id', response.razorpay_payment_id);
                fd.append('razorpay_order_id',   response.razorpay_order_id);
                fd.append('razorpay_signature',  response.razorpay_signature);
                fd.append('discount',            couponData.value ?? 0);
                fetch("{{ url('/store2') }}", { method: 'POST', body: fd })
                .then(() => {
                    Swal.fire({ icon: 'success', title: 'Payment Successful!', html: successHtml(), confirmButtonColor: '#1b4332' })
                        .then(() => window.location.href = '{{ URL::to('/') }}');
                })
                .catch(() => {
                    Swal.fire({ icon: 'warning', title: 'Payment Received!',
                        html: 'Payment successful but some details could not be saved.<br>Please contact support with Payment ID:<br><b>' + response.razorpay_payment_id + '</b>',
                        confirmButtonColor: '#1b4332'
                    }).then(() => window.location.href = '{{ URL::to('/') }}');
                });
            },
            modal: {
                ondismiss: function() {
                    document.getElementById('btn_final').disabled = false;
                    document.getElementById('btn_final').innerHTML = 'Submit &amp; Pay Now';
                    Swal.fire('Cancelled', 'Payment was cancelled. No amount was deducted.', 'warning');
                }
            }
        });

        rzp.on('payment.failed', function(response) {
            document.getElementById('btn_final').disabled  = false;
            document.getElementById('btn_final').innerHTML = 'Submit &amp; Pay Now';
            Swal.fire('Payment Failed', response.error.description, 'error');
        });

        rzp.open();
    }

    // ── Toggle Modal ──────────────────────────────────────────────────────────
    function toggleModal(s) {
        document.getElementById('muti_step_model').style.display = s ? 'flex' : 'none';
        if (!s) {
            document.getElementById('multi_spr_form').reset();
            document.querySelectorAll('.delegate-pass-option').forEach(function(opt) {
                opt.classList.remove('selected');
            });
            document.getElementById('delegate_bill_summary').style.display = 'none';
            resetCouponUI();
            calculateTotal();
            goToStep(1);
        }
    }

    // ── Step Navigation ───────────────────────────────────────────────────────
    function goToStep(s) {
        document.querySelectorAll('.step-content').forEach(function(el) { el.classList.remove('active'); });
        document.getElementById('step-' + s).classList.add('active');
        document.querySelectorAll('.step-indicator').forEach(function(el) { el.classList.remove('active'); });
        for (let i = 1; i <= s; i++) { document.getElementById('ind-' + i).classList.add('active'); }
    }

</script>
@endpush