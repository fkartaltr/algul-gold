<footer class="site-footer">
    <div class="container site-footer__top">
        <div class="footer-brand">
            @include('partials.brand-icon')
            <span>ALGÜL KUYUMCULUK</span>
        </div>
        <nav class="footer-links" aria-label="Yasal bağlantılar">
            <a href="#">KVKK Aydınlatma Metni</a>
            <a href="#">Çerez Politikası</a>
            <a href="#">Gizlilik Politikası</a>
            <a href="#">Sorumluluk Reddi</a>
        </nav>
    </div>
    <div class="container site-footer__note">
        <p>
            Bu sitede yer alan fiyat ve kur bilgileri bilgilendirme amaçlıdır; kesin işlem değerleri mağazalarımızdaki anlık
            gösterim ve kasa uygulamalarına tabidir. Yatırım kararlarınızı yalnızca bu bilgilere dayanarak vermeyiniz.
            Detaylı bilgi için <a href="{{ route('contact') }}">iletişim</a> sayfamızı kullanabilirsiniz.
        </p>
    </div>
</footer>
