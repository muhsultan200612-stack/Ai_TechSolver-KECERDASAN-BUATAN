<?php
// =========================================================================
// SISTEM PAKAR DIAGNOSA LAPTOP
// Knowledge-Based System — Rule-Based Reasoning
// Versi 4.0 — Confidence Score + Explainable AI + Integrasi LLM
// =========================================================================

// -------------------------------------------------------------------------
// KONFIGURASI API
// Ganti dengan API key Anthropic milik kelompok
// -------------------------------------------------------------------------
define('ANTHROPIC_API_KEY', 'ISI_API_KEY_DISINI');
define('ANTHROPIC_MODEL',   'claude-haiku-4-5-20251001');

// -------------------------------------------------------------------------
// KNOWLEDGE BASE: 10 Aturan IF-THEN
// -------------------------------------------------------------------------
$knowledge_base = [
    "R01" => [
        "kondisi"         => ["g1" => 1, "g2" => 1],
        "bobot_kondisi"   => ["g1" => 60, "g2" => 40],
        "confidence_base" => 85,
        "diagnosa"        => "Kerusakan RAM atau Backlight Layar",
        "level"           => "warning",
        "alasan"          => [
            "g1" => "Layar hitam total mengindikasikan tidak ada sinyal video yang diterima panel.",
            "g2" => "Lampu indikator tetap hidup membuktikan laptop menyala normal — artinya masalah ada di komponen layar atau RAM.",
        ],
        "solusi" => "Lepas RAM dan bersihkan pin emasnya menggunakan penghapus pensil, lalu pasang kembali. Jika layar tetap hitam, bawa ke teknisi untuk pemeriksaan backlight panel."
    ],
    "R02" => [
        "kondisi"         => ["g3" => 1, "g4" => 1],
        "bobot_kondisi"   => ["g3" => 50, "g4" => 50],
        "confidence_base" => 90,
        "diagnosa"        => "Overheat — Suhu Prosesor Terlalu Tinggi",
        "level"           => "danger",
        "alasan"          => [
            "g3" => "Laptop mati mendadak adalah mekanisme thermal shutdown saat suhu melewati batas aman.",
            "g4" => "Bodi yang sangat panas mengonfirmasi sistem pendingin tidak mampu membuang panas dengan efektif.",
        ],
        "solusi" => "Bersihkan ventilasi dan kipas dari debu. Ganti thermal paste pada prosesor di pusat servis. Gunakan cooling pad saat laptop digunakan."
    ],
    "R03" => [
        "kondisi"         => ["g5" => 1, "g6" => 1],
        "bobot_kondisi"   => ["g5" => 45, "g6" => 55],
        "confidence_base" => 80,
        "diagnosa"        => "Kapasitas Penyimpanan Sistem Hampir Habis",
        "level"           => "warning",
        "alasan"          => [
            "g5" => "Aplikasi freeze terjadi karena sistem tidak punya ruang untuk menulis temporary files.",
            "g6" => "Storage hampir penuh mengonfirmasi root cause — Windows butuh minimal 10-15% ruang kosong.",
        ],
        "solusi" => "Jalankan Disk Cleanup, uninstal aplikasi tidak terpakai, dan pindahkan file besar ke harddisk eksternal atau cloud storage."
    ],
    "R04" => [
        "kondisi"         => ["g5" => 1, "g7" => 1],
        "bobot_kondisi"   => ["g5" => 50, "g7" => 50],
        "confidence_base" => 78,
        "diagnosa"        => "RAM Tidak Mencukupi atau Performa RAM Menurun",
        "level"           => "warning",
        "alasan"          => [
            "g5" => "Aplikasi freeze menandakan RAM tidak cukup untuk menampung proses yang berjalan bersamaan.",
            "g7" => "Startup lambat menunjukkan RAM kewalahan memuat proses sistem saat booting.",
        ],
        "solusi" => "Tutup aplikasi tidak diperlukan dan nonaktifkan program startup berlebihan di Task Manager. Pertimbangkan upgrade kapasitas RAM."
    ],
    "R05" => [
        "kondisi"         => ["g4" => 1, "g8" => 1],
        "bobot_kondisi"   => ["g4" => 45, "g8" => 55],
        "confidence_base" => 88,
        "diagnosa"        => "Sistem Pendingin Laptop Bermasalah",
        "level"           => "danger",
        "alasan"          => [
            "g4" => "Suhu bodi sangat panas menunjukkan panas tidak terbuang dengan baik.",
            "g8" => "Kipas bekerja maksimal namun tetap tidak mampu mendinginkan — mengindikasikan kipas kotor atau thermal paste mengering.",
        ],
        "solusi" => "Segera bersihkan kipas internal dari debu. Bawa ke teknisi jika kipas mengeluarkan bunyi kasar atau tidak berputar normal."
    ],
    "R06" => [
        "kondisi"         => ["g9" => 1],
        "bobot_kondisi"   => ["g9" => 100],
        "confidence_base" => 82,
        "diagnosa"        => "Baterai Laptop Rusak atau Sudah Lemah",
        "level"           => "warning",
        "alasan"          => [
            "g9" => "Baterai tidak mau terisi atau habis sangat cepat adalah tanda penurunan kapasitas sel (battery degradation).",
        ],
        "solusi" => "Kalibrasi baterai: isi hingga 100% lalu biarkan habis total, ulangi 2-3 kali. Jika tidak membaik, ganti baterai di pusat servis resmi."
    ],
    "R07" => [
        "kondisi"         => ["g10" => 1],
        "bobot_kondisi"   => ["g10" => 100],
        "confidence_base" => 75,
        "diagnosa"        => "Kerusakan Keyboard / Touchpad atau Driver Input",
        "level"           => "warning",
        "alasan"          => [
            "g10" => "Keyboard atau touchpad tidak merespons sama sekali menunjukkan kegagalan hardware (kabel fleksibel longgar) atau software (driver corrupt).",
        ],
        "solusi" => "Restart laptop dan cek Device Manager apakah ada driver error. Jika masih bermasalah, kemungkinan kabel fleksibel input longgar dari motherboard."
    ],
    "R08" => [
        "kondisi"         => ["g1" => 1, "g11" => 1],
        "bobot_kondisi"   => ["g1" => 40, "g11" => 60],
        "confidence_base" => 87,
        "diagnosa"        => "Kerusakan Panel LCD atau Kabel Fleksibel Layar",
        "level"           => "danger",
        "alasan"          => [
            "g1"  => "Layar hitam total mempersempit kemungkinan ke kerusakan komponen display.",
            "g11" => "Layar berkedip atau ada garis adalah tanda khas kerusakan fisik panel LCD atau kabel fleksibel.",
        ],
        "solusi" => "Bawa segera ke teknisi untuk pemeriksaan dan penggantian panel LCD atau kabel fleksibel layar."
    ],
    "R09" => [
        "kondisi"         => ["g12" => 1, "g1" => 1],
        "bobot_kondisi"   => ["g12" => 65, "g1" => 35],
        "confidence_base" => 92,
        "diagnosa"        => "Kegagalan POST — RAM atau Hardware Utama Bermasalah",
        "level"           => "danger",
        "alasan"          => [
            "g12" => "Bunyi beep saat booting adalah kode error BIOS yang mengindikasikan kegagalan Power-On Self Test (POST).",
            "g1"  => "Layar tetap hitam mengonfirmasi BIOS tidak berhasil menginisialisasi komponen utama, paling sering RAM.",
        ],
        "solusi" => "Coba lepas dan pasang kembali RAM. Hitung jumlah bunyi beep dan cocokkan dengan kode BIOS produsen laptop Anda."
    ],
    "R10" => [
        "kondisi"         => ["g7" => 1, "g6" => 1],
        "bobot_kondisi"   => ["g7" => 40, "g6" => 60],
        "confidence_base" => 80,
        "diagnosa"        => "Sistem Lambat Akibat Storage Penuh dan Fragmentasi",
        "level"           => "warning",
        "alasan"          => [
            "g7" => "Startup lambat sering disebabkan Windows kesulitan membaca file sistem karena drive penuh dan terfragmentasi.",
            "g6" => "Storage hampir penuh memaksa sistem operasi bekerja ekstra keras mencari ruang kosong.",
        ],
        "solusi" => "Kosongkan ruang Drive C minimal 15% dari kapasitas total. Jalankan Disk Defragmenter (HDD) atau Optimize Drive (SSD)."
    ],
];

// -------------------------------------------------------------------------
// DAFTAR GEJALA
// -------------------------------------------------------------------------
$daftar_gejala = [
    "g1"  => "Layar laptop tidak menyala / hitam total",
    "g2"  => "Lampu indikator daya (power) tetap hidup",
    "g3"  => "Laptop sering tiba-tiba mati sendiri saat digunakan",
    "g4"  => "Bodi bawah laptop terasa sangat panas (overheat)",
    "g5"  => "Aplikasi sering macet / freeze / tidak merespons",
    "g6"  => "Ruang penyimpanan lokal (Drive C) sudah hampir penuh",
    "g7"  => "Laptop sangat lambat saat startup / booting",
    "g8"  => "Suara kipas terdengar sangat kencang tidak normal",
    "g9"  => "Baterai tidak mau terisi penuh atau habis sangat cepat",
    "g10" => "Keyboard atau touchpad tidak merespons sama sekali",
    "g11" => "Layar berkedip-kedip atau muncul garis-garis aneh",
    "g12" => "Muncul bunyi beep berulang saat laptop dinyalakan",
];

// -------------------------------------------------------------------------
// FUNGSI: Panggil LLM untuk penjelasan tambahan
// -------------------------------------------------------------------------
function tanya_llm($gejala_dipilih, $hasil_diagnosa) {
    // Susun daftar gejala yang dipilih pengguna
    $gejala_str = implode(', ', $gejala_dipilih);

    // Susun daftar diagnosa dari sistem pakar
    $diagnosa_str = '';
    foreach ($hasil_diagnosa as $h) {
        $diagnosa_str .= "- {$h['diagnosa']} (Confidence: {$h['confidence']}%)\n";
    }

    // Prompt ke LLM — tugasnya hanya memperkaya penjelasan, bukan mengganti sistem pakar
    $prompt = "Kamu adalah asisten teknisi laptop yang membantu menjelaskan hasil diagnosa sistem pakar kepada pengguna awam.

Gejala yang dilaporkan pengguna:
$gejala_str

Hasil diagnosa dari sistem pakar (rule-based AI):
$diagnosa_str

Berikan penjelasan singkat (3-4 kalimat) dalam bahasa Indonesia yang mudah dipahami orang awam tentang:
1. Apa kemungkinan penyebab utama dari semua gejala ini secara keseluruhan
2. Seberapa mendesak masalah ini perlu ditangani
3. Satu tips pencegahan agar masalah ini tidak berulang

Tulis langsung tanpa poin/bullet, dalam paragraf singkat yang hangat dan mudah dipahami.";

    $payload = [
        'model'      => ANTHROPIC_MODEL,
        'max_tokens' => 400,
        'messages'   => [
            ['role' => 'user', 'content' => $prompt]
        ]
    ];

    $ch = curl_init('https://api.anthropic.com/v1/messages');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/json',
            'x-api-key: ' . ANTHROPIC_API_KEY,
            'anthropic-version: 2023-06-01'
        ],
        CURLOPT_POSTFIELDS     => json_encode($payload),
        CURLOPT_TIMEOUT        => 20,
    ]);

    $response = curl_exec($ch);
    $err      = curl_error($ch);
    curl_close($ch);

    if ($err) return null;

    $data = json_decode($response, true);
    return $data['content'][0]['text'] ?? null;
}

// -------------------------------------------------------------------------
// INFERENCE ENGINE — Multiple Diagnosis + Confidence Score
// -------------------------------------------------------------------------
$hasil_list   = [];
$input_gejala = [];
$llm_response = null;
$gejala_dipilih_label = [];

if (isset($_POST['diagnosa'])) {

    foreach ($daftar_gejala as $kode => $label) {
        $input_gejala[$kode] = isset($_POST[$kode]) ? 1 : 0;
        if ($input_gejala[$kode] == 1) {
            $gejala_dipilih_label[] = $label;
        }
    }

    foreach ($knowledge_base as $rule_id => $rule) {
        $semua_terpenuhi = true;
        foreach ($rule['kondisi'] as $gejala_kode => $nilai_dibutuhkan) {
            if ($input_gejala[$gejala_kode] != $nilai_dibutuhkan) {
                $semua_terpenuhi = false;
                break;
            }
        }
        if (!$semua_terpenuhi) continue;

        $total_bobot   = array_sum($rule['bobot_kondisi']);
        $matched_bobot = 0;
        $gejala_matched = [];

        foreach ($rule['bobot_kondisi'] as $gk => $bobot) {
            if ($input_gejala[$gk] == 1) {
                $matched_bobot += $bobot;
                $gejala_matched[] = $gk;
            }
        }

        $confidence  = round($rule['confidence_base'] * ($matched_bobot / $total_bobot));
        $alasan_list = [];
        foreach ($gejala_matched as $gk) {
            if (isset($rule['alasan'][$gk])) {
                $alasan_list[$gk] = $rule['alasan'][$gk];
            }
        }

        $hasil_list[] = [
            'rule_id'        => $rule_id,
            'diagnosa'       => $rule['diagnosa'],
            'level'          => $rule['level'],
            'solusi'         => $rule['solusi'],
            'confidence'     => $confidence,
            'alasan_list'    => $alasan_list,
            'gejala_matched' => $gejala_matched,
        ];
    }

    usort($hasil_list, fn($a, $b) => $b['confidence'] - $a['confidence']);

    // Panggil LLM hanya jika ada hasil diagnosa dan API key sudah diisi
    if (count($hasil_list) > 0 && ANTHROPIC_API_KEY !== 'ISI_API_KEY_DISINI') {
        $llm_response = tanya_llm($gejala_dipilih_label, $hasil_list);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pakar Diagnosa Laptop</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f4f8;
            padding: 30px 16px;
            color: #2c3e50;
        }
        .container {
            max-width: 740px;
            margin: auto;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #1a237e 0%, #1565c0 100%);
            color: white; padding: 28px 30px; text-align: center;
        }
        .badge {
            display: inline-block;
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 20px; padding: 4px 14px;
            font-size: 11px; letter-spacing: 1.5px; margin-bottom: 10px;
        }
        .header h1 { font-size: 20px; font-weight: 700; margin-bottom: 6px; }
        .header p  { font-size: 13px; opacity: 0.8; }
        .body { padding: 28px 30px; }
        .section-title {
            font-size: 11px; font-weight: 700; letter-spacing: 2px;
            text-transform: uppercase; color: #94a3b8; margin-bottom: 14px;
        }
        .gejala-grid {
            display: grid; grid-template-columns: 1fr 1fr;
            gap: 10px; margin-bottom: 20px;
        }
        @media(max-width:520px){ .gejala-grid { grid-template-columns: 1fr; } }
        .gejala-item {
            background: #f8fafc; border: 1.5px solid #e2e8f0;
            border-radius: 8px; padding: 11px 14px;
            display: flex; align-items: flex-start; gap: 10px;
            cursor: pointer; transition: all 0.15s;
        }
        .gejala-item:hover { border-color: #3b82f6; background: #eff6ff; }
        .gejala-item input[type="checkbox"] {
            width:17px; height:17px; margin-top:2px;
            flex-shrink:0; accent-color:#1565c0; cursor:pointer;
        }
        .gejala-item label { font-size:13px; line-height:1.45; color:#334155; cursor:pointer; }
        .gejala-code { font-size:10px; color:#94a3b8; margin-top:2px; }
        .btn-group { display:flex; gap:10px; margin-bottom:24px; }
        .btn { flex:1; padding:13px; border:none; border-radius:8px; font-size:15px; font-weight:600; cursor:pointer; transition:all 0.15s; }
        .btn-primary { background:#1565c0; color:white; }
        .btn-primary:hover { background:#1e40af; }
        .btn-secondary { background:#f1f5f9; color:#64748b; border:1.5px solid #e2e8f0; flex:0 0 auto; padding:13px 20px; font-size:13px; }
        .btn-secondary:hover { background:#e2e8f0; }
        .divider { height:1px; background:#e2e8f0; margin-bottom:20px; }

        /* ---- LLM INSIGHT BOX ---- */
        .llm-box {
            background: linear-gradient(135deg, #f0f4ff 0%, #faf5ff 100%);
            border: 1.5px solid #c7d2fe;
            border-radius: 10px; padding: 18px 20px;
            margin-bottom: 20px;
        }
        .llm-header {
            display: flex; align-items: center; gap: 10px;
            margin-bottom: 12px;
        }
        .llm-icon {
            width: 34px; height: 34px; border-radius: 8px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            display: flex; align-items: center; justify-content: center;
            font-size: 16px; flex-shrink: 0;
        }
        .llm-title { font-size: 14px; font-weight: 700; color: #3730a3; }
        .llm-subtitle { font-size: 11px; color: #6366f1; margin-top: 1px; }
        .llm-text { font-size: 13.5px; color: #374151; line-height: 1.7; }
        .llm-footer {
            margin-top: 10px; font-size: 10px; color: #9ca3af;
            font-style: italic;
        }

        /* ---- SUMMARY ---- */
        .summary-bar {
            background:#eff6ff; border:1.5px solid #bfdbfe;
            border-radius:8px; padding:12px 16px; margin-bottom:16px;
            font-size:13px; color:#1e40af;
            display:flex; align-items:center; gap:8px;
        }

        /* ---- RESULT CARD ---- */
        .result-card {
            border-radius:10px; padding:20px;
            margin-bottom:14px; border:1.5px solid;
        }
        .result-card.warning { background:#fffbeb; border-color:#fcd34d; }
        .result-card.danger  { background:#fff5f5; border-color:#fc8181; }
        .result-header { display:flex; align-items:flex-start; gap:12px; margin-bottom:14px; }
        .result-icon { font-size:24px; flex-shrink:0; margin-top:2px; }
        .result-title { font-size:15px; font-weight:700; color:#1e293b; margin-bottom:4px; }
        .result-meta { display:flex; align-items:center; gap:6px; flex-wrap:wrap; }
        .rule-badge {
            font-size:10px; font-weight:700; letter-spacing:1px;
            background:#e2e8f0; color:#475569;
            padding:2px 8px; border-radius:4px;
        }
        .confidence-wrap { margin-bottom:14px; }
        .confidence-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:6px; }
        .confidence-label { font-size:11px; font-weight:700; letter-spacing:1px; text-transform:uppercase; color:#64748b; }
        .confidence-value { font-size:15px; font-weight:800; }
        .confidence-value.high { color:#16a34a; }
        .confidence-value.mid  { color:#d97706; }
        .confidence-value.low  { color:#dc2626; }
        .confidence-bar-bg { height:8px; background:#e2e8f0; border-radius:99px; overflow:hidden; }
        .confidence-bar-fill { height:100%; border-radius:99px; }
        .fill-high { background: linear-gradient(90deg,#4ade80,#16a34a); }
        .fill-mid  { background: linear-gradient(90deg,#fbbf24,#d97706); }
        .fill-low  { background: linear-gradient(90deg,#f87171,#dc2626); }
        .reasoning-box {
            background:rgba(255,255,255,0.7); border:1px solid rgba(0,0,0,0.07);
            border-radius:8px; padding:14px; margin-bottom:14px;
        }
        .reasoning-title { font-size:11px; font-weight:700; letter-spacing:1px; text-transform:uppercase; color:#64748b; margin-bottom:10px; }
        .reasoning-item { display:flex; gap:10px; margin-bottom:8px; }
        .reasoning-item:last-child { margin-bottom:0; }
        .reasoning-dot {
            width:20px; height:20px; border-radius:50%;
            background:#dbeafe; color:#1d4ed8;
            font-size:10px; font-weight:700;
            display:flex; align-items:center; justify-content:center;
            flex-shrink:0; margin-top:1px;
        }
        .reasoning-text { font-size:13px; color:#334155; line-height:1.55; }
        .reasoning-gejala { font-size:10px; color:#64748b; margin-top:2px; font-style:italic; }
        .solusi-label { font-size:11px; font-weight:700; letter-spacing:1px; text-transform:uppercase; color:#64748b; margin-bottom:6px; }
        .solusi-text { font-size:13.5px; color:#334155; line-height:1.65; }
        .no-match {
            text-align:center; padding:28px 20px;
            background:#f8fafc; border:1.5px dashed #cbd5e1;
            border-radius:10px; color:#64748b;
        }
        .no-match .icon { font-size:32px; margin-bottom:10px; }
        .no-match p { font-size:14px; line-height:1.6; }
    </style>
</head>
<body>
<div class="container">

    <div class="header">
        <div class="badge">KNOWLEDGE-BASED SYSTEM · SYMBOLIC AI + LLM</div>
        <h1>Sistem Pakar Diagnosa Perangkat Laptop</h1>
        <p>Rule-Based Inference Engine &mdash; Confidence Score &mdash; Explainable AI &mdash; LLM Integration</p>
    </div>

    <div class="body">
        <form method="POST" action="">
            <div class="section-title">Pilih Gejala yang Dialami</div>
            <div class="gejala-grid">
                <?php foreach ($daftar_gejala as $kode => $label): ?>
                <div class="gejala-item">
                    <input type="checkbox" name="<?php echo $kode; ?>" value="1"
                           id="<?php echo $kode; ?>"
                           <?php if (isset($_POST[$kode])) echo 'checked'; ?>>
                    <label for="<?php echo $kode; ?>">
                        <?php echo $label; ?>
                        <div class="gejala-code">SYMPTOM-<?php echo strtoupper($kode); ?></div>
                    </label>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="btn-group">
                <button type="submit" name="diagnosa" class="btn btn-primary">⚡ Proses Diagnosa AI</button>
                <button type="button" class="btn btn-secondary" onclick="window.location.href=window.location.pathname">↺ Reset</button>
            </div>
        </form>

        <?php if (isset($_POST['diagnosa'])): ?>
        <div class="divider"></div>
        <div class="section-title">Hasil Analisis Sistem Pakar</div>

        <?php if (count($hasil_list) > 0): ?>

            <!-- LLM INSIGHT (tampil jika API key sudah diisi dan ada respons) -->
            <?php if ($llm_response): ?>
            <div class="llm-box">
                <div class="llm-header">
                    <div class="llm-icon">✨</div>
                    <div>
                        <div class="llm-title">Ringkasan dari AI Assistant</div>
                        <div class="llm-subtitle">Didukung oleh Large Language Model (LLM) · Sebagai pelengkap diagnosa</div>
                    </div>
                </div>
                <div class="llm-text"><?php echo nl2br(htmlspecialchars($llm_response)); ?></div>
                <div class="llm-footer">⚠️ Penjelasan ini dihasilkan oleh LLM sebagai pelengkap. Diagnosa utama tetap berasal dari sistem rule-based di bawah.</div>
            </div>
            <?php endif; ?>

            <div class="summary-bar">
                🔍 Ditemukan <strong>&nbsp;<?php echo count($hasil_list); ?> diagnosa&nbsp;</strong> — diurutkan berdasarkan confidence score tertinggi.
            </div>

            <?php
            $icons = ['R01'=>'🖥️','R02'=>'🌡️','R03'=>'💾','R04'=>'🧠',
                      'R05'=>'💨','R06'=>'🔋','R07'=>'⌨️','R08'=>'📺',
                      'R09'=>'🚨','R10'=>'🐢'];

            foreach ($hasil_list as $hasil):
                $cf = $hasil['confidence'];
                $cf_class   = $cf >= 85 ? 'high' : ($cf >= 70 ? 'mid' : 'low');
                $fill_class = $cf >= 85 ? 'fill-high' : ($cf >= 70 ? 'fill-mid' : 'fill-low');
            ?>
            <div class="result-card <?php echo $hasil['level']; ?>">
                <div class="result-header">
                    <span class="result-icon"><?php echo $icons[$hasil['rule_id']] ?? '⚠️'; ?></span>
                    <div>
                        <div class="result-title"><?php echo $hasil['diagnosa']; ?></div>
                        <div class="result-meta">
                            <span class="rule-badge">RULE <?php echo $hasil['rule_id']; ?></span>
                            <?php foreach($hasil['gejala_matched'] as $gk): ?>
                            <span class="rule-badge"><?php echo strtoupper($gk); ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="confidence-wrap">
                    <div class="confidence-header">
                        <span class="confidence-label">Confidence Score</span>
                        <span class="confidence-value <?php echo $cf_class; ?>"><?php echo $cf; ?>%</span>
                    </div>
                    <div class="confidence-bar-bg">
                        <div class="confidence-bar-fill <?php echo $fill_class; ?>" style="width:<?php echo $cf; ?>%"></div>
                    </div>
                </div>

                <?php if (!empty($hasil['alasan_list'])): ?>
                <div class="reasoning-box">
                    <div class="reasoning-title">🧠 Mengapa Sistem Menyimpulkan Ini?</div>
                    <?php $i = 1; foreach ($hasil['alasan_list'] as $gk => $alasan): ?>
                    <div class="reasoning-item">
                        <div class="reasoning-dot"><?php echo $i++; ?></div>
                        <div>
                            <div class="reasoning-text"><?php echo $alasan; ?></div>
                            <div class="reasoning-gejala">Berdasarkan: <?php echo $daftar_gejala[$gk]; ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <div class="solusi-label">Rekomendasi Tindakan</div>
                <div class="solusi-text"><?php echo $hasil['solusi']; ?></div>
            </div>
            <?php endforeach; ?>

        <?php else: ?>
            <div class="no-match">
                <div class="icon">🔍</div>
                <p>Kombinasi gejala yang dipilih belum cocok dengan basis pengetahuan sistem.<br>
                Silakan konsultasikan kendala ini langsung ke teknisi komputer terdekat.</p>
            </div>
        <?php endif; ?>
        <?php endif; ?>

    </div>
</div>
</body>
</html>