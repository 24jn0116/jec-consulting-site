<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8" />
  <title>株式会社Jecコンサルティング | Jec Consulting Inc.</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="description" content="株式会社Jecコンサルティング公式サイト。戦略立案からDX推進まで、ビジネスの未来を共創します。">
  <!-- Bootstrap CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
  />
  <!-- Icons -->
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
  />
  <style>
    :root {
      --jec-primary: #0f172a;
      --jec-accent: #38bdf8;
      --jec-accent-soft: rgba(56, 189, 248, 0.15);
      --jec-bg: #020617;
      --jec-card: #020617;
      --jec-text-main: #e5e7eb;
      --jec-text-muted: #9ca3af;
    }

    body {
      font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI",
        sans-serif;
      background: radial-gradient(circle at top left, #0f172a 0, #020617 45%, #000 100%);
      color: var(--jec-text-main);
      scroll-behavior: smooth;
    }

    /* Navbar */
    .navbar {
      background: rgba(2, 6, 23, 0.9);
      backdrop-filter: blur(18px);
      border-bottom: 1px solid rgba(148, 163, 184, 0.2);
    }

    .navbar-brand span {
      letter-spacing: 0.18em;
      font-size: 0.8rem;
    }

    .nav-link {
      position: relative;
      color: var(--jec-text-muted) !important;
      font-size: 0.9rem;
      text-transform: uppercase;
      letter-spacing: 0.12em;
    }

    .nav-link::after {
      content: "";
      position: absolute;
      left: 0;
      bottom: -0.3rem;
      width: 0;
      height: 2px;
      background: linear-gradient(90deg, #38bdf8, #22c55e);
      transition: width 0.25s ease;
    }

    .nav-link:hover::after,
    .nav-link.active::after {
      width: 100%;
    }

    /* Hero */
    .hero {
      min-height: 100vh;
      display: flex;
      align-items: center;
      position: relative;
      overflow: hidden;
    }

    .hero-gradient-orbit {
      position: absolute;
      inset: -40%;
      background:
        radial-gradient(circle at 10% 20%, rgba(56, 189, 248, 0.18), transparent 55%),
        radial-gradient(circle at 80% 0%, rgba(59, 130, 246, 0.25), transparent 55%),
        radial-gradient(circle at 90% 80%, rgba(16, 185, 129, 0.18), transparent 55%);
      opacity: 0.9;
      filter: blur(4px);
      z-index: -2;
    }

    .hero-grid {
      position: absolute;
      inset: 10%;
      background-image: linear-gradient(
          rgba(148, 163, 184, 0.08) 1px,
          transparent 1px
        ),
        linear-gradient(
          90deg,
          rgba(148, 163, 184, 0.08) 1px,
          transparent 1px
        );
      background-size: 40px 40px;
      mask-image: radial-gradient(circle at center, black 0, transparent 70%);
      opacity: 0.6;
      z-index: -1;
    }

    .hero-badge {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.25rem 0.75rem;
      border-radius: 999px;
      border: 1px solid rgba(148, 163, 184, 0.4);
      background: rgba(15, 23, 42, 0.8);
      font-size: 0.75rem;
      letter-spacing: 0.16em;
      text-transform: uppercase;
      color: var(--jec-text-muted);
    }

    .hero-badge i {
      color: var(--jec-accent);
    }

    .hero-title {
      font-size: clamp(2.6rem, 4vw, 3.6rem);
      font-weight: 700;
      letter-spacing: 0.04em;
    }

    .hero-title span {
      background: linear-gradient(120deg, #38bdf8, #22c55e);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
    }

    .hero-subtitle {
      color: var(--jec-text-muted);
      max-width: 32rem;
    }

    .hero-cta-main {
      border-radius: 999px;
      padding: 0.8rem 1.8rem;
      font-size: 0.9rem;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      border: none;
      background: linear-gradient(120deg, #38bdf8, #22c55e);
      color: #020617;
      font-weight: 600;
      box-shadow: 0 18px 45px rgba(56, 189, 248, 0.35);
    }

    .hero-cta-main:hover {
      opacity: 0.9;
    }

    .hero-cta-sub {
      border-radius: 999px;
      padding: 0.8rem 1.4rem;
      font-size: 0.9rem;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      border: 1px solid rgba(148, 163, 184, 0.5);
      color: var(--jec-text-main);
      background: rgba(15, 23, 42, 0.8);
    }

    .hero-cta-sub i {
      color: var(--jec-accent);
    }

    .hero-metric {
      border-radius: 1rem;
      border: 1px solid rgba(148, 163, 184, 0.4);
      background: radial-gradient(circle at top left, rgba(56, 189, 248, 0.18), transparent 55%);
      padding: 1rem 1.2rem;
      font-size: 0.8rem;
      color: var(--jec-text-muted);
    }

    .hero-metric strong {
      font-size: 1.4rem;
      color: var(--jec-text-main);
    }

    .hero-panel {
      border-radius: 1.5rem;
      border: 1px solid rgba(148, 163, 184, 0.4);
      background: radial-gradient(circle at top, rgba(15, 23, 42, 0.9), #020617);
      padding: 1.5rem;
      position: relative;
      overflow: hidden;
    }

    .hero-panel::before {
      content: "";
      position: absolute;
      inset: -40%;
      background: conic-gradient(
        from 180deg,
        rgba(56, 189, 248, 0.2),
        transparent,
        rgba(16, 185, 129, 0.2),
        transparent,
        rgba(56, 189, 248, 0.2)
      );
      opacity: 0.4;
      filter: blur(18px);
      z-index: -1;
    }

    .hero-panel-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1rem;
      font-size: 0.8rem;
      color: var(--jec-text-muted);
    }

    .hero-chip {
      border-radius: 999px;
      padding: 0.25rem 0.7rem;
      background: rgba(15, 23, 42, 0.9);
      border: 1px solid rgba(148, 163, 184, 0.4);
      font-size: 0.7rem;
      text-transform: uppercase;
      letter-spacing: 0.16em;
    }

    .hero-timeline {
      list-style: none;
      padding-left: 0;
      margin-bottom: 0;
    }

    .hero-timeline li {
      display: flex;
      gap: 0.75rem;
      padding: 0.6rem 0;
      border-bottom: 1px dashed rgba(148, 163, 184, 0.3);
      font-size: 0.8rem;
    }

    .hero-timeline li:last-child {
      border-bottom: none;
    }

    .hero-timeline-icon {
      width: 26px;
      height: 26px;
      border-radius: 999px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: rgba(15, 23, 42, 0.9);
      border: 1px solid rgba(148, 163, 184, 0.5);
      color: var(--jec-accent);
      flex-shrink: 0;
    }

    .hero-timeline-title {
      font-weight: 600;
      font-size: 0.85rem;
    }

    .hero-timeline-meta {
      font-size: 0.7rem;
      color: var(--jec-text-muted);
    }

    /* Sections */
    section {
      padding: 5rem 0;
      position: relative;
    }

    .section-label {
      font-size: 0.75rem;
      letter-spacing: 0.18em;
      text-transform: uppercase;
      color: var(--jec-text-muted);
    }

    .section-title {
      font-size: 1.8rem;
      font-weight: 600;
    }

    .section-title span {
      color: var(--jec-accent);
    }

    .section-desc {
      color: var(--jec-text-muted);
      max-width: 32rem;
    }

    /* Services */
    .service-card {
      border-radius: 1.2rem;
      border: 1px solid rgba(148, 163, 184, 0.35);
      background: radial-gradient(circle at top left, rgba(56, 189, 248, 0.12), #020617);
      padding: 1.6rem;
      height: 100%;
      display: flex;
      flex-direction: column;
      gap: 0.7rem;
      transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .service-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 18px 45px rgba(15, 23, 42, 0.9);
      border-color: rgba(56, 189, 248, 0.8);
    }

    .service-icon {
      width: 40px;
      height: 40px;
      border-radius: 999px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: rgba(15, 23, 42, 0.9);
      border: 1px solid rgba(148, 163, 184, 0.6);
      color: var(--jec-accent);
      margin-bottom: 0.4rem;
    }

    .service-title {
      font-size: 1rem;
      font-weight: 600;
    }

    .service-text {
      font-size: 0.9rem;
      color: var(--jec-text-muted);
    }

    .service-tag {
      font-size: 0.7rem;
      text-transform: uppercase;
      letter-spacing: 0.16em;
      color: var(--jec-text-muted);
    }

    /* About */
    .about-highlight {
      border-radius: 1.2rem;
      border: 1px solid rgba(148, 163, 184, 0.4);
      background: radial-gradient(circle at top, rgba(56, 189, 248, 0.12), #020617);
      padding: 1.5rem;
      font-size: 0.9rem;
      color: var(--jec-text-muted);
    }

    .about-highlight strong {
      color: var(--jec-text-main);
    }

    .about-pill {
      border-radius: 999px;
      padding: 0.3rem 0.8rem;
      border: 1px solid rgba(148, 163, 184, 0.5);
      font-size: 0.75rem;
      color: var(--jec-text-muted);
    }

    /* Contact */
    .contact-card {
      border-radius: 1.4rem;
      border: 1px solid rgba(148, 163, 184, 0.4);
      background: radial-gradient(circle at top left, rgba(56, 189, 248, 0.16), #020617);
      padding: 2rem;
    }

    .form-control,
    .form-select {
      background-color: rgba(15, 23, 42, 0.9);
      border-radius: 0.8rem;
      border: 1px solid rgba(148, 163, 184, 0.6);
      color: var(--jec-text-main);
      font-size: 0.9rem;
    }

    .form-control:focus,
    .form-select:focus {
      border-color: var(--jec-accent);
      box-shadow: 0 0 0 1px rgba(56, 189, 248, 0.6);
      background-color: rgba(15, 23, 42, 0.95);
      color: var(--jec-text-main);
    }

    .form-control::placeholder {
      color: rgba(148, 163, 184, 0.7);
    }

    .btn-contact {
      border-radius: 999px;
      padding: 0.8rem 1.6rem;
      font-size: 0.9rem;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      border: none;
      background: linear-gradient(120deg, #38bdf8, #22c55e);
      color: #020617;
      font-weight: 600;
      width: 100%;
    }

    .btn-contact:hover {
      opacity: 0.9;
    }

    .contact-meta {
      font-size: 0.85rem;
      color: var(--jec-text-muted);
    }

    /* Footer */
    footer {
      border-top: 1px solid rgba(148, 163, 184, 0.3);
      padding: 1.5rem 0;
      font-size: 0.8rem;
      color: var(--jec-text-muted);
      background: rgba(2, 6, 23, 0.95);
    }

    .footer-brand {
      letter-spacing: 0.18em;
      text-transform: uppercase;
      font-size: 0.75rem;
    }

    .footer-links a {
      color: var(--jec-text-muted);
      text-decoration: none;
      margin-left: 1rem;
      font-size: 0.8rem;
    }

    .footer-links a:hover {
      color: var(--jec-accent);
    }

    /* Small tweaks */
    @media (max-width: 767.98px) {
      .hero {
        padding-top: 5rem;
      }
      .hero-panel {
        margin-top: 2rem;
      }
      .contact-card {
        padding: 1.5rem;
      }
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2" href="#top">
        <div
          class="d-flex align-items-center justify-content-center rounded-circle"
          style="width:32px;height:32px;border:1px solid rgba(148,163,184,0.6);background:rgba(15,23,42,0.9);"
        >
          <span class="fw-bold" style="font-size:0.9rem;color:#38bdf8;">J</span>
        </div>
        <div class="d-flex flex-column">
          <span class="fw-semibold text-light" style="font-size:0.9rem;">Jec Consulting</span>
          <span>株式会社Jecコンサルティング</span>
        </div>
      </a>
      <button
        class="navbar-toggler border-0"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarNav"
      >
        <span class="text-light"><i class="bi bi-list" style="font-size:1.6rem;"></i></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav gap-lg-3 mt-3 mt-lg-0">
          <li class="nav-item">
            <a class="nav-link active" href="#services">サービス</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#about">私たちについて</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#contact">お問い合わせ</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero -->
  <header id="top" class="hero">
    <div class="hero-gradient-orbit"></div>
    <div class="hero-grid"></div>
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 mb-5 mb-lg-0">
          <div class="hero-badge mb-3">
            <i class="bi bi-stars"></i>
            <span>Strategy × Digital × Execution</span>
          </div>
          <h1 class="hero-title mb-3">
            変化を<span>戦略</span>に変え、<br />
            未来を<span>共創</span>するコンサルティング。
          </h1>
          <p class="hero-subtitle mb-4">
            株式会社Jecコンサルティングは、戦略立案からDX推進、組織変革まで、
            ビジネスの「次の一手」を共に描き、実行まで伴走するパートナーです。
          </p>
          <div class="d-flex flex-wrap gap-3 mb-4">
            <button class="hero-cta-main" onclick="scrollToSection('contact')">
              無料相談を予約する
            </button>
            <button class="hero-cta-sub" onclick="scrollToSection('services')">
              <i class="bi bi-arrow-right-circle me-1"></i> サービスを見る
            </button>
          </div>
          <div class="d-flex flex-wrap gap-3">
            <div class="hero-metric">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <span>累計プロジェクト</span>
                <span class="badge rounded-pill text-bg-dark border border-secondary">
                  2020 - 2026
                </span>
              </div>
              <strong>120+</strong>
              <span class="ms-1">プロジェクトに伴走</span>
            </div>
            <div class="hero-metric">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <span>クライアント満足度</span>
                <span class="badge rounded-pill text-bg-dark border border-secondary">
                  Voice
                </span>
              </div>
              <strong>96%</strong>
              <span class="ms-1">が継続的にご相談</span>
            </div>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="hero-panel">
            <div class="hero-panel-header">
              <span class="text-uppercase" style="letter-spacing:0.16em;font-size:0.7rem;">
                INSIGHT DASHBOARD
              </span>
              <span class="hero-chip">
                REAL-TIME VALUE
              </span>
            </div>
            <ul class="hero-timeline mb-3">
              <li>
                <div class="hero-timeline-icon">
                  <i class="bi bi-diagram-3"></i>
                </div>
                <div>
                  <div class="hero-timeline-title">事業ポートフォリオ再設計</div>
                  <div class="hero-timeline-meta">
                    売上構成を再定義し、3年で営業利益率 +8.2pt を実現。
                  </div>
                </div>
              </li>
              <li>
                <div class="hero-timeline-icon">
                  <i class="bi bi-cpu"></i>
                </div>
                <div>
                  <div class="hero-timeline-title">DXロードマップ策定</div>
                  <div class="hero-timeline-meta">
                    全社データ基盤構築と業務プロセスの可視化で、意思決定リードタイムを 40% 短縮。
                  </div>
                </div>
              </li>
              <li>
                <div class="hero-timeline-icon">
                  <i class="bi bi-people"></i>
                </div>
                <div>
                  <div class="hero-timeline-title">組織変革・マネジメント支援</div>
                  <div class="hero-timeline-meta">
                    マネジメント層の役割再定義と評価制度刷新により、離職率を半減。
                  </div>
                </div>
              </li>
            </ul>
            <hr class="border-secondary border-opacity-50 my-3" />
            <div class="d-flex justify-content-between align-items-center">
              <div style="font-size:0.8rem;">
                <span class="text-uppercase" style="letter-spacing:0.16em;">FOCUS SECTORS</span>
                <div class="mt-1 text-secondary">
                  製造業 / サービス業 / IT・SaaS / プロフェッショナルファーム
                </div>
              </div>
              <div class="text-end">
                <div style="font-size:0.7rem;color:var(--jec-text-muted);">
                  NEXT ACTION INDEX
                </div>
                <div class="fw-bold" style="font-size:1.4rem;">87<span style="font-size:0.8rem;">/100</span></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- Services -->
  <section id="services">
    <div class="container">
      <div class="row align-items-end mb-4">
        <div class="col-md-7">
          <div class="section-label mb-2">Services</div>
          <h2 class="section-title mb-2">
            戦略から実行まで、<span>一気通貫</span>で伴走します。
          </h2>
          <p class="section-desc">
            「絵に描いた戦略」で終わらせないために。Jecコンサルティングは、
            戦略立案・DX・組織変革を統合し、現場に根付く変革をデザインします。
          </p>
        </div>
        <div class="col-md-5 text-md-end mt-3 mt-md-0">
          <span class="badge rounded-pill text-bg-dark border border-secondary">
            初回オンライン相談（60分）無料
          </span>
        </div>
      </div>

      <div class="row g-4">
        <div class="col-md-4">
          <div class="service-card">
            <div class="service-icon">
              <i class="bi bi-compass"></i>
            </div>
            <div class="service-tag mb-1">Business Strategy</div>
            <div class="service-title mb-1">経営・事業戦略コンサルティング</div>
            <p class="service-text mb-2">
              中期経営計画、事業ポートフォリオ再構築、新規事業開発など、
              企業の「どこで戦い、どう勝つか」を共に設計します。
            </p>
            <ul class="list-unstyled mb-0" style="font-size:0.8rem;color:var(--jec-text-muted);">
              <li>・中期経営計画策定</li>
              <li>・新規事業・サービス企画</li>
              <li>・市場・競合分析 / シナリオプランニング</li>
            </ul>
          </div>
        </div>

        <div class="col-md-4">
          <div class="service-card">
            <div class="service-icon">
              <i class="bi bi-cloud-arrow-up"></i>
            </div>
            <div class="service-tag mb-1">Digital & DX</div>
            <div class="service-title mb-1">DX・デジタル変革支援</div>
            <p class="service-text mb-2">
              データとテクノロジーを前提としたビジネスモデル・業務プロセスの再設計を行い、
              「攻め」と「守り」のDXを両立させます。
            </p>
            <ul class="list-unstyled mb-0" style="font-size:0.8rem;color:var(--jec-text-muted);">
              <li>・DXロードマップ策定</li>
              <li>・業務プロセス可視化・BPR</li>
              <li>・データ活用・アナリティクス構想</li>
            </ul>
          </div>
        </div>

        <div class="col-md-4">
          <div class="service-card">
            <div class="service-icon">
              <i class="bi bi-person-lines-fill"></i>
            </div>
            <div class="service-tag mb-1">Organization & Change</div>
            <div class="service-title mb-1">組織・人材・チェンジマネジメント</div>
            <p class="service-text mb-2">
              戦略を実現する「組織」と「人」をつくるために、組織設計・人材要件定義・
              マネジメント変革を一体で支援します。
            </p>
            <ul class="list-unstyled mb-0" style="font-size:0.8rem;color:var(--jec-text-muted);">
              <li>・組織デザイン / 権限設計</li>
              <li>・マネジメント層向けワークショップ</li>
              <li>・チェンジマネジメント計画策定</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- About -->
  <section id="about">
    <div class="container">
      <div class="row align-items-start g-4">
        <div class="col-lg-6">
          <div class="section-label mb-2">About</div>
          <h2 class="section-title mb-3">
            「現場に根付く変革」に、<span>こだわり</span>続ける。
          </h2>
          <p class="section-desc mb-4">
            株式会社Jecコンサルティングは、戦略コンサルティングファーム出身者と
            事業会社の経営企画・DX推進経験者によって設立された、少数精鋭のコンサルティングファームです。
          </p>
          <div class="about-highlight mb-3">
            <strong>PowerPoint ではなく、現場の会話から始まるコンサルティング。</strong><br />
            私たちは、机上の理想論ではなく、現場のリアリティと経営の視点をつなぐことを重視しています。
            経営層・現場・IT部門など、多様なステークホルダーとの対話を通じて、
            「実行される戦略」を共にデザインします。
          </div>
          <div class="d-flex flex-wrap gap-2">
            <span class="about-pill">東京を拠点に全国対応</span>
            <span class="about-pill">中堅〜大企業を中心に支援</span>
            <span class="about-pill">オンライン・オフライン両対応</span>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="contact-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <div>
                <div class="section-label mb-1">Profile</div>
                <h3 class="h5 mb-0">株式会社Jecコンサルティング</h3>
              </div>
              <span class="badge rounded-pill text-bg-dark border border-secondary">
                Independent Boutique Firm
              </span>
            </div>
            <dl class="row mb-0" style="font-size:0.9rem;">
              <dt class="col-4 text-secondary">社名</dt>
              <dd class="col-8">株式会社Jecコンサルティング</dd>

              <dt class="col-4 text-secondary">所在地</dt>
              <dd class="col-8">東京都（リモートワーク中心 / クライアント先常駐も対応）</dd>

              <dt class="col-4 text-secondary">事業内容</dt>
              <dd class="col-8">
                経営・事業戦略コンサルティング / DX・デジタル変革支援 /
                組織・人材・チェンジマネジメント支援
              </dd>

              <dt class="col-4 text-secondary">対応領域</dt>
              <dd class="col-8">
                戦略立案〜実行支援 / PMO / ワークショップ設計・ファシリテーション /
                データ活用構想 / 変革推進オフィス設計
              </dd>

              <dt class="col-4 text-secondary">お問い合わせ</dt>
              <dd class="col-8">
                本ページ下部のフォームより、いつでもご連絡ください。
              </dd>
            </dl>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact -->
  <section id="contact">
    <div class="container">
      <div class="row mb-4">
        <div class="col-lg-7 mb-3 mb-lg-0">
          <div class="section-label mb-2">Contact</div>
          <h2 class="section-title mb-2">
            まずは、<span>課題感</span>ベースでお聞かせください。
          </h2>
          <p class="section-desc">
            「まだ相談するほどではないかもしれない」「整理しきれていない」状態でも問題ありません。
            現状のモヤモヤや、感じている違和感ベースで構いませんので、率直にお聞かせください。
          </p>
        </div>
        <div class="col-lg-5 d-flex align-items-end">
          <div class="contact-meta">
            <div class="mb-1">
              <i class="bi bi-shield-check me-1"></i>
              入力いただいた情報は、当社からのご連絡以外の目的では利用いたしません。
            </div>
            <div>
              <i class="bi bi-clock-history me-1"></i>
              通常、<strong>2営業日以内</strong>にご返信いたします。
            </div>
          </div>
        </div>
      </div>

      <div class="row g-4">
        <div class="col-lg-7">
          <!-- お問い合わせフォーム -->
         <form id="contactForm" action="contact.php" method="post" novalidate>
            <div class="mb-3">
              <label for="name" class="form-label">お名前 / ご担当者名<span class="text-danger ms-1">*</span></label>
              <input
                type="text"
                class="form-control"
                id="name"
                name="name"
                placeholder="例）山田 太郎"
                required
              />
              <div class="invalid-feedback">お名前を入力してください。</div>
            </div>

            <div class="mb-3">
              <label for="company" class="form-label">会社名 / 組織名</label>
              <input
                type="text"
                class="form-control"
                id="company"
                name="company"
                placeholder="例）株式会社Jecコンサルティング"
              />
            </div>

            <div class="mb-3">
              <label for="email" class="form-label">メールアドレス<span class="text-danger ms-1">*</span></label>
              <input
                type="email"
                class="form-control"
                id="email"
                name="email"
                placeholder="例）example@jec-consulting.jp"
                required
              />
              <div class="invalid-feedback">有効なメールアドレスを入力してください。</div>
            </div>

            <div class="mb-3">
              <label for="type" class="form-label">ご相談の種類<span class="text-danger ms-1">*</span></label>
              <select class="form-select" id="type" name="type" required>
                <option value="">選択してください</option>
                <option value="strategy">経営・事業戦略に関するご相談</option>
                <option value="dx">DX・デジタル変革に関するご相談</option>
                <option value="organization">組織・人材・チェンジマネジメントに関するご相談</option>
                <option value="other">その他のご相談</option>
              </select>
              <div class="invalid-feedback">ご相談の種類を選択してください。</div>
            </div>

            <div class="mb-3">
              <label for="message" class="form-label">ご相談内容<span class="text-danger ms-1">*</span></label>
              <textarea
                class="form-control"
                id="message"
                name="message"
                rows="5"
                placeholder="現状の課題感や、検討されているテーマについて、可能な範囲でご記載ください。"
                required
              ></textarea>
              <div class="invalid-feedback">ご相談内容を入力してください。</div>
            </div>

            <div class="mb-3">
              <label for="how" class="form-label">当社を知ったきっかけ</label>
              <input
                type="text"
                class="form-control"
                id="how"
                name="how"
                placeholder="例）ご紹介 / Web検索 / セミナー など"
              />
            </div>

            <div class="form-check mb-3" style="font-size:0.8rem;">
              <input
                class="form-check-input"
                type="checkbox"
                value=""
                id="privacy"
                required
              />
              <label class="form-check-label" for="privacy">
                個人情報の取り扱いについて同意します。
              </label>
              <div class="invalid-feedback">チェックをお願いします。</div>
            </div>

            <button type="submit" class="btn-contact">
              <i class="bi bi-send me-1"></i> この内容で送信する
            </button>

            <div
              id="formAlert"
              class="alert mt-3 d-none"
              role="alert"
              style="font-size:0.85rem;"
            ></div>
          </form>
        </div>

        <div class="col-lg-5">
          <div class="contact-card h-100">
            <h3 class="h6 mb-3 text-uppercase" style="letter-spacing:0.16em;">Typical Topics</h3>
            <ul class="list-unstyled mb-4" style="font-size:0.9rem;color:var(--jec-text-muted);">
              <li class="mb-2">
                <i class="bi bi-check2-circle text-success me-1"></i>
                中期経営計画・事業戦略の見直しを検討している
              </li>
              <li class="mb-2">
                <i class="bi bi-check2-circle text-success me-1"></i>
                DX推進の全体像を整理したい / どこから着手すべきか悩んでいる
              </li>
              <li class="mb-2">
                <i class="bi bi-check2-circle text-success me-1"></i>
                組織・人材面でのボトルネックを整理したい
              </li>
              <li class="mb-2">
                <i class="bi bi-check2-circle text-success me-1"></i>
                経営層・現場・IT部門の目線を揃えたい
              </li>
              <li>
                <i class="bi bi-check2-circle text-success me-1"></i>
                まずは情報交換レベルで話をしてみたい
              </li>
            </ul>
            <div class="border-top border-secondary pt-3" style="font-size:0.85rem;color:var(--jec-text-muted);">
              <div class="mb-1">
                <i class="bi bi-envelope-open me-1"></i>
                オンラインミーティング（Zoom / Teams 等）でのご相談も承っております。
              </div>
              <div>
                <i class="bi bi-calendar-event me-1"></i>
                ご希望の日時がある場合は、メッセージ欄にご記載ください。
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
      <div>
        <div class="footer-brand text-secondary mb-1">Jec Consulting Inc.</div>
        <div>© <span id="year"></span> 株式会社Jecコンサルティング</div>
      </div>
      <div class="footer-links">
        <a href="#top">トップ</a>
        <a href="#services">サービス</a>
        <a href="#contact">お問い合わせ</a>
      </div>
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

 <script>
    // 年の自動更新
    document.getElementById("year").textContent = new Date().getFullYear();

    // スムーススクロール
    function scrollToSection(id) {
      const el = document.getElementById(id);
      if (!el) return;
      const y = el.getBoundingClientRect().top + window.pageYOffset - 80;
      window.scrollTo({ top: y, behavior: "smooth" });
    }

    // ナビゲーションのアクティブ状態
    const navLinks = document.querySelectorAll(".nav-link");
    navLinks.forEach((link) => {
      link.addEventListener("click", () => {
        navLinks.forEach((l) => l.classList.remove("active"));
        link.classList.add("active");
      });
    });

    <!-- ★ここにあったダミー送信処理は全部削除 -->
</script>
