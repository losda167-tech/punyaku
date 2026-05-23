document.addEventListener("DOMContentLoaded", function () {

    console.log("✅ tambah_penduduk.js loaded");

    /* =========================================
       ELEMENT
    ========================================= */

    const form = document.getElementById("mainForm");

    const steps = document.querySelectorAll(".step");

    const progressFill =
        document.getElementById("progressFill");

    const stepTexts =
        document.querySelectorAll(".step-text span");

    let currentStep = 0;

    /* =========================================
       TOAST
    ========================================= */

    function showToast(message, type = "info") {

        const toast =
            document.getElementById("toast");

        const toastMsg =
            document.getElementById("toastMsg");

        const toastIcon =
            document.getElementById("toastIcon");

        if (!toast || !toastMsg || !toastIcon) return;

        toast.className =
            `toast show ${type}`;

        toastMsg.textContent = message;

        if (type === "success") {

            toastIcon.textContent = "✅";

        } else if (type === "error") {

            toastIcon.textContent = "❌";

        } else {

            toastIcon.textContent = "ℹ️";

        }

        setTimeout(() => {

            toast.classList.remove("show");

        }, 3000);

    }

    window.showToast = showToast;

    /* =========================================
       STEP UI
    ========================================= */

    function updateStepUI() {

        steps.forEach((step, index) => {

            step.classList.toggle(
                "active",
                index === currentStep
            );

        });

        stepTexts.forEach((text, index) => {

            text.classList.toggle(
                "active",
                index <= currentStep
            );

        });

        if (progressFill) {

            const progress =
                ((currentStep + 1) / steps.length) * 100;

            progressFill.style.width =
                progress + "%";

        }

        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });

    }

    /* =========================================
       VALIDASI
    ========================================= */

    function validateStep(stepIndex) {

        let valid = true;

        const activeStep =
            steps[stepIndex];

        if (!activeStep) return true;

        const requiredFields =
            activeStep.querySelectorAll(
                "input[required], select[required], textarea[required]"
            );

        requiredFields.forEach(field => {

            field.classList.remove(
                "field-error"
            );

            if (
                field.offsetParent !== null &&
                field.value.trim() === ""
            ) {

                field.classList.add(
                    "field-error"
                );

                valid = false;

            }

        });

        return valid;

    }

    function validateAndNext() {

        if (!validateStep(currentStep)) {

            showToast(
                "Mohon lengkapi data",
                "error"
            );

            return;

        }

        if (
            currentStep < steps.length - 1
        ) {

            currentStep++;

            updateStepUI();

        }

    }

    function prevStep() {

        if (currentStep > 0) {

            currentStep--;

            updateStepUI();

        }

    }

    /* =========================================
       GLOBAL FUNCTION
    ========================================= */

    window.validateAndNext = validateAndNext;

    window.prevStep = prevStep;

    /* =========================================
       STATUS KAWIN
    ========================================= */

    const statusPerkawinan =
        document.getElementById(
            "status_perkawinan"
        );

    const dataPasangan =
        document.getElementById(
            "dataPasangan"
        );

    function togglePasangan() {

        if (!statusPerkawinan || !dataPasangan) return;

        if (
            statusPerkawinan.value === "Kawin"
        ) {

            dataPasangan.style.display =
                "block";

        } else {

            dataPasangan.style.display =
                "none";

        }

    }

    if (statusPerkawinan) {

        statusPerkawinan.addEventListener(
            "change",
            togglePasangan
        );

        togglePasangan();

    }

    /* =========================================
       SEARCH PEKERJAAN
    ========================================= */

    const daftarPekerjaan = [

        "Pelajar/Mahasiswa",
        "Belum/Tidak Bekerja",
        "Karyawan Swasta",
        "Wiraswasta",
        "PNS",
        "TNI",
        "POLRI",
        "Guru",
        "Dosen",
        "Petani",
        "Nelayan",
        "Buruh",
        "Driver/Ojek",
        "Tenaga Medis",
        "Freelancer",
        "Ibu Rumah Tangga",
        "Pensiunan",
        "Lainnya"

    ];

    const jobInput =
        document.getElementById(
            "pekerjaan_input"
        );

    const jobValue =
        document.getElementById(
            "pekerjaan_value"
        );

    const jobResults =
        document.getElementById(
            "pekerjaan_results"
        );

    const customJobWrap =
        document.getElementById(
            "custom_pekerjaan_wrapper"
        );

    const pekerjaanLainnya =
        document.getElementById(
            "pekerjaan_lainnya"
        );

    function selectJob(job) {

        if (!jobInput || !jobValue) return;

        jobInput.value = job;

        jobValue.value = job;

        if (jobResults) {

            jobResults.style.display =
                "none";

        }

        if (
            customJobWrap &&
            pekerjaanLainnya
        ) {

            if (job === "Lainnya") {

                customJobWrap.style.display =
                    "block";

                pekerjaanLainnya.required =
                    true;

            } else {

                customJobWrap.style.display =
                    "none";

                pekerjaanLainnya.required =
                    false;

            }

        }

    }

    if (jobInput && jobResults) {

        jobInput.addEventListener(
            "input",
            function () {

                const value =
                    this.value.toLowerCase();

                jobResults.innerHTML = "";

                if (value === "") {

                    jobResults.style.display =
                        "none";

                    return;

                }

                const filtered =
                    daftarPekerjaan.filter(job =>
                        job.toLowerCase()
                        .includes(value)
                    );

                filtered.forEach(job => {

                    const item =
                        document.createElement("div");

                    item.className =
                        "search-item";

                    item.textContent = job;

                    item.onclick = function () {

                        selectJob(job);

                    };

                    jobResults.appendChild(item);

                });

                jobResults.style.display =
                    "block";

            }
        );

    }

    /* =========================================
       SEARCH PROYEK
    ========================================= */

    const proyekInput =
        document.getElementById(
            "proyek_search"
        );

    const proyekResults =
        document.getElementById(
            "proyek_results"
        );

    const idProyek =
        document.getElementById(
            "id_proyek"
        );

    const unitSelect =
        document.getElementById("id_unit");

    let proyekData = [];

    fetch("api/property/get_proyek.php")

        .then(res => res.json())

        .then(response => {

            console.log("✅ PROYEK:", response);

            proyekData =
                response.data || [];

        })

        .catch(error => {

            console.error(
                "❌ Gagal load proyek:",
                error
            );

        });

    function loadUnitRumah(id) {

        if (!unitSelect) return;

        unitSelect.innerHTML =
            `<option>Loading...</option>`;

        fetch(
            `api/property/get_unit_by_proyek.php?id_proyek=${id}`
        )

        .then(res => res.json())

        .then(response => {

            const units =
                response.data || [];

            unitSelect.innerHTML =
                `<option value="">
                    Pilih Unit Rumah
                </option>`;

            units.forEach(unit => {

                unitSelect.innerHTML += `
                    <option value="${unit.id_unit}">
                        Blok ${unit.blok}
                        / No ${unit.no_unit}
                        / LT ${unit.luas_tanah_all}
                    </option>
                `;

            });

        })

        .catch(error => {

            console.error(
                "❌ Gagal load unit:",
                error
            );

        });

    }

    if (proyekInput && proyekResults) {

        proyekInput.addEventListener(
            "input",
            function () {

                const keyword =
                    this.value.toLowerCase();

                proyekResults.innerHTML = "";

                if (keyword === "") {

                    proyekResults.style.display =
                        "none";

                    return;

                }

                const filtered =
                    proyekData.filter(item =>
                        item.nama_proyek
                        .toLowerCase()
                        .includes(keyword)
                    );

                filtered.forEach(item => {

                    const div =
                        document.createElement("div");

                    div.className =
                        "search-item";

                    div.innerHTML = `
                        <strong>
                            ${item.nama_proyek}
                        </strong>
                        <br>
                        <small>
                            ${item.lokasi || ''}
                        </small>
                    `;

                    div.onclick = function () {

                        proyekInput.value =
                            item.nama_proyek;

                        if (idProyek) {

                            idProyek.value =
                                item.id_proyek;

                        }

                        proyekResults.style.display =
                            "none";

                        loadUnitRumah(
                            item.id_proyek
                        );

                    };

                    proyekResults.appendChild(div);

                });

                proyekResults.style.display =
                    "block";

            }
        );

    }

    /* =========================================
       DETAIL PROPERTY
    ========================================= */

    if (unitSelect) {

        unitSelect.addEventListener(
            "change",
            function () {

                const idUnit =
                    this.value;

                if (!idUnit) return;

                fetch(
                    `api/property/get_property_detail.php?id_unit=${idUnit}`
                )

                .then(res => res.json())

                .then(response => {

                    const d =
                        response.data;

                    if (!d) {

                        showToast(
                            "Detail property tidak ditemukan",
                            "error"
                        );

                        return;

                    }

                    const propertyDetailBox =
                        document.getElementById(
                            "propertyDetailBox"
                        );

                    const simulasiBox =
                        document.getElementById(
                            "simulasiBox"
                        );

                    if (propertyDetailBox) {

                        propertyDetailBox.style.display =
                            "block";

                    }

                    if (simulasiBox) {

                        simulasiBox.style.display =
                            "block";

                    }

                    function setText(id, value) {

                        const el =
                            document.getElementById(id);

                        if (el) {

                            el.innerText =
                                value ?? "-";

                        }

                    }

                    function setValue(id, value) {

                        const el =
                            document.getElementById(id);

                        if (el) {

                            el.value =
                                value ?? "";

                        }

                    }

                    setText(
                        "detail_nama_proyek",
                        d.nama_proyek
                    );

                    setText(
                        "detail_blok",
                        d.blok
                    );

                    setText(
                        "detail_no_unit",
                        d.no_unit
                    );

                    setText(
                        "detail_tipe",
                        d.tipe
                    );

                    setText(
                        "detail_luas_std",
                        d.luas_tanah_std
                    );

                    setText(
                        "detail_luas_all",
                        d.luas_tanah_all
                    );

                    setText(
                        "detail_harga_rumah",
                        formatRupiah(d.harga_rumah || 0)
                    );

                    setText(
                        "detail_biaya_hook",
                        formatRupiah(d.biaya_hook || 0)
                    );

                    setText(
                        "detail_biaya_dmj",
                        formatRupiah(d.biaya_dmj || 0)
                    );

                    setText(
                        "detail_biaya_klt",
                        formatRupiah(d.biaya_klt || 0)
                    );

                    setText(
                        "detail_total_klt",
                        formatRupiah(d.total_biaya_klt || 0)
                    );

                    setText(
                        "detail_fasum",
                        formatRupiah(d.biaya_fasum || 0)
                    );

                    setValue(
                        "nama_proyek",
                        d.nama_proyek
                    );

                    setValue(
                        "blok_rumah",
                        d.blok
                    );

                    setValue(
                        "nomor_rumah",
                        d.no_unit
                    );

                    setValue(
                        "harga_rumah",
                        d.harga_rumah
                    );

                    setValue(
                        "biaya_hook",
                        d.biaya_hook
                    );

                    setValue(
                        "biaya_dmj",
                        d.biaya_dmj
                    );

                    setValue(
                        "biaya_klt",
                        d.biaya_klt
                    );

                    setValue(
                        "total_biaya_klt",
                        d.total_biaya_klt
                    );

                    setValue(
                        "biaya_fasum",
                        d.biaya_fasum
                    );

                    const totalTambahan =

                        Number(d.biaya_hook || 0)
                        + Number(d.biaya_dmj || 0)
                        + Number(d.total_biaya_klt || 0)
                        + Number(d.biaya_fasum || 0);

                    const cicilan1 =
                        totalTambahan * 0.3;

                    const sisa =
                        totalTambahan - cicilan1;

                    const cicilan2 =
                        sisa / 2;

                    const cicilan3 =
                        sisa / 2;

                    setText(
                        "sim_total_tambahan",
                        formatRupiah(totalTambahan)
                    );

                    setText(
                        "sim_cicilan_1",
                        formatRupiah(cicilan1)
                    );

                    setText(
                        "sim_cicilan_2",
                        formatRupiah(cicilan2)
                    );

                    setText(
                        "sim_cicilan_3",
                        formatRupiah(cicilan3)
                    );

                    setValue(
                        "total_tambahan",
                        totalTambahan
                    );

                    setValue(
                        "cicilan_1",
                        cicilan1
                    );

                    setValue(
                        "cicilan_2",
                        cicilan2
                    );

                    setValue(
                        "cicilan_3",
                        cicilan3
                    );

                    showToast(
                        "Detail property berhasil dimuat",
                        "success"
                    );

                })

                .catch(error => {

                    console.error(
                        "❌ DETAIL ERROR:",
                        error
                    );

                    showToast(
                        "Gagal load detail property",
                        "error"
                    );

                });

            }
        );

    }

    /* =========================================
       REVIEW
    ========================================= */

    function showReview() {

        if (!validateStep(currentStep)) {

            showToast(
                "Mohon lengkapi data",
                "error"
            );

            return;

        }

        const reviewContent =
            document.getElementById(
                "reviewContent"
            );

        if (!reviewContent || !form) return;

        const formData =
            new FormData(form);

        let html = "";

        formData.forEach((value, key) => {

            if (
                value === "" ||
                value === null
            ) return;

            html += `
                <div class="review-item">
                    <span>${key}</span>
                    <span>${value}</span>
                </div>
            `;

        });

        reviewContent.innerHTML = html;

        currentStep = steps.length - 1;

        updateStepUI();

    }

    window.showReview = showReview;

    /* =========================================
       FORMAT RUPIAH
    ========================================= */

    function formatRupiah(angka) {

        return new Intl.NumberFormat(
            "id-ID",
            {
                style: "currency",
                currency: "IDR"
            }
        ).format(angka);

    }

    /* =========================================
       THEME
    ========================================= */

    const themeButton =
        document.getElementById(
            "toggleTheme"
        );

    function applyTheme(theme) {

        document.body.classList.toggle(
            "light-mode",
            theme === "light"
        );

        if (themeButton) {

            themeButton.innerHTML =
                theme === "light"
                    ? "🌙 Dark Mode"
                    : "☀️ Light Mode";

        }

    }

    if (themeButton) {

        themeButton.addEventListener(
            "click",
            function () {

                const currentTheme =
                    document.body.classList.contains(
                        "light-mode"
                    )
                        ? "dark"
                        : "light";

                localStorage.setItem(
                    "theme",
                    currentTheme
                );

                applyTheme(currentTheme);

            }
        );

    }

    applyTheme(
        localStorage.getItem("theme")
        || "dark"
    );

    /* =========================================
       SUBMIT
    ========================================= */

    if (form) {

        form.addEventListener(
            "submit",
            function () {

                const saveBtn =
                    document.getElementById(
                        "saveBtn"
                    );

                if (saveBtn) {

                    saveBtn.innerHTML =
                        "⌛ Menyimpan...";

                    saveBtn.disabled = true;

                }

            }
        );

    }

    updateStepUI();

});