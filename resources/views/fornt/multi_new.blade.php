<div id="muti_step_model"
    style="position:fixed; inset:0; z-index:9999; background:rgba(0,0,0,0.85); display:none; align-items:center; justify-content:center; padding:15px;">
    <div style="background:white; width:100%; max-width:650px; border-radius:12px; overflow:hidden;">

        <div style="background:#1b4332; padding:15px 20px; color:white; display:flex; justify-content:space-between; align-items:center;">
            <h3 style="margin:0; font-size:18px;" class="step_heading">Application Form</h3>
            <button onclick="toggleModal(false)" style="background:none; border:none; color:white; cursor:pointer; font-size:28px;">&times;</button>
        </div>

        <div style="display:flex; background:#f9fafb;">
            <div id="ind-1" class="step-indicator active">01 DETAILS</div>
            <div id="ind-2" class="step-indicator">02 CATEGORY & PAYMENT</div>
        </div>

        <div style="padding:25px; max-height:75vh; overflow-y:auto;">
            <form id="multi_spr_form" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="main_category" id="hidden_main_cat">
                <input type="hidden" name="lead_id"       id="application_id">

                {{-- ══════════ STEP 1: Personal Details ══════════ --}}
                <div id="step-1" class="step-content active">
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px;">
                        <div style="grid-column:span 2;">
                            <label style="font-size:11px; font-weight:bold;">COMPANY NAME *</label>
                            <input type="text" name="multi_company" class="input-field req">
                        </div>
                        <div>
                            <label style="font-size:11px; font-weight:bold;">CONTACT PERSON *</label>
                            <input type="text" name="multi_contactPerson" class="input-field req">
                        </div>
                        <div>
                            <label style="font-size:11px; font-weight:bold;">DESIGNATION *</label>
                            <input type="text" name="multi_designation" class="input-field req">
                        </div>
                        <div>
                            <label style="font-size:11px; font-weight:bold;">PHONE *</label>
                            <input type="text" name="multi_phone" id="phone_num" class="input-field req"
                                oninput="this.value=this.value.replace(/[^0-9]/g,'')"
                                onkeypress="return(event.charCode>=48&&event.charCode<=57)">
                        </div>
                        <div>
                            <label style="font-size:11px; font-weight:bold;">EMAIL *</label>
                            <input type="email" name="multi_email" class="input-field req">
                        </div>
                        <div class="hidden">
                            <label style="font-size:11px; font-weight:bold;">ADDRESS *</label>
                            <textarea name="multi_address" rows="2" class="input-field req1"></textarea>
                        </div>
                    </div>
                    <button type="button" id="btn_step1" onclick="handleStep1()"
                        style="width:100%; background:#1b4332; color:white; padding:14px; border:none; border-radius:6px; margin-top:20px; cursor:pointer; font-weight:bold;">
                        NEXT
                    </button>
                </div>

                {{-- ══════════ STEP 2: Category & Payment ══════════ --}}
                <div id="step-2" class="step-content">
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px;">

                        <div style="grid-column:span 2;">
                            <span id="display_main_cat" class="main-cat-badge"></span>
                        </div>

                        <div>
                            <label style="font-size:11px; font-weight:bold;">CITY</label>
                            <input type="text" name="multi_city" class="input-field">
                        </div>
                        <div>
                            <label style="font-size:11px; font-weight:bold;">STATE</label>
                            <input type="text" name="multi_state" class="input-field">
                        </div>
                        <div>
                            <label style="font-size:11px; font-weight:bold;">GST NUMBER</label>
                            <input type="text" name="multi_gst" class="input-field">
                        </div>

                        <div>
                            <label style="font-size:11px; font-weight:bold;">UPLOAD LOGO</label>
                            <input type="file" name="multi_logo" id="logo_input" class="input-field" accept="image/*">
                            <div id="logo_preview_container"
                                style="display:none; position:relative; margin-top:10px; width:80px; height:80px; border:1px solid #ddd; padding:5px; border-radius:5px;">
                                <img id="logo_preview" src="#" alt="Logo" style="width:100%; height:100%; object-fit:contain;">
                                <button type="button" id="remove_logo"
                                    style="position:absolute; top:-10px; right:-10px; background:red; color:white; border-radius:50%; border:none; width:22px; height:22px; cursor:pointer; font-size:12px; font-weight:bold;">&times;</button>
                            </div>
                        </div>

                        {{-- ── Add-on rows ── --}}
                        <div style="grid-column:span 2;">
                            @php
                                $items = [
                                    'Regular Pass'  => ['early' => 1600,   'regular' => 2000],
                                    'Standard Pass' => ['early' => 4000,   'regular' => 5000],
                                    'Premium Pass'  => ['early' => 6400,   'regular' => 8000],
                                    'Trading Table' => ['early' => 75000,  'regular' => 75000],
                                    'Meeting Room'  => ['early' => 100000, 'regular' => 100000],
                                ];
                            @endphp
                            @foreach ($items as $name => $prices)
                                @php $slug = str_replace(' ', '_', $name); @endphp
                                <div class="addon-row item-row-{{ $slug }}"
                                    style="display:none; align-items:center; justify-content:space-between; background:#f8fafc; padding:10px; border-radius:8px; margin-bottom:8px; border:1px solid #e2e8f0;">
                                    <label style="display:flex; align-items:center; gap:8px; font-size:13px; font-weight:bold;">
                                        <input type="checkbox" name="selected_items[]" value="{{ $name }}"
                                            data-price-early="{{ $prices['early'] }}"
                                            data-price-regular="{{ $prices['regular'] }}"
                                            data-price="{{ $prices['early'] }}"
                                            class="item-check">
                                        {{ $name }} (<span class="item-price-label">₹{{ number_format($prices['early']) }}</span>)
                                    </label>
                                    <select name="qty_{{ strtolower($slug) }}" class="qty-select input-field v-hidden" style="width:70px; margin:0;">
                                        @for ($i = 1; $i <= 19; $i++)
                                            <option value="{{ $i }}">{{ $i }}</option>
                                        @endfor
                                    </select>
                                </div>
                            @endforeach
                        </div>

                        {{-- ════════════════════════════════════
                             EXHIBITION STALL SELECTOR
                        ════════════════════════════════════ --}}
                        <div id="exhibition-stall-section" style="grid-column:span 2; display:none;">

                            <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:12px; margin-bottom:8px;">

                                <div style="margin-bottom:10px;">
                                    <span style="font-size:13px; font-weight:bold;">Exhibition Stalls</span>
                                    <span style="font-size:11px; color:#666; margin-left:6px;">₹16,000 / sq.m + GST</span>
                                </div>

                                <div id="stall-loading" style="text-align:center; padding:20px; display:none;">
                                    <div style="display:inline-block; width:22px; height:22px; border:3px solid #e0e0e0; border-top-color:#1b4332; border-radius:50%; animation:spin .7s linear infinite;"></div>
                                    <div style="font-size:12px; color:#888; margin-top:6px;">Loading available stalls...</div>
                                </div>

                                <div id="stall-error" style="display:none; font-size:12px; color:#e53935; text-align:center; padding:12px;">
                                    ⚠ Could not load stalls.
                                    <a href="#" onclick="loadStallsFromDB(); return false;" style="color:#1b4332; font-weight:bold;">Retry</a>
                                </div>

                                <div id="stall-table-header" class="stall-table-header-row" style="display:none;">
                                    <div style="font-size:10px; font-weight:bold; color:#999; text-transform:uppercase;">Stall Code</div>
                                    <div style="font-size:10px; font-weight:bold; color:#999; text-transform:uppercase;">Size Details</div>
                                    <div></div>
                                </div>

                                <div id="stall-rows-container"></div>

                                <button type="button" onclick="addStallRow()"
                                    style="margin-top:8px; background:none; border:1.5px dashed #1b4332; color:#1b4332; padding:8px 14px; border-radius:6px; font-size:12px; font-weight:bold; cursor:pointer; width:100%;">
                                    + Add Another Stall
                                </button>
                            </div>

                            <div id="stall-price-box"
                                style="display:none; background:linear-gradient(135deg,#1b4332,#2d6a4f); border-radius:8px; padding:12px 14px; color:white; margin-bottom:8px;">
                                <div id="stall-price-lines" style="font-size:12px;"></div>
                                <div style="border-top:1px solid rgba(255,255,255,.25); margin-top:8px; padding-top:8px; display:flex; justify-content:space-between; align-items:center;">
                                    <span style="font-size:11px; opacity:.8;">Stalls Subtotal</span>
                                    <strong id="stall-subtotal-display" style="font-size:16px;">₹0</strong>
                                </div>
                            </div>

                        </div>
                        {{-- ── END EXHIBITION STALL SECTION ── --}}

                        {{-- ══════════ COUPON CODE ══════════ --}}
                        <div style="grid-column:span 2; margin-bottom:5px;">
                            <label style="font-size:11px; font-weight:bold; color:#374151;">COUPON CODE</label>
                            <div style="display:flex; gap:5px; margin-top:5px;">
                                <input type="text" id="coupon_input" class="input-field"
                                    placeholder="Enter coupon code"
                                    style="margin-top:0; flex:1; height:38px; text-transform:uppercase;">
                                <button type="button" id="btn_apply_coupon" onclick="applyCoupon()"
                                    style="background:#1b4332; color:white; border:none; padding:0 14px; border-radius:6px; cursor:pointer; font-size:12px; font-weight:bold; height:38px; white-space:nowrap;">
                                    APPLY
                                </button>
                                <button type="button" id="btn_remove_coupon" onclick="removeCoupon()"
                                    style="display:none; background:#be123c; color:white; border:none; padding:0 14px; border-radius:6px; cursor:pointer; font-size:12px; font-weight:bold; height:38px; white-space:nowrap;">
                                    REMOVE
                                </button>
                            </div>
                            <small id="coupon_msg" style="font-size:10px; margin-top:4px; display:block; font-weight:500;"></small>
                            <input type="hidden" name="applied_coupon" id="applied_coupon_val">
                        </div>

                        {{-- Bill Summary --}}
                        <div style="grid-column:span 2;" class="bill-summary">
                            <div style="display:flex; justify-content:space-between; margin-bottom:6px;">
                                <span>Subtotal:</span><strong>₹<span id="txt_subtotal">0</span></strong>
                            </div>
                            <div style="display:flex; justify-content:space-between; margin-bottom:6px;">
                                <span>GST (18%):</span><strong>₹<span id="txt_gst">0</span></strong>
                            </div>
                            <div id="row_discount"
                                style="display:none; justify-content:space-between; color:#dc2626; font-size:14px; margin-bottom:6px;">
                                <span>Discount <span id="txt_disc_percent"></span>:</span>
                                <strong>-₹<span id="txt_discount">0</span></strong>
                            </div>
                            <hr style="margin:8px 0; border:0; border-top:1px solid #bbf7d0;">
                            <div style="display:flex; justify-content:space-between; font-size:18px; color:#166534;">
                                <strong>Total:</strong><strong>₹<span id="txt_total">0</span></strong>
                            </div>
                            {{-- Early bird note --}}
                            <p id="early_bird_note"
                               style="font-size:11px; color:#888; margin-top:6px; display:none;">
                                * Early Bird discount valid till 10 April 2026
                            </p>
                        </div>

                    </div>{{-- /grid --}}

                    <div style="display:flex; gap:10px; margin-top:30px;">
                        <button type="button" onclick="goToStep(1)"
                            style="flex:1; padding:14px; border:1px solid #ccc; border-radius:6px; font-weight:bold; background:white; cursor:pointer;">
                            BACK
                        </button>
                        <button type="submit" id="btn_final"
                            style="flex:2; background:#a47148; color:white; border:none; border-radius:6px; font-weight:bold; cursor:pointer; padding:14px;">
                            Submit &amp; Pay Now
                        </button>
                    </div>
                </div>{{-- /step-2 --}}

            </form>
        </div>
    </div>
</div>


@push('css_or_link')
<style>
    .swal2-container { z-index: 10000 !important; }

    .step-content        { display: none; }
    .step-content.active { display: block; }

    .input-field {
        width: 100%; padding: 10px; border: 1px solid #ccc;
        border-radius: 6px; margin-top: 5px; font-size: 14px;
        box-sizing: border-box;
    }
    .input-field.is-invalid { border: 2px solid #e63946 !important; background: #fff1f2; }

    .step-indicator {
        flex: 1; text-align: center; padding: 12px;
        border-bottom: 4px solid #ddd; color: #aaa; font-weight: bold; font-size: 11px;
    }
    .step-indicator.active { border-bottom: 4px solid #1b4332; color: #1b4332; }

    .v-hidden { visibility: hidden; }

    .main-cat-badge {
        background: #1b4332; color: white; padding: 5px 12px;
        border-radius: 20px; font-size: 12px; display: inline-block; margin-bottom: 10px;
    }

    .bill-summary {
        background: #f0fdf4; border: 1px solid #bbf7d0; padding: 15px; border-radius: 8px;
    }

    .disabled-div  { pointer-events:none; opacity:.5; user-select:none; display:none !important; }
    #display_main_cat, .hidden { display: none !important; }

    .stall-row {
        display: grid;
        grid-template-columns: 1fr 190px 34px;
        gap: 6px;
        align-items: center;
        margin-bottom: 8px;
        animation: srFadeIn .2s ease;
    }

    .stall-row-bottom {
        display: contents;
    }

    .stall-table-header-row {
        display: grid;
        grid-template-columns: 1fr 190px 34px;
        gap: 6px;
        margin-bottom: 5px;
        padding: 0 2px;
    }

    .stall-row select {
        padding: 9px 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 13px;
        width: 100%;
        box-sizing: border-box;
        height: 40px;
        cursor: pointer;
        min-width: 0;
    }

    .stall-row input[readonly] {
        padding: 9px 10px;
        border: 1px solid #e2e8f0;
        border-radius: 5px;
        background: #f5f5f5;
        color: #444;
        font-size: 12px;
        width: 100%;
        box-sizing: border-box;
        height: 40px;
        min-width: 0;
    }

    .btn-remove-stall {
        background: #fff0f0;
        border: none;
        color: #e53935;
        border-radius: 5px;
        width: 34px;
        height: 40px;
        cursor: pointer;
        font-size: 18px;
        line-height: 1;
        flex-shrink: 0;
    }

    @keyframes srFadeIn { from { opacity:0; transform:translateY(-4px); } to { opacity:1; transform:translateY(0); } }
    @keyframes spin     { to   { transform: rotate(360deg); } }

    @media (max-width: 600px) {
        #muti_step_model > div { width:95% !important; max-width:95% !important; }
        #step-1 > div, #step-2 > div { display:block !important; }
        .input-field { width:100% !important; display:block !important; margin-bottom:10px; }
        div[style*="display: flex; gap: 10px"] { flex-direction:column-reverse !important; }

        #btn_final {
            padding:14px !important; border-radius:6px !important; min-height:50px !important;
            background:#a47148 !important; color:white !important;
            font-weight:bold !important; border:none !important; cursor:pointer !important;
        }

        .stall-table-header-row { display: none !important; }

        .stall-row {
            display: flex;
            flex-direction: column;
            gap: 5px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 8px;
            margin-bottom: 10px;
        }

        .stall-row select {
            width: 100% !important;
            font-size: 14px;
            height: 42px;
        }

        .stall-row .stall-row-bottom {
            display: flex !important;
            gap: 6px;
            align-items: center;
        }

        .stall-row .stall-row-bottom input[readonly] {
            flex: 1;
            width: auto !important;
            font-size: 11px;
            height: 36px;
            background: #eef2f7;
        }

        .stall-row .stall-row-bottom .btn-remove-stall {
            flex-shrink: 0;
            width: 36px !important;
            height: 36px;
        }
    }
</style>
@endpush

@push('scr')
<script src="https://checkout.razorpay.com/v1/checkout.js" defer></script>
<script>

/* ══════════════════════════════════════════════════
   STATE
══════════════════════════════════════════════════ */
const STALL_RATE      = 16000;
let   STALL_CATALOGUE = [];
let   stallRowId      = 0;
window._stallsSub     = 0;
let   couponData      = { type: 'none', value: 0 };

// ── Early Bird: active on or before 10 April 2026 ──
var EARLY_BIRD_CUTOFF = new Date('2026-04-10T23:59:59');
var isEarlyBird       = new Date() <= EARLY_BIRD_CUTOFF;

/* ══════════════════════════════════════════════════
   EARLY BIRD PRICE RENDERING
══════════════════════════════════════════════════ */
function applyEarlyBirdPrices() {
    $('.item-check').each(function() {
        var earlyPrice   = parseInt($(this).data('price-early'));
        var regularPrice = parseInt($(this).data('price-regular'));
        var activePrice  = isEarlyBird ? earlyPrice : regularPrice;

        // Update data-price used by calculateTotal()
        $(this).attr('data-price', activePrice);

        // Update the label text shown next to the checkbox
        $(this).closest('label').find('.item-price-label')
               .text('₹' + activePrice.toLocaleString('en-IN'));
    });

    // Show early bird note in bill summary only when active
    $('#early_bird_note').toggle(isEarlyBird);
}

/* ══════════════════════════════════════════════════
   LOAD STALLS FROM DB
══════════════════════════════════════════════════ */
function loadStallsFromDB() {
    $('#stall-loading').show();
    $('#stall-error').hide();
    $('#stall-table-header').hide();
    $('#stall-rows-container').empty();
    $('#stall-price-box').hide();
    window._stallsSub = 0;
    stallRowId        = 0;
    STALL_CATALOGUE   = [];

    $.ajax({
        url: "{{ url('/api/available-stalls') }}", type: "GET", dataType: "json",
        success: function(data) {
            $('#stall-loading').hide();
            STALL_CATALOGUE = data.map(s => ({
                code:     s.stall_code,
                type:     s.stall_type,
                w:        parseFloat(s.width_m),
                l:        parseFloat(s.length_m),
                price:    parseFloat(s.price_inr),
                phase:    s.phase,
                pillar:   !!parseInt(s.has_pillar),
                reserved: !!parseInt(s.is_reserved)
            }));
            if (!STALL_CATALOGUE.length) {
                $('#stall-error').text('No stalls available right now.').show();
                return;
            }
            $('#stall-table-header').css('display', 'grid');
            addStallRow();
        },
        error: function() { $('#stall-loading').hide(); $('#stall-error').show(); }
    });
}

function strike(text) {
  return text.split('').map(c => c + '\u0336').join('');
}

function buildStallOptions(selectedCode) {
    let html = '<option value="">— Select Stall —</option>';
    ['A','B','C','D','E','F'].forEach(function(t) {
        const grp = STALL_CATALOGUE.filter(s => s.type === t);
        if (!grp.length) return;

        const allReserved = grp.every(s => s.reserved);

        if (t === 'A') {
            html += `<optgroup label="Type ${t} (${grp[0].w}×${grp[0].l} m · ${grp[0].w*grp[0].l} m²) ${strike('Sold Out')}"></optgroup>`;
            return;
        }

        html += `<optgroup label="Type ${t}  (${grp[0].w}×${grp[0].l} m · ${grp[0].w*grp[0].l} m²)">`;
        grp.forEach(s => {
            if (t == 'F') {
                html += `<option value="" disabled style="color:#aaa; text-decoration:line-through;">${s.code} — ${s.w}×${s.l}m (${s.w*s.l}m²)</option>`;
            } else {
                if (s.reserved) {
                    html += `<option value="" disabled style="color:#aaa; text-decoration:line-through;">${s.code} — ${s.w}×${s.l}m (${s.w*s.l}m²) — Sold Out</option>`;
                } else {
                    const sel = s.code === selectedCode ? ' selected' : '';
                    html += `<option value="${s.code}"${sel}>${s.code} — ${s.w}×${s.l}m (${s.w*s.l}m²)${s.pillar ? ' ⚠' : ''}</option>`;
                }
            }
        });
        html += '</optgroup>';
    });
    return html;
}

function stallSizeLabel(code) {
    const s = STALL_CATALOGUE.find(x => x.code === code);
    if (!s) return '';
    return `${s.w} × ${s.l} m  ·  ${s.w*s.l} m²${s.pillar ? '  ⚠ Pillar' : ''}`;
}

function addStallRow() {
    if (!STALL_CATALOGUE.length) {
        Swal.fire('Not Ready', 'Stall data is still loading. Please wait.', 'info');
        return;
    }
    const id  = ++stallRowId;
    const row = `
        <div class="stall-row" id="sr-${id}">
            <select onchange="onStallChange(${id})">${buildStallOptions()}</select>
            <div class="stall-row-bottom">
                <input type="text" readonly placeholder="Size will appear here" id="sz-${id}">
                <button type="button" class="btn-remove-stall" onclick="removeStallRow(${id})">×</button>
            </div>
        </div>`;
    $('#stall-rows-container').append(row);
    calcStallTotal();
}

function onStallChange(id) {
    const code = $(`#sr-${id} select`).val();
    $(`#sz-${id}`).val(stallSizeLabel(code));
    refreshStallOptions();
    calcStallTotal();
}

function removeStallRow(id) {
    $(`#sr-${id}`).remove();
    refreshStallOptions();
    calcStallTotal();
}

function refreshStallOptions() {
    const chosen = [];
    $('.stall-row select').each(function() { const v = $(this).val(); if (v) chosen.push(v); });
    $('.stall-row select').each(function() {
        const mine = $(this).val();
        $(this).find('option').each(function() {
            const v = $(this).val();
            if (!v) return;
            $(this).prop('disabled', chosen.includes(v) && v !== mine);
        });
    });
}

function calcStallTotal() {
    let lines = [], stallsSub = 0;
    $('.stall-row').each(function() {
        const id   = this.id.replace('sr-','');
        const code = $(`#sr-${id} select`).val();
        if (!code) return;
        const s = STALL_CATALOGUE.find(x => x.code === code);
        if (!s) return;
        stallsSub += s.price;
        lines.push({ code, size:`${s.w}×${s.l}m`, area:s.w*s.l, lineAmt:s.price });
    });

    if (lines.length) {
        const html = lines.map(l =>
            `<div style="display:flex; justify-content:space-between; margin-bottom:4px;">
                <span>${l.code} <span style="opacity:.7; font-size:11px;">${l.size} · ${l.area}m²</span></span>
                <span>₹${l.lineAmt.toLocaleString('en-IN')}</span>
            </div>`
        ).join('');
        $('#stall-price-lines').html(html);
        $('#stall-subtotal-display').text('₹' + stallsSub.toLocaleString('en-IN'));
        $('#stall-price-box').show();
    } else {
        $('#stall-price-box').hide();
    }

    window._stallsSub = stallsSub;
    calculateTotal();
}

/* ══════════════════════════════════════════════════
   LOGO PREVIEW
══════════════════════════════════════════════════ */
$(document).on('change', '#logo_input', function() {
    if (this.files && this.files[0]) {
        const reader = new FileReader();
        reader.onload = e => { $('#logo_preview').attr('src', e.target.result); $('#logo_preview_container').show(); };
        reader.readAsDataURL(this.files[0]);
    }
});
$(document).on('click', '#remove_logo', function() {
    $('#logo_input').val('');
    $('#logo_preview_container').hide();
    $('#logo_preview').attr('src','#');
});

/* ══════════════════════════════════════════════════
   STEP 1 — Save lead
══════════════════════════════════════════════════ */
function handleStep1() {
    let valid = true;
    $('#step-1 .req').each(function() {
        if (!$(this).val().trim()) { $(this).addClass('is-invalid'); valid = false; }
        else $(this).removeClass('is-invalid');
    });
    if (!valid) return;

    $('#btn_step1').text('Saving...').prop('disabled', true);
    $.ajax({
        url: "{{ url('/saveLeadStep1') }}", type: "POST",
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

/* ══════════════════════════════════════════════════
   OPEN MODAL
══════════════════════════════════════════════════ */
$('.btn-trigger').on('click', function() {
    const cat     = $(this).data('type');
    if(cat == 'Exhibition')
    {
        Swal.fire({
            icon: 'info',
            title: 'All Stalls Booked!',
            html: 'We appreciate the overwhelming response! All stalls for <strong>Bio Agri Next 2026</strong> are now fully booked.<br><br>' +
                  'Please wait for our next edition. Thank you for your interest and for visiting us!',
            confirmButtonColor: '#1b4332',
            confirmButtonText: 'OK',
            allowOutsideClick: false,
            allowEscapeKey: false
        }).then(() => {
            window.location.href = '{{ URL::to("/") }}';
        });
        return;
    }
    const heading = (cat === 'Exhibition') ? $(this).data('heading') : cat;
    const slug    = cat.replace(/ /g, '_');

    $('.step_heading').text(heading);
    $('#display_main_cat').text(cat);
    $('#hidden_main_cat').val(cat);

    // Reset
    $('.addon-row').hide();
    $('.item-check').prop('checked', false);
    $('.qty-select').addClass('v-hidden').val(0);
    $('#exhibition-stall-section').hide();
    $('#stall-rows-container').empty();
    $('#stall-price-box').hide();
    $('#stall-error').hide();
    $('#stall-table-header').hide();
    STALL_CATALOGUE   = [];
    window._stallsSub = 0;
    stallRowId        = 0;
    resetCouponUI();

    if (cat === 'Exhibition') {
        $('#exhibition-stall-section').show();
        $('.item-row-Trading_Table, .item-row-Meeting_Room').css('display', 'flex');
        loadStallsFromDB();

    } else if (['Trading Table', 'Meeting Room'].includes(cat)) {
        $('.item-row-Trading_Table, .item-row-Meeting_Room').css('display', 'flex');
        $('.item-row-' + slug).find('.item-check').prop('checked', true);
        $('.item-row-' + slug).find('.qty-select').removeClass('v-hidden').val(1);

    } else {
        $('.item-row-' + slug).css('display', 'flex');
        $('.item-row-' + slug).find('.item-check').prop('checked', true);
        $('.item-row-' + slug).find('.qty-select').removeClass('v-hidden').val(1);
    }

    calculateTotal();
    toggleModal(true);
});

/* ══════════════════════════════════════════════════
   COUPON FUNCTIONS
══════════════════════════════════════════════════ */
function applyCoupon() {
    const code = $('#coupon_input').val().trim();
    const cat  = $('#hidden_main_cat').val();
    if (!code) { Swal.fire('Wait', 'Please enter a coupon code.', 'warning'); return; }

    $('#btn_apply_coupon').text('Wait...').prop('disabled', true);
    $.ajax({
        url: "{{ url('/validate-coupon') }}", type: "POST",
        data: { _token: '{{ csrf_token() }}', code, category: cat },
        success: function(res) {
            $('#btn_apply_coupon').text('APPLY').prop('disabled', false);
            if (res.valid) {
                couponData = { type: 'percent', value: res.is_free === 'yes' ? 100 : res.discount_value };
                $('#coupon_msg').text('✓ Coupon Applied!').css('color', '#16a34a');
                $('#applied_coupon_val').val(code);
                $('#coupon_input').prop('disabled', true);
                $('#btn_apply_coupon').hide();
                $('#btn_remove_coupon').show();
                calculateTotal();
            } else {
                couponData = { type: 'none', value: 0 };
                $('#coupon_msg').text(res.message).css('color', '#dc2626');
                calculateTotal();
            }
        },
        error: function() {
            $('#btn_apply_coupon').text('APPLY').prop('disabled', false);
            Swal.fire('Error', 'Server error. Please try again.', 'error');
        }
    });
}

function removeCoupon() {
    resetCouponUI();
    calculateTotal();
    Swal.fire({ icon: 'info', title: 'Coupon Removed', timer: 1500, showConfirmButton: false });
}

function resetCouponUI() {
    couponData = { type: 'none', value: 0 };
    $('#coupon_input').val('').prop('disabled', false);
    $('#applied_coupon_val').val('');
    $('#coupon_msg').text('');
    $('#row_discount').hide();
    $('#btn_apply_coupon').show().text('APPLY').prop('disabled', false);
    $('#btn_remove_coupon').hide();
}

/* ══════════════════════════════════════════════════
   MASTER TOTAL
══════════════════════════════════════════════════ */
function calculateTotal() {
    let sub = window._stallsSub || 0;
    $('.item-check:checked').each(function() {
        sub += parseInt($(this).data('price')) *
               (parseInt($(this).closest('.addon-row').find('.qty-select').val()) || 1);
    });

    let discountAmt = 0;
    if (couponData.type === 'percent' && couponData.value > 0) {
        discountAmt = Math.round((sub * couponData.value) / 100);
        $('#row_discount').css('display', 'flex');
        $('#txt_disc_percent').text('(' + couponData.value + '%)');
        $('#txt_discount').text(discountAmt.toLocaleString('en-IN'));
    } else {
        $('#row_discount').hide();
    }

    const taxable = Math.max(0, sub - discountAmt);
    const gst     = Math.round(taxable * 0.18);
    const total   = taxable + gst;

    $('#txt_subtotal').text(sub.toLocaleString('en-IN'));
    $('#txt_gst').text(gst.toLocaleString('en-IN'));
    $('#txt_total').text(total.toLocaleString('en-IN'));

    if (couponData.value === 100) {
        $('#btn_final').text('Submit Registration');
    } else {
        $('#btn_final').html('Submit &amp; Pay Now');
    }
}

$('.item-check').on('change', function() {
    const sel = $(this).closest('.addon-row').find('.qty-select');
    $(this).is(':checked') ? sel.removeClass('v-hidden').val(1) : sel.addClass('v-hidden').val(0);
    calculateTotal();
});
$('.qty-select').on('change', calculateTotal);

/* ══════════════════════════════════════════════════
   FORM SUBMIT → RAZORPAY ORDER
══════════════════════════════════════════════════ */
$('#multi_spr_form').on('submit', function(e) {
    e.preventDefault();

    const cat    = $('#hidden_main_cat').val();
    const stalls = collectStallSelections();

    if (cat === 'Exhibition' && !stalls.length) {
        Swal.fire('Select Stall', 'Please select at least one exhibition stall.', 'error');
        return;
    }

    const total = parseInt($('#txt_total').text().replace(/,/g,'')) || 0;
    if (total <= 0 && couponData.value < 100) {
        Swal.fire('Error', 'Please select at least one item.', 'error');
        return;
    }

    $('#btn_final').prop('disabled', true).text('Wait...');

    let items = [];
    $('.item-check:checked').each(function() {
        items.push({ name: $(this).val(), qty: parseInt($(this).closest('.addon-row').find('.qty-select').val()) || 1 });
    });

    if (!items.length && stalls.length) {
        const totalArea = stalls.reduce(function(sum, s) { return sum + s.area; }, 0);
        items.push({ name: 'Exhibition', qty: totalArea / 9 });
    }

    Swal.fire({ title:'Creating Order...', allowOutsideClick:false, showConfirmButton:false, didOpen:()=>Swal.showLoading() });

    if (couponData.value == 100) { free_amt_save_coupon(); return; }

    $.ajax({
        url: "{{ url('/razorpay/create-order') }}", type: "POST",
        data: {
            _token:        '{{ csrf_token() }}',
            lead_id:       $('#application_id').val(),
            main_category: cat,
            items:         JSON.stringify(items),
            stalls:        JSON.stringify(stalls),
            stall_amount:  window._stallsSub || 0,
            discount:      couponData.value ?? 0
        },
        success: function(res) { Swal.close(); openRazorpay(res.order_id, res.amount); },
        error: function(xhr) {
            $('#btn_final').prop('disabled', false).html('Submit &amp; Pay Now');
            Swal.fire('Error', xhr.responseJSON?.message ?? 'Could not create order.', 'error');
        }
    });
});

function free_amt_save_coupon() {
    let fd = new FormData($('#multi_spr_form')[0]);
    fd.append('razorpay_payment_id', 'free_coupon_data');
    fd.append('razorpay_order_id',   'free_coupon_data');
    fd.append('razorpay_signature',  'free_coupon_data');
    fd.append('discount',            couponData.value ?? 0);
    fd.append('stalls',              JSON.stringify(collectStallSelections()));
    fd.append('stall_amount',        window._stallsSub || 0);

    $.ajax({
        url: "{{ url('/store2New') }}", type:"POST", data:fd, processData:false, contentType:false,
        success: function() {
            Swal.fire({ icon:'success', title:'Registration Complete!',
                html: successHtml(), confirmButtonColor:'#1b4332'
            }).then(() => location.reload());
        },
        error: function() {
            Swal.fire({ icon:'warning', title:'Saved!',
                html:'Registration saved. Contact support with ID: <b>freedatacoupon</b>',
                confirmButtonColor:'#1b4332'
            }).then(() => location.reload());
        }
    });
}

function collectStallSelections() {
    let arr = [];
    $('.stall-row').each(function() {
        const id   = this.id.replace('sr-','');
        const code = $(`#sr-${id} select`).val();
        if (!code) return;
        const s = STALL_CATALOGUE.find(x => x.code === code);
        if (s) arr.push({ code, qty:1, area:s.w*s.l, unitPrice:s.price });
    });
    return arr;
}

function successHtml() {
    return `Your registration is complete. A confirmation email will be sent shortly.
            <br><br>
            <div style="font-size:.9em; color:#555; border-top:1px solid #e0e0e0; padding-top:12px; margin-top:8px;">
                Need help? Connect with <strong>Yashasvi Sharma</strong> at
                <a href="tel:+918527552425" style="color:#1b4332;">+91-8527552425</a> &nbsp;|&nbsp;
                <a href="mailto:marketing@snailintegral.com" style="color:#1b4332;">marketing@snailintegral.com</a>
            </div>`;
}

/* ══════════════════════════════════════════════════
   RAZORPAY
══════════════════════════════════════════════════ */
function openRazorpay(orderId, amount) {
    var rzp = new Razorpay({
        key: "{{ config('services.razorpay.key') }}",
        amount, currency:"INR",
        name:"Bio Agri Next 2026", description:"Registration Payment",
        order_id: orderId,
        prefill: {
            name:    $('input[name="multi_contactPerson"]').val(),
            email:   $('input[name="multi_email"]').val(),
            contact: $('input[name="multi_phone"]').val()
        },
        theme: { color:"#1b4332" },

        handler: function(response) {
            Swal.fire({ title:'Saving Details...', allowOutsideClick:false, showConfirmButton:false, didOpen:()=>Swal.showLoading() });

            let fd = new FormData($('#multi_spr_form')[0]);
            fd.append('razorpay_payment_id', response.razorpay_payment_id);
            fd.append('razorpay_order_id',   response.razorpay_order_id);
            fd.append('razorpay_signature',  response.razorpay_signature);
            fd.append('stalls',              JSON.stringify(collectStallSelections()));
            fd.append('stall_amount',        window._stallsSub || 0);
            fd.append('discount',            couponData.value ?? 0);

            $.ajax({
                url:"{{ url('/store2New') }}", type:"POST", data:fd, processData:false, contentType:false,
                success: function() {
                    Swal.fire({ icon:'success', title:'Payment Successful!',
                        html: successHtml(), confirmButtonColor:'#1b4332'
                    }).then(() => location.reload());
                },
                error: function() {
                    Swal.fire({ icon:'warning', title:'Payment Received!',
                        html:'Payment successful but details could not be saved.<br>Contact support with Payment ID:<br><b>' + response.razorpay_payment_id + '</b>',
                        confirmButtonColor:'#1b4332'
                    }).then(() => location.reload());
                }
            });
        },

        modal: {
            ondismiss: function() {
                $('#btn_final').prop('disabled', false).html('Submit &amp; Pay Now');
                Swal.fire('Cancelled','Payment was cancelled. No amount was deducted.','warning');
            }
        }
    });

    rzp.on('payment.failed', function(r) {
        $('#btn_final').prop('disabled', false).html('Submit &amp; Pay Now');
        Swal.fire('Payment Failed', r.error.description, 'error');
    });

    rzp.open();
}

/* ══════════════════════════════════════════════════
   MODAL + STEP HELPERS
══════════════════════════════════════════════════ */
function toggleModal(show) {
    var REGISTRATION_CLOSE_DATE = new Date('2026-05-11T00:00:00');
    if (new Date() > REGISTRATION_CLOSE_DATE) {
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
        return; 
    }
    $('#muti_step_model').css('display', show ? 'flex' : 'none');
    if (!show) {
        $('#multi_spr_form')[0].reset();
        $('#stall-rows-container').empty();
        $('#stall-price-box').hide();
        $('#exhibition-stall-section').hide();
        $('#stall-error').hide();
        $('#stall-table-header').hide();
        STALL_CATALOGUE   = [];
        window._stallsSub = 0;
        stallRowId        = 0;
        resetCouponUI();
        goToStep(1);
    }
}

function goToStep(s) {
    $('.step-content').removeClass('active');
    $('#step-' + s).addClass('active');
    $('.step-indicator').removeClass('active');
    for (let i = 1; i <= s; i++) $('#ind-' + i).addClass('active');
}

$(document).ready(function() {
    window._stallsSub = 0;
    $('.item-row-Regular_Pass, .item-row-Standard_Pass, .item-row-Premium_Pass').addClass('disabled-div');
    applyEarlyBirdPrices(); // ← applies correct prices + shows/hides note on page load
});
</script>
@endpush