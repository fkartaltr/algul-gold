(() => {
  const priceTableBody = document.getElementById("priceTableBody");
  const priceTableBodyFullscreen = document.getElementById("priceTableBodyFullscreen");
  const lastUpdate = document.getElementById("lastUpdate");
  const lastUpdateFullscreen = document.getElementById("lastUpdateFullscreen");
  const tickerTrack = document.getElementById("tickerTrack");
  const openLivePricesBtn = document.getElementById("openLivePricesBtn");
  const closeLivePricesBtn = document.getElementById("closeLivePricesBtn");
  const livePriceModal = document.getElementById("livePriceModal");
  const adminPanelEmbed = document.getElementById("adminPanelEmbed");
  const openAdminPanelBtn = document.getElementById("openAdminPanelBtn");
  const closeAdminPanelBtn = document.getElementById("closeAdminPanelBtn");
  const adminPanelFrame = document.getElementById("adminPanelFrame");
  const adreslerBtn = document.getElementById("adreslerBtn");
  const subeSection = document.getElementById("sube");

  const legalDisclaimerModal = document.getElementById("legalDisclaimerModal");
  const openLegalDisclaimerBtn = document.getElementById("openLegalDisclaimerBtn");
  const closeLegalDisclaimerBtn = document.getElementById("closeLegalDisclaimerBtn");
  const kvkkModal = document.getElementById("kvkkModal");
  const cookiePolicyModal = document.getElementById("cookiePolicyModal");
  const privacyPolicyModal = document.getElementById("privacyPolicyModal");
  const liabilityDisclaimerModal = document.getElementById("liabilityDisclaimerModal");
  const openKvkkBtn = document.getElementById("openKvkkBtn");
  const openCookiePolicyBtn = document.getElementById("openCookiePolicyBtn");
  const openPrivacyPolicyBtn = document.getElementById("openPrivacyPolicyBtn");
  const openLiabilityDisclaimerBtn = document.getElementById("openLiabilityDisclaimerBtn");
  const closeKvkkBtn = document.getElementById("closeKvkkBtn");
  const closeCookiePolicyBtn = document.getElementById("closeCookiePolicyBtn");
  const closePrivacyPolicyBtn = document.getElementById("closePrivacyPolicyBtn");
  const closeLiabilityDisclaimerBtn = document.getElementById("closeLiabilityDisclaimerBtn");
  const cookieBanner = document.getElementById("cookieBanner");
  const acceptCookiesBtn = document.getElementById("acceptCookiesBtn");
  const openCookiePolicyFromBannerBtn = document.getElementById("openCookiePolicyFromBannerBtn");

  const COOKIE_CONSENT_STORAGE_KEY = "algul_cookie_consent_v1";
  const SELECTOR_PRICE_ROWS =
    "#priceTableBody tr[data-product-id], #priceTableBodyFullscreen tr[data-product-id]";

  function formatPrice(value) {
    return Number(value).toLocaleString("tr-TR", {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2,
    });
  }

  function parseTrNumber(value) {
    return Number(String(value).replace(/\./g, "").replace(",", ".").trim());
  }

  function setLastUpdateClock(text) {
    const t = text || "";
    if (lastUpdate) lastUpdate.textContent = t;
    if (lastUpdateFullscreen) lastUpdateFullscreen.textContent = t;
  }

  /** Sıra: kur.doviz.com/altinkaynak/{slug} ile backend AlgulAltinkaynakParser::PAIRS ile aynı */
  const TICKER_RATE_ORDER = [
    { pair: "USD", slug: "amerikan-dolari" },
    { pair: "EUR", slug: "euro" },
    { pair: "GBP", slug: "sterlin" },
    { pair: "CHF", slug: "isvicre-frangi" },
    { pair: "CAD", slug: "kanada-dolari" },
  ];

  async function refreshPricesFromApi() {
    if (!priceTableBody && !tickerTrack) return;
    try {
      const res = await fetch("/api/prices", {
        headers: { Accept: "application/json" },
      });
      if (!res.ok) return;
      const data = await res.json();
      if (data.updated_at) {
        setLastUpdateClock(`Son güncelleme: ${data.updated_at}`);
      }
      applyExchangeRatesFromApi(data);
      if (!priceTableBody) return;
      const byId = new Map((data.products || []).map((p) => [String(p.id), p]));
      document.querySelectorAll(SELECTOR_PRICE_ROWS).forEach((row) => {
        const id = row.getAttribute("data-product-id");
        const p = byId.get(String(id));
        if (!p) return;
        const cells = row.querySelectorAll("td");
        if (cells[1]) cells[1].textContent = p.buy;
        if (cells[2]) cells[2].textContent = p.sell;
      });
    } catch {
      // Keep last UI state on network or parse errors.
    }
  }

  let currencyPairs = [
    { pair: "USD", buy: 44.66, sell: 44.831 },
    { pair: "EUR", buy: 52.442, sell: 52.781 },
    { pair: "GBP", buy: 60.146, sell: 60.941 },
    { pair: "CHF", buy: 56.44, sell: 57.207 },
    { pair: "CAD", buy: 32.268, sell: 32.761 },
  ];

  function renderTicker() {
    if (!tickerTrack) return;
    const items = currencyPairs
      .map(
        (item) => `
      <div class="ticker-item">
        <strong>${item.pair}</strong>
        <span> Alış: ${formatPrice(item.buy)} </span>
        <span> Satış: ${formatPrice(item.sell)} </span>
      </div>
    `
      )
      .join("");
    tickerTrack.innerHTML = items + items;
  }

  /** Kurlar sunucuda Altınkaynak’tan çekilip DB’ye yazılıyor; ticker /api/prices ile güncellenir */
  function applyExchangeRatesFromApi(data) {
    if (!tickerTrack || !Array.isArray(data.rates)) return;
    const byCode = new Map(data.rates.map((r) => [r.code, r]));
    const next = [];
    for (const { pair } of TICKER_RATE_ORDER) {
      const r = byCode.get(pair);
      if (!r) return;
      const buy = parseTrNumber(r.buy);
      const sell = parseTrNumber(r.sell);
      if (!Number.isFinite(buy) || !Number.isFinite(sell)) return;
      next.push({ pair, buy, sell });
    }
    currencyPairs = next;
    renderTicker();
  }

  function syncBodyScrollLock() {
    const locked =
      Boolean(livePriceModal?.classList.contains("active")) ||
      Boolean(legalDisclaimerModal?.classList.contains("active")) ||
      Boolean(kvkkModal?.classList.contains("active")) ||
      Boolean(cookiePolicyModal?.classList.contains("active")) ||
      Boolean(privacyPolicyModal?.classList.contains("active")) ||
      Boolean(liabilityDisclaimerModal?.classList.contains("active")) ||
      Boolean(adminPanelEmbed?.classList.contains("active"));
    document.body.classList.toggle("no-scroll", locked);
  }

  function setHeroToolbarTab(mode) {
    const live = mode === "live";
    if (openLivePricesBtn) {
      openLivePricesBtn.classList.toggle("hero-tab-btn-active", live);
      openLivePricesBtn.setAttribute("aria-selected", live ? "true" : "false");
    }
    if (adreslerBtn) {
      adreslerBtn.classList.toggle("hero-tab-btn-active", !live);
      adreslerBtn.setAttribute("aria-selected", live ? "false" : "true");
    }
  }

  function openLivePrices() {
    setHeroToolbarTab("live");
    if (adminPanelEmbed?.classList.contains("active")) {
      adminPanelEmbed.classList.remove("active");
      adminPanelEmbed.setAttribute("aria-hidden", "true");
      if (adminPanelFrame) adminPanelFrame.src = "about:blank";
    }
    if (!livePriceModal) return;
    livePriceModal.classList.add("active");
    livePriceModal.setAttribute("aria-hidden", "false");
    syncBodyScrollLock();
  }

  function closeLivePrices() {
    if (!livePriceModal) return;
    livePriceModal.classList.remove("active");
    livePriceModal.setAttribute("aria-hidden", "true");
    syncBodyScrollLock();
  }

  function openAdminEmbed() {
    if (!adminPanelEmbed || !adminPanelFrame || !openAdminPanelBtn) return;
    if (livePriceModal?.classList.contains("active")) {
      livePriceModal.classList.remove("active");
      livePriceModal.setAttribute("aria-hidden", "true");
    }
    const loginUrl = openAdminPanelBtn.getAttribute("data-admin-login-url") || "/yonetici/giris";
    adminPanelFrame.src = loginUrl;
    adminPanelEmbed.classList.add("active");
    adminPanelEmbed.setAttribute("aria-hidden", "false");
    syncBodyScrollLock();
  }

  function closeAdminEmbed() {
    if (!adminPanelEmbed) return;
    adminPanelEmbed.classList.remove("active");
    adminPanelEmbed.setAttribute("aria-hidden", "true");
    if (adminPanelFrame) adminPanelFrame.src = "about:blank";
    syncBodyScrollLock();
  }

  function openLegalDisclaimer() {
    if (!legalDisclaimerModal) return;
    legalDisclaimerModal.classList.add("active");
    legalDisclaimerModal.setAttribute("aria-hidden", "false");
    syncBodyScrollLock();
  }

  function closeLegalDisclaimer() {
    if (!legalDisclaimerModal) return;
    legalDisclaimerModal.classList.remove("active");
    legalDisclaimerModal.setAttribute("aria-hidden", "true");
    syncBodyScrollLock();
  }

  function openSimpleModal(modalEl) {
    if (!modalEl) return;
    modalEl.classList.add("active");
    modalEl.setAttribute("aria-hidden", "false");
    syncBodyScrollLock();
  }

  function closeSimpleModal(modalEl) {
    if (!modalEl) return;
    modalEl.classList.remove("active");
    modalEl.setAttribute("aria-hidden", "true");
    syncBodyScrollLock();
  }

  if (openLivePricesBtn) openLivePricesBtn.addEventListener("click", openLivePrices);
  if (closeLivePricesBtn) closeLivePricesBtn.addEventListener("click", closeLivePrices);

  if (openAdminPanelBtn) openAdminPanelBtn.addEventListener("click", openAdminEmbed);
  if (closeAdminPanelBtn) closeAdminPanelBtn.addEventListener("click", closeAdminEmbed);
  if (adminPanelEmbed) {
    adminPanelEmbed.addEventListener("click", (e) => {
      if (e.target === adminPanelEmbed) closeAdminEmbed();
    });
  }

  if (adreslerBtn && subeSection) {
    adreslerBtn.addEventListener("click", () => {
      setHeroToolbarTab("adres");
      subeSection.scrollIntoView({ behavior: "smooth", block: "start" });
    });
  }

  if (legalDisclaimerModal) {
    legalDisclaimerModal.addEventListener("click", (event) => {
      if (event.target === legalDisclaimerModal) closeLegalDisclaimer();
    });
  }
  if (openLegalDisclaimerBtn) openLegalDisclaimerBtn.addEventListener("click", openLegalDisclaimer);
  if (closeLegalDisclaimerBtn)
    closeLegalDisclaimerBtn.addEventListener("click", closeLegalDisclaimer);

  if (openKvkkBtn) openKvkkBtn.addEventListener("click", () => openSimpleModal(kvkkModal));
  if (openCookiePolicyBtn)
    openCookiePolicyBtn.addEventListener("click", () => openSimpleModal(cookiePolicyModal));
  if (openPrivacyPolicyBtn)
    openPrivacyPolicyBtn.addEventListener("click", () => openSimpleModal(privacyPolicyModal));
  if (openLiabilityDisclaimerBtn)
    openLiabilityDisclaimerBtn.addEventListener("click", () =>
      openSimpleModal(liabilityDisclaimerModal)
    );
  if (closeKvkkBtn) closeKvkkBtn.addEventListener("click", () => closeSimpleModal(kvkkModal));
  if (closeCookiePolicyBtn)
    closeCookiePolicyBtn.addEventListener("click", () => closeSimpleModal(cookiePolicyModal));
  if (closePrivacyPolicyBtn)
    closePrivacyPolicyBtn.addEventListener("click", () => closeSimpleModal(privacyPolicyModal));
  if (closeLiabilityDisclaimerBtn)
    closeLiabilityDisclaimerBtn.addEventListener("click", () =>
      closeSimpleModal(liabilityDisclaimerModal)
    );
  if (openCookiePolicyFromBannerBtn) {
    openCookiePolicyFromBannerBtn.addEventListener("click", () => openSimpleModal(cookiePolicyModal));
  }
  if (acceptCookiesBtn && cookieBanner) {
    acceptCookiesBtn.addEventListener("click", () => {
      localStorage.setItem(COOKIE_CONSENT_STORAGE_KEY, "accepted");
      cookieBanner.classList.add("hidden");
    });
  }

  if (kvkkModal) {
    kvkkModal.addEventListener("click", (e) => {
      if (e.target === kvkkModal) closeSimpleModal(kvkkModal);
    });
  }
  if (cookiePolicyModal) {
    cookiePolicyModal.addEventListener("click", (e) => {
      if (e.target === cookiePolicyModal) closeSimpleModal(cookiePolicyModal);
    });
  }
  if (privacyPolicyModal) {
    privacyPolicyModal.addEventListener("click", (e) => {
      if (e.target === privacyPolicyModal) closeSimpleModal(privacyPolicyModal);
    });
  }
  if (liabilityDisclaimerModal) {
    liabilityDisclaimerModal.addEventListener("click", (e) => {
      if (e.target === liabilityDisclaimerModal) closeSimpleModal(liabilityDisclaimerModal);
    });
  }

  window.addEventListener("keydown", (event) => {
    if (event.key !== "Escape") return;
    if (legalDisclaimerModal?.classList.contains("active")) {
      closeLegalDisclaimer();
      return;
    }
    if (kvkkModal?.classList.contains("active")) {
      closeSimpleModal(kvkkModal);
      return;
    }
    if (cookiePolicyModal?.classList.contains("active")) {
      closeSimpleModal(cookiePolicyModal);
      return;
    }
    if (privacyPolicyModal?.classList.contains("active")) {
      closeSimpleModal(privacyPolicyModal);
      return;
    }
    if (liabilityDisclaimerModal?.classList.contains("active")) {
      closeSimpleModal(liabilityDisclaimerModal);
      return;
    }
    if (adminPanelEmbed?.classList.contains("active")) {
      closeAdminEmbed();
      return;
    }
    if (livePriceModal?.classList.contains("active")) {
      closeLivePrices();
    }
  });

  if (cookieBanner) {
    const consent = localStorage.getItem(COOKIE_CONSENT_STORAGE_KEY);
    if (consent === "accepted") cookieBanner.classList.add("hidden");
  }

  renderTicker();
  refreshPricesFromApi();
  setInterval(refreshPricesFromApi, 5000);

  setHeroToolbarTab("live");

  function syncAboutSectionImageHeight() {
    const content = document.querySelector(".about-content");
    const textEl = content?.querySelector(".about-text");
    const imageWrap = content?.querySelector(".about-image-wrap");
    const img = imageWrap?.querySelector("img.about-image");
    if (!content || !textEl || !imageWrap) return;

    const stackedMq = window.matchMedia("(max-width: 900px)");

    const clearInline = () => {
      imageWrap.style.maxHeight = "";
      if (!img) return;
      img.style.maxHeight = "";
      img.style.maxWidth = "";
      img.style.width = "";
      img.style.height = "";
    };

    const apply = () => {
      if (stackedMq.matches) {
        clearInline();
        return;
      }
      const h = Math.round(textEl.getBoundingClientRect().height);
      if (h < 1) return;
      imageWrap.style.maxHeight = `${h}px`;
      if (img) {
        img.style.maxHeight = `${h}px`;
        img.style.maxWidth = "100%";
        img.style.width = "auto";
        img.style.height = "auto";
      }
    };

    apply();
    if (document.fonts?.ready) {
      document.fonts.ready.then(apply).catch(() => apply());
    }

    let ro;
    if (typeof ResizeObserver !== "undefined") {
      ro = new ResizeObserver(() => apply());
      ro.observe(textEl);
      ro.observe(content);
    }
    window.addEventListener("resize", apply);
    stackedMq.addEventListener("change", apply);
  }

  syncAboutSectionImageHeight();
})();
