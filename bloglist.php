<?php

/**
 * Template Name: ブログ一覧
 * Description: A template for displaying a list of blog posts.
 */
?>
<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1.0" />
  <meta name="format-detection" content="telephone=no" />
  <meta name="robots" content="noindex" />
  <!-- meta情報 -->
  <title>新都市企画 | 一覧ページ</title>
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

  <div class="line-visual">
    <svg viewBox="0 0 100 100">
      <path class="bottom-line" d="M5 75 L95 75" />
      <!-- 左から右 -->
      <path class="right-line" d="M95 75 L95 5" />
      <!-- 下から上 -->
    </svg>
  </div>

  <main>
    <section class="sub-business layout-sub-business">
      <div class="sub-business__inner scroll-target">
        <div class="sub-business__content">
          <h1 class="sub-business__title title">
            <span class="title__sub">our business</span><br />
            <span class="title__main">事業紹介</span>
          </h1>
          <p class="sub-business__text">
            その街のニーズにあったレジデンス、商業施設、ホテル、オフィス開発などを幅広く展開しています。近年では開発した施設に私たちの想いを吹き込むべく、セルフストレージや、シェアオフィス、インドアゴルフレンジ、都市型サウナなど、新規事業にも着手しています。
          </p>
        </div>
      </div>
    </section>


    <section class="sub-property layout-sub-property">
      <div class="sub-property__inner scroll-target">
        <div class="line-horizontal"></div>
        <h2 class="sub-property__title title">
          <span class="title__main title__main--small">不動産開発事業</span>
        </h2>
        <p class="sub-property__text">
          レジデンス・オフィス・商業・ホテル等の多種多様なアセットで、地域の特性や需要に合わせた不動産開発を提案します。その都市に暮らす人、働く人、訪れる人、社会にとって、資産となる高付加価値な不動産を創出します。
        </p>
        <?php
        $q = new WP_Query(array(
          'post_type'      => 'post',
          'post_status'    => 'publish',
          'posts_per_page' => $ppp,
          'paged'          => $paged,
          'orderby'        => 'date',
          'order'          => 'DESC',
        )); ?>
        <?php if ($q->have_posts()) : ?>
          <?php while ($q->have_posts()) : $q->the_post(); ?>
            <div class="sub-property__gallery slider-gallery">
              <div class="slider-gallery__swiper">
                <div class="slider-gallery__wrap">
                  <div class="slider-gallery__controls u-desktop">
                    <div class="swiper-pagination"></div>
                    <div class="swiper-navigation">
                      <div
                        class="swiper-button-next"
                        tabindex="0"
                        role="button"
                        aria-label="Next slide"></div>
                      <div
                        class="swiper-button-prev"
                        tabindex="0"
                        role="button"
                        aria-label="Previous slide"></div>
                    </div>
                  </div>
                  <div class="swiper js-sub-property-swiper">
                    <ul class="swiper-wrapper">
                      <li class="swiper-slide">
                        <img
                          src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-1.webp"
                          alt="" />
                      </li>
                      <li class="swiper-slide">
                        <img
                          src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-1.webp"
                          alt="" />
                      </li>
                      <li class="swiper-slide">
                        <img
                          src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-1.webp"
                          alt="" />
                      </li>
                      <li class="swiper-slide">
                        <img
                          src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-2.webp"
                          alt="" />
                      </li>
                      <li class="swiper-slide">
                        <img
                          src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-3.webp"
                          alt="" />
                      </li>
                      <li class="swiper-slide">
                        <img
                          src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-4.webp"
                          alt="" />
                      </li>
                      <li class="swiper-slide">
                        <img
                          src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-5.webp"
                          alt="" />
                      </li>
                      <li class="swiper-slide">
                        <img
                          src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-6.webp"
                          alt="" />
                      </li>
                      <li class="swiper-slide">
                        <img
                          src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-7.webp"
                          alt="" />
                      </li>
                      <li class="swiper-slide">
                        <img
                          src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-8.webp"
                          alt="" />
                      </li>
                      <li class="swiper-slide">
                        <img
                          src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-9.webp"
                          alt="" />
                      </li>
                      <li class="swiper-slide">
                        <img
                          src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-10.webp"
                          alt="" />
                      </li>
                    </ul>
                  </div>
                </div>
              </div>

              <div class="slider-gallery__content">
                <div class="slider-gallery__tab">
                  <h3 class="slider-gallery__tab-title">
                    都市型収益レジデンス開発zz
                  </h3>
                </div>
                <div class="slider-gallery__logo">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/home/logo_standz.webp" alt="" />
                </div>
                <p class="slider-gallery__text">
                  <?php echo the_title(); ?>
                </p>
              </div>
            </div>
          <?php endwhile; ?>
          <?php endif; wp_reset_postdata(); ?>
        <?php endif; ?>
      </div>
    </section>

    <!--
    <section class="sub-property-renewal layout-sub-property-renewal">
      <div class="sub-property-renewal__inner scroll-target">
        <div class="line-horizontal"></div>
        <h2 class="sub-property-renewal__title title">
          <span class="title__main title__main--small">不動産再生事業</span>
        </h2>

        <div class="sub-property-renewal__gallery">
          <div class="sub-property-renewal__image">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-1.webp" alt="" />
          </div>
          <div class="sub-property-renewal__content">
            <div class="sub-property-renewal__logo">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/home/logo_standz.webp" alt="" />
            </div>
            <p class="sub-property-renewal__text">
              歴史を受け継ぎながら、人に優しい都市環境、空間を創造する不動産再生を提案します。既存の不動産に対して開発事業で蓄積したノウハウを活かし、快適で機能性の高いリノベーションを施すことで、収益性に優れた収益不動産を提供します。
            </p>
          </div>
        </div>
      </div>
    </section>

    <section class="sub-property-holding layout-sub-property-holding">
      <div class="sub-property-holding__inner scroll-target">
        <div class="line-horizontal"></div>
        <h2 class="sub-property-holding__title title">
          <span class="title__main title__main--small">不動産保有事業</span>
        </h2>

        <div class="sub-property__gallery slider-gallery">
          <div class="slider-gallery__swiper">
            <div class="slider-gallery__wrap">
              <div class="slider-gallery__controls u-desktop">
                <div class="swiper-pagination"></div>
                <div class="swiper-navigation">
                  <div
                    class="swiper-button-next"
                    tabindex="0"
                    role="button"
                    aria-label="Next slide"></div>
                  <div
                    class="swiper-button-prev"
                    tabindex="0"
                    role="button"
                    aria-label="Previous slide"></div>
                </div>
              </div>
              <div class="swiper js-sub-property-swiper">
                <ul class="swiper-wrapper">
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-1.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-1.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-1.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-2.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-3.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-4.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-5.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-6.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-7.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-8.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-9.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-10.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-6.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-11.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-12.webp"
                      alt="" />
                  </li>
                </ul>
              </div>
            </div>
          </div>
          <div class="slider-gallery__content">
            <p class="slider-gallery__text slider-gallery__text--margin">
              都心好立地を厳選し、高品質かつ高収益性を強みとした都市型収益レジデンス『STANDZ（スタンズ）』シリーズの開発を手掛けています。
            </p>
          </div>
        </div>
      </div>
    </section>

    <section class="sub-property-new layout-sub-property-new">
      <div class="sub-property-new__inner scroll-target">
        <div class="line-horizontal"></div>
        <h2 class="sub-property-new__title title">
          <span class="title__main title__main--small">新規事業</span>
        </h2>
        <p class="sub-property-new__text">
          その都市に暮らす人、働く人、訪れる人、社会に対して新しい価値提供をしていくことで、不動産開発の新しいビジネスモデルを追求したい、そう考える新都市企画では、時代のニーズを先取る新たな事業領域への挑戦を、創業以来続けてきました。近年も新たな事業がスタートしています。
        </p>
        <div class="sub-property-new__gallery slider-gallery">
          <div class="slider-gallery__swiper">
            <div class="slider-gallery__wrap">
              <div class="slider-gallery__controls u-desktop">
                <div class="swiper-pagination"></div>
                <div class="swiper-navigation">
                  <div
                    class="swiper-button-next"
                    tabindex="0"
                    role="button"
                    aria-label="Next slide"></div>
                  <div
                    class="swiper-button-prev"
                    tabindex="0"
                    role="button"
                    aria-label="Previous slide"></div>
                </div>
              </div>
              <div class="swiper js-sub-property-swiper">
                <ul class="swiper-wrapper">
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-1.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-1.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-1.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-2.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-3.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-4.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-5.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-6.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-7.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-8.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-9.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-10.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-6.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-11.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-12.webp"
                      alt="" />
                  </li>
                </ul>
              </div>
            </div>
          </div>

          <div class="slider-gallery__content">
            <div class="slider-gallery__tab">
              <h3 class="slider-gallery__tab-title">
                都市型収益レジデンス開発
              </h3>
            </div>
            <div class="slider-gallery__logo">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/home/logo_standz.webp" alt="" />
            </div>
            <p class="slider-gallery__text">
              都心好立地を厳選し、高品質かつ高収益性を強みとした都市型収益レジデンス『STANDZ（スタンズ）』シリーズの開発を手掛けています。
            </p>
          </div>
        </div>
        <div class="sub-property-new__gallery slider-gallery">
          <div class="slider-gallery__swiper">
            <div class="slider-gallery__wrap">
              <div class="slider-gallery__controls u-desktop">
                <div class="swiper-pagination"></div>
                <div class="swiper-navigation">
                  <div
                    class="swiper-button-next"
                    tabindex="0"
                    role="button"
                    aria-label="Next slide"></div>
                  <div
                    class="swiper-button-prev"
                    tabindex="0"
                    role="button"
                    aria-label="Previous slide"></div>
                </div>
              </div>
              <div class="swiper js-sub-property-swiper">
                <ul class="swiper-wrapper">
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-1.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-1.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-1.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-2.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-3.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-4.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-5.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-6.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-7.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-8.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-9.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-10.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-6.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-11.webp"
                      alt="" />
                  </li>
                  <li class="swiper-slide">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-12.webp"
                      alt="" />
                  </li>
                </ul>
              </div>
            </div>
          </div>

          <div class="slider-gallery__content">
            <div class="slider-gallery__tab">
              <h3 class="slider-gallery__tab-title">
                都市型収益レジデンス開発
              </h3>
            </div>
            <div class="slider-gallery__logo">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/home/logo_standz.webp" alt="" />
            </div>
            <p class="slider-gallery__text">
              都心好立地を厳選し、高品質かつ高収益性を強みとした都市型収益レジデンス『STANDZ（スタンズ）』シリーズの開発を手掛けています。
            </p>
          </div>
        </div>
        <div class="sub-property-new__gallery">
          <div class="sub-property-new__image">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/home/development_img1-1.webp" alt="" />
          </div>
          <div class="sub-property-new__content">
            <div class="sub-property-new__logo">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/home/logo_standz.webp" alt="" />
            </div>
            <p class="sub-property-new__text">
              歴史を受け継ぎながら、人に優しい都市環境、空間を創造する不動産再生を提案します。既存の不動産に対して開発事業で蓄積したノウハウを活かし、快適で機能性の高いリノベーションを施すことで、収益性に優れた収益不動産を提供します。
            </p>
          </div>
        </div>
      </div>
    </section>
-->
    <section class="sub-environment layout-sub-environment">
      <div class="sub-environment__inner scroll-target">
        <!-- ボーダー要素を追加 -->

        <div class="sub-environment__content">
          <div class="line-horizontal"></div>

          <a class="sub-environment__left" href="#">
            <div class="sub-environment__image">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/culture_img01.webp" alt="" />
            </div>
            <div class="sub-environment__link">
              <div class="sub-environment__wrap">
                <div class="sub-environment__text-wrap">
                  <span class="sub-environment__text-sub">事業実績一覧をみる</span>
                  <span class="sub-environment__text">実績紹介</span>
                </div>
                <span class="sub-environment__icon"></span>
              </div>
            </div>
          </a>

          <!-- 左右の間の縦線 -->
          <div class="line-vertical line-vertical--center u-desktop"></div>

          <a class="sub-environment__right" href="#">
            <div class="line-horizontal u-mobile"></div>
            <div class="sub-environment__image">
              <img
                src="<?php echo get_template_directory_uri(); ?>/assets/images/common/culture_img02_coming.webp"
                alt="" />
            </div>

            <div class="sub-environment__link">
              <div class="sub-environment__wrap">
                <div class="sub-environment__text-wrap">
                  <span class="sub-environment__text-sub">個性を、解き放つ。<br
                      class="u-mobile" />それはプロジェクトを知ればよく分かる。</span>
                  <span class="sub-environment__text">プロジェクトストーリー</span>
                </div>
                <span class="sub-environment__icon"></span>
              </div>
            </div>
          </a>
        </div>
      </div>
    </section>

    <a
      href="#"
      class="entry-banner layout-entry-banner layout-entry-banner--sub mouse-stalker-target"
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
              <a href="#">数字・キーワードで見る<br class="u-desktop" />新都市企画</a>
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