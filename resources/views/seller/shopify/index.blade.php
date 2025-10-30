@extends('seller.layouts.app')
@section('panel_content')

    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="row g-4">
            {{-- FORM: Connect a new store --}}
            <div class="col-12 col-lg-5">
                <div class="card">
                    <div class="card-header d-flex align-items-center">
                        <h5 class="mb-0">Connect Shopify Store</h5>
                        <div id="saveSpinner" class="ms-2 d-none spinner-border spinner-border-sm" role="status"
                            aria-hidden="true"></div>
                    </div>
                    <div class="card-body">
                        <form id="connectForm" method="POST" action="{{ route('seller.shopify.save_token') }}">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Store URL (shop)</label>
                                <input type="text" name="shop" class="form-control"
                                    placeholder="mybrand.myshopify.com" required>
                                <div class="form-text">Enter the shop domain only (no https://).</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Access Token</label>
                                <input type="password" name="access_token" class="form-control" placeholder="shpat_***"
                                    required>
                            </div>

                            <div class="d-flex gap-2">
                                <button id="saveBtn" class="btn btn-primary" type="submit">
                                    <span class="btn-label">Save Store</span>
                                </button>
                            </div>
                        </form>
                        <div id="saveAlert" class="alert mt-3 d-none" role="alert"></div>
                    </div>
                </div>
            </div>

            {{-- TABLE: Connected stores --}}
            <div class="col-12 col-lg-7">
                @if (!empty($stores[0]))
                    <div class="card">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h5 class="mb-0">Connected Stores</h5>
                            <div id="syncNowSpinner" class="d-none spinner-border spinner-border-sm" role="status"
                                aria-hidden="true"></div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0" id="storesTable">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Shop</th>
                                            <th>API Ver</th>
                                            <th>Enabled</th>
                                            <th>Last Sync</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($stores as $store)
                                            <tr data-id="{{ $store->id }}">
                                                <td class="fw-medium">{{ $store->shop }}</td>
                                                <td>{{ $store->api_version }}</td>
                                                <td>
                                                    <span
                                                        class="rounded p-1 px-2 {{ $store->enabled ? 'bg-success' : 'bg-secondary' }} status-badge">
                                                        {{ $store->enabled ? 'Enabled' : 'Disabled' }}
                                                    </span>
                                                </td>
                                                <td class="last-sync">
                                                    {{ optional($store->last_orders_sync_at)->diffForHumans() ?? '—' }}
                                                </td>
                                                <td class="text-end">
                                                    <button class="btn btn-sm btn-outline-primary btn-fullsync">Full
                                                        Sync</button>
                                                    <a href="{{ route('seller.shopify.orders') }}"
                                                        class="btn btn-sm btn-outline-secondary">Orders</a>
                                                    <a href="{{ route('seller.shopify.products') }}"
                                                        class="btn btn-sm btn-outline-secondary">Products</a>
                                                    <button
                                                        class="btn btn-sm btn-outline-warning btn-toggle">{{ $store->enabled ? 'Disable' : 'Enable' }}</button>
                                                    <button class="btn btn-sm btn-outline-danger btn-delete">Delete</button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted py-4">No stores connected
                                                    yet.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>


                    </div>
                @else
                    <div class="row gutters-5">
                        <div class="col-12">
                            <div class="card">

                                <div class="card-header">
                                    <h5 class="mb-0 h5">{{ translate('How to Connect Shopify Store') }}</h5>
                                </div>
                                <div class="card-body">
                                    <div class="container">
                                        <video width="100%" height="auto" controls>
                                            <source src="{{ asset('public/assets/Dirise-Shopify.mp4') }}" type="video/mp4">
                                            Your browser does not support the video tag.
                                        </video>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>

    {{-- Toast container --}}
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1080">
        <div id="toast" class="toast align-items-center text-white bg-success border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body" id="toastMsg">Saved.</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>

    {{-- Inline JS (vanilla) --}}
    <script>
        (function() {
            const form = document.getElementById('connectForm');
            const saveBtn = document.getElementById('saveBtn');
            const saveSpinner = document.getElementById('saveSpinner');
            const saveAlert = document.getElementById('saveAlert');
            const table = document.getElementById('storesTable');
            const syncNowSpinner = document.getElementById('syncNowSpinner');
            const toastEl = document.getElementById('toast');
            const toastMsg = document.getElementById('toastMsg');
            const CSRF = '{{ csrf_token() }}';

            function showToast(msg, ok = true) {
                toastMsg.textContent = msg;
                toastEl.classList.toggle('bg-success', ok);
                toastEl.classList.toggle('bg-danger', !ok);
                const t = new bootstrap.Toast(toastEl);
                t.show();
            }

            function btnLoading(btn, loading = true) {
                if (!btn) return;
                btn.disabled = loading;
                loading ? btn.classList.add('disabled') : btn.classList.remove('disabled');
            }

            function showAlert(el, msg, type = 'success') {
                el.className = `alert alert-${type} mt-3`;
                el.textContent = msg;
                el.classList.remove('d-none');
                setTimeout(() => el.classList.add('d-none'), 5000);
            }

            // Create/Update store via AJAX
            form?.addEventListener('submit', async (e) => {
                e.preventDefault();
                btnLoading(saveBtn, true);
                saveSpinner.classList.remove('d-none');
                saveAlert.classList.add('d-none');

                const formData = new FormData(form);
                try {
                    const res = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': CSRF,
                            'Accept': 'application/json'
                        },
                        body: formData
                    });
                    const data = await res.json();
                    if (!res.ok || data.status !== 'ok') {
                        throw new Error((data.message || 'Could not save store'));
                    }
                    AIZ.plugins.notify('success', 'Store saved.');
                    // Optimistically add/refresh row (simple reload ensures consistency)
                    window.location.reload();
                } catch (err) {
                    showAlert(saveAlert, err.message, 'danger');
                    AIZ.plugins.notify('danger', err.message);
                } finally {
                    btnLoading(saveBtn, false);
                    saveSpinner.classList.add('d-none');
                }
            });

            // Delegate actions: full sync / toggle / delete
            table?.addEventListener('click', async (e) => {
                const btn = e.target.closest('button');
                if (!btn) return;
                const tr = e.target.closest('tr');
                const id = tr?.dataset?.id;
                if (!id) return;

                // Full Sync
                if (btn.classList.contains('btn-fullsync')) {
                    btnLoading(btn, true);
                    syncNowSpinner.classList.remove('d-none');
                    try {
                        const res = await fetch(`{{ url('/seller/shopify') }}/${id}/full-sync`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': CSRF,
                                'Accept': 'application/json'
                            }
                        });
                        const data = await res.json();
                        if (!res.ok) throw new Error(data.message || 'Sync failed');
                       AIZ.plugins.notify('success', 'Sync started. Products + Orders updating…');
                        // Refresh Last Sync after a few seconds (polling would be ideal)
                        setTimeout(() => window.location.reload(), 1500);
                    } catch (err) {
                        AIZ.plugins.notify('danger', err.message);
                    } finally {
                        btnLoading(btn, false);
                        syncNowSpinner.classList.add('d-none');
                    }
                }

                // Toggle Enabled
                if (btn.classList.contains('btn-toggle')) {
                    btnLoading(btn, true);
                    try {
                        const res = await fetch(`{{ url('/seller/shopify') }}/${id}/toggle`, {
                            method: 'PATCH',
                            headers: {
                                'X-CSRF-TOKEN': CSRF,
                                'Accept': 'application/json'
                            }
                        });
                        const data = await res.json();
                        if (!res.ok) throw new Error(data.message || 'Toggle failed');
                        // Update badge + button text inline
                        const badge = tr.querySelector('.status-badge');
                        if (data.enabled) {
                            badge.textContent = 'Enabled';
                            badge.classList.remove('bg-secondary');
                            badge.classList.add('bg-success');
                            btn.textContent = 'Disable';
                        } else {
                            badge.textContent = 'Disabled';
                            badge.classList.remove('bg-success');
                            badge.classList.add('bg-secondary');
                            btn.textContent = 'Enable';
                        }
                        AIZ.plugins.notify('success', 'Store updated.');
                    } catch (err) {
                        AIZ.plugins.notify('danger', err.message);
                    } finally {
                        btnLoading(btn, false);
                    }
                }

                // Delete
                if (btn.classList.contains('btn-delete')) {
                    if (!confirm('Delete this store and its local data?')) return;
                    btnLoading(btn, true);
                    try {
                        const res = await fetch(`{{ url('/seller/shopify') }}/${id}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': CSRF,
                                'Accept': 'application/json'
                            }
                        });
                        const data = await res.json();
                        if (!res.ok) throw new Error(data.message || 'Delete failed');
                        tr.classList.add('table-danger');
                        tr.style.opacity = .5;
                        setTimeout(() => tr.remove(), 250);
                        sAIZ.plugins.notify('success', 'Store deleted.');
                    } catch (err) {
                        AIZ.plugins.notify('danger', err.message);
                    } finally {
                        btnLoading(btn, false);
                    }
                }
            });

        })();
    </script>
@endsection
