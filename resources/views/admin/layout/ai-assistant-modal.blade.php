<!-- AI Assistant Toolbar Buttons -->
<style>
    /* Pastikan modal selalu tampil di atas backdrop */
    #modalAiGenerator, #modalAiSettings {
        z-index: 1060 !important;
    }
    .modal-backdrop {
        z-index: 1050 !important;
    }
</style>
<div class="ai-toolbar p-3 mb-4 rounded-3 d-flex flex-wrap align-items-center justify-content-between gap-3" 
     style="background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 50%, #e0e7ff 100%); border: 1px solid #bbf7d0; box-shadow: 0 4px 15px rgba(16, 185, 129, 0.08);">
    <div class="d-flex align-items-center gap-3">
        <div class="rounded-circle d-flex align-items-center justify-content-center text-white" 
             style="width: 44px; height: 44px; background: linear-gradient(135deg, #10b981, #059669); box-shadow: 0 4px 10px rgba(16, 185, 129, 0.3);">
            <i class="fas fa-robot fs-5"></i>
        </div>
        <div>
            <h6 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2">
                <span>AI Content Assistant</span>
                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-0.5 rounded-pill fs-11" id="badgeActiveProvider">
                    Gemini AI / OpenRouter
                </span>
            </h6>
            <p class="text-muted mb-0 fs-12">Buat draft berita otomatis & terjemahkan ke Bahasa Inggris secara instan.</p>
        </div>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
        <button type="button" class="btn btn-sm btn-success px-3 py-2 fw-semibold d-flex align-items-center gap-2 shadow-sm" 
                data-bs-toggle="modal" data-bs-target="#modalAiGenerator" style="border-radius: 8px; background: #10b981; border-color: #10b981;">
            <i class="fas fa-magic"></i>
            <span>Buat Berita Otomatis (AI)</span>
        </button>
        <button type="button" class="btn btn-sm btn-outline-primary px-3 py-2 fw-semibold d-flex align-items-center gap-2 shadow-sm bg-white" 
                id="btnAutoTranslate" style="border-radius: 8px;">
            <i class="fas fa-language"></i>
            <span>Auto-Translate ke English</span>
        </button>
        <button type="button" class="btn btn-sm btn-light border px-2.5 py-2 text-secondary shadow-sm" 
                data-bs-toggle="modal" data-bs-target="#modalAiSettings" title="Pengaturan Token AI" style="border-radius: 8px;">
            <i class="fas fa-cog"></i>
        </button>
    </div>
</div>

<!-- Modal 1: AI News Generator -->
<div class="modal fade" id="modalAiGenerator" tabindex="-1" aria-labelledby="modalAiGeneratorLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
            <div class="modal-header text-white px-4 py-3 border-0" 
                 style="background: linear-gradient(135deg, #10b981, #047857); border-radius: 16px 16px 0 0;">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-magic fs-5"></i>
                    <h5 class="modal-title fw-bold text-white mb-0" id="modalAiGeneratorLabel">Generator Berita Otomatis (AI)</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <p class="text-muted fs-13 mb-4">
                    Masukkan pokok kegiatan atau ide berita Anda. AI akan menyusun judul menarik, ringkasan padat, dan artikel lengkap dalam <strong>Bahasa Indonesia & English</strong> yang siap dipublikasikan.
                </p>

                <div class="row g-3">
                    <div class="col-12">
                        <label for="aiTopic" class="form-label fw-semibold text-dark">
                            Topik / Pokok Kegiatan Berita <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control" id="aiTopic" rows="3" 
                                  placeholder="Contoh: Pembukaan pelatihan Green Leadership Indonesia Batch 6 di Bandung dengan 80 pemuda dari seluruh Indonesia untuk membahas keadilan iklim dan transisi energi bersih."></textarea>
                    </div>

                    <div class="col-md-6">
                        <label for="aiCategory" class="form-label fw-semibold text-dark">Kategori Program</label>
                        <select class="form-select" id="aiCategory">
                            <option value="GLI" selected>GLI (Green Leadership Indonesia)</option>
                            <option value="CIVIC">Civic Education</option>
                            <option value="GROW">GROW</option>
                            <option value="SUAR">SUAR</option>
                            <option value="Kotak Suara Lingkungan">Kotak Suara Lingkungan</option>
                            <option value="Ekososlab">Ekososlab</option>
                            <option value="Blog">Blog</option>
                            <option value="After Class Report">After Class Report</option>
                            <option value="You Rings">You Rings</option>
                            <option value="GreenPil">Green Public Interest Lawyer</option>
                            <option value="GYM">Green Youth Movement</option>
                            <option value="JPH">Jurnal Peradaban Hijau</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="aiTone" class="form-label fw-semibold text-dark">Gaya Penulisan (Tone)</label>
                        <select class="form-select" id="aiTone">
                            <option value="Jurnalistik Formal" selected>Jurnalistik Formal & Kredibel</option>
                            <option value="Inspiratif & Menggugah">Inspiratif & Menggugah Semangat</option>
                            <option value="Edukatif & Mendalam">Edukatif & Analitis Mendalam</option>
                            <option value="Ringkas & Padat">Ringkas, Lugas & Padat</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label for="aiNotes" class="form-label fw-semibold text-dark">
                            Catatan Khusus / Poin Kunci Tambahan <span class="text-muted fw-normal">(Opsional)</span>
                        </label>
                        <input type="text" class="form-control" id="aiNotes" 
                               placeholder="Contoh: Narasumber utama Chalid Muhammad, diselenggarakan 15-18 September, didukung oleh WALHI.">
                    </div>
                </div>

                <!-- Result Preview Card (hidden until generated) -->
                <div id="aiResultCard" class="mt-4 p-3 rounded-3 border bg-light" style="display: none;">
                    <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                        <span class="badge bg-success px-3 py-1 fw-semibold"><i class="fas fa-check-circle me-1"></i> Berita Siap Diterapkan</span>
                        <span class="text-muted fs-12" id="aiResultMeta">Provider: Gemini</span>
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold text-dark fs-12 text-uppercase">Judul (ID):</label>
                        <div class="p-2 bg-white rounded border fw-semibold text-dark" id="previewJudul"></div>
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold text-success fs-12 text-uppercase">Judul (EN):</label>
                        <div class="p-2 bg-white rounded border fw-semibold text-success" id="previewJudulEn"></div>
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold text-dark fs-12 text-uppercase">Ringkasan (ID):</label>
                        <div class="p-2 bg-white rounded border fs-13 text-secondary" id="previewRingkasan"></div>
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold text-success fs-12 text-uppercase">Ringkasan (EN):</label>
                        <div class="p-2 bg-white rounded border fs-13 text-secondary" id="previewRingkasanEn"></div>
                    </div>

                    <div>
                        <label class="fw-bold text-dark fs-12 text-uppercase">Isi Berita Preview (ID):</label>
                        <div class="p-3 bg-white rounded border fs-13 text-secondary" id="previewIsi" style="max-height: 200px; overflow-y: auto;"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light px-4 py-3 border-0 d-flex justify-content-between" style="border-radius: 0 0 16px 16px;">
                <button type="button" class="btn btn-outline-secondary px-3" data-bs-dismiss="modal">Tutup</button>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-primary px-4 fw-semibold d-flex align-items-center gap-2" id="btnGenerateSubmit" style="background: #10b981; border-color: #10b981;">
                        <span class="spinner-border spinner-border-sm d-none" id="generateSpinner" role="status" aria-hidden="true"></span>
                        <i class="fas fa-paper-plane" id="generateIcon"></i>
                        <span id="generateBtnText">Generate dengan AI</span>
                    </button>
                    <button type="button" class="btn btn-success px-4 fw-bold d-none align-items-center gap-2" id="btnApplyAiResult" style="background: #047857; border-color: #047857;">
                        <i class="fas fa-check"></i>
                        <span>Terapkan ke Form</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal 2: AI Settings (Token & Provider Configuration) -->
<div class="modal fade" id="modalAiSettings" tabindex="-1" aria-labelledby="modalAiSettingsLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
            <div class="modal-header text-white px-4 py-3 border-0" 
                 style="background: linear-gradient(135deg, #1e293b, #0f172a); border-radius: 16px 16px 0 0;">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-cog fs-5 text-warning"></i>
                    <h5 class="modal-title fw-bold text-white mb-0" id="modalAiSettingsLabel">Pengaturan Integrasi AI</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="formAiSettings">
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark">Pilih Provider Aktif</label>
                        <div class="d-flex gap-3">
                            <div class="form-check p-3 border rounded-3 flex-fill cursor-pointer provider-card" id="cardProviderGemini" style="background: #f8fafc;">
                                <input class="form-check-input" type="radio" name="active_provider" id="providerGemini" value="gemini" checked>
                                <label class="form-check-label fw-semibold text-dark ms-1 cursor-pointer" for="providerGemini">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="fab fa-google text-primary"></i>
                                        <span>Google Gemini</span>
                                    </div>
                                    <small class="text-muted d-block fw-normal fs-11 mt-1">Gratis & sangat cepat (AI Studio)</small>
                                </label>
                            </div>
                            <div class="form-check p-3 border rounded-3 flex-fill cursor-pointer provider-card" id="cardProviderOpenRouter" style="background: #f8fafc;">
                                <input class="form-check-input" type="radio" name="active_provider" id="providerOpenRouter" value="openrouter">
                                <label class="form-check-label fw-semibold text-dark ms-1 cursor-pointer" for="providerOpenRouter">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="fas fa-network-wired text-info"></i>
                                        <span>OpenRouter</span>
                                    </div>
                                    <small class="text-muted d-block fw-normal fs-11 mt-1">Multi-model (Claude, Llama, dll)</small>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Gemini Settings Box -->
                    <div id="sectionGemini" class="p-3 mb-3 rounded-3 border" style="background: #fafafa;">
                        <h6 class="fw-bold text-dark mb-2 d-flex align-items-center gap-2">
                            <i class="fab fa-google text-primary"></i> Konfigurasi Google Gemini
                        </h6>
                        <div class="mb-3">
                            <label for="geminiApiKey" class="form-label fs-12 fw-semibold">
                                Gemini API Key
                                <a href="https://aistudio.google.com/app/apikey" target="_blank" class="ms-1 text-primary text-decoration-underline" style="font-size: 11px;">
                                    (Dapatkan Key Gratis di Google AI Studio <i class="fas fa-external-link-alt"></i>)
                                </a>
                            </label>
                            <div class="input-group">
                                <input type="password" class="form-control form-control-sm" id="geminiApiKey" placeholder="AIzaSy...">
                                <button class="btn btn-outline-secondary btn-sm" type="button" onclick="togglePasswordVisibility('geminiApiKey')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div>
                            <label for="geminiModel" class="form-label fs-12 fw-semibold">Model Gemini</label>
                            <select class="form-select form-select-sm" id="geminiModel">
                                <option value="gemini-2.0-flash" selected>gemini-2.0-flash (Direkomendasikan - Sangat Cepat)</option>
                                <option value="gemini-1.5-flash">gemini-1.5-flash</option>
                                <option value="gemini-1.5-pro">gemini-1.5-pro (Penalaran Mendalam)</option>
                            </select>
                        </div>
                    </div>

                    <!-- OpenRouter Settings Box -->
                    <div id="sectionOpenRouter" class="p-3 mb-3 rounded-3 border" style="background: #fafafa; display: none;">
                        <h6 class="fw-bold text-dark mb-2 d-flex align-items-center gap-2">
                            <i class="fas fa-network-wired text-info"></i> Konfigurasi OpenRouter
                        </h6>
                        <div class="mb-3">
                            <label for="openrouterApiKey" class="form-label fs-12 fw-semibold">
                                OpenRouter API Key
                                <a href="https://openrouter.ai/keys" target="_blank" class="ms-1 text-info text-decoration-underline" style="font-size: 11px;">
                                    (Dapatkan Key di openrouter.ai <i class="fas fa-external-link-alt"></i>)
                                </a>
                            </label>
                            <div class="input-group">
                                <input type="password" class="form-control form-control-sm" id="openrouterApiKey" placeholder="sk-or-v1-...">
                                <button class="btn btn-outline-secondary btn-sm" type="button" onclick="togglePasswordVisibility('openrouterApiKey')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div>
                            <label for="openrouterModelSelect" class="form-label fs-12 fw-semibold">Pilih Model OpenRouter (Hemat Token)</label>
                            <select class="form-select form-select-sm mb-2" id="openrouterModelSelect">
                                <option value="google/gemini-2.5-flash-lite" selected>google/gemini-2.5-flash-lite (Super Hemat Token & Cepat - Direkomendasikan)</option>
                                <option value="openai/gpt-4o-mini">openai/gpt-4o-mini (OpenAI GPT-4o Mini - Hemat Token)</option>
                                <option value="google/gemini-2.5-flash">google/gemini-2.5-flash (Standar Cepat)</option>
                                <option value="custom">-- Ketik Model Kustom Lainnya --</option>
                            </select>
                            <div id="wrapperOpenrouterCustomModel" class="d-none mb-1">
                                <input type="text" class="form-control form-control-sm" id="openrouterModel" value="google/gemini-2.5-flash-lite" placeholder="Contoh: google/gemini-2.5-flash-lite">
                            </div>
                            <small class="text-success fs-11 d-block"><i class="fas fa-leaf me-1"></i> Model <strong>gemini-2.5-flash-lite</strong> & <strong>gpt-4o-mini</strong> sangat efisien dan tidak menguras kuota token.</small>
                        </div>
                    </div>

                    <div id="testConnectionStatus" class="alert d-none py-2 px-3 fs-12 mb-3"></div>
                </form>
            </div>
            <div class="modal-footer bg-light px-4 py-3 border-0 d-flex justify-content-between" style="border-radius: 0 0 16px 16px;">
                <button type="button" class="btn btn-outline-info btn-sm px-3 fw-semibold d-flex align-items-center gap-2" id="btnTestAiConnection">
                    <span class="spinner-border spinner-border-sm d-none" id="testSpinner"></span>
                    <i class="fas fa-bolt" id="testIcon"></i>
                    <span>Test Koneksi</span>
                </button>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-dark btn-sm px-4 fw-semibold d-flex align-items-center gap-2" id="btnSaveAiSettings">
                        <i class="fas fa-save"></i>
                        <span>Simpan Pengaturan</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Global variable to store last generated AI news result
    let currentGeneratedNews = null;

    function togglePasswordVisibility(inputId) {
        const input = document.getElementById(inputId);
        if (input.type === 'password') {
            input.type = 'text';
        } else {
            input.type = 'password';
        }
    }

    document.addEventListener("DOMContentLoaded", function () {
        const csrfToken = "{{ csrf_token() }}";

        // Pindahkan modal langsung ke <body> agar tidak terhalang backdrop stacking context
        if ($('#modalAiGenerator').length && $('#modalAiGenerator').parent()[0] !== document.body) {
            $('#modalAiGenerator').appendTo('body');
        }
        if ($('#modalAiSettings').length && $('#modalAiSettings').parent()[0] !== document.body) {
            $('#modalAiSettings').appendTo('body');
        }

        $(document).on('show.bs.modal', '#modalAiGenerator, #modalAiSettings', function () {
            if ($(this).parent()[0] !== document.body) {
                $(this).appendTo('body');
            }
        });

        // Load AI Settings on init
        loadAiSettings();

        // Radio toggle UI styling
        $('input[name="active_provider"]').on('change', function () {
            const val = $(this).val();
            if (val === 'openrouter') {
                $('#sectionGemini').hide();
                $('#sectionOpenRouter').fadeIn(200);
                $('#cardProviderOpenRouter').css('border-color', '#3b82f6').css('background', '#eff6ff');
                $('#cardProviderGemini').css('border-color', '#e2e8f0').css('background', '#f8fafc');
            } else {
                $('#sectionOpenRouter').hide();
                $('#sectionGemini').fadeIn(200);
                $('#cardProviderGemini').css('border-color', '#10b981').css('background', '#ecfdf5');
                $('#cardProviderOpenRouter').css('border-color', '#e2e8f0').css('background', '#f8fafc');
            }
        });

        // OpenRouter Model Select toggle
        $('#openrouterModelSelect').on('change', function () {
            const val = $(this).val();
            if (val === 'custom') {
                $('#wrapperOpenrouterCustomModel').removeClass('d-none');
            } else {
                $('#wrapperOpenrouterCustomModel').addClass('d-none');
                $('#openrouterModel').val(val);
            }
        });

        // 1. Fetch AI settings
        function loadAiSettings() {
            $.ajax({
                url: "{{ route('admin.ai.settings.get') }}",
                method: "GET",
                success: function (resp) {
                    if (resp.success && resp.settings) {
                        const s = resp.settings;
                        if (s.active_provider === 'openrouter') {
                            $('#providerOpenRouter').prop('checked', true).trigger('change');
                        } else {
                            $('#providerGemini').prop('checked', true).trigger('change');
                        }

                        if (s.gemini_key_masked) {
                            $('#geminiApiKey').val(s.gemini_key_masked);
                        }
                        if (s.gemini_model) {
                            $('#geminiModel').val(s.gemini_model);
                        }

                        if (s.openrouter_key_masked) {
                            $('#openrouterApiKey').val(s.openrouter_key_masked);
                        }
                        if (s.openrouter_model) {
                            $('#openrouterModel').val(s.openrouter_model);
                            if ($('#openrouterModelSelect option[value="' + s.openrouter_model + '"]').length) {
                                $('#openrouterModelSelect').val(s.openrouter_model);
                                $('#wrapperOpenrouterCustomModel').addClass('d-none');
                            } else {
                                $('#openrouterModelSelect').val('custom');
                                $('#wrapperOpenrouterCustomModel').removeClass('d-none');
                            }
                        }

                        // Update header badge
                        const provName = s.active_provider === 'openrouter' ? 'OpenRouter (' + s.openrouter_model + ')' : 'Gemini (' + s.gemini_model + ')';
                        $('#badgeActiveProvider').text(provName);
                    }
                }
            });
        }

        // 2. Save AI settings
        $('#btnSaveAiSettings').on('click', function () {
            const btn = $(this);
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...');

            const activeProvider = $('input[name="active_provider"]:checked').val();
            const payload = {
                _token: csrfToken,
                active_provider: activeProvider,
                gemini_api_key: $('#geminiApiKey').val(),
                gemini_model: $('#geminiModel').val(),
                openrouter_api_key: $('#openrouterApiKey').val(),
                openrouter_model: $('#openrouterModel').val(),
            };

            $.ajax({
                url: "{{ route('admin.ai.settings.save') }}",
                method: "POST",
                data: payload,
                success: function (resp) {
                    btn.prop('disabled', false).html('<i class="fas fa-save me-1"></i> Simpan Pengaturan');
                    Swal.fire({
                        icon: 'success',
                        title: 'Tersimpan!',
                        text: resp.message || 'Pengaturan AI berhasil diperbarui.',
                        timer: 2000,
                        showConfirmButton: false
                    });
                    loadAiSettings();
                    $('#modalAiSettings').modal('hide');
                },
                error: function (xhr) {
                    btn.prop('disabled', false).html('<i class="fas fa-save me-1"></i> Simpan Pengaturan');
                    const err = xhr.responseJSON ? xhr.responseJSON.message : 'Gagal menyimpan pengaturan.';
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: err
                    });
                }
            });
        });

        // 3. Test Connection
        $('#btnTestAiConnection').on('click', function () {
            const provider = $('input[name="active_provider"]:checked').val();
            const apiKey = provider === 'openrouter' ? $('#openrouterApiKey').val() : $('#geminiApiKey').val();
            const model = provider === 'openrouter' ? $('#openrouterModel').val() : $('#geminiModel').val();

            const statusBox = $('#testConnectionStatus');
            statusBox.removeClass('d-none alert-success alert-danger alert-info')
                     .addClass('alert-info')
                     .html('<i class="fas fa-spinner fa-spin me-2"></i> Menguji koneksi ke ' + provider.toUpperCase() + '...');

            $('#testSpinner').removeClass('d-none');
            $('#testIcon').addClass('d-none');
            $(this).prop('disabled', true);

            $.ajax({
                url: "{{ route('admin.ai.test') }}",
                method: "POST",
                data: {
                    _token: csrfToken,
                    provider: provider,
                    api_key: apiKey,
                    model: model
                },
                success: function (resp) {
                    $('#testSpinner').addClass('d-none');
                    $('#testIcon').removeClass('d-none');
                    $('#btnTestAiConnection').prop('disabled', false);

                    if (resp.success) {
                        statusBox.removeClass('alert-info alert-danger').addClass('alert-success')
                                 .html('<i class="fas fa-check-circle me-1"></i> ' + resp.message);
                    } else {
                        statusBox.removeClass('alert-info alert-success').addClass('alert-danger')
                                 .html('<i class="fas fa-exclamation-triangle me-1"></i> ' + resp.message);
                    }
                },
                error: function (xhr) {
                    $('#testSpinner').addClass('d-none');
                    $('#testIcon').removeClass('d-none');
                    $('#btnTestAiConnection').prop('disabled', false);

                    const err = xhr.responseJSON ? xhr.responseJSON.message : 'Koneksi gagal.';
                    statusBox.removeClass('alert-info alert-success').addClass('alert-danger')
                             .html('<i class="fas fa-exclamation-circle me-1"></i> ' + err);
                }
            });
        });

        // 4. Generate News with AI
        $('#btnGenerateSubmit').on('click', function () {
            const topic = $('#aiTopic').val().trim();
            if (!topic) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Topik Kosong',
                    text: 'Silakan ketikkan topik atau pokok kegiatan berita terlebih dahulu.'
                });
                return;
            }

            const btn = $(this);
            $('#generateSpinner').removeClass('d-none');
            $('#generateIcon').addClass('d-none');
            $('#generateBtnText').text('Menyusun Berita...');
            btn.prop('disabled', true);
            $('#btnApplyAiResult').addClass('d-none');
            $('#aiResultCard').slideUp(200);

            $.ajax({
                url: "{{ route('admin.ai.generate') }}",
                method: "POST",
                data: {
                    _token: csrfToken,
                    topic: topic,
                    category: $('#aiCategory').val(),
                    tone: $('#aiTone').val(),
                    notes: $('#aiNotes').val()
                },
                success: function (resp) {
                    btn.prop('disabled', false);
                    $('#generateSpinner').addClass('d-none');
                    $('#generateIcon').removeClass('d-none');
                    $('#generateBtnText').text('Generate Ulang');

                    if (resp.success && resp.data) {
                        currentGeneratedNews = resp.data;

                        $('#previewJudul').text(resp.data.judul || '-');
                        $('#previewJudulEn').text(resp.data.judul_en || '-');
                        $('#previewRingkasan').text(resp.data.ringkasan || '-');
                        $('#previewRingkasanEn').text(resp.data.ringkasan_en || '-');
                        $('#previewIsi').html(resp.data.isi_berita || '-');
                        $('#aiResultMeta').text('Model: ' + (resp.model || resp.provider));

                        $('#aiResultCard').slideDown(300);
                        $('#btnApplyAiResult').removeClass('d-none').addClass('d-flex');

                        Swal.fire({
                            icon: 'success',
                            title: 'Berita Berhasil Dibuat!',
                            text: 'Periksa cuplikan di bawah lalu klik "Terapkan ke Form".',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    }
                },
                error: function (xhr) {
                    btn.prop('disabled', false);
                    $('#generateSpinner').addClass('d-none');
                    $('#generateIcon').removeClass('d-none');
                    $('#generateBtnText').text('Generate dengan AI');

                    const err = xhr.responseJSON ? xhr.responseJSON.message : 'Gagal menghasilkan berita.';
                    Swal.fire({
                        icon: 'error',
                        title: 'Generate Gagal',
                        text: err,
                        confirmButtonText: 'Buka Pengaturan AI',
                        showCancelButton: true,
                        cancelButtonText: 'Tutup'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $('#modalAiGenerator').modal('hide');
                            $('#modalAiSettings').modal('show');
                        }
                    });
                }
            });
        });

        // 5. Apply AI Result into Form
        $('#btnApplyAiResult').on('click', function () {
            if (!currentGeneratedNews) return;

            const data = currentGeneratedNews;

            // Fill inputs
            if (data.kategori) {
                $('#kategori').val(data.kategori).trigger('change');
            }
            if (data.judul) {
                $('#judul').val(data.judul);
            }
            if (data.judul_en) {
                $('#judul_en').val(data.judul_en);
            }
            if (data.ringkasan) {
                $('#ringkasan').val(data.ringkasan);
            }
            if (data.ringkasan_en) {
                $('#ringkasan_en').val(data.ringkasan_en);
            }

            // Fill Jodit Editor instances
            if (window.joditEditor && data.isi_berita) {
                window.joditEditor.value = data.isi_berita;
            } else if ($('#editor').length && data.isi_berita) {
                $('#editor').val(data.isi_berita);
            }

            if (window.joditEditorEn && data.isi_berita_en) {
                window.joditEditorEn.value = data.isi_berita_en;
            } else if ($('#editor_en').length && data.isi_berita_en) {
                $('#editor_en').val(data.isi_berita_en);
            }

            if ($('#badgeEnStatus').length && (data.judul_en || data.ringkasan_en || data.isi_berita_en)) {
                $('#badgeEnStatus').removeClass('bg-light text-secondary border').addClass('bg-success-subtle text-success border border-success-subtle').text('Terisi');
            }

            // Close modal
            $('#modalAiGenerator').modal('hide');

            Swal.fire({
                icon: 'success',
                title: 'Berhasil Diterapkan!',
                text: 'Seluruh form judul, ringkasan, dan konten berita (ID & EN) telah terisi otomatis.',
                confirmButtonColor: '#10b981'
            });
        });

        // 6. One-Click Auto-Translate (ID -> EN)
        $('#btnAutoTranslate').on('click', function () {
            const title = $('#judul').val().trim();
            const summary = $('#ringkasan').val().trim();
            const content = window.joditEditor ? window.joditEditor.value.trim() : ($('#editor').val() || '').trim();

            if (!title) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Form Belum Lengkap',
                    text: 'Silakan isi minimal Judul Berita Bahasa Indonesia terlebih dahulu untuk diterjemahkan.'
                });
                return;
            }

            Swal.fire({
                title: 'Auto-Translate dengan AI?',
                text: 'AI akan menerjemahkan Judul, Ringkasan, dan Konten Berita dari Bahasa Indonesia ke Bahasa Inggris.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Terjemahkan!',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#10b981'
            }).then((result) => {
                if (!result.isConfirmed) return;

                const btn = $('#btnAutoTranslate');
                const originalHtml = btn.html();
                btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Menerjemahkan...');

                $.ajax({
                    url: "{{ route('admin.ai.translate') }}",
                    method: "POST",
                    data: {
                        _token: csrfToken,
                        title: title,
                        summary: summary,
                        content: content
                    },
                    success: function (resp) {
                        btn.prop('disabled', false).html(originalHtml);

                        if (resp.success && resp.data) {
                            const d = resp.data;
                            if (d.judul_en) $('#judul_en').val(d.judul_en);
                            if (d.ringkasan_en) $('#ringkasan_en').val(d.ringkasan_en);

                            if (window.joditEditorEn && d.isi_berita_en) {
                                window.joditEditorEn.value = d.isi_berita_en;
                            } else if ($('#editor_en').length && d.isi_berita_en) {
                                $('#editor_en').val(d.isi_berita_en);
                            }

                            if ($('#badgeEnStatus').length) {
                                $('#badgeEnStatus').removeClass('bg-light text-secondary border').addClass('bg-success-subtle text-success border border-success-subtle').text('Terisi');
                            }

                            // Switch to English tab so user can review translated text
                            const tabEnBtn = document.getElementById('tab-en-btn');
                            if (tabEnBtn && typeof bootstrap !== 'undefined' && bootstrap.Tab) {
                                const bsTab = new bootstrap.Tab(tabEnBtn);
                                bsTab.show();
                            }

                            Swal.fire({
                                icon: 'success',
                                title: 'Terjemahan Selesai!',
                                text: 'Judul, Ringkasan, dan Konten Bahasa Inggris berhasil diisi otomatis oleh AI.',
                                timer: 2500,
                                showConfirmButton: false
                            });
                        }
                    },
                    error: function (xhr) {
                        btn.prop('disabled', false).html(originalHtml);
                        const err = xhr.responseJSON ? xhr.responseJSON.message : 'Gagal menerjemahkan konten.';
                        Swal.fire({
                            icon: 'error',
                            title: 'Terjemahan Gagal',
                            text: err,
                            confirmButtonText: 'Buka Pengaturan AI',
                            showCancelButton: true,
                            cancelButtonText: 'Tutup'
                        }).then((res) => {
                            if (res.isConfirmed) {
                                $('#modalAiSettings').modal('show');
                            }
                        });
                    }
                });
            });
        });
    });
</script>
