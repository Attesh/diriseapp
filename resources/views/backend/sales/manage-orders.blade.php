@extends('backend.layouts.app')

@section('content')
    <div class="card">
        <form id="sort_orders" method="GET" action="{{ route('manage.orders') }}">
            <div class="card-header row gutters-5">
                <div class="col mb-2">
                    <h5 class="mb-0 h6">{{ translate('Assign Driver (Dirise + Shopify + Woo)') }}</h5>
                </div>

                <div class="col-lg-2 my-1">
                    <select class="form-control aiz-selectpicker" name="source">
                        <option value="">{{ translate('All Sources') }}</option>
                        <option value="dirise" @selected(($source ?? '') === 'dirise')>Dirise</option>
                        <option value="shopify" @selected(($source ?? '') === 'shopify')>Shopify</option>
                        <option value="woocommerce" @selected(($source ?? '') === 'woocommerce')>WooCommerce</option>
                    </select>
                </div>

                <div class="col-lg-2 my-1">
                    <select class="form-control aiz-selectpicker" name="delivery_status">
                        <option value="">{{ translate('Delivery Status') }}</option>
                        @foreach (['pending', 'confirmed', 'picked_up', 'on_the_way', 'delivered', 'cancelled', 'completed'] as $st)
                            <option value="{{ $st }}" @selected(($delivery_status ?? '') == $st)>
                                {{ translate(ucfirst(str_replace('_', ' ', $st))) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-2 my-1">
                    <select class="form-control aiz-selectpicker" name="payment_status">
                        <option value="">{{ translate('Payment Status') }}</option>
                        <option value="paid" @selected(($payment_status ?? '') === 'paid')>{{ translate('Paid') }}</option>
                        <option value="unpaid" @selected(($payment_status ?? '') === 'unpaid')>{{ translate('Unpaid') }}
                        </option>
                    </select>
                </div>

                <div class="col-lg-2 my-1">
                    <input type="text" class="aiz-date-range form-control" value="{{ $date }}" name="date"
                        placeholder="{{ translate('Filter by date') }}" data-format="DD-MM-Y" data-separator=" to "
                        data-advanced-range="true" autocomplete="off">
                </div>

                <div class="col-lg-2 my-1">
                    <input type="text" class="form-control" id="search" name="search"
                        value="{{ $sort_search ?? '' }}" placeholder="{{ translate('Order code / ref') }}">
                </div>

                <div class="col-auto my-1">
                    <button type="submit" class="btn btn-primary">{{ translate('Filter') }}</button>
                </div>
            </div>

            <div class="p-3">
                <div class="alert mb-3" style="color:#004085;background:#cce5ff;border-color:#b8daff;margin:10px 0 0">
                    <h4>{{ translate('Assigning Driver') }}</h4>
                    <p>1) Select order(s) → 2) Choose driver → 3) Click <strong>Assign Driver</strong>.</p>
                </div>

                <div class="mb-2">
                    <select name="driver_id" id="driver_id" class="form-control form-control-lg aiz-selectpicker"
                        data-live-search="true">
                        <option value="">{{ translate('Select Driver') }}</option>
                        @foreach ($drivers as $driver)
                            <option value="{{ $driver->id }}">{{ $driver->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <button type="button" class="btn btn-primary"
                        onclick="assignDriver()">{{ translate('Assign Driver') }}</button>
                </div>
            </div>

            <hr>

            <div class="p-3">
                <button type="button" class="btn btn-info ms-2" onclick="downloadInvoicesPdf()">
                    {{ translate('Invoices PDF') }}
                </button>

                <button type="button" class="btn btn-success ms-2" onclick="exportArabicInvoiceReport()">
                    {{ translate('Export Report') }}
                </button>

                {{-- Keep a hidden form we can re-use (safe if Livewire/jquery redraws) --}}
                <form id="bulk-invoice-form" method="POST" action="{{ route('manage.orders.bulk_invoices') }}"
                    target="_blank" class="d-none">
                    @csrf
                </form>
            </div>

            <hr>

            <div class="card-body table-responsive">
                <table class="table aiz-table mb-0">
                    <thead>
                        <tr>
                            <th>
                                <label class="aiz-checkbox">
                                    <input type="checkbox" class="check-all"><span class="aiz-square-check"></span>
                                </label>
                            </th>
                            <th>{{ translate('SR#') }}</th>
                            <th>{{ translate('Source') }}</th>
                            <th>{{ translate('Seller') }}</th>
                            {{-- <th>{{ translate('Order Code') }}</th>
                            <th>{{ translate('Tracking Code') }}</th> --}}
                            <th>{{ translate('Customer Info') }}</th>
                            {{-- <th>{{ translate('Amount') }}</th> --}}
                            <th>{{ translate('Driver') }}</th>
                            <th>{{ translate('Platform Status') }}</th>
                            <th>{{ translate('Delivery Status') }}</th>
                            <th>{{ translate('Payment') }}</th>
                            <th class="text-right">{{ translate('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $i = 1;
                        @endphp
                        @forelse ($orders as $row)
                            <tr>
                                <td>
                                    <label class="aiz-checkbox">
                                        <input type="checkbox" class="check-one" name="id[]"
                                            value="{{ $row->source . ':' . $row->id }}"
                                            data-pickup-area="{{ $row->pickup_area ?? ($row->seller->pickup_area ?? '') }}"
                                            data-order-id="{{ $row->code ?? ($row->order_number ?? ($row->name ?? $row->id)) }}"
                                            data-delivered-area="{{ $row->customer_address ?? '-' }}"
                                            data-delivery-charges="{{ $row->delivery_charges ?? '' }}"
                                            data-driver="{{ $drivers->firstWhere('id', $row->driver_id)->name ?? '-' }}"
                                            data-date="{{ optional($row->order_date)->format('m/j/Y') ?? '' }}">
                                        <span class="aiz-square-check"></span>
                                    </label>
                                </td>
                                <td>{{ $i }}</td>
                                <td>
                                    <span>
                                        @if ($row->source == 'woocommerce')
                                            <img src="/public/images/logo/woo-logo.svg" width="32" />
                                        @elseif($row->source == 'shopify')
                                            <img src="/public/images/logo/shopify_glyph.svg" width="24" />
                                        @else
                                            <img src="/public/uploads/all/x9pTF8qG211ASAX6Ax3KjAE7EvoDgeM4bkZ7MBvV.png"
                                                width="24" />
                                        @endif
                                    </span>
                                </td>
                                <td>{{ $row->seller->name ?? '-' }}</td>
                                {{-- <td>{{ $row->code }}</td>
                                <td>{{ $row->tracking_code }}</td> --}}
                                <td class="whitespace-pre-line" style="min-width:220px">
                                    <div><strong>Name:</strong> {{ $row->customer_name ?? ($row->customer ?? '-') }}</div>
                                    <div><strong>Email:</strong> {{ $row->customer_email ?? '-' }}</div>
                                    <div><strong>Phone:</strong> {{ $row->customer_phone ?? '-' }}</div>
                                    <div><strong>Address:</strong> {{ $row->customer_address ?? '-' }}</div>
                                </td>
                                {{-- <td>{{ single_price($row->amount) }}</td> --}}
                                <td>
                                    @php $driver = $drivers->firstWhere('id', $row->driver_id); @endphp
                                    {{ $driver?->name ?? '-' }}
                                </td>
                                <td>{{ translate(ucfirst(str_replace('_', ' ', $row->status))) }}</td>
                                <td>{{ translate(ucfirst(str_replace('_', ' ', $row->delivery_status))) }}</td>
                                <td>
                                    @if ($row->payment_status === 'paid')
                                        <span class="badge badge-inline badge-success">{{ translate('Paid') }}</span>
                                    @else
                                        <span class="badge badge-inline badge-danger">{{ translate('Unpaid') }}</span>
                                    @endif
                                </td>
                                <td class="text-right">
                                    @if ($row->map_url)
                                        <a class="btn btn-soft-info btn-icon btn-circle btn-sm"
                                            href="{{ $row->map_url }}" target="_blank"
                                            title="{{ translate('Route') }}">
                                            <i class="las la-map"></i>
                                        </a>
                                    @endif
                                    {{-- @php
                                All comments should be removed to implement this
                                $s = strtolower($row->status ?? '');
                                $canPushShopify = $row->source === 'shopify' && $row->delivery_status === 'delivered' &&
                                //!in_array($s, ['fulfilled','cancelled']);
                                $canPushWoo = $row->source === 'woocommerce'&& $row->delivery_status === 'delivered' &&
                                //!in_array($s, ['completed','cancelled','refunded','failed']);
                            @endphp

                            @if ($canPushShopify || $canPushWoo) --}}
                                    @if ($row->source !== 'dirise')
                                        <button type="button"
                                            class="btn btn-soft-success btn-icon btn-circle btn-sm btn-push-fulfill"
                                            data-source="{{ $row->source }}" data-id="{{ $row->id }}"
                                            title="{{ translate('Push: mark fulfilled/completed on ' . $row->source . ' platform.') }}">
                                            <i class="las la-check-double"></i>
                                        </button>
                                    @endif
                                    {{-- @endif --}}
                                    {{-- View details (opens modal) --}}
                                    <button type="button"
                                        class="btn btn-soft-primary btn-icon btn-circle btn-sm btn-view-order"
                                        data-source="{{ $row->source }}" data-oid="{{ $row->id }}"
                                        title="{{ translate('View details') }}">
                                        <i class="las la-eye"></i>
                                    </button>

                                </td>
                            </tr>
                            @php
                                $i++;
                            @endphp
                        @empty
                            <tr>
                                <td colspan="12" class="text-center text-muted py-4">{{ translate('No orders found') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="aiz-pagination">{{ $orders->links() }}</div>
            </div>
        </form>
    </div>

    {{-- Order Detail Modal --}}
    <div class="modal fade" id="orderDetailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ translate('Order Details') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="{{ translate('Close') }}">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div id="orderDetailBody" class="modal-body p-0">
                    <div id="orderDetailLoading" class="p-4 text-center text-muted">Loading…</div>
                </div>
            </div>
        </div>
    </div>
    <table id="excelShadowTable" class="d-none">
        <thead>
            <tr>
                <th>#</th>
                <th>Pickup Area</th>
                <th>Order Id</th>
                <th>Delivered Area</th>
                <th>Delivery Charges</th>
                <th>Driver</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
@endsection

@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.3.0/exceljs.min.js"></script>
    <script>
        function safeNotify(type, message) {
            if (window.AIZ?.plugins?.notify) return AIZ.plugins.notify(type, message);
            alert(message);
        }

        function buildShadowTableFromSelection() {
            const tbody = document.querySelector('#excelShadowTable tbody');
            tbody.innerHTML = '';

            const selected = Array.from(document.querySelectorAll('.check-one:checked'));
            if (selected.length === 0) return 0;

            selected.forEach((checkbox, index) => {
                const row = document.createElement('tr');

                const pickupArea = checkbox.dataset.pickupArea || '';
                const orderId = checkbox.dataset.orderId || '';
                const deliveredArea = checkbox.dataset.deliveredArea || '';
                const deliveryCharges = checkbox.dataset.deliveryCharges || '';
                const driverName = checkbox.dataset.driver || '';
                const formattedDate = checkbox.dataset.date || '';

                const cells = [
                    String(index + 1),
                    pickupArea,
                    orderId,
                    deliveredArea,
                    deliveryCharges,
                    driverName,
                    formattedDate
                ];

                cells.forEach(text => {
                    const td = document.createElement('td');
                    td.textContent = text;
                    row.appendChild(td);
                });

                tbody.appendChild(row);
            });

            return selected.length;
        }

        function safeMerge(ws, range) {
            try {
                ws.mergeCells(range);
            } catch (e) {
                /* ignore already-merged */
            }
        }

        window.exportArabicInvoiceReport = async function() {
            const selected = [...document.querySelectorAll('.check-one:checked')];
            if (!selected.length) {
                (window.AIZ?.plugins?.notify) ? AIZ.plugins.notify('danger', 'No order is selected!'): alert(
                    'No order is selected!');
                return;
            }

            const toNumber = v => {
                const n = parseFloat(String(v ?? '').replace(/[^\d.\-]/g, ''));
                return Number.isFinite(n) ? n : 0;
            };

            const rows = selected.map(cb => ({
                fromArea: cb.dataset.pickupArea || '',
                orderId: cb.dataset.orderId || '',
                toArea: cb.dataset.deliveredArea || '',
                valueKwd: toNumber(cb.dataset.deliveryCharges || '0')
            }));

            // Theme
            const BLUE = 'FF1F4E79';
            const LIGHT = 'FFE8F1FB';
            const KWD_FMT = '0.000 "د.ك"';

            const wb = new ExcelJS.Workbook();
            const ws = wb.addWorksheet('تقرير', {
                views: [{
                    rightToLeft: true,
                    zoomScale: 100
                }]
            });

            // Table spans A..H; we keep a thin I as visual breathing room
            ws.columns = [{
                    width: 12
                }, // A  العملة
                {
                    width: 14
                }, // B  المجموع
                {
                    width: 10
                }, // C  الوحدة
                {
                    width: 14
                }, // D  القيمة
                {
                    width: 22
                }, // E  الى
                {
                    width: 22
                }, // F  من  (also used by header value/date)
                {
                    width: 16
                }, // G  النوع (also used by header value)
                {
                    width: 22
                }, // H  الخدمة (also used by header label)
                {
                    width: 2
                } // I  spacer
            ];

            const center = {
                vertical: 'middle',
                horizontal: 'center',
                wrapText: true
            };
            const right = {
                vertical: 'middle',
                horizontal: 'right',
                wrapText: true
            };
            const left = {
                vertical: 'middle',
                horizontal: 'left',
                wrapText: true
            };

            const thinBlue = {
                top: {
                    style: 'thin',
                    color: {
                        argb: BLUE
                    }
                },
                left: {
                    style: 'thin',
                    color: {
                        argb: BLUE
                    }
                },
                bottom: {
                    style: 'thin',
                    color: {
                        argb: BLUE
                    }
                },
                right: {
                    style: 'thin',
                    color: {
                        argb: BLUE
                    }
                }
            };
            const thickBlue = {
                top: {
                    style: 'medium',
                    color: {
                        argb: BLUE
                    }
                },
                left: {
                    style: 'medium',
                    color: {
                        argb: BLUE
                    }
                },
                bottom: {
                    style: 'medium',
                    color: {
                        argb: BLUE
                    }
                },
                right: {
                    style: 'medium',
                    color: {
                        argb: BLUE
                    }
                }
            };

            const M = r => {
                try {
                    ws.mergeCells(r);
                } catch {}
            };
            for (let r = 1; r <= 200; r++) ws.getRow(r).height = 18;

            // LEFT HEADER (single rows only)
            M('A1:B1');
            ws.getCell('A1').value = 'DL00601';
            ws.getCell('A1').alignment = center;
            ws.getCell('A1').font = {
                bold: true,
                color: {
                    argb: BLUE
                }
            };
            ws.getCell('C1').value = 'رقم العقد';
            ws.getCell('C1').alignment = right;
            ws.getCell('C1').font = {
                bold: true,
                color: {
                    argb: BLUE
                }
            };

            M('A3:B3');
            ws.getCell('A3').value = 'غير مدفوعة';
            ws.getCell('A3').alignment = center;
            ws.getCell('A3').font = {
                bold: true,
                color: {
                    argb: 'FFFFFFFF'
                }
            };
            ws.getCell('A3').fill = {
                type: 'pattern',
                pattern: 'solid',
                fgColor: {
                    argb: 'FFCC3344'
                }
            };
            ws.getCell('C3').value = 'حالة الفاتورة';
            ws.getCell('C3').alignment = right;
            ws.getCell('C3').font = {
                bold: true,
                color: {
                    argb: BLUE
                }
            };

            // RIGHT HEADER — labels in H, values in merged F:G (starts at row 1)
            const now = new Date();
            const dateText = now.toLocaleDateString('en-US', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
            const timeText = now.toLocaleTimeString('en-US', {
                hour12: false
            });

            const rightHeaderRows = [
                ['التاريخ', dateText],
                ['الوقت', timeText],
                ['اسم المشروع', 'شركة النجاحات المتحدة للتصدير و الاستيراد'],
                ['المفوّض بالدفع', 'وليد علي جاسم الشخص'],
                ['المفوّض بالدفع الاحتياطي', 'وليد علي جاسم الشخص'],
                ['المصرّح له بالتصرف في بضائع', 'وليد علي جاسم الشخص'],
                ['البريد الإلكتروني', ''],
                ['رقم الهاتف', '']
            ];

            let rightHeaderRow = 1;
            for (const [label, value] of rightHeaderRows) {
                ws.mergeCells(`F${rightHeaderRow}:G${rightHeaderRow}`);
                const valueCell = ws.getCell(`F${rightHeaderRow}`);
                valueCell.value = value;
                valueCell.alignment = {
                    vertical: 'middle',
                    horizontal: 'right',
                    wrapText: true
                };
                valueCell.font = {
                    color: {
                        argb: BLUE
                    }
                };

                const labelCell = ws.getCell(`H${rightHeaderRow}`);
                labelCell.value = label;
                labelCell.alignment = {
                    vertical: 'middle',
                    horizontal: 'right',
                    wrapText: true
                };
                labelCell.font = {
                    bold: true,
                    color: {
                        argb: BLUE
                    }
                };

                rightHeaderRow++;
            }

            // exactly one empty row before the table
            const headerRow = rightHeaderRow + 1;


            const hdrs = [
                ['H', 'الخدمة'],
                ['G', 'النوع'],
                ['F', 'من'],
                ['E', 'الى'],
                ['D', 'القيمة'],
                ['C', 'الوحدة'],
                ['B', 'المجموع'],
                ['A', 'العملة']
            ];
            hdrs.forEach(([col, txt]) => {
                const c = ws.getCell(`${col}${headerRow}`);
                c.value = txt;
                c.alignment = center;
                c.font = {
                    bold: true,
                    color: {
                        argb: BLUE
                    }
                };
                c.fill = {
                    type: 'pattern',
                    pattern: 'solid',
                    fgColor: {
                        argb: LIGHT
                    }
                };
                c.border = thickBlue;
            });

            // TABLE rows
            let r = headerRow + 1;
            rows.forEach(it => {
                ws.getCell(`H${r}`).value = 'تخزين افضّل شهري';
                ws.getCell(`H${r}`).alignment = center;
                ws.getCell(`H${r}`).font = {
                    color: {
                        argb: BLUE
                    }
                };
                ws.getCell(`G${r}`).value = it.orderId;
                ws.getCell(`G${r}`).alignment = center;
                ws.getCell(`G${r}`).font = {
                    color: {
                        argb: BLUE
                    }
                };
                ws.getCell(`F${r}`).value = it.fromArea;
                ws.getCell(`F${r}`).alignment = left;
                ws.getCell(`F${r}`).font = {
                    color: {
                        argb: BLUE
                    }
                };
                ws.getCell(`E${r}`).value = it.toArea;
                ws.getCell(`E${r}`).alignment = left;
                ws.getCell(`E${r}`).font = {
                    color: {
                        argb: BLUE
                    }
                };
                ws.getCell(`D${r}`).value = it.valueKwd;
                ws.getCell(`D${r}`).numFmt = KWD_FMT;
                ws.getCell(`D${r}`).alignment = center;
                ws.getCell(`D${r}`).font = {
                    color: {
                        argb: BLUE
                    }
                };
                ws.getCell(`C${r}`).value = 1;
                ws.getCell(`C${r}`).alignment = center;
                ws.getCell(`C${r}`).font = {
                    color: {
                        argb: BLUE
                    }
                };
                ws.getCell(`B${r}`).value = {
                    formula: `D${r}*C${r}`
                };
                ws.getCell(`B${r}`).numFmt = KWD_FMT;
                ws.getCell(`B${r}`).alignment = center;
                ws.getCell(`B${r}`).font = {
                    color: {
                        argb: BLUE
                    }
                };
                ws.getCell(`A${r}`).value = 'دينار كويتي';
                ws.getCell(`A${r}`).alignment = center;
                ws.getCell(`A${r}`).font = {
                    color: {
                        argb: BLUE
                    }
                };
                ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'].forEach(col => ws.getCell(`${col}${r}`).border =
                    thinBlue);
                r++;
            });

            // Outer border along table
            const tableBottom = Math.max(headerRow, r - 1);
            ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'].forEach(col => {
                ws.getCell(`${col}${headerRow}`).border = thickBlue;
                const btm = ws.getCell(`${col}${tableBottom}`);
                btm.border = {
                    top: thinBlue.top,
                    left: thinBlue.left,
                    right: thinBlue.right,
                    bottom: {
                        style: 'medium',
                        color: {
                            argb: BLUE
                        }
                    }
                };
            });

            // TOTALS (unchanged), one-row gap
            const totalsStart = tableBottom + 2;
            const sumFx = (r - 1) > headerRow ? `SUM(B${headerRow + 1}:B${r - 1})` : '0';

            const addTotal = (rowNo, label, valOrFx, bold = false) => {
                ws.getCell(`C${rowNo}`).value = label;
                ws.getCell(`C${rowNo}`).alignment = right;
                ws.getCell(`C${rowNo}`).font = {
                    color: {
                        argb: BLUE
                    },
                    bold
                };
                ws.getCell(`B${rowNo}`).value = 'دينار كويتي';
                ws.getCell(`B${rowNo}`).alignment = center;
                ws.getCell(`B${rowNo}`).font = {
                    color: {
                        argb: BLUE
                    }
                };
                const v = ws.getCell(`A${rowNo}`);
                v.value = (typeof valOrFx === 'string') ? {
                    formula: valOrFx
                } : valOrFx;
                v.numFmt = KWD_FMT;
                v.alignment = center;
                v.font = {
                    color: {
                        argb: BLUE
                    }
                };
                ['A', 'B', 'C'].forEach(col => ws.getCell(`${col}${rowNo}`).border = thinBlue);
            };

            const t1 = totalsStart + 0;
            addTotal(t1, 'المجموع الفرعي', sumFx, true);
            const t2 = totalsStart + 1;
            addTotal(t2, 'تكلفة الشحن', 0);
            const t3 = totalsStart + 2;
            addTotal(t3, 'كوبون خصم', 0);

            const t4 = totalsStart + 3;
            ws.getCell(`C${t4}`).value = 'نسبة الخصم';
            ws.getCell(`C${t4}`).alignment = right;
            ws.getCell(`C${t4}`).font = {
                color: {
                    argb: BLUE
                }
            };
            ws.getCell(`B${t4}`).value = '0.00%';
            ws.getCell(`B${t4}`).alignment = center;
            ws.getCell(`B${t4}`).font = {
                color: {
                    argb: BLUE
                }
            };
            ws.getCell(`A${t4}`).value = '';
            ['A', 'B', 'C'].forEach(col => ws.getCell(`${col}${t4}`).border = thinBlue);

            const t5 = totalsStart + 4;
            addTotal(t5, 'قيمة الخصم', 0);
            const t6 = totalsStart + 5;
            addTotal(t6, 'المجموع الإجمالي', `A${t1}+A${t2}-A${t3}-A${t5}`, true);
            const t7 = totalsStart + 6;
            addTotal(t7, 'رصيد محفظة العميل', 0);

            M(`A${totalsStart + 7}:C${totalsStart + 7}`);
            ws.getCell(`A${totalsStart + 7}`).value = 'المبلغ المستحق';
            ws.getCell(`A${totalsStart + 7}`).alignment = center;
            ws.getCell(`A${totalsStart + 7}`).font = {
                bold: true,
                color: {
                    argb: BLUE
                }
            };
            ws.getCell(`A${totalsStart + 7}`).fill = {
                type: 'pattern',
                pattern: 'solid',
                fgColor: {
                    argb: LIGHT
                }
            };
            ws.getCell(`A${totalsStart + 7}`).border = thinBlue;

            M(`A${totalsStart + 8}:C${totalsStart + 8}`);
            ws.getCell(`A${totalsStart + 8}`).value = {
                formula: `A${t6}-A${t7}`
            };
            ws.getCell(`A${totalsStart + 8}`).numFmt = KWD_FMT;
            ws.getCell(`A${totalsStart + 8}`).alignment = center;
            ws.getCell(`A${totalsStart + 8}`).font = {
                color: {
                    argb: BLUE
                }
            };
            ws.getCell(`A${totalsStart + 8}`).border = thinBlue;

            // Download
            const buf = await wb.xlsx.writeBuffer();
            const blob = new Blob([buf], {
                type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
            });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'تقرير_الخدمات.xlsx';
            document.body.appendChild(a);
            a.click();
            URL.revokeObjectURL(url);
            a.remove();
        };
    </script>

    <script>
        const UNIFIED_SUMMARY_URL = @json(route('admin.orders.summary.unified', ['source' => 'SOURCE_KEY', 'order' => 'ORDER_ID']));

        function buildUnifiedSummaryUrl(sourceKey, orderId) {
            return UNIFIED_SUMMARY_URL
                .replace('SOURCE_KEY', String(sourceKey).toLowerCase())
                .replace('ORDER_ID', String(orderId));
        }

        async function loadOrderDetailIntoModal(summaryUrl) {
            const bodyEl = document.getElementById('orderDetailBody');
            bodyEl.innerHTML = '<div class="p-4 text-center text-muted">Loading…</div>';
            try {
                const res = await fetch(summaryUrl, {
                    headers: {
                        'Accept': 'text/html'
                    },
                    credentials: 'same-origin'
                });
                bodyEl.innerHTML = await res.text();
            } catch {
                bodyEl.innerHTML = '<div class="p-4 text-center text-danger">Failed to load details.</div>';
            }
            $('#orderDetailModal').modal('show');
        }

        $(document).on('click', '.btn-view-order', function() {
            const sourceKey = $(this).data('source') || 'dirise';
            const orderId = $(this).data('oid');
            const url = buildUnifiedSummaryUrl(sourceKey, orderId);
            loadOrderDetailIntoModal(url);
        });
    </script>


    <script>
        function downloadInvoicesPdf() {
            const $checked = $('.check-one:checked');
            if (!$checked.length) {
                return (window.AIZ?.plugins?.notify) ?
                    AIZ.plugins.notify('danger', 'No order is selected!') :
                    alert('No order is selected!');
            }

            // Ensure form exists (in case DOM gets re-rendered)
            let $form = $('#bulk-invoice-form');
            if (!$form.length) {
                $form = $('<form/>', {
                    id: 'bulk-invoice-form',
                    method: 'POST',
                    action: @json(route('manage.orders.bulk_invoices')),
                    target: '_blank',
                    class: 'd-none'
                }).appendTo('body');

                // CSRF token
                const csrf = $('meta[name="csrf-token"]').attr('content') || @json(csrf_token());
                $('<input/>', {
                    type: 'hidden',
                    name: '_token',
                    value: csrf
                }).appendTo($form);
            }

            // Clear any previous ids and append the current selection (exactly like assignDriver)
            $form.find('input[name="id[]"]').remove();
            $checked.each(function() {
                $('<input/>', {
                    type: 'hidden',
                    name: 'id[]',
                    value: this.value
                }).appendTo($form);
            });

            // Submit to open the PDF in a new tab
            $form.trigger('submit');
        }
    </script>


    <script>
        function confirmAction(text, onConfirm, title = 'Confirm') {
            // SweetAlert2
            if (window.Swal && typeof Swal.fire === 'function') {
                Swal.fire({
                    title,
                    text,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, confirm',
                    cancelButtonText: 'Cancel'
                }).then(res => {
                    if (res.isConfirmed) onConfirm?.();
                });
                return;
            }
            // Bootbox
            if (window.bootbox && typeof bootbox.confirm === 'function') {
                bootbox.confirm({
                    message: text,
                    callback: ok => ok && onConfirm?.()
                });
                return;
            }
            // Fallback
            if (window.confirm(text)) onConfirm?.();
        }

        // optional: safe notify fallback
        function notify(type, msg) {
            if (window.AIZ?.plugins?.notify) return AIZ.plugins.notify(type, msg);
            alert(msg);
        }

        // Pick correct web route (admin vs seller) for the AJAX POST
        const FULFILL_URL = @json(route('admin.ajax.platform.fulfill'));

        // Click → confirm → POST { source, id }
        $(document).on('click', '.btn-push-fulfill', function() {
            const $btn = $(this);
            const source = $btn.data('source'); // 'shopify' | 'woocommerce'
            const id = $btn.data('id');

            confirmAction(`Mark this order fulfilled/completed on ${source}?`, function() {
                $.ajax({
                    method: 'POST',
                    url: FULFILL_URL, // you already set this earlier
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        source,
                        id
                    },
                    beforeSend: () => {
                        $btn.prop('disabled', true);
                    },
                    complete: () => {
                        $btn.prop('disabled', false);
                    },
                    success: (r) => {
                        if (r?.ok) {
                            notify('success', r.message || 'Pushed successfully.');
                            location.reload();
                        } else {
                            notify('danger', r?.message || 'Platform rejected the request.');
                        }
                    },
                    error: (x) => notify('danger', x.responseJSON?.message || 'Request failed.')
                });
            });
        });
    </script>

    <script>
        $(document).on('change', '.check-all', function() {
            $('.check-one:checkbox').prop('checked', this.checked);
        });

        function assignDriver() {
            const $checked = $('.check-one:checked');
            const driverId = $('#driver_id').val();

            if (!$checked.length && !driverId) return AIZ.plugins.notify('danger',
                'Select at least one order and a driver.');
            if (!$checked.length) return AIZ.plugins.notify('danger', 'No order is selected!');
            if (!driverId) {
                $('#driver_id').focus();
                return AIZ.plugins.notify('danger', 'Please select a driver first.');
            }

            const data = new FormData(); // send only what's needed
            $checked.each(function() {
                data.append('id[]', this.value);
            });
            data.append('driver_id', driverId);

            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: @json(route('orders.assign_driver.assign')),
                type: 'POST',
                data,
                cache: false,
                contentType: false,
                processData: false,
                success: r => {
                    if (r == 1) {
                        AIZ.plugins.notify('success', 'Driver assigned.');
                        location.reload();
                    } else AIZ.plugins.notify('danger', 'Could not assign driver.');
                },
                error: x => AIZ.plugins.notify('danger', x.responseJSON?.message || 'Request failed.')
            });
        }
    </script>
@endsection
