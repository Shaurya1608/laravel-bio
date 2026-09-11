@extends('front_layout_new.main')
@section('content')

{{-- ══════════════════════════════════════════
     SPONSOR ACCESS PAGE
     Embeds the multi-step sponsor modal.
     Supports ?id=X&pn=2 to skip step 1.
══════════════════════════════════════════ --}}

<div id="muti_step_model"
    style="position:fixed; inset:0; z-index:9999; background:rgba(0,0,0,0.85);
           display:flex; align-items:center; justify-content:center; padding:15px;">

    <div style="background:white; width:100%; max-width:650px; border-radius:12px; overflow:hidden; box-shadow:0 24px 60px rgba(0,0,0,0.4);">

        {{-- ── Header ── --}}
        <div style="background:#1b4332; padding:15px 20px; color:white; display:flex; justify-content:space-between; align-items:center;">
            <div>
                <h3 style="margin:0; font-size:18px; font-weight:800;" class="step_heading">Sponsor Registration</h3>
                <p style="margin:3px 0 0; font-size:11px; opacity:.75;">Bio Agri Next 2026</p>
            </div>
            <button onclick="closeModal()" style="background:none; border:none; color:white; cursor:pointer; font-size:28px;">&times;</button>
        </div>

        {{-- ── Step Indicators ── --}}
        <div style="display:flex; background:#f9fafb; border-bottom:1px solid #e5e7eb;">
            <div id="ind-1" class="step-indicator active">01 DETAILS</div>
            <div id="ind-2" class="step-indicator">02 CATEGORY & PAYMENT</div>
        </div>

        {{-- ── Form Body ── --}}
        <div style="padding:25px; max-height:75vh; overflow-y:auto;">
            <form id="multi_spr_form" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="main_category" id="hidden_main_cat" value="Exhibition">
                <input type="hidden" name="lead_id"       id="application_id">
                <input type="hidden" name="applied_coupon" id="applied_coupon_val">

                {{-- ══════════ STEP 1: Personal Details ══════════ --}}
                <div id="step-1" class="step-content active">
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px;">
                        <div style="grid-column:span 2;">
                            <label class="field-label">COMPANY NAME *</label>
                            <input type="text" name="multi_company" class="input-field req" placeholder="Your company / organisation name">
                        </div>
                        <div>
                            <label class="field-label">CONTACT PERSON *</label>
                            <input type="text" name="multi_contactPerson" class="input-field req" placeholder="Full name">
                        </div>
                        <div>
                            <label class="field-label">DESIGNATION *</label>
                            <input type="text" name="multi_designation" class="input-field req" placeholder="e.g. CEO, Manager">
                        </div>
                        <div>
                            <label class="field-label">PHONE *</label>
                            <input type="text" name="multi_phone" id="phone_num" class="input-field req"
                                placeholder="10-digit mobile"
                                oninput="this.value=this.value.replace(/[^0-9]/g,'')"
                                onkeypress="return(event.charCode>=48&&event.charCode<=57)">
                        </div>
                        <div>
                            <label class="field-label">EMAIL *</label>
                            <input type="email" name="multi_email" class="input-field req" placeholder="work@company.com">
                        </div>
                    </div>
                    <button type="button" id="btn_step1" onclick="handleStep1()"
                        style="width:100%; background:#1b4332; color:white; padding:14px; border:none;
                               border-radius:6px; margin-top:20px; cursor:pointer; font-weight:800;
                               font-size:14px; letter-spacing:0.5px;">
                        CONTINUE →
                    </button>
                </div>

                {{-- ══════════ STEP 2: Category & Payment ══════════ --}}
                <div id="step-2" class="step-content">
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px;">

                        {{-- Category badge --}}
                        <div style="grid-column:span 2;">
                            <span id="display_main_cat" class="main-cat-badge"></span>
                        </div>

                        {{-- City / State / GST / Logo --}}
                        <div>
                            <label class="field-label">CITY</label>
                            <input type="text" name="multi_city" class="input-field" placeholder="City">
                        </div>
                        <div>
                            <label class="field-label">STATE</label>
                            <input type="text" name="multi_state" class="input-field" placeholder="State">
                        </div>
                        <div>
                            <label class="field-label">GST NUMBER</label>
                            <input type="text" name="multi_gst" class="input-field" placeholder="22AAAAA0000A1Z5">
                        </div>
                        <div>
                            <label class="field-label">UPLOAD LOGO</label>
                            <input type="file" name="multi_logo" id="logo_input" class="input-field" accept="image/*"
                                style="padding:6px; font-size:12px;">
                            <div id="logo_preview_container"
                                style="display:none; position:relative; margin-top:8px; width:72px; height:72px;
                                       border:1px solid #ddd; padding:4px; border-radius:6px;">
                                <img id="logo_preview" src="#" alt="Logo"
                                    style="width:100%; height:100%; object-fit:contain;">
                                <button type="button" id="remove_logo"
                                    style="position:absolute; top:-9px; right:-9px; background:#e53935;
                                           color:white; border-radius:50%; border:none; width:20px; height:20px;
                                           cursor:pointer; font-size:11px; font-weight:bold; line-height:1;">×</button>
                            </div>
                        </div>

                        {{-- ── Add-on rows ── --}}
                        <div style="grid-column:span 2;">
                            @php
                                $items = [
                                    'Regular Pass'  => 1600,
                                    'Standard Pass' => 4000,
                                    'Premium Pass'  => 6400,
                                    'Trading Table' => 75000,
                                    'Meeting Room'  => 100000,
                                ];
                            @endphp
                            @foreach ($items as $name => $price)
                                @php $slug = str_replace(' ', '_', $name); @endphp
                                <div class="addon-row item-row-{{ $slug }}"
                                    style="display:none; align-items:center; justify-content:space-between;
                                           background:#f8fafc; padding:10px; border-radius:8px;
                                           margin-bottom:8px; border:1px solid #e2e8f0;">
                                    <label style="display:flex; align-items:center; gap:8px; font-size:13px; font-weight:600; cursor:pointer;">
                                        <input type="checkbox" name="selected_items[]" value="{{ $name }}"
                                            data-price="{{ $price }}" class="item-check"
                                            style="width:15px; height:15px; accent-color:#1b4332; cursor:pointer;">
                                        {{ $name }}
                                        <span style="font-size:11px; color:#888; font-weight:400;">(₹{{ number_format($price) }})</span>
                                    </label>
                                    <select name="qty_{{ strtolower($slug) }}" class="qty-select input-field v-hidden"
                                        style="width:70px; margin:0; height:36px; padding:6px 8px; font-size:13px;">
                                        @for ($i = 1; $i <= 19; $i++)
                                            <option value="{{ $i }}">{{ $i }}</option>
                                        @endfor
                                    </select>
                                </div>
                            @endforeach
                        </div>

                        {{-- ══ EXHIBITION STALL SELECTOR ══ --}}
                        <div id="exhibition-stall-section" style="grid-column:span 2; display:none;">
                            <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:12px; margin-bottom:8px;">
                                <div style="margin-bottom:10px; display:flex; justify-content:space-between; align-items:center;">
                                    <span style="font-size:13px; font-weight:800; color:#1b4332;">Exhibition Stalls</span>
                                    <span style="font-size:11px; background:#dcfce7; color:#166534; padding:2px 9px; border-radius:20px; font-weight:700;">₹16,000 / sq.m + GST</span>
                                </div>

                                <div id="stall-loading" style="text-align:center; padding:20px; display:none;">
                                    <div class="spin-ring"></div>
                                    <div style="font-size:12px; color:#888; margin-top:6px;">Loading available stalls…</div>
                                </div>

                                <div id="stall-error" style="display:none; font-size:12px; color:#e53935; text-align:center; padding:12px; background:#fff5f5; border-radius:6px;">
                                    ⚠ Could not load stalls.
                                    <a href="#" onclick="loadStallsFromDB(); return false;" style="color:#1b4332; font-weight:bold;">Retry</a>
                                </div>

                                <div id="stall-table-header" class="stall-table-header-row" style="display:none;">
                                    <div style="font-size:10px; font-weight:700; color:#9ca3af; text-transform:uppercase;">Stall Code</div>
                                    <div style="font-size:10px; font-weight:700; color:#9ca3af; text-transform:uppercase;">Size Details</div>
                                    <div></div>
                                </div>

                                <div id="stall-rows-container"></div>

                                <button type="button" onclick="addStallRow()"
                                    style="margin-top:8px; background:none; border:1.5px dashed #1b4332; color:#1b4332;
                                           padding:8px 14px; border-radius:6px; font-size:12px; font-weight:700;
                                           cursor:pointer; width:100%; transition:background .2s;"
                                    onmouseover="this.style.background='#f0fdf4'"
                                    onmouseout="this.style.background='none'">
                                    + Add Another Stall
                                </button>
                            </div>

                            <div id="stall-price-box"
                                style="display:none; background:linear-gradient(135deg,#1b4332,#2d6a4f);
                                       border-radius:8px; padding:12px 14px; color:white; margin-bottom:8px;">
                                <div id="stall-price-lines" style="font-size:12px;"></div>
                                <div style="border-top:1px solid rgba(255,255,255,.25); margin-top:8px; padding-top:8px;
                                            display:flex; justify-content:space-between; align-items:center;">
                                    <span style="font-size:11px; opacity:.8;">Stalls Subtotal</span>
                                    <strong id="stall-subtotal-display" style="font-size:16px;">₹0</strong>
                                </div>
                            </div>
                        </div>

                        {{-- ══ COUPON ══ --}}
                        <div style="grid-column:span 2; margin-bottom:5px;">
                            <label class="field-label">COUPON CODE</label>
                            <div style="display:flex; gap:5px; margin-top:5px;">
                                <input type="text" id="coupon_input" class="input-field"
                                    placeholder="Enter coupon code"
                                    style="margin-top:0; flex:1; height:38px; text-transform:uppercase; letter-spacing:1px;">
                                <button type="button" id="btn_apply_coupon" onclick="applyCoupon()"
                                    style="background:#1b4332; color:white; border:none; padding:0 14px;
                                           border-radius:6px; cursor:pointer; font-size:12px; font-weight:700;
                                           height:38px; white-space:nowrap;">APPLY</button>
                                <button type="button" id="btn_remove_coupon" onclick="removeCoupon()"
                                    style="display:none; background:#be123c; color:white; border:none; padding:0 14px;
                                           border-radius:6px; cursor:pointer; font-size:12px; font-weight:700;
                                           height:38px; white-space:nowrap;">REMOVE</button>
                            </div>
                            <small id="coupon_msg" style="font-size:10px; margin-top:4px; display:block; font-weight:600; min-height:16px;"></small>
                        </div>

                        {{-- ══ BILL SUMMARY ══ --}}
                        <div style="grid-column:span 2;" class="bill-summary">
                            <div class="bill-row">
                                <span>Subtotal:</span><strong>₹<span id="txt_subtotal">0</span></strong>
                            </div>
                            <div class="bill-row">
                                <span>GST (18%):</span><strong>₹<span id="txt_gst">0</span></strong>
                            </div>
                            <div id="row_discount" class="bill-row"
                                style="display:none; color:#dc2626;">
                                <span>Discount <span id="txt_disc_percent"></span>:</span>
                                <strong>−₹<span id="txt_discount">0</span></strong>
                            </div>
                            <hr style="margin:8px 0; border:0; border-top:1px solid #bbf7d0;">
                            <div class="bill-row" style="font-size:18px; color:#166534; font-weight:800;">
                                <strong>Total:</strong><strong>₹<span id="txt_total">0</span></strong>
                            </div>
                        </div>

                    </div>{{-- /grid --}}

                    <div style="display:flex; gap:10px; margin-top:22px;">
                        <button type="button" id="btn_back" onclick="goToStep(1)"
                            style="flex:1; padding:14px; border:1.5px solid #ccc; border-radius:6px;
                                   font-weight:700; font-size:13px; cursor:pointer; background:white; color:#444;">
                            ← BACK
                        </button>
                        <button type="submit" id="btn_final"
                            style="flex:2; background:#a47148; color:white; border:none; border-radius:6px;
                                   font-weight:800; font-size:14px; padding:14px; cursor:pointer; letter-spacing:0.4px;">
                            Submit &amp; Pay Now
                        </button>
                    </div>
                </div>{{-- /step-2 --}}

            </form>
        </div>
    </div>
</div>

@endsection

@push('css_or_link')
<style>
    footer, nav { display:none; }
    .swal2-container { z-index:10000 !important; }

    .step-content        { display:none; }
    .step-content.active { display:block; }

    .step-indicator {
        flex:1; text-align:center; padding:12px 8px;
        border-bottom:3px solid #e5e7eb; color:#aaa;
        font-weight:700; font-size:11px; letter-spacing:0.5px;
    }
    .step-indicator.active { border-bottom-color:#1b4332; color:#1b4332; }

    .field-label { font-size:11px; font-weight:700; color:#374151; letter-spacing:0.4px; }
    .input-field {
        width:100%; padding:10px 12px; border:1.5px solid #d1d5db;
        border-radius:6px; margin-top:5px; font-size:13px;
        box-sizing:border-box; transition:border-color .2s;
    }
    .input-field:focus  { outline:none; border-color:#1b4332; }
    .input-field.is-invalid { border-color:#e63946 !important; background:#fff1f2; }

    .v-hidden { visibility:hidden; }

    .main-cat-badge {
        background:#1b4332; color:white; padding:5px 12px;
        border-radius:20px; font-size:12px; display:inline-block; margin-bottom:10px;
    }

    .bill-summary { background:#f0fdf4; border:1px solid #bbf7d0; padding:15px; border-radius:8px; }
    .bill-row { display:flex; justify-content:space-between; align-items:center; margin-bottom:7px; font-size:14px; }

    #display_main_cat { display:none !important; }

    /* ── Stall rows ── */
    .stall-row {
        display:grid; grid-template-columns:1fr 190px 34px;
        gap:6px; align-items:center; margin-bottom:8px; animation:srFadeIn .2s ease;
    }
    .stall-row-bottom { display:contents; }
    .stall-table-header-row {
        display:grid; grid-template-columns:1fr 190px 34px;
        gap:6px; margin-bottom:5px; padding:0 2px;
    }
    .stall-row select {
        padding:9px 10px; border:1.5px solid #d1d5db; border-radius:6px;
        font-size:13px; width:100%; box-sizing:border-box; height:40px; cursor:pointer; min-width:0;
    }
    .stall-row input[readonly] {
        padding:9px 10px; border:1px solid #e2e8f0; border-radius:6px;
        background:#f3f4f6; color:#555; font-size:12px; width:100%; box-sizing:border-box; height:40px; min-width:0;
    }
    .btn-remove-stall {
        background:#fff0f0; border:none; color:#e53935;
        border-radius:5px; width:34px; height:40px;
        cursor:pointer; font-size:18px; line-height:1; flex-shrink:0;
    }
    .btn-remove-stall:hover { background:#fee2e2; }

    .spin-ring {
        display:inline-block; width:22px; height:22px;
        border:3px solid #e0e0e0; border-top-color:#1b4332;
        border-radius:50%; animation:spin .7s linear infinite;
    }

    @keyframes srFadeIn { from { opacity:0; transform:translateY(-4px); } to { opacity:1; transform:translateY(0); } }
    @keyframes spin     { to   { transform:rotate(360deg); } }

    @media (max-width:600px) {
        #muti_step_model > div { width:95% !important; max-width:95% !important; }
        #step-1 > div, #step-2 > div { display:block !important; }
        .input-field { width:100% !important; margin-bottom:10px; }
        div[style*="display:flex; gap:10px"] { flex-direction:column-reverse !important; }
        #btn_final {
            padding:14px !important; min-height:50px !important;
            background:#a47148 !important; color:white !important; font-weight:700 !important;
        }
        .stall-table-header-row { display:none !important; }
        .stall-row {
            display:flex; flex-direction:column; gap:5px;
            background:#f8fafc; border:1px solid #e2e8f0;
            border-radius:8px; padding:8px; margin-bottom:10px;
        }
        .stall-row select { width:100% !important; height:42px; }
        .stall-row .stall-row-bottom { display:flex !important; gap:6px; align-items:center; }
        .stall-row .stall-row-bottom input[readonly] { flex:1; width:auto !important; font-size:11px; height:36px; }
        .stall-row .stall-row-bottom .btn-remove-stall { width:36px !important; height:36px; }
    }
</style>
@endpush

@push('scr')
<script src="https://checkout.razorpay.com/v1/checkout.js" defer></script>
<script>

/* ══════════════════════════════════════════════════
   STATE
══════════════════════════════════════════════════ */
let   STALL_CATALOGUE = [];
let   stallRowId      = 0;
window._stallsSub     = 0;
let   couponData      = { type:'none', value:0 };

/* ══════════════════════════════════════════════════
   INIT — handle ?id=X&pn=2 link
══════════════════════════════════════════════════ */
document.addEventListener('DOMContentLoaded', function () {
    calculateTotal();

    const params = new URLSearchParams(window.location.search);
    const leadId = params.get('id');
    const pn     = params.get('pn');

    if (leadId && pn == 2) {
        // Pre-fill lead_id
        document.getElementById('application_id').value = leadId;

        // Hide BACK button — no step 1 to return to
        document.getElementById('btn_back').style.display = 'none';

        // Fetch lead details and pre-fill step 1 fields (needed for Razorpay prefill + store2New)
        fetch("{{ url('/api/get-lead') }}?id=" + leadId)
        .then(r => r.json())
        .then(data => {
            document.querySelector('[name="multi_company"]').value       = data.company_name   ?? '';
            document.querySelector('[name="multi_contactPerson"]').value = data.contact_person ?? '';
            document.querySelector('[name="multi_designation"]').value   = data.designation    ?? '';
            document.querySelector('[name="multi_phone"]').value         = data.phone          ?? '';
            document.querySelector('[name="multi_email"]').value         = data.email          ?? '';

            // Set category badge from existing record
            const cat = data.category ?? 'Exhibition';
            document.getElementById('hidden_main_cat').value = cat;
            document.getElementById('display_main_cat').textContent = cat;
            document.querySelector('.step_heading').textContent = cat + ' Registration';

            // Show relevant addon rows based on category
            showAddonsForCategory(cat);
        })
        .catch(function() {
            // Silently fail — show Exhibition as default
            showAddonsForCategory('Exhibition');
        });

        // Jump to step 2
        goToStep(2);

    } else {
        // Normal direct visit — show default Exhibition category
        showAddonsForCategory('Exhibition');
    }
});

/* ══════════════════════════════════════════════════
   SHOW ADDONS FOR CATEGORY
══════════════════════════════════════════════════ */
function showAddonsForCategory(cat) {
    // Hide all addon rows first
    document.querySelectorAll('.addon-row').forEach(el => el.style.display = 'none');
    document.getElementById('exhibition-stall-section').style.display = 'none';

    const slug = cat.replace(/ /g, '_');

    if (cat === 'Exhibition') {
        document.getElementById('exhibition-stall-section').style.display = 'block';
        document.querySelectorAll('.item-row-Trading_Table, .item-row-Meeting_Room')
            .forEach(el => el.style.display = 'flex');
        loadStallsFromDB();

    } else if (['Trading Table', 'Meeting Room'].includes(cat)) {
        document.querySelectorAll('.item-row-Trading_Table, .item-row-Meeting_Room')
            .forEach(el => el.style.display = 'flex');
        const row = document.querySelector('.item-row-' + slug);
        if (row) {
            row.querySelector('.item-check').checked = true;
            const sel = row.querySelector('.qty-select');
            sel.classList.remove('v-hidden');
            sel.value = 1;
        }

    } else {
        const row = document.querySelector('.item-row-' + slug);
        if (row) {
            row.style.display = 'flex';
            row.querySelector('.item-check').checked = true;
            const sel = row.querySelector('.qty-select');
            sel.classList.remove('v-hidden');
            sel.value = 1;
        }
    }

    calculateTotal();
}

/* ══════════════════════════════════════════════════
   LOAD STALLS FROM DB
══════════════════════════════════════════════════ */
function loadStallsFromDB() {
    document.getElementById('stall-loading').style.display = 'block';
    document.getElementById('stall-error').style.display   = 'none';
    document.getElementById('stall-table-header').style.display = 'none';
    document.getElementById('stall-rows-container').innerHTML   = '';
    document.getElementById('stall-price-box').style.display    = 'none';
    window._stallsSub = 0;
    stallRowId        = 0;
    STALL_CATALOGUE   = [];

    fetch("{{ url('/api/available-stalls') }}")
        .then(r => r.json())
        .then(data => {
            document.getElementById('stall-loading').style.display = 'none';
            STALL_CATALOGUE = data.map(s => ({
                code:   s.stall_code,
                type:   s.stall_type,
                w:      parseFloat(s.width_m),
                l:      parseFloat(s.length_m),
                price:  parseFloat(s.price_inr),
                phase:  s.phase,
                pillar: !!parseInt(s.has_pillar)
            }));
            if (!STALL_CATALOGUE.length) {
                document.getElementById('stall-error').textContent = 'No stalls available right now.';
                document.getElementById('stall-error').style.display = 'block';
                return;
            }
            document.getElementById('stall-table-header').style.display = 'grid';
            addStallRow();
        })
        .catch(() => {
            document.getElementById('stall-loading').style.display = 'none';
            document.getElementById('stall-error').style.display   = 'block';
        });
}

function buildStallOptions(selectedCode) {
    let html = '<option value="">— Select Stall —</option>';
    ['A','B','C','D','F'].forEach(function(t) {
        const grp = STALL_CATALOGUE.filter(s => s.type === t);
        if (!grp.length) return;
        const area = (grp[0].w * grp[0].l).toFixed(0);
        html += `<optgroup label="Type ${t}  (${grp[0].w}×${grp[0].l} m · ${area} m²)">`;
        grp.forEach(s => {
            const sel  = s.code === selectedCode ? ' selected' : '';
            const warn = s.pillar ? ' ⚠' : '';
            html += `<option value="${s.code}"${sel}>${s.code} — ${s.w}×${s.l}m (${s.w*s.l}m²)${warn}</option>`;
        });
        html += '</optgroup>';
    });
    return html;
}

function stallSizeLabel(code) {
    const s = STALL_CATALOGUE.find(x => x.code === code);
    if (!s) return '';
    return `${s.w} × ${s.l} m  ·  ${(s.w*s.l).toFixed(0)} m²${s.pillar ? '  ⚠ Pillar' : ''}`;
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
                <button type="button" class="btn-remove-stall" onclick="removeStallRow(${id})" title="Remove">×</button>
            </div>
        </div>`;
    document.getElementById('stall-rows-container').insertAdjacentHTML('beforeend', row);
    calcStallTotal();
}

function onStallChange(id) {
    const code = document.querySelector(`#sr-${id} select`).value;
    document.getElementById(`sz-${id}`).value = stallSizeLabel(code);
    refreshStallOptions();
    calcStallTotal();
}

function removeStallRow(id) {
    const el = document.getElementById(`sr-${id}`);
    if (el) el.remove();
    refreshStallOptions();
    calcStallTotal();
}

function refreshStallOptions() {
    const chosen = [];
    document.querySelectorAll('.stall-row select').forEach(s => { if (s.value) chosen.push(s.value); });
    document.querySelectorAll('.stall-row select').forEach(sel => {
        const mine = sel.value;
        sel.querySelectorAll('option').forEach(opt => {
            if (!opt.value) return;
            opt.disabled = chosen.includes(opt.value) && opt.value !== mine;
        });
    });
}

function calcStallTotal() {
    let lines = [], stallsSub = 0;
    document.querySelectorAll('.stall-row').forEach(function(row) {
        const id   = row.id.replace('sr-','');
        const code = document.querySelector(`#sr-${id} select`)?.value;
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
        document.getElementById('stall-price-lines').innerHTML = html;
        document.getElementById('stall-subtotal-display').textContent = '₹' + stallsSub.toLocaleString('en-IN');
        document.getElementById('stall-price-box').style.display = 'block';
    } else {
        document.getElementById('stall-price-box').style.display = 'none';
    }

    window._stallsSub = stallsSub;
    calculateTotal();
}

/* ══════════════════════════════════════════════════
   LOGO PREVIEW
══════════════════════════════════════════════════ */
document.getElementById('logo_input').addEventListener('change', function() {
    if (this.files && this.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('logo_preview').src = e.target.result;
            document.getElementById('logo_preview_container').style.display = 'block';
        };
        reader.readAsDataURL(this.files[0]);
    }
});
document.getElementById('remove_logo').addEventListener('click', function() {
    document.getElementById('logo_input').value = '';
    document.getElementById('logo_preview_container').style.display = 'none';
    document.getElementById('logo_preview').src = '#';
});

/* ══════════════════════════════════════════════════
   STEP 1 — Save Lead
══════════════════════════════════════════════════ */
function handleStep1() {
    let valid = true;
    document.querySelectorAll('#step-1 .req').forEach(function(el) {
        if (!el.value.trim()) { el.classList.add('is-invalid'); valid = false; }
        else el.classList.remove('is-invalid');
    });
    if (!valid) return;

    const btn = document.getElementById('btn_step1');
    btn.textContent = 'Saving…';
    btn.disabled    = true;

    fetch("{{ url('/saveLeadStep1') }}", {
        method: 'POST',
        body: new FormData(document.getElementById('multi_spr_form'))
    })
    .then(r => r.json())
    .then(res => {
        document.getElementById('application_id').value = res.id;
        btn.textContent = 'CONTINUE →';
        btn.disabled    = false;
        showAddonsForCategory(document.getElementById('hidden_main_cat').value);
        goToStep(2);
    })
    .catch(() => {
        btn.textContent = 'CONTINUE →';
        btn.disabled    = false;
        Swal.fire('Error', 'Could not save details. Try again.', 'error');
    });
}

/* ══════════════════════════════════════════════════
   COUPON
══════════════════════════════════════════════════ */
function applyCoupon() {
    const code = document.getElementById('coupon_input').value.trim();
    const cat  = document.getElementById('hidden_main_cat').value;
    if (!code) { Swal.fire('Wait', 'Please enter a coupon code.', 'warning'); return; }

    const btn = document.getElementById('btn_apply_coupon');
    btn.textContent = 'Wait…';
    btn.disabled    = true;

    fetch("{{ url('/validate-coupon') }}", {
        method: 'POST',
        headers: { 'Content-Type':'application/x-www-form-urlencoded' },
        body: new URLSearchParams({ _token:'{{ csrf_token() }}', code, category: cat })
    })
    .then(r => r.json())
    .then(res => {
        btn.textContent = 'APPLY';
        btn.disabled    = false;
        if (res.valid) {
            couponData = { type:'percent', value: res.is_free === 'yes' ? 100 : res.discount_value };
            document.getElementById('coupon_msg').style.color        = '#16a34a';
            document.getElementById('coupon_msg').textContent         = '✓ Coupon applied!';
            document.getElementById('applied_coupon_val').value       = code;
            document.getElementById('coupon_input').disabled          = true;
            document.getElementById('btn_apply_coupon').style.display = 'none';
            document.getElementById('btn_remove_coupon').style.display= 'inline-block';
        } else {
            couponData = { type:'none', value:0 };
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

function removeCoupon() {
    resetCouponUI();
    calculateTotal();
    Swal.fire({ icon:'info', title:'Coupon Removed', timer:1500, showConfirmButton:false });
}

function resetCouponUI() {
    couponData = { type:'none', value:0 };
    document.getElementById('coupon_input').value                = '';
    document.getElementById('coupon_input').disabled             = false;
    document.getElementById('applied_coupon_val').value          = '';
    document.getElementById('coupon_msg').textContent            = '';
    document.getElementById('row_discount').style.display        = 'none';
    document.getElementById('btn_apply_coupon').style.display    = 'inline-block';
    document.getElementById('btn_apply_coupon').textContent      = 'APPLY';
    document.getElementById('btn_apply_coupon').disabled         = false;
    document.getElementById('btn_remove_coupon').style.display   = 'none';
}

/* ══════════════════════════════════════════════════
   CALCULATE TOTAL
══════════════════════════════════════════════════ */
function calculateTotal() {
    let sub = window._stallsSub || 0;

    document.querySelectorAll('.item-check:checked').forEach(function(cb) {
        const row = cb.closest('.addon-row');
        const qty = parseInt(row.querySelector('.qty-select').value) || 1;
        sub += parseInt(cb.dataset.price) * qty;
    });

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

    // ── Show "Submit Registration" when 100% free coupon ──
    const btnFinal = document.getElementById('btn_final');
    if (couponData.value === 100) {
        btnFinal.textContent = 'Submit Registration';
    } else {
        btnFinal.innerHTML = 'Submit &amp; Pay Now';
    }
}

document.querySelectorAll('.item-check').forEach(function(cb) {
    cb.addEventListener('change', function() {
        const sel = this.closest('.addon-row').querySelector('.qty-select');
        if (this.checked) { sel.classList.remove('v-hidden'); sel.value = 1; }
        else              { sel.classList.add('v-hidden');    sel.value = 0; }
        calculateTotal();
    });
});
document.querySelectorAll('.qty-select').forEach(function(sel) {
    sel.addEventListener('change', calculateTotal);
});

/* ══════════════════════════════════════════════════
   COLLECT STALL SELECTIONS
══════════════════════════════════════════════════ */
function collectStallSelections() {
    let arr = [];
    document.querySelectorAll('.stall-row').forEach(function(row) {
        const id   = row.id.replace('sr-','');
        const code = document.querySelector(`#sr-${id} select`)?.value;
        if (!code) return;
        const s = STALL_CATALOGUE.find(x => x.code === code);
        if (s) arr.push({ code, qty:1, area:s.w*s.l, unitPrice:s.price });
    });
    return arr;
}

/* ══════════════════════════════════════════════════
   FORM SUBMIT
══════════════════════════════════════════════════ */
document.getElementById('multi_spr_form').addEventListener('submit', function(e) {
    e.preventDefault();

    const cat    = document.getElementById('hidden_main_cat').value;
    const stalls = collectStallSelections();

    if (cat === 'Exhibition' && !stalls.length) {
        Swal.fire('Select Stall', 'Please select at least one exhibition stall.', 'error');
        return;
    }

    const total = parseInt(document.getElementById('txt_total').textContent.replace(/,/g,'')) || 0;
    if (total <= 0 && couponData.value < 100) {
        Swal.fire('Error', 'Please select at least one item.', 'error');
        return;
    }

    const btn = document.getElementById('btn_final');
    btn.disabled    = true;
    btn.textContent = 'Wait…';

    let items = [];
    document.querySelectorAll('.item-check:checked').forEach(function(cb) {
        items.push({
            name: cb.value,
            qty: parseInt(cb.closest('.addon-row').querySelector('.qty-select').value) || 1
        });
    });
    if (!items.length && stalls.length) {
        const totalArea = stalls.reduce((sum, s) => sum + s.area, 0);
        items.push({ name:'Exhibition', qty: totalArea / 9 });
    }

    Swal.fire({ title:'Creating Order…', allowOutsideClick:false, showConfirmButton:false, didOpen:()=>Swal.showLoading() });

    // ── Free coupon path ──────────────────────────────────────────────────────
    if (couponData.value === 100) {
        const fd = new FormData(document.getElementById('multi_spr_form'));
        fd.append('razorpay_payment_id', 'free_coupon_data');
        fd.append('razorpay_order_id',   'free_coupon_data');
        fd.append('razorpay_signature',  'free_coupon_data');
        fd.append('discount',            100);
        fd.append('stalls',              JSON.stringify(stalls));
        fd.append('stall_amount',        window._stallsSub || 0);

        fetch("{{ url('/store2New') }}", { method:'POST', body:fd })
            .then(() => {
                Swal.fire({ icon:'success', title:'Registration Complete!', html:successHtml(), confirmButtonColor:'#1b4332' })
                    .then(() => { window.location.href = '{{ URL::to('/') }}'; });
            })
            .catch(() => {
                Swal.fire({ icon:'warning', title:'Saved!',
                    html:'Registration saved. Contact support with ID: <b>freedatacoupon</b>',
                    confirmButtonColor:'#1b4332'
                }).then(() => { window.location.href = '{{ URL::to('/') }}'; });
            });
        return;
    }

    // ── Paid path ─────────────────────────────────────────────────────────────
    fetch("{{ url('/razorpay/create-order') }}", {
        method: 'POST',
        headers: { 'Content-Type':'application/x-www-form-urlencoded' },
        body: new URLSearchParams({
            _token:        '{{ csrf_token() }}',
            lead_id:       document.getElementById('application_id').value,
            main_category: cat,
            items:         JSON.stringify(items),
            stalls:        JSON.stringify(stalls),
            stall_amount:  window._stallsSub || 0,
            discount:      couponData.value ?? 0
        })
    })
    .then(r => r.json())
    .then(res => { Swal.close(); openRazorpay(res.order_id, res.amount); })
    .catch(err => {
        btn.disabled  = false;
        btn.innerHTML = 'Submit &amp; Pay Now';
        Swal.fire('Error', err?.message ?? 'Could not create order. Try again.', 'error');
    });
});

/* ══════════════════════════════════════════════════
   RAZORPAY
══════════════════════════════════════════════════ */
function openRazorpay(orderId, amount) {
    const rzp = new Razorpay({
        key:         "{{ config('services.razorpay.key') }}",
        amount,
        currency:    "INR",
        name:        "Bio Agri Next 2026",
        description: "Sponsor Registration",
        order_id:    orderId,
        prefill: {
            name:    document.querySelector('[name="multi_contactPerson"]').value,
            email:   document.querySelector('[name="multi_email"]').value,
            contact: document.querySelector('[name="multi_phone"]').value
        },
        theme: { color:"#1b4332" },

        handler: function(response) {
            Swal.fire({ title:'Saving Details…', allowOutsideClick:false, showConfirmButton:false, didOpen:()=>Swal.showLoading() });

            const fd = new FormData(document.getElementById('multi_spr_form'));
            fd.append('razorpay_payment_id', response.razorpay_payment_id);
            fd.append('razorpay_order_id',   response.razorpay_order_id);
            fd.append('razorpay_signature',  response.razorpay_signature);
            fd.append('stalls',              JSON.stringify(collectStallSelections()));
            fd.append('stall_amount',        window._stallsSub || 0);
            fd.append('discount',            couponData.value ?? 0);

            fetch("{{ url('/store2New') }}", { method:'POST', body:fd })
                .then(() => {
                    Swal.fire({ icon:'success', title:'Payment Successful!', html:successHtml(), confirmButtonColor:'#1b4332' })
                        .then(() => { window.location.href = '{{ URL::to('/') }}'; });
                })
                .catch(() => {
                    Swal.fire({ icon:'warning', title:'Payment Received!',
                        html:'Payment successful but details could not be saved.<br>Please contact support with Payment ID:<br><b>' + response.razorpay_payment_id + '</b>',
                        confirmButtonColor:'#1b4332'
                    }).then(() => { window.location.href = '{{ URL::to('/') }}'; });
                });
        },

        modal: {
            ondismiss: function() {
                document.getElementById('btn_final').disabled  = false;
                document.getElementById('btn_final').innerHTML = 'Submit &amp; Pay Now';
                Swal.fire('Cancelled', 'Payment was cancelled. No amount was deducted.', 'warning');
            }
        }
    });

    rzp.on('payment.failed', function(r) {
        document.getElementById('btn_final').disabled  = false;
        document.getElementById('btn_final').innerHTML = 'Submit &amp; Pay Now';
        Swal.fire('Payment Failed', r.error.description, 'error');
    });

    rzp.open();
}

/* ══════════════════════════════════════════════════
   SUCCESS HTML
══════════════════════════════════════════════════ */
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
   CLOSE MODAL
══════════════════════════════════════════════════ */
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

/* ══════════════════════════════════════════════════
   STEP NAVIGATION
══════════════════════════════════════════════════ */
function goToStep(s) {
    document.querySelectorAll('.step-content').forEach(el => el.classList.remove('active'));
    document.getElementById('step-' + s).classList.add('active');
    document.querySelectorAll('.step-indicator').forEach(el => el.classList.remove('active'));
    for (let i = 1; i <= s; i++) document.getElementById('ind-' + i).classList.add('active');
}

</script>
@endpush