@extends('layouts.public')

@section('content')
    <section class="section mt-2">
        <div class="container" data-aos="fade-up">

            <!-- TITLE -->
            <div class="section-title mb-3">
                <h2 class="fw-bold mb-1">Pengajuan Surat</h2>
                <p class="text-muted fs-6">Ajukan surat — Desa Cantik</p>
            </div>

            <!-- FORM -->
            <form id="letterForm" action="{{ url('/letters') }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf

                <!-- Jenis Surat -->
                <div class="mb-3">
                    <label class="form-label fw-bold">Jenis Surat</label>
                    <select id="letterType" name="type" class="form-select" required>
                        <option value="">-- Pilih Jenis Surat --</option>
                        <option value="sktm">Surat Keterangan Tidak Mampu (SKTM)</option>
                        <option value="domisili">Surat Keterangan Domisili</option>
                        <option value="pengantar_ktpkk">Surat Pengantar KK / KTP</option>
                    </select>
                </div>

                <!-- COMMON FIELDS -->
                <div id="commonFields" class="row g-2">
                    <div class="col-md-6">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">NIK <span class="text-danger">*</span></label>
                        <input type="text" name="nik" class="form-control" inputmode="numeric" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select">
                            <option value="">-- Pilih --</option>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Agama</label>
                        <input type="text" name="agama" class="form-control">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Status Perkawinan</label>
                        <select name="status" class="form-select">
                            <option value="">-- Pilih --</option>
                            <option value="Belum Kawin">Belum Kawin</option>
                            <option value="Kawin">Kawin</option>
                            <option value="Cerai">Cerai</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Pekerjaan</label>
                        <input type="text" name="pekerjaan" class="form-control">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea name="alamat" class="form-control" rows="2" required></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Nomor Hp</label>
                        <input type="text" name="phone" class="form-control">
                    </div>
                </div>

                <!-- DYNAMIC INPUT -->
                <div id="dynamicFields" class="mt-3"></div>

                <!-- SIGNATURE -->
                <div id="signatureWrap" class="mt-3 d-none">
                    <label class="form-label fw-bold mb-2">Tanda Tangan Pemohon</label>

                    <div class="signature-box">
                        <canvas id="signaturePad" class="signature-canvas"></canvas>
                    </div>

                    <div class="mt-2 d-flex gap-2 flex-wrap">
                        <button type="button" id="sigClear" class="btn btn-outline-danger btn-sm px-3">Hapus</button>
                        <button type="button" id="sigSave" class="btn btn-success btn-sm px-3">Simpan</button>
                        <small id="sigHint" class="text-muted align-self-center ms-1">Belum tersimpan</small>
                    </div>

                    <input type="hidden" name="signature" id="signatureInput">
                </div>

                <!-- SUBMIT -->
                <div class="mt-3 d-flex justify-content-between align-items-center">
                    <div class="small text-muted" id="formNote">Lengkapi data lalu klik Ajukan.</div>
                    <div>
                        <button type="submit" class="btn btn-success">Ajukan Surat</button>
                    </div>
                </div>
            </form>

        </div>
    </section>
@endsection


@section('scripts')
    <!-- WAJIB: SIGNATURE PAD LIBRARY -->
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {

            /* ==========================
                TEMPLATE DYNAMIC FIELD
            ==========================*/
            const templates = {
                sktm: `
                    <div class="row g-2">
                        <div class="col-12">
                            <label class="form-label">Tujuan Pembuatan Surat <span class="text-danger">*</span></label>
                            <input type="text" name="sktm_tujuan" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Surat Pengantar RT/RW (opsional)</label>
                            <input type="file" accept=".pdf,.jpg,.jpeg,.png" name="sktm_pengantar" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Lampiran Lain (opsional)</label>
                            <input type="file" accept=".pdf,.jpg,.jpeg,.png" name="sktm_lampiran" class="form-control">
                        </div>
                    </div>
                `,

                domisili: `
                    <div class="row g-2">
                        <div class="col-12">
                            <label class="form-label">Alamat Tempat Tinggal Sekarang <span class="text-danger">*</span></label>
                            <input type="text" name="domisili_alamat_sekarang" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Lama Tinggal (tahun/bulan)</label>
                            <input type="text" name="domisili_lama" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Tujuan Penggunaan Surat Domisili</label>
                            <input type="text" name="domisili_tujuan" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Surat Pengantar RT/RW <span class="text-danger">*</span></label>
                            <input type="file" accept=".pdf,.jpg,.jpeg,.png" name="domisili_pengantar" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Fotokopi KTP/KK <span class="text-danger">*</span></label>
                            <input type="file" accept=".pdf,.jpg,.jpeg,.png" name="domisili_ktpkk" class="form-control" required>
                        </div>
                    </div>
                `,

                pengantar_ktpkk: `
                    <div class="row g-2">
                        <div class="col-12">
                            <label class="form-label">Jenis Keperluan <span class="text-danger">*</span></label>
                            <input type="text" name="pengantar_keperluan" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Surat Pengantar RT/RW <span class="text-danger">*</span></label>
                            <input type="file" accept=".pdf,.jpg,.jpeg,.png" name="pengantar_pengantar" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Fotokopi KTP/KK Lama (jika ada)</label>
                            <input type="file" accept=".pdf,.jpg,.jpeg,.png" name="pengantar_ktpkk_lama" class="form-control">
                        </div>
                    </div>
                `
            };
            const canvas = document.getElementById("signaturePad");

            canvas.addEventListener("touchstart", (e) => e.preventDefault(), {
                passive: false
            });
            canvas.addEventListener("touchmove", (e) => e.preventDefault(), {
                passive: false
            });

            const letterType = document.getElementById('letterType');
            const dynamicFields = document.getElementById('dynamicFields');
            const signatureWrap = document.getElementById('signatureWrap');
            const signatureInput = document.getElementById('signatureInput');

            letterType.addEventListener('change', (e) => {
                const type = e.target.value;

                dynamicFields.innerHTML = templates[type] || "";

                if (type === "sktm") {
                    signatureWrap.classList.remove("d-none");
                    setTimeout(() => resizeSignature(), 200); // ⭑ penting
                } else {
                    signatureWrap.classList.add("d-none");
                    signatureInput.value = "";
                }

            });

            /* ==========================
                SIGNATURE PAD SETUP
            ==========================*/

            // Agar tidak scroll saat menandatangani di mobile


            // const canvas = document.getElementById("signaturePad");
            let signaturePad;

            function resizeSignature() {
                if (!canvas) return;
                const ratio = Math.max(window.devicePixelRatio || 1, 1);
                canvas.width = canvas.offsetWidth * ratio;
                canvas.height = canvas.offsetHeight * ratio;
                canvas.getContext("2d").scale(ratio, ratio);
                if (signaturePad) signaturePad.clear();
            }

            signaturePad = new SignaturePad(canvas, {
                backgroundColor: "#ffffff",
                penColor: "#000000",
                minWidth: 1.5,
                maxWidth: 3,
            });

            resizeSignature();
            window.addEventListener("resize", resizeSignature);

            // Buttons
            document.getElementById("sigClear").onclick = () => {
                signaturePad.clear();
                signatureInput.value = "";
                document.getElementById("sigHint").innerText = "Belum tersimpan";
            };

            document.getElementById("sigSave").onclick = () => {
                if (!signaturePad.isEmpty()) {
                    signatureInput.value = signaturePad.toDataURL("image/png");
                    document.getElementById("sigHint").innerText = "Tersimpan ✔";
                }
            };

            /* ==========================
                VALIDASI FORM
            ==========================*/
            const form = document.getElementById('letterForm');

            form.addEventListener('submit', (e) => {
                if (letterType.value === 'sktm' && !signatureInput.value) {
                    e.preventDefault();
                    alert("Tanda tangan diperlukan untuk SKTM — Harap tanda tangan dan klik SIMPAN.");
                }
            });

        });
    </script>

    <style>
        #letterForm .form-label {
            font-weight: 600;
            font-size: .95rem;
        }

        #letterForm .form-control,
        #letterForm .form-select {
            font-size: .95rem;
        }

        /* Signature Box */
        .signature-box {
            border: 2px dashed #bdbdbd;
            border-radius: 10px;
            background: #fff;
            width: 100%;
            height: 240px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .signature-canvas {
            width: 100% !important;
            height: 100% !important;
        }

        @media (max-width: 576px) {
            .signature-box {
                height: 200px;
            }

            #sigClear,
            #sigSave {
                font-size: .78rem;
                padding: 3px 10px;
            }
        }
    </style>
@endsection
