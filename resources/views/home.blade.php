@extends('layouts.algul')

@section('title', 'Algül Kuyumculuk - Sarrafiye Fiyat Listesi')

@section('body')
<div class="page-shell">
    <header class="site-header">
        <a href="{{ route('home') }}" class="brand-wrap">
            <img src="{{ asset('assets/gul-amblem.png') }}" alt="Algül gül amblem" class="brand-emblem">
            <span class="brand">ALGÜL KUYUMCULUK</span>
        </a>
        <nav class="top-nav">
            <a href="#sube" class="text-link">İletişim</a>
            <button
                type="button"
                class="text-link btn-reset"
                id="openAdminPanelBtn"
                aria-haspopup="dialog"
                aria-controls="adminPanelEmbed"
                data-admin-login-url="{{ route('admin.login') }}"
            >
                Yönetici Paneli
            </button>
        </nav>
    </header>

    <main>
        <section class="hero-section" aria-label="Ana vitrin">
            <div class="hero-main">
                <div class="hero-main-text">
                    <div class="hero-copy">
                        <h1>Mersinin güvenilir adresi</h1>
                        <p>Doğru fiyat, doğru adres</p>
                    </div>

                    <div class="hero-toolbar" role="tablist" aria-label="Sayfa kısayolları">
                        <button
                            id="openLivePricesBtn"
                            type="button"
                            class="hero-tab-btn hero-tab-btn-active"
                            role="tab"
                            aria-selected="true"
                        >
                            Canlı Fiyat
                        </button>
                        <button id="adreslerBtn" type="button" class="hero-tab-btn" role="tab" aria-selected="false">
                            Adresler
                        </button>
                    </div>
                </div>

                <div class="hero-image-wrap">
                    <img src="{{ asset('assets/hero-gold.png') }}" alt="Algül Gold ürün görseli" class="hero-image">
                </div>
            </div>

            <aside class="price-card" id="canli-fiyatlar">
                <div class="price-card-header">
                    <h2>Canlı Fiyatlar</h2>
                    <span id="lastUpdate">Son güncelleme: {{ now()->format('H:i:s') }}</span>
                </div>
                <div class="price-head">
                    <span>Ürün</span>
                    <span>Alış</span>
                    <span>Satış</span>
                </div>
                <div class="price-scroll" id="priceScrollContainer">
                    <table class="price-table">
                        <tbody id="priceTableBody">
                            @foreach ($products as $product)
                                <tr data-product-id="{{ $product->id }}">
                                    <td>{{ $product->name }}</td>
                                    <td class="js-buy">{{ number_format((float) $product->buy_price, 2, ',', '.') }}</td>
                                    <td class="js-sell">{{ number_format((float) $product->sell_price, 2, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </aside>
        </section>

        <section class="currency-section">
            <h3>Döviz Kurları</h3>
            <div class="ticker-wrap" aria-label="Canli doviz ticker">
                <div class="ticker-track" id="tickerTrack"></div>
            </div>
        </section>

        <section class="about-section" id="hakkimizda">
            <div class="about-content">
                <div class="about-text">
                    <h2>HAKKIMIZDA</h2>
                    <p>
                        "1998 yılında temelleri atılan ALGÜL Kuyumculuk, özgün tasarımları, seçkin modelleri ve güler yüzlü hizmet anlayışıyla sektördeki yerini her geçen gün sağlamlaştırmaktadır. Kurulduğumuz ilk günden itibaren müşteri memnuniyeti odaklı çalışma prensibimiz ve kurumsal değerlerimizle, mücevherat sektöründe güvenin adresi olmayı sürdürüyoruz.
                    </p>
                    <p>
                        Mağazacılık anlayışımızdaki farkı dijital dünyaya da taşıyarak, teknolojiyi ve çağın dinamiklerini yakından takip ediyoruz. Değerli müşterilerimize her an, her yerden ulaşabilmek amacıyla hayata geçirdiğimiz www.algulgold.com platformu ile alışveriş deneyimini kolaylaştırıyor ve fiyat politikamızı bir adım daha şeffaf hale getiriyoruz.
                    </p>
                    <p>
                        Yenilikçi hizmet anlayışımızla; altın, gümüş, inci ve pırlanta seçimlerinizde size rehberlik etmekten, en özel anlarınızdaki mutluluğunuza ortak olmaktan gurur duyuyoruz. "
                    </p>
                </div>
                <div class="about-image-wrap">
                    <img src="{{ asset('assets/hakkimizda-gorsel.png') }}" alt="Algül Gold birikim görseli" class="about-image">
                </div>
            </div>
        </section>

        <section class="contact-section" id="sube">
            <div class="contact-head">
                <h2>İletişim</h2>
                <p>Bize her zaman ulaşabilirsiniz.</p>
            </div>
            <div class="contact-grid">
                <div class="contact-form-card">
                    <h3>İletişim Formu</h3>
                    @if (session('status'))
                        <p id="contactFormHint" class="contact-form-hint">{{ session('status') }}</p>
                    @elseif ($errors->any())
                        <p id="contactFormHint" class="contact-form-hint">{{ $errors->first() }}</p>
                    @else
                        <p id="contactFormHint" class="contact-form-hint" hidden></p>
                    @endif
                    <form id="contactForm" class="contact-form" method="post" action="{{ route('contact.store') }}">
                        @csrf
                        <input type="text" name="first_name" placeholder="Adınız" value="{{ old('first_name') }}" required autocomplete="given-name">
                        <input type="text" name="last_name" placeholder="Soyadınız" value="{{ old('last_name') }}" required autocomplete="family-name">
                        <input type="email" name="email" placeholder="E-posta" value="{{ old('email') }}" required autocomplete="email">
                        <textarea name="message" rows="6" placeholder="Mesajınız" required>{{ old('message') }}</textarea>
                        <button type="submit" class="btn btn-primary contact-submit">Gönder</button>
                    </form>
                </div>
                <div class="contact-info-card">
                    <h3>Şubelerimiz</h3>
                    <div class="branch-list" aria-label="Algül Kuyumculuk şubeleri">
                        @foreach ($branches as $branch)
                            @include('partials.algul-branch', ['branch' => $branch])
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    </main>

    <section class="footer-features" aria-label="Algül hizmet özeti">
        <div class="footer-features__grid">
            <article class="footer-feature">
                <div class="footer-feature__icon-wrap">
                    <img
                        class="footer-feature__icon"
                        src="{{ asset('assets/feature-quality.png') }}"
                        alt="Sertifika ve kalite"
                        width="88"
                        height="72"
                        loading="lazy"
                        decoding="async"
                    >
                </div>
                <h3 class="footer-feature__title">Üst Düzey Kalite</h3>
                <p class="footer-feature__text">Tüm Algül şubelerinde ürünlerimiz uluslararası standartlarda sertifikalıdır.</p>
            </article>
            <article class="footer-feature">
                <div class="footer-feature__icon-wrap">
                    <img
                        class="footer-feature__icon"
                        src="{{ asset('assets/feature-prices.png') }}"
                        alt="Anlık fiyat ve piyasa"
                        width="88"
                        height="72"
                        loading="lazy"
                        decoding="async"
                    >
                </div>
                <h3 class="footer-feature__title">Anlık Fiyatlar</h3>
                <p class="footer-feature__text">Algul Gold'un kullanıcılarına sunduğu Canlı Piyasa Paneli sayesinde tek bir ekrandan piyasalardaki tüm gelişmeleri takip edebilirsiniz.</p>
            </article>
            <article class="footer-feature">
                <div class="footer-feature__icon-wrap">
                    <img
                        class="footer-feature__icon"
                        src="{{ asset('assets/feature-contact.png') }}"
                        alt="İletişim ve mesaj"
                        width="88"
                        height="72"
                        loading="lazy"
                        decoding="async"
                    >
                </div>
                <h3 class="footer-feature__title">Kolay İletişim</h3>
                <p class="footer-feature__text">Aramak isterseniz mesai saatleri sizler için boyunca müsaitiz. Mesai saatleri dışında ise İletişim formundan sorularınızı iletebilirsiniz.</p>
            </article>
        </div>
    </section>

    <footer class="site-footer">
        <div class="footer-left">
            <img src="{{ asset('assets/footer-logo.png') }}" alt="Algül Gold logo" class="footer-logo">
            <div class="footer-brand-links">
                <strong>ALGÜL KUYUMCULUK</strong>
                <div class="footer-legal-links">
                    <button type="button" class="legal-disclaimer-link" id="openKvkkBtn">KVKK Aydınlatma Metni</button>
                    <button type="button" class="legal-disclaimer-link" id="openCookiePolicyBtn">Çerez Politikası</button>
                    <button type="button" class="legal-disclaimer-link" id="openPrivacyPolicyBtn">Gizlilik Politikası</button>
                    <button type="button" class="legal-disclaimer-link" id="openLiabilityDisclaimerBtn">Sorumluluk Reddi</button>
                </div>
            </div>
        </div>
    </footer>

    <p class="legal-disclaimer" role="note">
        Burada yer alan haberler ve altın fiyatları bilgi amaçlıdır. Yayınlanan bilgiler yatırım danışmanlığı kapsamında değildir. Yasal uyarı metninin tamamı için
        <button type="button" class="legal-disclaimer-link" id="openLegalDisclaimerBtn">buraya</button>
        tıklayın.
    </p>
</div>

<div class="admin-embed-backdrop" id="adminPanelEmbed" aria-hidden="true">
    <div class="admin-embed-window" role="dialog" aria-modal="true" aria-labelledby="adminEmbedTitle">
        <div class="admin-embed-toolbar">
            <strong id="adminEmbedTitle">Yönetim paneli</strong>
            <button type="button" class="admin-embed-close" id="closeAdminPanelBtn" aria-label="Pencereyi kapat">
                Kapat
            </button>
        </div>
        <iframe id="adminPanelFrame" class="admin-embed-frame" title="Yönetim paneli" src="about:blank"></iframe>
    </div>
</div>

<div class="fullscreen-price-backdrop" id="livePriceModal" aria-hidden="true">
    <section class="fullscreen-price-panel" role="dialog" aria-modal="true" aria-labelledby="livePriceTitle">
        <div class="price-card-header">
            <h2 id="livePriceTitle">Canlı Fiyatlar</h2>
            <div class="fullscreen-header-actions">
                <span id="lastUpdateFullscreen">Son güncelleme: {{ now()->format('H:i:s') }}</span>
                <button id="closeLivePricesBtn" type="button" class="btn btn-secondary">Kapat</button>
            </div>
        </div>
        <div class="price-head">
            <span>Ürün</span>
            <span>Alış</span>
            <span>Satış</span>
        </div>
        <div class="price-scroll fullscreen-price-scroll">
            <table class="price-table">
                <tbody id="priceTableBodyFullscreen">
                    @foreach ($products as $product)
                        <tr data-product-id="{{ $product->id }}">
                            <td>{{ $product->name }}</td>
                            <td class="js-buy">{{ number_format((float) $product->buy_price, 2, ',', '.') }}</td>
                            <td class="js-sell">{{ number_format((float) $product->sell_price, 2, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>

<div class="modal-backdrop" id="legalDisclaimerModal" aria-hidden="true">
    <div class="legal-disclaimer-modal" role="dialog" aria-modal="true" aria-labelledby="legalDisclaimerTitle">
        <h2 id="legalDisclaimerTitle">YASAL UYARI</h2>
        <div class="legal-disclaimer-body">
            <p>
                Burada yer alan haberler, döviz kurları, altın fiyatları ve piyasa analizleri yalnızca genel bilgilendirme amaçlıdır. Yayınlanan bu bilgiler yatırım danışmanlığı kapsamında teşkil etmez. Bu nedenle, sadece burada yer alan bilgilere dayanarak yatırım kararı verilmesi, beklentilerinize ve risk-getiri tercihlerinize uygun sonuçlar doğurmayabilir.
            </p>
            <p>
                Bu platformda yer alan ve Algül Gold tarafından derlenmiş olan her türlü veri, grafik, tahmin, tavsiye ve görüşler; önceden haber verilmeksizin değiştirilebilir veya güncellenebilir. Sitede paylaşılan her türlü istatistiki değer, yorum ve değerlendirme yatırımcıyı bilgilendirmeye yönelik olup; hiçbir şekilde herhangi bir kıymetli madenin, mücevherin veya dövizin alım-satım teklifi, yatırım tavsiyesi ya da taahhüdü olarak yorumlanamaz.
            </p>
            <p>
                Gerek platform üzerindeki, gerekse kullanılan dış kaynaklardaki olası hata ve eksikliklerden; burada yer alan bilgilerin kullanımı sonucunda oluşabilecek doğrudan veya dolaylı maddi zararlardan, kâr mahrumiyetinden, manevi zararlardan ve üçüncü şahısların uğrayabileceği her türlü kayıptan Algül Gold hiçbir şekilde sorumlu tutulamaz.
            </p>
        </div>
        <div class="legal-disclaimer-actions">
            <button type="button" id="closeLegalDisclaimerBtn" class="btn btn-secondary">Kapat</button>
        </div>
    </div>
</div>

<div class="modal-backdrop" id="kvkkModal" aria-hidden="true">
    <div class="legal-disclaimer-modal" role="dialog" aria-modal="true" aria-labelledby="kvkkTitle">
        <h2 id="kvkkTitle">KİŞİSEL VERİLERİN KORUNMASI AYDINLATMA METNİ</h2>
        <div class="legal-disclaimer-body">
            <p>Bu aydınlatma metni, 6698 sayılı Kişisel Verilerin Korunması Kanunu (“KVKK”) kapsamında, veri sorumlusu sıfatıyla Algül Kuyumculuk tarafından hazırlanmıştır.</p>
            <p><strong>1. İşlenen Kişisel Veriler</strong><br>Web sitemizi ziyaret etmeniz veya iletişim formunu kullanmanız halinde aşağıdaki verileriniz işlenebilir:<br>- Ad, soyad<br>- E-posta adresi<br>- Telefon numarası (varsa)<br>- Mesaj içeriği<br>- IP adresi ve kullanıcı işlem bilgileri (çerezler aracılığıyla)</p>
            <p><strong>2. Kişisel Verilerin İşlenme Amaçları</strong><br>Toplanan verileriniz şu amaçlarla işlenmektedir:<br>- İletişim taleplerinin yanıtlanması<br>- Kullanıcı deneyiminin geliştirilmesi<br>- Site performansının analiz edilmesi<br>- Yasal yükümlülüklerin yerine getirilmesi</p>
            <p><strong>3. Hukuki Sebep</strong><br>Kişisel verileriniz, KVKK’nın 5. maddesi kapsamında:<br>- Açık rızanızın bulunması<br>- Bir sözleşmenin kurulması veya ifasıyla doğrudan ilgili olması<br>- Veri sorumlusunun meşru menfaatleri<br>hukuki sebeplerine dayanarak işlenmektedir.</p>
            <p><strong>4. Verilerin Aktarılması</strong><br>Kişisel verileriniz, gerekli olması halinde:<br>- Yetkili kamu kurum ve kuruluşlarına<br>- Hizmet alınan altyapı sağlayıcılarına (hosting, analiz araçları vb.)<br>aktarılabilir.</p>
            <p><strong>5. Haklarınız</strong><br>KVKK’nın 11. maddesi kapsamında;<br>- Verilerinizin işlenip işlenmediğini öğrenme<br>- İşlenmişse bilgi talep etme<br>- Düzeltilmesini veya silinmesini isteme<br>haklarına sahipsiniz.</p>
            <p><strong>6. İletişim</strong><br>Haklarınızı kullanmak için bizimle şu adresten iletişime geçebilirsiniz:<br>fkartal.tr@gmail.com</p>
            <p>Bu metin gerektiğinde güncellenebilir.</p>
        </div>
        <div class="legal-disclaimer-actions">
            <button type="button" id="closeKvkkBtn" class="btn btn-secondary">Kapat</button>
        </div>
    </div>
</div>

<div class="modal-backdrop" id="cookiePolicyModal" aria-hidden="true">
    <div class="legal-disclaimer-modal" role="dialog" aria-modal="true" aria-labelledby="cookiePolicyTitle">
        <h2 id="cookiePolicyTitle">ÇEREZ POLİTİKASI</h2>
        <div class="legal-disclaimer-body">
            <p>Bu web sitesi, kullanıcı deneyimini geliştirmek amacıyla çerezler kullanmaktadır.</p>
            <p><strong>1. Çerez Nedir?</strong><br>Çerezler, ziyaret ettiğiniz web siteleri tarafından tarayıcınıza kaydedilen küçük veri dosyalarıdır.</p>
            <p><strong>2. Kullanılan Çerez Türleri</strong><br>- Zorunlu Çerezler: Sitenin düzgün çalışması için gereklidir<br>- Analitik Çerezler: Site trafiğini analiz etmek için kullanılır (örneğin Google Analytics)<br>- Fonksiyonel Çerezler: Kullanıcı tercihlerini hatırlar</p>
            <p><strong>3. Çerezlerin Kullanım Amacı</strong><br>- Site performansını artırmak<br>- Kullanıcı deneyimini iyileştirmek<br>- Ziyaretçi istatistiklerini analiz etmek</p>
            <p><strong>4. Çerezlerin Yönetimi</strong><br>Tarayıcı ayarlarınızdan çerezleri silebilir veya engelleyebilirsiniz.</p>
            <p><strong>5. Değişiklikler</strong><br>Bu politika gerektiğinde güncellenebilir.</p>
        </div>
        <div class="legal-disclaimer-actions">
            <button type="button" id="closeCookiePolicyBtn" class="btn btn-secondary">Kapat</button>
        </div>
    </div>
</div>

<div class="modal-backdrop" id="privacyPolicyModal" aria-hidden="true">
    <div class="legal-disclaimer-modal" role="dialog" aria-modal="true" aria-labelledby="privacyPolicyTitle">
        <h2 id="privacyPolicyTitle">GİZLİLİK POLİTİKASI</h2>
        <div class="legal-disclaimer-body">
            <p>Algül Kuyumculuk, kullanıcı gizliliğine önem verir.</p>
            <p><strong>Toplanan Bilgiler:</strong><br>- İletişim formu aracılığıyla paylaşılan bilgiler<br>- Çerezler ve analiz araçlarıyla elde edilen veriler</p>
            <p><strong>Bilgilerin Kullanımı:</strong><br>- Kullanıcı taleplerini yanıtlamak<br>- Hizmet kalitesini artırmak</p>
            <p><strong>Bilgi Güvenliği:</strong><br>Verilerinizin güvenliği için gerekli teknik ve idari önlemler alınmaktadır.</p>
            <p><strong>Üçüncü Taraflar:</strong><br>Verileriniz yalnızca gerekli durumlarda hizmet sağlayıcılarla paylaşılır.</p>
            <p><strong>İletişim:</strong><br>Her türlü soru için: fkartal.tr@gmail.com</p>
        </div>
        <div class="legal-disclaimer-actions">
            <button type="button" id="closePrivacyPolicyBtn" class="btn btn-secondary">Kapat</button>
        </div>
    </div>
</div>

<div class="modal-backdrop" id="liabilityDisclaimerModal" aria-hidden="true">
    <div class="legal-disclaimer-modal" role="dialog" aria-modal="true" aria-labelledby="liabilityDisclaimerTitle">
        <h2 id="liabilityDisclaimerTitle">SORUMLULUK REDDİ BEYANI</h2>
        <div class="legal-disclaimer-body">
            <p>Bu web sitesinde yer alan altın ve döviz fiyatları bilgilendirme amaçlıdır.</p>
            <p>Veriler üçüncü taraf kaynaklardan sağlanmakta olup anlık gecikmeler veya hatalar içerebilir. Bu nedenle, sitede yer alan bilgilere dayanarak yapılan işlemlerden doğabilecek zararlardan site sahibi sorumlu değildir.</p>
            <p>Kullanıcılar, yatırım kararlarını kendi değerlendirmeleri doğrultusunda vermelidir.</p>
        </div>
        <div class="legal-disclaimer-actions">
            <button type="button" id="closeLiabilityDisclaimerBtn" class="btn btn-secondary">Kapat</button>
        </div>
    </div>
</div>

<div id="cookieBanner" class="cookie-banner" role="dialog" aria-live="polite" aria-label="Çerez onayı">
    <p>Bu web sitesinde deneyiminizi geliştirmek için çerezler kullanılmaktadır. Detaylı bilgi için <button type="button" class="legal-disclaimer-link cookie-policy-link" id="openCookiePolicyFromBannerBtn">Çerez Politikamızı</button> inceleyebilirsiniz. "Kabul Et" butonuna tıklayarak çerez kullanımını onaylamış olursunuz.</p>
    <button type="button" class="btn btn-primary cookie-accept-btn" id="acceptCookiesBtn">Kabul Et</button>
</div>
@endsection
