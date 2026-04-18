@extends('layouts.app')

@php
    use App\Support\TrDecimal;
@endphp

@section('title', 'Yönetim — ALGÜL KUYUMCULUK')

@section('content')
    <section class="page-bg">
        <div class="container section-pad">
            <div class="admin-head">
                <p class="admin-head__subtitle">Fiyat kaynakları otomatik güncellenir. Gösterilen ürün fiyatı: <strong>gram altın veya gram gümüş bazı</strong> (alış/satış) × <strong>milyem oranı</strong> (milyem &gt; 10 ise binde kabul edilir). Zamanlayıcı: <code>composer run schedule-work</code> veya dakikada bir <code>php artisan schedule:run</code>.</p>
                <p class="admin-head__meta">
                    @if ($lastMarketSync)
                        Son başarılı otomatik çekim: {{ $lastMarketSync->timezone(config('app.timezone'))->format('d.m.Y H:i:s') }}
                    @else
                        Otomatik çekim henüz kaydedilmedi — zamanlayıcıyı başlatın.
                    @endif
                </p>
            </div>

            @if (session('status'))
                <p class="alert alert--success">{{ session('status') }}</p>
            @endif

            <div class="admin-tab-buttons" role="tablist">
                <button type="button" class="admin-tab-btn active" id="tabBtnPricing" role="tab" aria-selected="true" aria-controls="tabPanelPricing" data-tab="pricing">Fiyat yönetimi</button>
                <button type="button" class="admin-tab-btn" id="tabBtnMessages" role="tab" aria-selected="false" aria-controls="tabPanelMessages" data-tab="messages">Mesajlar</button>
            </div>

            <div id="tabPanelPricing" class="admin-tab-panel" role="tabpanel" aria-labelledby="tabBtnPricing">
                <div class="base-price-snapshot" id="basePriceSnapshot">
                    <div><strong>Gram Altın Baz</strong>: Alış {{ TrDecimal::tr((float) $marketBase->gold_buy, 2) }} / Satış {{ TrDecimal::tr((float) $marketBase->gold_sell, 2) }}</div>
                    <div style="margin-top:6px;"><strong>Gram Gümüş Baz</strong>: Alış {{ TrDecimal::tr((float) $marketBase->silver_buy, 2) }} / Satış {{ TrDecimal::tr((float) $marketBase->silver_sell, 2) }}</div>
                </div>

                <div class="admin-pricing-twin">
                    <form method="post" action="{{ route('admin.products.millem') }}" class="admin-millem-form admin-pricing-twin__col" id="adminMillemForm">
                        @csrf
                        <div class="card editor-panel">
                            <h2 class="card__title">Milyem — yayımlanan fiyat</h2>
                            <p class="admin-panel-hint admin-panel-hint--compact">Milyem en fazla <strong>4 ondalık</strong> (virgülden sonra). Gram baz × milyem; kayıt <strong>siteye</strong> yansır.</p>
                            <div class="millem-editor-container millem-editor-container--twin">
                                <table class="millem-editor-table millem-editor-table--twin millem-editor-table--milyem">
                                    <thead>
                                        <tr>
                                            <th>Ürün</th>
                                            <th>Alış mil.</th>
                                            <th>Yayın alış</th>
                                            <th>Satış mil.</th>
                                            <th>Yayın satış</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($products as $i => $product)
                                            <tr data-product-row="{{ $product->id }}" data-base="{{ $product->base }}">
                                                <td class="editor-product-name">{{ $product->name }}</td>
                                                <td>
                                                    <input type="hidden" name="items[{{ $i }}][id]" value="{{ $product->id }}">
                                                    <input class="millem-input millem-input--milyem js-millem" type="number" inputmode="decimal" step="0.0001" min="0" max="999999.9999" name="items[{{ $i }}][milyem_buy]" value="{{ TrDecimal::htmlFloat((float) $product->milyem_buy) }}" data-product-id="{{ $product->id }}" data-field="milyem_buy" required>
                                                </td>
                                                <td><span class="computed-cost-value computed-cost-value--4 js-preview-retail-buy" data-product-id="{{ $product->id }}">{{ TrDecimal::tr($previews[$product->id]['retail']['buy'], 4) }}</span></td>
                                                <td>
                                                    <input class="millem-input millem-input--milyem js-millem" type="number" inputmode="decimal" step="0.0001" min="0" max="999999.9999" name="items[{{ $i }}][milyem_sell]" value="{{ TrDecimal::htmlFloat((float) $product->milyem_sell) }}" data-product-id="{{ $product->id }}" data-field="milyem_sell" required>
                                                </td>
                                                <td><span class="computed-cost-value computed-cost-value--4 js-preview-retail-sell" data-product-id="{{ $product->id }}">{{ TrDecimal::tr($previews[$product->id]['retail']['sell'], 4) }}</span></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="admin-editor-actions admin-editor-actions--col">
                            <button type="submit" class="btn btn--primary btn--compact">Milyem ve fiyatları kaydet</button>
                        </div>
                    </form>

                    <form method="post" action="{{ route('admin.products.costs') }}" class="admin-cost-form admin-pricing-twin__col" id="adminCostForm">
                        @csrf
                        <div class="card editor-panel">
                            <h2 class="card__title">Maliyet (yalnızca panel)</h2>
                            <p class="admin-panel-hint admin-panel-hint--compact">Sadece size; <strong>siteye çıkmaz</strong>.</p>
                            <div class="millem-editor-container millem-editor-container--twin">
                                <table class="millem-editor-table millem-editor-table--twin">
                                    <thead>
                                        <tr>
                                            <th>Ürün</th>
                                            <th>Mal. alış</th>
                                            <th>Önz. alış</th>
                                            <th>Mal. satış</th>
                                            <th>Önz. satış</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($products as $j => $product)
                                            <tr data-cost-row="{{ $product->id }}" data-base="{{ $product->base }}">
                                                <td class="editor-product-name">{{ $product->name }}</td>
                                                <td>
                                                    <input type="hidden" name="items[{{ $j }}][id]" value="{{ $product->id }}">
                                                    <input class="millem-input js-cost" type="number" inputmode="decimal" step="0.0001" min="0" max="999999.9999" name="items[{{ $j }}][cost_buy]" value="{{ TrDecimal::htmlFloat((float) $product->cost_buy) }}" data-cost-product-id="{{ $product->id }}" data-field="cost_buy" required>
                                                </td>
                                                <td><span class="computed-cost-value js-preview-cost-buy" data-cost-product-id="{{ $product->id }}">{{ TrDecimal::tr($previews[$product->id]['cost']['buy'], 2) }}</span></td>
                                                <td>
                                                    <input class="millem-input js-cost" type="number" inputmode="decimal" step="0.0001" min="0" max="999999.9999" name="items[{{ $j }}][cost_sell]" value="{{ TrDecimal::htmlFloat((float) $product->cost_sell) }}" data-cost-product-id="{{ $product->id }}" data-field="cost_sell" required>
                                                </td>
                                                <td><span class="computed-cost-value js-preview-cost-sell" data-cost-product-id="{{ $product->id }}">{{ TrDecimal::tr($previews[$product->id]['cost']['sell'], 2) }}</span></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="admin-editor-actions admin-editor-actions--col">
                            <button type="submit" class="btn btn--sm btn--primary btn--compact">Maliyet kaydet</button>
                        </div>
                    </form>
                </div>

                @php
                    $auditActionLabels = [
                        'login' => 'Giriş',
                        'logout' => 'Çıkış',
                        'product_update' => 'Altın fiyatı güncellendi',
                        'rate_update' => 'Döviz kuru güncellendi',
                        'harem_sync' => 'Harem baz fiyat çekildi',
                        'altinkaynak_sync' => 'Altınkaynak kurları çekildi',
                        'millem_bulk_update' => 'Milyem kaydedildi',
                        'millem_reset_defaults' => 'Milyem varsayılana sıfırlandı',
                        'cost_bulk_update' => 'Maliyet kaydedildi',
                    ];
                @endphp

                <div class="card admin-audit-card">
                    <h2 class="card__title">Panel kayıtları</h2>
                    <p class="admin-audit-intro">Son 75 kayıt.</p>
                    <div class="admin-table-wrap">
                        <table class="admin-table admin-table--audit">
                            <thead>
                                <tr>
                                    <th>Tarih</th>
                                    <th>Kullanıcı</th>
                                    <th>İşlem</th>
                                    <th>Detay</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($auditLogs as $log)
                                    <tr>
                                        <td class="admin-audit-date">{{ $log->created_at->timezone('Europe/Istanbul')->format('d.m.Y H:i') }}</td>
                                        <td>{{ $log->user?->name ?? '—' }}</td>
                                        <td>{{ $auditActionLabels[$log->action] ?? $log->action }}</td>
                                        <td class="admin-audit-detail">
                                            @if ($log->action === 'login' || $log->action === 'logout')
                                                {{ $log->meta['email'] ?? '—' }}
                                            @elseif ($log->action === 'product_update')
                                                {{ $log->meta['product'] ?? '—' }}
                                                @if (isset($log->meta['buy_price'], $log->meta['sell_price']))
                                                    — Alış {{ $log->meta['buy_price'] }}, Satış {{ $log->meta['sell_price'] }}
                                                @endif
                                            @elseif ($log->action === 'rate_update')
                                                <strong>{{ $log->meta['code'] ?? '—' }}</strong>
                                                @if (isset($log->meta['buy'], $log->meta['sell']))
                                                    — Alış {{ $log->meta['buy'] }}, Satış {{ $log->meta['sell'] }}
                                                @endif
                                            @elseif (! empty($log->meta))
                                                <code class="admin-meta-json">{{ json_encode($log->meta, JSON_UNESCAPED_UNICODE) }}</code>
                                            @else
                                                —
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="admin-audit-empty">Henüz kayıt yok.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div id="tabPanelMessages" class="admin-tab-panel" role="tabpanel" aria-labelledby="tabBtnMessages" hidden>
                <div class="card">
                    <h2 class="card__title">İletişim mesajları</h2>
                    <p class="admin-panel-hint">İletişim formundan gelen kayıtlar burada tutulur; <strong>30 günden</strong> eski mesajlar otomatik silinir (<code>contact:prune-messages</code>, günlük zamanlayıcı).</p>
                    @if ($contactMessages->isEmpty())
                        <p class="ticket-empty">Henüz mesaj yok.</p>
                    @else
                        <div class="ticket-list">
                            @foreach ($contactMessages as $msg)
                                <article class="ticket-card">
                                    <div class="ticket-head">
                                        <span class="ticket-no">#{{ $msg->id }}</span>
                                        <span class="ticket-status">İletişim</span>
                                    </div>
                                    <p class="ticket-meta"><strong>Ad Soyad:</strong> {{ e($msg->first_name) }} {{ e($msg->last_name) }}</p>
                                    <p class="ticket-meta"><strong>E-posta:</strong> {{ e($msg->email) }}</p>
                                    <p class="ticket-meta"><strong>Tarih:</strong> {{ $msg->created_at->timezone(config('app.timezone'))->format('d.m.Y H:i') }}</p>
                                    <p class="ticket-text"><strong>Mesaj:</strong> {{ e($msg->message) }}</p>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <script>
        (function () {
            var bases = {
                goldBuy: {{ (float) $marketBase->gold_buy }},
                goldSell: {{ (float) $marketBase->gold_sell }},
                silverBuy: {{ (float) $marketBase->silver_buy }},
                silverSell: {{ (float) $marketBase->silver_sell }}
            };
            function ratio(v) {
                var x = Number(v);
                if (!isFinite(x) || x < 0) return 0;
                return x > 10 ? x / 1000 : x;
            }
            function trimTrDecimals(s) {
                if (!s || typeof s !== "string") return s;
                var idx = s.indexOf(",");
                if (idx === -1) return s;
                var head = s.slice(0, idx);
                var tail = s.slice(idx + 1).replace(/0+$/, "");
                return tail.length ? head + "," + tail : head;
            }
            function fmt4(n) {
                if (!isFinite(n)) return "0";
                var s = n.toLocaleString("tr-TR", { minimumFractionDigits: 0, maximumFractionDigits: 4 });
                return trimTrDecimals(s);
            }
            function fmt2(n) {
                if (!isFinite(n)) return "0";
                var s = n.toLocaleString("tr-TR", { minimumFractionDigits: 0, maximumFractionDigits: 2 });
                return trimTrDecimals(s);
            }

            var millemForm = document.getElementById("adminMillemForm");
            if (millemForm) {
                function millemInp(pid, field) {
                    return millemForm.querySelector('input[data-product-id="' + pid + '"][data-field="' + field + '"]');
                }
                function updateRetailPreview(pid) {
                    var tr = millemForm.querySelector('tr[data-product-row="' + pid + '"]');
                    if (!tr) return;
                    var base = tr.getAttribute("data-base");
                    var bBuy = base === "silver" ? bases.silverBuy : bases.goldBuy;
                    var bSell = base === "silver" ? bases.silverSell : bases.goldSell;
                    var mb = Number(millemInp(pid, "milyem_buy")?.value);
                    var ms = Number(millemInp(pid, "milyem_sell")?.value);
                    millemForm.querySelectorAll('.js-preview-retail-buy[data-product-id="' + pid + '"]').forEach(function (el) {
                        el.textContent = fmt4(bBuy * ratio(mb));
                    });
                    millemForm.querySelectorAll('.js-preview-retail-sell[data-product-id="' + pid + '"]').forEach(function (el) {
                        el.textContent = fmt4(bSell * ratio(ms));
                    });
                }
                millemForm.addEventListener("input", function (e) {
                    var t = e.target;
                    if (!t || !t.matches("input.js-millem")) return;
                    var pid = t.getAttribute("data-product-id");
                    if (pid) updateRetailPreview(pid);
                });
            }

            var costForm = document.getElementById("adminCostForm");
            if (costForm) {
                function costInp(pid, field) {
                    return costForm.querySelector('input[data-cost-product-id="' + pid + '"][data-field="' + field + '"]');
                }
                function updateCostPreview(pid) {
                    var tr = costForm.querySelector('tr[data-cost-row="' + pid + '"]');
                    if (!tr) return;
                    var base = tr.getAttribute("data-base");
                    var bBuy = base === "silver" ? bases.silverBuy : bases.goldBuy;
                    var bSell = base === "silver" ? bases.silverSell : bases.goldSell;
                    var cb = Number(costInp(pid, "cost_buy")?.value);
                    var cs = Number(costInp(pid, "cost_sell")?.value);
                    costForm.querySelectorAll('.js-preview-cost-buy[data-cost-product-id="' + pid + '"]').forEach(function (el) {
                        el.textContent = fmt2(bBuy * ratio(cb));
                    });
                    costForm.querySelectorAll('.js-preview-cost-sell[data-cost-product-id="' + pid + '"]').forEach(function (el) {
                        el.textContent = fmt2(bSell * ratio(cs));
                    });
                }
                costForm.addEventListener("input", function (e) {
                    var t = e.target;
                    if (!t || !t.matches("input.js-cost")) return;
                    var pid = t.getAttribute("data-cost-product-id");
                    if (pid) updateCostPreview(pid);
                });
            }

            var btnPricing = document.getElementById("tabBtnPricing");
            var btnMessages = document.getElementById("tabBtnMessages");
            var panelPricing = document.getElementById("tabPanelPricing");
            var panelMessages = document.getElementById("tabPanelMessages");
            function switchTab(tab) {
                var pricing = tab === "pricing";
                if (panelPricing) panelPricing.hidden = !pricing;
                if (panelMessages) panelMessages.hidden = pricing;
                if (btnPricing) {
                    btnPricing.classList.toggle("active", pricing);
                    btnPricing.setAttribute("aria-selected", pricing ? "true" : "false");
                }
                if (btnMessages) {
                    btnMessages.classList.toggle("active", !pricing);
                    btnMessages.setAttribute("aria-selected", pricing ? "false" : "true");
                }
            }
            btnPricing?.addEventListener("click", function () { switchTab("pricing"); });
            btnMessages?.addEventListener("click", function () { switchTab("messages"); });
        })();
    </script>
@endsection
