<section class="ticker-wrap" aria-label="Döviz kurları">
    <p class="ticker-label">DÖVİZ KURLARI</p>
    <div class="ticker" id="js-ticker" data-ticker>
        <div class="ticker__inner">
            @foreach ($rates as $rate)
                <span class="ticker__item">
                    <strong>{{ $rate->code }}</strong>
                    <span>Alış: {{ number_format((float) $rate->buy, 2, ',', '.') }}</span>
                    <span>Satış: {{ number_format((float) $rate->sell, 2, ',', '.') }}</span>
                </span>
            @endforeach
        </div>
    </div>
</section>
