<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $transaction->transaction_code }} - Phiếu kho</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 28px; color: #172033; font: 13px/1.5 Arial, sans-serif; }
        .sheet { max-width: 900px; margin: auto; }
        .top { display: flex; justify-content: space-between; gap: 24px; border-bottom: 2px solid #1e3a8a; padding-bottom: 18px; }
        .muted { color: #64748b; }
        h1 { margin: 0 0 5px; font-size: 22px; color: #0f172a; }
        h2 { margin: 22px 0 10px; text-align: center; font-size: 20px; text-transform: uppercase; }
        .meta { display: grid; grid-template-columns: 1fr 1fr; gap: 8px 24px; margin: 18px 0; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; vertical-align: top; }
        th { background: #f1f5f9; }
        .signatures { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: 48px; text-align: center; }
        .signatures div { min-height: 100px; }
        .actions { display: flex; flex-wrap: wrap; align-items: center; justify-content: flex-end; gap: 10px; margin: 0 auto 20px; max-width: 900px; }
        .actions label { font-weight: 600; }
        body.paper-a4 { page: a4; }
        body.paper-a5 { page: a5; }
        button, select { border: 1px solid #cbd5e1; border-radius: 6px; background: white; padding: 9px 14px; color: #172033; font: inherit; cursor: pointer; }
        button.primary { border-color: #1e3a8a; background: #1e3a8a; color: white; font-weight: 700; }
        button[aria-pressed="true"] { border-color: #1e3a8a; background: #dbeafe; color: #1e3a8a; }
        .editing [contenteditable="true"] { outline: 1px dashed #94a3b8; outline-offset: 3px; border-radius: 2px; }
        .editing [data-placeholder]:empty::before { content: attr(data-placeholder); color: #94a3b8; }
        .import-document { color: #111827; font-family: Arial, sans-serif; font-size: 12px; }
        .company-header { display: grid; grid-template-columns: minmax(0, 1fr) auto; align-items: start; gap: 20px; padding-bottom: 14px; border-bottom: 1px solid #111827; }
        .company-brand { display: flex; align-items: flex-start; gap: 12px; }
        .company-logo { width: 56px; height: 56px; flex: 0 0 56px; object-fit: contain; object-position: center; print-color-adjust: exact; -webkit-print-color-adjust: exact; }
        .company-name { margin: 0; color: #111827; font-size: 14px; line-height: 1.4; }
        .company-address { margin: 5px 0 0; font-size: 11px; }
        .document-date { max-width: 220px; text-align: right; font-style: italic; }
        .document-title { margin: 22px 0 2px; text-align: center; font-size: 22px; font-weight: 700; letter-spacing: .04em; }
        .document-code { margin: 0 0 18px; text-align: center; font-size: 13px; font-weight: 700; }
        .counterparty-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin: 18px 0; }
        .counterparty { min-width: 0; padding: 10px 12px; border: 1px solid #64748b; }
        .counterparty-title { margin: 0 0 8px; font-size: 12px; font-weight: 700; text-transform: uppercase; }
        .counterparty p { margin: 5px 0; }
        .section-title { margin: 18px 0 8px; font-size: 12px; font-weight: 700; }
        .import-table { width: 100%; border: 1px solid #111827; border-collapse: collapse; table-layout: fixed; }
        .import-table th, .import-table td { border: 1px solid #111827; padding: 7px 6px; text-align: left; vertical-align: top; overflow-wrap: anywhere; }
        .import-table th { background: #e5e7eb; color: #111827; text-align: center; }
        .import-table .center { text-align: center; }
        .additional-info { margin-top: 12px; }
        .additional-info p { margin: 7px 0; }
        .import-signatures { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-top: 38px; text-align: center; }
        .import-signature { min-height: 112px; break-inside: avoid; page-break-inside: avoid; }
        .import-signature-title { min-height: 36px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
        .import-signature-note { margin-top: 3px; font-size: 11px; font-style: italic; }
        .import-document .editable { overflow-wrap: anywhere; }
        @media print {
            .top, .company-brand, .company-header, .counterparty-grid { break-inside: avoid; page-break-inside: avoid; }
        }
        @page a4 { size: A4 portrait; margin: 14mm; }
        @page a5 { size: A5 portrait; margin: 10mm; }
        @media print {
            body { padding: 0; }
            .actions { display: none !important; }
            .sheet [contenteditable="true"] { outline: none !important; border: 0 !important; }
            .sheet [data-placeholder]:empty::before { content: none !important; }
            .import-document { max-width: none; font-size: 10pt; line-height: 1.4; }
            .company-header { gap: 12px; padding-bottom: 10px; }
            .company-logo { width: 46px; height: 46px; flex-basis: 46px; }
            .company-name { font-size: 11pt; }
            .company-address { font-size: 9pt; }
            .document-title { margin-top: 16px; font-size: 16pt; }
            .counterparty-grid { gap: 10px; margin: 14px 0; }
            .counterparty { padding: 8px 10px; }
            .import-table { font-size: 9pt; }
            .import-table th, .import-table td { padding: 5px 4px; }
            .import-table thead { display: table-header-group; }
            .import-table tr { break-inside: avoid; page-break-inside: avoid; }
            .import-signatures { margin-top: 28px; }
        }
        @media print and (max-width: 148mm) {
            .import-document { font-size: 9pt; }
            .company-header { gap: 8px; }
            .company-logo { width: 36px; height: 36px; flex-basis: 36px; }
            .company-brand { gap: 8px; }
            .company-name { font-size: 9pt; }
            .company-address, .document-date { font-size: 8pt; }
            .document-date { max-width: 145px; }
            .document-title { margin-top: 14px; font-size: 14pt; }
            .counterparty-grid { gap: 7px; }
            .counterparty { padding: 6px; }
            .counterparty-title, .import-table { font-size: 8pt; }
            .import-table th, .import-table td { padding: 4px 3px; }
            .import-signatures { gap: 12px; margin-top: 24px; }
            .import-signature-title, .import-signature-note { font-size: 8pt; }
        }
        @media screen and (max-width: 600px) {
            body { padding: 14px; }
            .meta { grid-template-columns: 1fr; }
            .top { flex-direction: column; }
            .actions { justify-content: flex-start; }
            .counterparty-grid { grid-template-columns: 1fr; }
            .company-brand { gap: 8px; }
        }
    </style>
</head>
<body class="paper-a4">
    <div class="actions">
        <button id="edit-document" type="button" aria-pressed="false">Chỉnh sửa nội dung phiếu</button>
        <label for="paper-size">Khổ giấy</label>
        <select id="paper-size">
            <option value="paper-a4">A4</option>
            <option value="paper-a5">A5</option>
        </select>
        <button class="primary" id="print-document" type="button">In phiếu</button>
    </div>
    @if ($transaction->type === 'import')
        @php
            $transactionDate = $transaction->transaction_date;
            $supplier = $transaction->supplier;
        @endphp
        <main class="sheet import-document">
            <header class="company-header">
                <div class="company-brand">
                    <img src="{{ asset('images/logo-nam-tien.jpg') }}" alt="NAM TIEN - BENEFIT SHARING" width="56" height="56" class="company-logo">
                    <div>
                        <h1 class="company-name editable">CÔNG TY TNHH PHÁT TRIỂN GIẢI PHÁP CÔNG NGHỆ NAM TIẾN</h1>
                        <p class="company-address editable">Địa chỉ: Số Nhà 17 Ngõ 50, Đường Kim Giang, Phường Khương Đình, Thành phố Hà Nội, Việt Nam</p>
                    </div>
                </div>
                <div class="document-date editable">Ngày {{ $transactionDate->format('d') }} tháng {{ $transactionDate->format('m') }} năm {{ $transactionDate->format('Y') }}<br>{{ $transactionDate->format('H:i') }}</div>
            </header>

            <h2 class="document-title editable">PHIẾU NHẬP KHO</h2>
            <p class="document-code">Số: <span class="editable">{{ $transaction->transaction_code }}</span></p>

            <section class="counterparty-grid">
                <div class="counterparty">
                    <h3 class="counterparty-title editable">Bên giao / Nhà cung cấp</h3>
                    <p class="editable"><strong>Đơn vị:</strong> {{ $supplier?->name ?? $transaction->project_or_supplier_name }}</p>
                    <p class="editable"><strong>Ông/Bà:</strong> {{ $supplier?->contact_person ?: '........................................................' }}</p>
                    <p class="editable"><strong>Địa chỉ:</strong> {{ $supplier?->address ?: '........................................................' }}</p>
                </div>
                <div class="counterparty">
                    <h3 class="counterparty-title editable">Bên nhận / Kho nhập</h3>
                    <p class="editable"><strong>Công ty:</strong> TNHH Phát Triển Giải Pháp Công Nghệ Nam Tiến</p>
                    <p class="editable"><strong>Người nhận:</strong> {{ $transaction->user?->fullname ?? '........................................................' }}</p>
                    <p class="editable"><strong>Ngày nhập:</strong> {{ $transactionDate->format('d/m/Y H:i') }}</p>
                </div>
            </section>

            <h3 class="section-title editable">1. Danh mục vật tư nhập kho:</h3>
            <table class="import-table">
                <colgroup>
                    <col style="width: 7%">
                    <col style="width: 16%">
                    <col style="width: 31%">
                    <col style="width: 11%">
                    <col style="width: 10%">
                    <col style="width: 25%">
                </colgroup>
                <thead>
                    <tr>
                        <th class="editable">STT</th>
                        <th class="editable">Mã vật tư</th>
                        <th class="editable">Tên vật tư</th>
                        <th class="editable">ĐVT</th>
                        <th class="editable">SL</th>
                        <th class="editable">Serial / MAC / Ghi chú</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transaction->items as $index => $item)
                        <tr>
                            <td class="editable center">{{ $index + 1 }}</td>
                            <td class="editable">{{ $item->product->sku }}</td>
                            <td class="editable">{{ $item->product->name }}</td>
                            <td class="editable center">{{ $item->product->unit }}</td>
                            <td class="editable center">{{ number_format((float) $item->quantity, 3) }}</td>
                            <td class="editable" data-placeholder="—">{{ implode(', ', $item->serial_numbers ?? []) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <section class="additional-info">
                <p class="editable"><strong>2. Địa điểm / Kho nhập:</strong> Kho vật tư hạ tầng mạng &amp; CCTV</p>
                <p class="editable" data-placeholder="Bấm để bổ sung chứng từ kèm theo"><strong>3. Ghi chú / Chứng từ kèm theo:</strong> {{ $transaction->note ?: '........................................................' }}</p>
            </section>

            <section class="import-signatures">
                <div class="import-signature">
                    <div class="import-signature-title editable">ĐẠI DIỆN BÊN GIAO / NHÀ CUNG CẤP</div>
                    <p class="import-signature-note editable">(Ký, ghi rõ họ tên)</p>
                </div>
                <div class="import-signature">
                    <div class="import-signature-title editable">ĐẠI DIỆN BÊN NHẬN / THỦ KHO</div>
                    <p class="import-signature-note editable">(Ký, ghi rõ họ tên)</p>
                </div>
            </section>
        </main>
    @else
        <main class="sheet">
            <header class="top">
                <div class="company-brand">
                    <img src="{{ asset('images/logo-nam-tien.jpg') }}" alt="NAM TIEN - BENEFIT SHARING" width="56" height="56" class="company-logo">
                    <div>
                        <h1 class="editable company-name">CÔNG TY TNHH PHÁT TRIỂN GIẢI PHÁP CÔNG NGHỆ NAM TIẾN</h1>
                        <span class="muted editable">Hạ tầng mạng &amp; CCTV</span>
                    </div>
                </div>
                <div class="muted editable">Phiếu bàn giao vật tư</div>
            </header>
            <h2 class="editable">{{ ['export' => 'Phiếu xuất kho / bàn giao', 'adjustment' => 'Phiếu kiểm kê / điều chỉnh'][$transaction->type] }}</h2>
            <div class="meta">
                <div><strong>Mã phiếu:</strong> {{ $transaction->transaction_code }}</div>
                <div><strong>Ngày lập:</strong> <span class="editable">{{ $transaction->transaction_date->format('d/m/Y H:i') }}</span></div>
                <div><strong>Nhà cung cấp / nơi nhận:</strong> <span class="editable">{{ $transaction->project_or_supplier_name }}</span></div>
                <div><strong>Người thực hiện:</strong> <span class="editable">{{ $transaction->user?->fullname ?? '________________' }}</span></div>
            </div>
            <table>
                <thead><tr><th style="width: 36px">STT</th><th style="width: 100px">Mã vật tư</th><th>Tên vật tư</th><th style="width: 90px">Số lượng</th><th style="width: 70px">Đơn vị</th><th>Serial / MAC</th></tr></thead>
                <tbody>
                    @foreach ($transaction->items as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->product->sku }}</td>
                            <td class="editable">{{ $item->product->name }}</td>
                            <td class="editable">{{ number_format((float) $item->quantity, 3) }}</td>
                            <td class="editable">{{ $item->product->unit }}</td>
                            <td class="editable" data-placeholder="—">{{ implode(', ', $item->serial_numbers ?? []) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if ($transaction->note)<p><strong>Ghi chú:</strong> <span class="editable">{{ $transaction->note }}</span></p>@endif
            <div class="signatures">
                <div><strong class="editable">Người lập phiếu</strong><br><span class="muted">(Ký, ghi rõ họ tên)</span></div>
                <div><strong class="editable">Người giao</strong><br><span class="muted">(Ký, ghi rõ họ tên)</span></div>
                <div><strong class="editable">Người nhận</strong><br><span class="muted">(Ký, ghi rõ họ tên)</span></div>
            </div>
        </main>
    @endif
    <script>
        (() => {
            const body = document.body;
            const editButton = document.getElementById('edit-document');
            const paperSize = document.getElementById('paper-size');
            const editableFields = document.querySelectorAll('.editable');

            editButton.addEventListener('click', () => {
                const editing = editButton.getAttribute('aria-pressed') !== 'true';
                editButton.setAttribute('aria-pressed', String(editing));
                editButton.textContent = editing ? 'Hoàn tất chỉnh sửa' : 'Chỉnh sửa nội dung phiếu';
                body.classList.toggle('editing', editing);

                editableFields.forEach((field) => {
                    if (editing) {
                        field.setAttribute('contenteditable', 'true');
                        field.setAttribute('spellcheck', 'false');
                    } else {
                        field.removeAttribute('contenteditable');
                        field.removeAttribute('spellcheck');
                    }
                });
            });

            paperSize.addEventListener('change', () => {
                body.classList.remove('paper-a4', 'paper-a5');
                body.classList.add(paperSize.value);
            });

            document.getElementById('print-document').addEventListener('click', () => window.print());
        })();
    </script>
</body>
</html>
