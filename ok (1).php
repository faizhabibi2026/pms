<?php
// ok.php - Brosur PMS Best Enterprise (Professional & Clean Layout)
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>PMS Best Enterprise | Brosur Manajemen Kapal & AI Fleet Intelligence</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
            background: #f0f4fa;
            color: #333;
            padding: 30px 20px;
            line-height: 1.5;
        }

        /* Container utama seperti print_tree */
        .brochure-container {
            max-width: 1280px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
            overflow: hidden;
            border: 1px solid #e9ecef;
        }

        /* Header kop perusahaan */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 30px 35px;
            background: linear-gradient(135deg, #0a2b3d 0%, #145c74 100%);
            color: white;
        }

        .company-info .company-name {
            font-size: 28px;
            font-weight: 800;
            color: white;
            margin: 0 0 5px 0;
        }

        .company-info .company-detail {
            font-size: 12px;
            opacity: 0.85;
            margin: 2px 0;
        }

        .title-section h1 {
            font-size: 32px;
            font-weight: 800;
            color: white;
            margin: 0 0 5px 0;
            letter-spacing: -0.5px;
        }

        .title-section .subtitle {
            font-size: 14px;
            opacity: 0.85;
            text-align: right;
        }

        /* section umum */
        .section {
            padding: 30px 35px;
            border-bottom: 1px solid #eef2f8;
        }
        .section:last-child {
            border-bottom: none;
        }

        .section-title {
            font-size: 22px;
            font-weight: 700;
            color: #145c74;
            margin-bottom: 25px;
            padding-bottom: 12px;
            border-bottom: 3px solid #145c74;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .section-title i {
            color: #145c74;
            font-size: 22px;
        }

        /* Stats grid seperti di print_tree */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 20px;
            margin-bottom: 10px;
        }

        .stat-card {
            background: #f8f9fa;
            border-radius: 16px;
            padding: 20px 12px;
            text-align: center;
            border: 1px solid #e9ecef;
            transition: all 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.05);
        }
        .stat-value {
            font-size: 28px;
            font-weight: 800;
            color: #145c74;
            line-height: 1.2;
        }
        .stat-label {
            font-size: 12px;
            color: #6c757d;
            text-transform: uppercase;
            font-weight: 500;
            margin-top: 8px;
        }
        .stat-sub {
            font-size: 10px;
            color: #adb5bd;
            margin-top: 5px;
        }

        /* Grid 2/3 kolom */
        .grid-2 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }
        .grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
        }
        .grid-4 {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            border: 1px solid #eef2f8;
            transition: all 0.2s;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
        }
        .card:hover {
            transform: translateY(-4px);
            border-color: #cde0ec;
            box-shadow: 0 12px 24px -10px rgba(0,0,0,0.1);
        }

        .card-icon {
            background: #eef6ff;
            width: 54px;
            height: 54px;
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
        }
        .card-icon i {
            font-size: 24px;
            color: #145c74;
        }

        .card-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 10px;
            color: #122231;
        }

        .feature-list {
            list-style: none;
            margin-top: 12px;
        }
        .feature-list li {
            padding: 6px 0;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            color: #495057;
        }
        .feature-list li i {
            color: #145c74;
            font-size: 12px;
            width: 16px;
        }

        .tech-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 15px;
        }
        .tech-tag {
            background: #f1f5f9;
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 500;
            color: #2c3e4e;
        }

        .badge-level {
            background: #4361ee;
            color: white;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
            display: inline-block;
        }

        /* Legend box */
        .legend-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 25px;
            background: #f8f9fa;
            border-radius: 16px;
            padding: 15px 20px;
            margin-bottom: 25px;
        }
        .legend-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
        }
        .legend-color {
            width: 16px;
            height: 16px;
            border-radius: 4px;
        }

        /* Button print */
        .print-btn {
            position: fixed;
            bottom: 25px;
            right: 25px;
            background: #145c74;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            box-shadow: 0 5px 20px rgba(20, 92, 116, 0.3);
            z-index: 1000;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.2s;
        }
        .print-btn:hover {
            background: #0e4a5e;
            transform: translateY(-2px);
        }

        /* Footer */
        .footer-cta {
            background: #0f2b3d;
            color: white;
            text-align: center;
            padding: 40px 35px;
        }
        .btn-gold {
            background: #ffb347;
            border: none;
            padding: 12px 28px;
            border-radius: 50px;
            font-weight: 700;
            color: #0f2b3d;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            font-size: 14px;
            margin-top: 15px;
            transition: 0.2s;
        }
        .btn-gold:hover {
            background: #ffa01e;
            transform: translateY(-2px);
        }

        /* Print optimization */
        @media print {
            body {
                background: white;
                padding: 0;
            }
            .brochure-container {
                box-shadow: none;
                border-radius: 0;
                border: none;
            }
            .print-btn {
                display: none;
            }
            .card {
                break-inside: avoid;
                page-break-inside: avoid;
                border: 1px solid #ddd;
            }
            .header, .footer-cta, .stat-card {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .section {
                break-inside: avoid;
            }
        }

        @media (max-width: 1000px) {
            .stats-grid {
                grid-template-columns: repeat(3, 1fr);
            }
            .grid-2, .grid-4 {
                grid-template-columns: 1fr;
            }
            .header {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            .title-section h1, .title-section .subtitle {
                text-align: center;
            }
            .section {
                padding: 20px;
            }
        }
        @media (max-width: 700px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .grid-3 {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<button class="print-btn" onclick="window.print()">
    <i class="fa-solid fa-print"></i> Print / Save PDF
</button>

<div class="brochure-container">
    <!-- HEADER KOP PERUSAHAAN (seperti print_tree) -->
    <div class="header">
        <div class="company-info">
            <div class="company-name">PMS Best Enterprise</div>
            <div class="company-detail"><i class="fa-solid fa-location-dot"></i> Jalan Rambutan No.1A Jatimurni Bekasi, Jawa Barat 17431</div>
            <div class="company-detail"><i class="fa-solid fa-phone"></i> (021) 021-22813599 | <i class="fa-regular fa-envelope"></i> pmsbagain@gmail.com | Support. PT. Automata Info Nusantara</div>
        </div>
        <div class="title-section">
            <h1>BROSUR LAYANAN</h1>
            <div class="subtitle">Enterprise Fleet Intelligence & Management System</div>
        </div>
    </div>

    <!-- STATISTICS GRID -->
    <div class="section" style="background: #ffffff;">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value">199+</div>
                <div class="stat-label">Tabel Database</div>
                <div class="stat-sub">ships · equipment · work_orders</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">8.014+</div>
                <div class="stat-label">Equipment</div>
                <div class="stat-sub">Terkelola</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">42+</div>
                <div class="stat-label">Modul Aktif</div>
                <div class="stat-sub">Terintegrasi penuh</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">6-9</div>
                <div class="stat-label">Role Approval</div>
                <div class="stat-sub">Digital Signature</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">100%</div>
                <div class="stat-label">Kepatuhan</div>
                <div class="stat-sub">MARPOL · SOLAS · MLC</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">AI</div>
                <div class="stat-label">Expert System</div>
                <div class="stat-sub">Predictive Maintenance</div>
            </div>
        </div>
    </div>

    <!-- LEGEND / KETERANGAN -->
    <div class="section" style="padding-top: 0;">
        <div class="legend-grid">
            <div class="legend-item"><span class="legend-color" style="background: #145c74;"></span> Enterprise Core</div>
            <div class="legend-item"><span class="legend-color" style="background: #06d6a0;"></span> Fleet Ops</div>
            <div class="legend-item"><span class="legend-color" style="background: #4361ee;"></span> AI Intelligence</div>
            <div class="legend-item"><span class="legend-color" style="background: #ffd166;"></span> Digital Signature</div>
            <div class="legend-item"><i class="fa-regular fa-folder-open" style="color: #145c74;"></i> Modul Unggulan</div>
            <div class="legend-item"><i class="fa-solid fa-print"></i> Support Print & PDF</div>
        </div>
    </div>

    <!-- MODUL UTAMA -->
    <div class="section">
        <div class="section-title">
            <i class="fa-solid fa-cubes"></i> 
            <span>18+ Modul Unggulan & Ekosistem Kapal Digital</span>
        </div>
        <div class="grid-3">
            <div class="card">
                <div class="card-icon"><i class="fa-solid fa-ship"></i></div>
                <div class="card-title">Master Armada & Equipment</div>
                <p style="font-size: 13px; color: #6c757d;">Manajemen kapal, sertifikat, dokumen, equipment tree dengan barcode/QR, running hours auto propagate.</p>
                <ul class="feature-list">
                    <li><i class="fa-regular fa-circle-check"></i> IMO, call sign, dimensi kapal</li>
                    <li><i class="fa-regular fa-circle-check"></i> Upload gambar & dokumen</li>
                    <li><i class="fa-regular fa-circle-check"></i> Force delete untuk SuperAdmin</li>
                </ul>
                <div class="tech-tags"><span class="tech-tag">ships</span><span class="tech-tag">equipment</span><span class="tech-tag">certificates</span></div>
            </div>
            <div class="card">
                <div class="card-icon"><i class="fa-solid fa-wrench"></i></div>
                <div class="card-title">Maintenance & Work Order</div>
                <p style="font-size: 13px; color: #6c757d;">WO otomatis dari running hours, checklist, multi-level approval, integrasi inventory sparepart.</p>
                <ul class="feature-list">
                    <li><i class="fa-regular fa-circle-check"></i> Plans berbasis jam/hari</li>
                    <li><i class="fa-regular fa-circle-check"></i> Digital sign-off & progress slider</li>
                    <li><i class="fa-regular fa-circle-check"></i> Biaya material / labour</li>
                </ul>
                <div class="tech-tags"><span class="tech-tag">maintenance_plans</span><span class="tech-tag">work_orders</span></div>
            </div>
            <div class="card">
                <div class="card-icon"><i class="fa-solid fa-robot"></i></div>
                <div class="card-title">AI Expert System · Predictive</div>
                <p style="font-size: 13px; color: #6c757d;">Deteksi anomali, diagnosis kerusakan, prediksi maintenance dengan confidence score, knowledge base maritim.</p>
                <ul class="feature-list">
                    <li><i class="fa-regular fa-circle-check"></i> Gejala → penyebab → solusi</li>
                    <li><i class="fa-regular fa-circle-check"></i> Rekomendasi spare part</li>
                    <li><i class="fa-regular fa-circle-check"></i> Training data historis</li>
                </ul>
                <div class="tech-tags"><span class="tech-tag">ai_knowledge_base</span><span class="tech-tag">ai_predictions</span></div>
            </div>
            <div class="card">
                <div class="card-icon"><i class="fa-solid fa-chart-line"></i></div>
                <div class="card-title">Fleet Performance & KPI</div>
                <p style="font-size: 13px; color: #6c757d;">Fuel log, speed log, emisi CO₂, EEOI, voyage management & benchmarking antar kapal.</p>
                <ul class="feature-list">
                    <li><i class="fa-regular fa-circle-check"></i> Konsumsi BBM (MFO/MDO)</li>
                    <li><i class="fa-regular fa-circle-check"></i> Utilisasi & availability</li>
                    <li><i class="fa-regular fa-circle-check"></i> Dashboard KPI realtime</li>
                </ul>
                <div class="tech-tags"><span class="tech-tag">fleet_voyages</span><span class="tech-tag">fuel_logs</span></div>
            </div>
            <div class="card">
                <div class="card-icon"><i class="fa-solid fa-users"></i></div>
                <div class="card-title">Crew Management & Performance 360°</div>
                <p style="font-size: 13px; color: #6c757d;">Database pelaut lengkap, penilaian 360, goal setting, reward & incident, approval workflow.</p>
                <ul class="feature-list">
                    <li><i class="fa-regular fa-circle-check"></i> Auto grade A-E, score calculation</li>
                    <li><i class="fa-regular fa-circle-check"></i> Template penilaian per posisi</li>
                    <li><i class="fa-regular fa-circle-check"></i> Print assessment with signature</li>
                </ul>
                <div class="tech-tags"><span class="tech-tag">crews</span><span class="tech-tag">assessments</span></div>
            </div>
            <div class="card">
                <div class="card-icon"><i class="fa-solid fa-boxes"></i></div>
                <div class="card-title">Inventory & Procurement</div>
                <p style="font-size: 13px; color: #6c757d;">Stok suku cadang, reorder level, request approval 6 role, purchase order auto update stok.</p>
                <ul class="feature-list">
                    <li><i class="fa-regular fa-circle-check"></i> Barcode item & stock movement</li>
                    <li><i class="fa-regular fa-circle-check"></i> Integrasi work order (part usage)</li>
                    <li><i class="fa-regular fa-circle-check"></i> Low stock alert</li>
                </ul>
                <div class="tech-tags"><span class="tech-tag">inventory_items</span><span class="tech-tag">procurements</span></div>
            </div>
        </div>
    </div>

    <!-- DIGITAL SIGNATURE & PRINT -->
    <div class="section" style="background: #f9fbfe;">
        <div class="section-title">
            <i class="fa-solid fa-print"></i>
            <span>Digital Signature 6-9 Role & Professional Print</span>
        </div>
        <div class="grid-2">
            <div class="card">
                <i class="fa-solid fa-signature" style="font-size: 28px; color: #f39c12; margin-bottom: 15px; display: inline-block;"></i>
                <div class="card-title">Multi-level Approval</div>
                <ul class="feature-list">
                    <li><i class="fa-regular fa-circle-check"></i> Checked By · Verified By · Approved By</li>
                    <li><i class="fa-regular fa-circle-check"></i> Chief Officer · Chief Engineer · Master · KKM</li>
                    <li><i class="fa-regular fa-circle-check"></i> Reset signature untuk SuperAdmin & audit trail</li>
                    <li><i class="fa-regular fa-circle-check"></i> Tombol digital sign pada setiap dokumen kritis</li>
                </ul>
                <div class="tech-tags"><span class="tech-tag">sign_document.php</span><span class="tech-tag">delete_approval.php</span></div>
            </div>
            <div class="card">
                <i class="fa-regular fa-file-pdf" style="font-size: 28px; color: #dc2626; margin-bottom: 15px; display: inline-block;"></i>
                <div class="card-title">Print Modul Dengan Kop Perusahaan</div>
                <ul class="feature-list">
                    <li><i class="fa-regular fa-circle-check"></i> print_ship.php, print_certificates.php (6 role)</li>
                    <li><i class="fa-regular fa-circle-check"></i> print_assessment.php, print_goal.php (3 role)</li>
                    <li><i class="fa-regular fa-circle-check"></i> Cetak equipment tree, work order, inventory</li>
                    <li><i class="fa-regular fa-circle-check"></i> Export ke Excel & PDF (Dompdf)</li>
                </ul>
                <div class="tech-tags"><span class="tech-tag">Dompdf</span><span class="tech-tag">PhpSpreadsheet</span><span class="tech-tag">JsBarcode</span></div>
            </div>
        </div>
    </div>

    <!-- EQUIPMENT TREE & RUNNING HOURS -->
    <div class="section">
        <div class="section-title">
            <i class="fa-solid fa-microchip"></i>
            <span>Equipment Tree & Running Hours Automation</span>
        </div>
        <div class="grid-2">
            <div class="card">
                <i class="fa-solid fa-diagram-project" style="font-size: 24px; color: #145c74; margin-bottom: 12px;"></i>
                <div class="card-title">Hierarki Equipment</div>
                <ul class="feature-list">
                    <li><i class="fa-regular fa-circle-check"></i> System → Unit → Component → Part → Accessory</li>
                    <li><i class="fa-regular fa-circle-check"></i> Visual tree dengan expand/collapse</li>
                    <li><i class="fa-regular fa-circle-check"></i> UUID 12 digit & barcode/QR code generator</li>
                    <li><i class="fa-regular fa-circle-check"></i> Import/Export Excel (template multi-sheet)</li>
                </ul>
            </div>
            <div class="card">
                <i class="fa-regular fa-clock" style="font-size: 24px; color: #145c74; margin-bottom: 12px;"></i>
                <div class="card-title">Running Hours Cerdas</div>
                <ul class="feature-list">
                    <li><i class="fa-regular fa-circle-check"></i> Update jam induk → propagasi ke child equipment</li>
                    <li><i class="fa-regular fa-circle-check"></i> Adjustment (overhaul / reset) dengan alasan & log</li>
                    <li><i class="fa-regular fa-circle-check"></i> Target jam → auto generate work order</li>
                    <li><i class="fa-regular fa-circle-check"></i> Chart.js riwayat 30 hari</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- DIGITAL LOGBOOK & FLEET TRACKING -->
    <div class="section" style="background: #fafcff;">
        <div class="section-title">
            <i class="fa-solid fa-book"></i>
            <span>Digital Logbook & Fleet Tracking Integration</span>
        </div>
        <div class="grid-3">
            <div class="card">
                <i class="fa-solid fa-map" style="font-size: 22px; color: #145c74; margin-bottom: 12px;"></i>
                <div class="card-title">Deck & Engine Logbook</div>
                <p style="font-size: 13px;">Navigation, cargo ops, main engine parameters, round check, oil record. Approval workflow submit → verify → approve.</p>
                <div class="tech-tags"><span class="tech-tag">logbook_entries</span><span class="tech-tag">logbook_engine</span></div>
            </div>
            <div class="card">
                <i class="fa-solid fa-map-marker-alt" style="font-size: 22px; color: #145c74; margin-bottom: 12px;"></i>
                <div class="card-title">Fleet Tracking & Geofence</div>
                <p style="font-size: 13px;">Posisi kapal realtime, geofence zone (pelabuhan/restricted), alert masuk/keluar zone, history route.</p>
                <div class="tech-tags"><span class="tech-tag">ship_positions</span><span class="tech-tag">geofence_zones</span></div>
            </div>
            <div class="card">
                <i class="fa-solid fa-gavel" style="font-size: 22px; color: #145c74; margin-bottom: 12px;"></i>
                <div class="card-title">Compliance & PSC</div>
                <p style="font-size: 13px;">Sertifikat wajib SOLAS, MARPOL, ISM, reminder expiry, Port State Control inspection, detensi & rekomendasi.</p>
                <div class="tech-tags"><span class="tech-tag">compliance_requirements</span><span class="tech-tag">port_state_control</span></div>
            </div>
        </div>
    </div>

    <!-- TEKNOLOGI & ARSITEKTUR -->
    <div class="section">
        <div class="section-title">
            <i class="fa-solid fa-plug"></i>
            <span>Arsitektur Modern & Integrasi</span>
        </div>
        <div class="grid-2">
            <div class="card">
                <ul class="feature-list">
                    <li><i class="fab fa-php"></i> PHP 8.2 · MySQL/MariaDB</li>
                    <li><i class="fab fa-bootstrap"></i> Bootstrap 5, DataTables, Chart.js, FullCalendar</li>
                    <li><i class="fa-solid fa-file-excel"></i> PhpSpreadsheet, Dompdf, JsBarcode/QRCode</li>
                    <li><i class="fa-solid fa-shield-alt"></i> 2FA optional, bcrypt, session timeout, activity log</li>
                </ul>
            </div>
            <div class="card">
                <i class="fa-solid fa-key" style="font-size: 22px; color: #145c74; margin-bottom: 12px;"></i>
                <div class="card-title">API & Webhook</div>
                <p style="font-size: 13px;">API keys untuk integrasi ERP, webhook notifikasi, export data via Excel/CSV. Tabel api_logs, webhooks ready.</p>
                <div class="tech-tags"><span class="tech-tag">api_keys</span><span class="tech-tag">webhooks</span></div>
            </div>
        </div>
        <div class="tech-tags" style="margin-top: 20px;">
            <span class="tech-tag"><i class="fa-regular fa-envelope"></i> Email/SMTP</span>
            <span class="tech-tag"><i class="fab fa-whatsapp"></i> WhatsApp Gateway</span>
            <span class="tech-tag"><i class="fa-solid fa-chart-line"></i> Dashboard interaktif</span>
            <span class="tech-tag"><i class="fa-solid fa-database"></i> Backup otomatis</span>
        </div>
    </div>

    <!-- FOOTER CTA -->
    <div class="footer-cta">
        <i class="fa-solid fa-handshake" style="font-size: 40px; color: #ffb347; margin-bottom: 15px; display: inline-block;"></i>
        <h3 style="color:white; font-size: 24px; margin-bottom: 10px;">Siap membawa armada ke era digital?</h3>
        <p style="opacity: 0.85; max-width: 550px; margin: 0 auto;">Dapatkan demo langsung & konsultasi implementasi untuk perusahaan pelayaran Anda.</p>
        <button class="btn-gold" onclick="alert('Demo & informasi: hubungi pmsbagain@gmail.com')">
            <i class="fa-regular fa-calendar-check"></i> Jadwalkan Demo Penuh
        </button>
        <div style="margin-top: 25px; font-size: 12px;">pmsbagain@gmail.com| Support 24/7</div>
        <div style="margin-top: 12px; font-size: 11px;">
            <i class="fa-solid fa-microchip"></i> Predictive maintenance · 
            <i class="fa-solid fa-robot"></i> AI diagnosis · 
            <i class="fa-solid fa-chart-line"></i> Fleet KPI · 
            <i class="fa-solid fa-file-signature"></i> Digital signature
        </div>
        <div style="margin-top: 15px; font-size: 10px; opacity: 0.7;">© <?php echo date('Y'); ?> PMS Best Enterprise — Solusi Manajemen Kapal & Pemeliharaan Terintegrasi</div>
    </div>
</div>

<script>
    console.log("PMS Best Enterprise brochure - clean layout loaded <?php echo date('Y-m-d H:i:s'); ?>");
</script>
</body>
</html>