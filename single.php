<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1.0" />
  <meta name="format-detection" content="telephone=no" />
  <meta name="robots" content="noindex" />
  <!-- meta情報 -->
  <title>新都市企画 | 詳細ページ</title>
  <meta name="description" content="" />
  <meta name="keywords" content="" />
  <!-- ogp -->
  <meta property="og:title" content="" />
  <meta property="og:type" content="" />
  <meta property="og:url" content="" />
  <meta property="og:image" content="" />
  <meta property="og:site_name" content="" />
  <meta property="og:description" content="" />
  <!-- ファビコン -->
  <link rel="icon" href="" />
  <!-- Google fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@100..900&display=swap"
    rel="stylesheet" />
  <!-- css -->
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css" />
  <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/css/style.css" />
  <!-- JavaScript -->
  <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>
  <script defer src="<?php echo get_template_directory_uri(); ?>/assets/js/swiper.js"></script>
  <script defer src="<?php echo get_template_directory_uri(); ?>/assets/js/script.js"></script>
</head>

<body>
  <header class="header layout-header js-header">
    <div class="header__inner">
      <div class="header__logo">
        <a href="#">
          <img
            src="<?php echo get_template_directory_uri(); ?>/assets/images/common/logo_nup.svg"
            alt=""
            loading="lazy" />
          <small class="header__logo-text">CAREER<br />RECRUITING</small>
        </a>
      </div>

      <nav class="header__nav">
        <ul class="header__nav-list">
          <li class="header__nav-item">
            <a href="#" class="header__nav-link">メッセージ</a>
          </li>
          <li class="header__nav-item">
            <a href="#" class="header__nav-link">事業紹介</a>
          </li>
          <li class="header__nav-item">
            <a href="#" class="header__nav-link">働く人々</a>
          </li>

          <li class="header__nav-item header__nav-item--has-sub js-has-sub">
            <a href="#" class="header__nav-link header__nav-link--has-sub">スペシャルコンテンツ<span class="header__icon js-toggle-icon">+</span></a>
            <ul class="header__sublist">
              <li class="header__subitem">
                <a href="#" class="header__sub-link">求める人財像</a>
              </li>
              <li class="header__subitem">
                <a href="#" class="header__sub-link">企画営業 対談</a>
              </li>
              <li class="header__subitem">
                <a href="#" class="header__sub-link">上司×部下 対談</a>
              </li>
              <li class="header__subitem">
                <a href="#" class="header__sub-link">外から見た新都市企画</a>
              </li>
            </ul>
          </li>

          <li class="header__nav-item header__nav-item--has-sub js-has-sub">
            <a href="#" class="header__nav-link header__nav-link--has-sub">働く環境・カルチャー<span class="header__icon js-toggle-icon">+</span></a>
            <ul class="header__sublist">
              <li class="header__subitem">
                <a href="#" class="header__sub-link">ワークスタイル</a>
              </li>
              <li class="header__subitem">
                <a href="#" class="header__sub-link">数字・キーワードで見る<br />新都市企画</a>
              </li>
            </ul>
          </li>
          <li class="header__nav-item">
            <a href="#" class="header__nav-link">募集要項</a>
          </li>
          <li class="header__nav-item header__nav-item--entry entry-button">
            <a href="#" class="entry-button__link">ENTRY</a>
          </li>
        </ul>
      </nav>

      <div class="header__buttons">
        <div class="header__nav-item header__nav-item--entry entry-button">
          <a href="#" class="entry-button__link">entry</a>
        </div>
        <button class="header__menu-button js-menu-toggle">
          <span class="header__menu-text">MENU</span>
          <span class="header__menu-icon">
            <span class="header__line"></span>
            <span class="header__line"></span>
            <span class="header__line"></span>
          </span>
        </button>
      </div>
    </div>
  </header>

  <!-- 1024px以下のドロワー -->
  <div class="drawer-overlay js-drawer-overlay"></div>
  <div class="drawer js-drawer">
    <button class="drawer__close js-drawer-close">
      <span class="drawer__close-text">CLOSE</span>
      <span class="drawer__close-icon">
        <span class="drawer__close-line"></span>
        <span class="drawer__close-line"></span>
      </span>
    </button>

    <nav class="drawer__nav">
      <div class="drawer__logo">
        <div class="drawer__logo-img">
          <img
            src="<?php echo get_template_directory_uri(); ?>/assets/images/common/logo_nup.svg"
            alt=""
            loading="lazy" />
        </div>
        <small class="drawer__logo-text">CAREER<br />RECRUITING</small>
      </div>
      <ul class="drawer__list">
        <li class="drawer__item">
          <a href="#" class="drawer__link">トップページ</a>
        </li>
        <li class="drawer__item">
          <a href="#" class="drawer__link">メッセージ</a>
        </li>
        <li class="drawer__item">
          <a href="#" class="drawer__link">事業紹介</a>
        </li>
        <li class="drawer__item">
          <a href="#" class="drawer__link">働く人々</a>
        </li>

        <li class="drawer__item">
          <span class="drawer__item-title">スペシャルコンテンツ</span>
          <ul class="drawer__sublist">
            <li class="drawer__subitem">
              <a href="#" class="drawer__subitem-link">求める人財像</a>
            </li>
            <li class="drawer__subitem">
              <a href="#" class="drawer__subitem-link">企画営業 対談</a>
            </li>
            <li class="drawer__subitem">
              <a href="#" class="drawer__subitem-link">上司×部下 対談</a>
            </li>
            <li class="drawer__subitem">
              <a href="#" class="drawer__subitem-link">外から見た新都市企画</a>
            </li>
          </ul>
        </li>

        <li class="drawer__item drawer__item--margin">
          <span class="drawer__item-title">働く環境・カルチャー</span>
          <ul class="drawer__sublist">
            <li class="drawer__subitem">
              <a href="#" class="drawer__subitem-link">ワークスタイル</a>
            </li>
            <li class="drawer__subitem">
              <a href="#" class="drawer__subitem-link">数字・キーワードで見る新都市企画</a>
            </li>
          </ul>
        </li>
        <li class="drawer__item drawer__item--margin">
          <a href="#" class="drawer__link">募集要項・選考フロー</a>
        </li>
        <li class="drawer__item drawer__item--external-link">
          <ul class="drawer__sublist">
            <li class="drawer__subitem">
              <a href="#" class="drawer__external-link">コーポレートサイト</a>
            </li>
            <li class="drawer__subitem drawer__subitem--margin">
              <a href="#" class="drawer__external-link">プライバシーポリシー</a>
            </li>
          </ul>
        </li>
      </ul>
      <div class="drawer__entry entry-button">
        <a href="#" class="entry-button__link entry-button__link--drawer">entry</a>
      </div>
    </nav>
  </div>

  <!-- ENTRY & MENU（780px以下のみ）  -->
  <div class="sp-buttons js-sp-buttons">
    <a href="#" class="sp-buttons__entry">entry</a>
    <button class="sp-buttons__menu js-menu-toggle">
      <span class="sp-buttons__menu-text">MENU</span>
      <span class="sp-buttons__menu-icon">
        <span class="sp-buttons__line"></span>
        <span class="sp-buttons__line"></span>
        <span class="sp-buttons__line"></span>
      </span>
    </button>
  </div>

  <div class="line-visual line-visual--single">
    <!-- PC -->
    <svg class="u-desktop" viewBox="0 0 100 100">
      <path class="left-line" d="M10 90 L10 10" />
      <!-- 下から上 -->
      <path class="bottom-line" d="M10 90 L90 90" />
      <!-- 左から右 -->
      <path class="right-line" d="M90 90 L90 10" />
      <!-- 下から上 -->
      <path class="top-line" d="M90 10 L10 10" />
      <!-- 右から左 -->
    </svg>

    <!-- SP -->
    <svg class="u-mobile" viewBox="0 0 100 100">
      <path class="bottom-line" d="M10 10 L90 10" />
      <!-- 左から右 -->
      <path class="right-line" d="M90 90 L90 10" />
      <!-- 下から上 -->
      <path class="top-line" d="M10 90 L90 90" />
      <!-- 左から右 -->
      <path class="left-line" d="M10 10 L10 90" />
      <!-- 上から下 -->
    </svg>
  </div>

  <main>
    <section class="single-blog layout-single-blog">
      <div class="single-blog__inner scroll-target">
        <div class="single-blog__mv">
          <div class="single-blog__wrap">
            <h1 class="single-blog__title title">
              <span class="title__main">
                <?php the_title(); ?>
              </span>
            </h1>
            <p class="single-blog__text">
              経営企画室 総務・経理担当<br />
              マネージャー<br />
              2011年 入社
            </p>
          </div>

          <div class="single-blog__image">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/member3_kv.webp" alt="" />
          </div>
        </div>
      </div>
      <div
        class="single-blog__content-wrap single-blog__content-wrap--margin">
        <h2 class="single-blog__content-title">私の「これまで」</h2>
        <div class="single-blog__content">
          <h3 class="single-blog__content-catch">
            「求められていること」を、<br />
            先回りしてサポートしたい。
          </h3>
          <p class="single-blog__content-text">
            穏やかな風景に囲まれて育った私は、幼少期から「自分の気持ち」に素直に生きてきたように思います。人との関係を大切にしながらも、興味を持ったことには自分なりにこだわる。自分より年少の家族である弟が生まれてからは、「見守るのは私の役割」と勝手にあれこれ世話をやきたがる子供だったようです。いつからか「人が求めていること」を先回りしてサポートすることに、自身の喜びを感じるようになっていました。こうした原体験が、私の価値観を形成する土台になっているのかも知れません。<br />
            高校を卒業した後、ブライダル系の学校に通うために、私は地元を離れることになりました。お客さまに最高の一日を提供できるウェディングプランナーになりたい。華やかな世界に憧れを持ちつつも、仕事として向き合う上での厳しさも知った日々でした。結果としては全くの異業界である当社に入社しましたが、身につけたホスピタリティやマナーに関する知識は無駄ではないと思っています。その当時に取得した秘書検定や色彩検定の資格も、「もしかしたら活かせる場面もあるかも知れない」と今でも思っています。
          </p>
        </div>
      </div>
      <div class="single-blog__img-wrap">
        <div class="single-blog__img zoom-in scroll-target">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/member3_kv.webp" alt="" />
        </div>
      </div>

      <?php the_content(); ?>

      <div class="single-blog__img-wrap">
        <div class="single-blog__img zoom-in scroll-target">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-1.webp" alt="" />
        </div>
      </div>

      <div class="single-blog__timetable-wrap">
        <h3 class="single-blog__timetable-title">1日のスケジュール</h3>
        <div class="single-blog__timetable">
          <dl class="single-blog__timetable-item">
            <dt class="single-blog__timetable-time">
              <span>8:30</span>
            </dt>
            <dd class="single-blog__timetable-text">
              出社・身の回り清掃・メールチェック
            </dd>
          </dl>
          <dl class="single-blog__timetable-item">
            <dt class="single-blog__timetable-time">
              <span>9:00</span>
            </dt>
            <dd class="single-blog__timetable-text">今日1日のやること整理</dd>
          </dl>
          <dl class="single-blog__timetable-item">
            <dt class="single-blog__timetable-time">
              <span>9:30</span>
            </dt>
            <dd class="single-blog__timetable-text">事務処理作業</dd>
          </dl>
          <dl class="single-blog__timetable-item">
            <dt class="single-blog__timetable-time">
              <span>11:30</span>
            </dt>
            <dd class="single-blog__timetable-text">昼休憩</dd>
          </dl>
          <dl class="single-blog__timetable-item">
            <dt class="single-blog__timetable-time">
              <span>13:00</span>
            </dt>
            <dd class="single-blog__timetable-text">
              外出・取引先と打ち合わせ
            </dd>
          </dl>
          <dl class="single-blog__timetable-item">
            <dt class="single-blog__timetable-time">
              <span>14:00</span>
            </dt>
            <dd class="single-blog__timetable-text">事務処理作業</dd>
          </dl>
          <dl class="single-blog__timetable-item">
            <dt class="single-blog__timetable-time">
              <span>16:00</span>
            </dt>
            <dd class="single-blog__timetable-text">
              帰社・上司に報告・相談
            </dd>
          </dl>
          <dl class="single-blog__timetable-item">
            <dt class="single-blog__timetable-time">
              <span>17:30</span>
            </dt>
            <dd class="single-blog__timetable-text">退社</dd>
          </dl>
        </div>
      </div>
    </section>
    <div class="single-blog__slider people-slider people-slider-single">
      <div class="swiper js-people-swiper">
        <div class="swiper-wrapper mouse-stalker-target" data-text="VIEW">
          <a class="card swiper-slide" href="">
            <div class="card__image">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/member_img02.webp" alt="" />
            </div>

            <div class="card__content">
              <div class="card__text">
                <span>近畿圏事業部 事業企画部<br />リーダー<br />2024年
                  入社</span>
              </div>
            </div>
          </a>
          <a class="card swiper-slide" href="">
            <div class="card__image">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/member_img03.webp" alt="" />
            </div>
            <div class="card__content">
              <div class="card__text">
                <span>経営企画室 総務・経理担当<br />マネージャー<br />2011年
                  入社</span>
              </div>
            </div>
          </a>
          <a class="card swiper-slide" href="">
            <div class="card__image">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/member_img04.webp" alt="" />
            </div>
            <div class="card__content">
              <div class="card__text">
                <span>首都圏事業部 事業推進チーム<br />メンバー<br />2022年
                  入社</span>
              </div>
            </div>
          </a>
          <a class="card swiper-slide" href="">
            <div class="card__image">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/member_img05.webp" alt="" />
            </div>
            <div class="card__content">
              <div class="card__text">
                <span>首都圏事業部 事業企画1部<br />課長<br />2017年 入社</span>
              </div>
            </div>
          </a>
          <a class="card swiper-slide" href="">
            <div class="card__image">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/member_img06.webp" alt="" />
            </div>
            <div class="card__content">
              <div class="card__text">
                <span>近畿圏事業部 事業企画部<br />マネージャー<br />2018年
                  入社</span>
              </div>
            </div>
          </a>
          <a class="card swiper-slide" href="">
            <div class="card__image">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/member_img08.webp" alt="" />
            </div>
            <div class="card__content">
              <div class="card__text">
                <span>経営企画室 経営企画・採用担当<br />リーダー<br />2021年
                  入社</span>
              </div>
            </div>
          </a>
        </div>
      </div>
    </div>
    <a
      href="#"
      class="entry-banner layout-entry-banner layout-entry-banner--single mouse-stalker-target"
      data-text="ENTRY">
      <div class="entry-banner__img-wrapper js-parallax-img">
        <img
          src="<?php echo get_template_directory_uri(); ?>/assets/images/common/entry_bg_pc.webp"
          alt=""
          loading="lazy" />
      </div>
      <div class="entry-banner__inner">
        <h2 class="entry-banner__content title">
          <span class="title__main title__main--entry">ENTRY</span>
        </h2>
        <p class="entry-banner__text">エントリーはこちら</p>
        <div class="entry-banner__diamond"></div>
      </div>
    </a>
  </main>

  <footer class="footer">
    <div class="footer__inner">
      <nav class="footer__nav">
        <div class="footer__logo">
          <img
            src="<?php echo get_template_directory_uri(); ?>/assets/images/common/logo_nup_wh.svg"
            alt=""
            loading="lazy" />
          <small class="footer__logo-text">CAREER <br class="u-mobile" />RECRUITING</small>
        </div>

        <div class="footer__nav-block">
          <ul class="footer__nav-list">
            <li class="footer__nav-item"><a href="#">トップページ</a></li>
          </ul>
          <ul class="footer__nav-list">
            <li class="footer__nav-item"><a href="#">メッセージ</a></li>
            <li class="footer__nav-item"><a href="#">事業紹介</a></li>
            <li class="footer__nav-item"><a href="#">働く人々</a></li>
          </ul>
        </div>

        <div class="footer__nav-block">
          <ul class="footer__nav-list">
            <li class="footer__nav-item">スペシャルコンテンツ</li>
            <li class="footer__nav-subitem"><a href="#">求める人財像</a></li>
            <li class="footer__nav-subitem"><a href="#">企画営業 対談</a></li>
            <li class="footer__nav-subitem">
              <a href="#">上司×部下 対談</a>
            </li>
            <li class="footer__nav-subitem">
              <a href="#">外から見た新都市企画</a>
            </li>
          </ul>
          <ul class="footer__nav-list">
            <li class="footer__nav-item">働く環境・カルチャー</li>
            <li class="footer__nav-subitem">
              <a href="#">ワークスタイル</a>
            </li>
            <li class="footer__nav-subitem">
              <a href="#">数字・キーワードで見る<br />新都市企画</a>
            </li>
          </ul>
        </div>

        <ul class="footer__nav-list">
          <li class="footer__nav-item">
            <a href="#">募集要項・選考フロー</a>
          </li>
        </ul>
      </nav>
    </div>
    <div class="footer__bottom">
      <div class="footer__link-group">
        <a href="#" class="footer__link">コーポレートサイト</a>
        <a href="#" class="footer__link">プライバシーポリシー</a>
      </div>
      <small class="footer__copyright">©2024 NEW URBAN PROJECT CO.,LTD.</small>
    </div>
    <div class="footer__line">
      <svg viewBox="0 0 934 934">
        <path class="footer__line-top" d="M0 0 L934 0" />
        <path class="footer__line-left" d="M0 934 L0 0" />
      </svg>
    </div>
  </footer>
</body>

</html>