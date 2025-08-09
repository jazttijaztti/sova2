<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1.0" />
  <meta name="format-detection" content="telephone=no" />
  <meta name="robots" content="noindex" />
  <!-- meta情報 -->
  <title>新都市企画</title>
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
  <link rel="”icon”" href="" />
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

  <!-- 1240px以下のドロワー -->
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

  <main>
    <div class="main-mv layout-main-mv">
      <div class="main-mv__inner">
        <h1 class="main-mv__title title">
          <span class="title__main title__main--catch1">
            <span>人生を、</span>
          </span>
          <br />
          <span class="title__main title__main--catch2">
            <span>最大化する。</span>
          </span>
        </h1>
      </div>
      <div class="main-mv__visual is-show">
        <div class="main-mv__image">
          <picture class="main-mv__scene main-mv__scene--1">
            <source
              media="(min-width:751px)"
              srcset="<?php echo get_template_directory_uri(); ?>/assets/images/common/kv01_pc.webp" />
            <img
              src="<?php echo get_template_directory_uri(); ?>/assets/images/common/kv01_sp.webp"
              alt=""
              loading="lazy" />
          </picture>
          <picture class="main-mv__scene main-mv__scene--2">
            <source
              media="(min-width:751px)"
              srcset="<?php echo get_template_directory_uri(); ?>/assets/images/common/kv02_pc.webp" />
            <img
              src="<?php echo get_template_directory_uri(); ?>/assets/images/common/kv02_sp.webp"
              alt=""
              loading="lazy" />
          </picture>
          <picture class="main-mv__scene main-mv__scene--3">
            <source
              media="(min-width:751px)"
              srcset="<?php echo get_template_directory_uri(); ?>/assets/images/common/kv03_pc.webp" />
            <img
              src="<?php echo get_template_directory_uri(); ?>/assets/images/common/kv03_sp.webp"
              alt=""
              loading="lazy" />
          </picture>
          <div class="main-mv__shade"></div>
        </div>
        <div class="main-mv__text">
          <p class="main-mv__message">
            あなたは仕事に何を求めますか。<br />
            あなた自身の「ありたい姿」と<br />
            社会の「あるべき姿」を<br />
            ともに実現していく生き方を選びませんか。
          </p>
          <a class="main-mv__link arrow-link arrow-link--white" href="">
            <span class="arrow-link__icon"></span>
            <span class="arrow-link__text">詳しくみる</span>
          </a>
        </div>
      </div>
      <div class="main-mv__height-block"></div>
    </div>

    <section class="business layout-business">
      <div class="business__inner">
        <div class="business__content">
          <div class="business__content-left">
            <h2 class="business__title title">
              <span class="title__sub">our business</span><br />
              <span class="title__main">事業紹介</span>
            </h2>
            <p class="business__text">
              創業当時から変わらないことは、「都市空間のあるべき未来を追求する」という揺るぎない企業姿勢。<br />
              開発・再生・保有を軸に、レジンデンス・オフィスビル・商業施設・宿泊施設と、幅広く展開している事業についてご紹介します。
            </p>
            <a class="business__link arrow-link" href="">
              <span class="arrow-link__icon"></span>
              <span class="arrow-link__text">詳しくみる</span>
            </a>
          </div>
          <div class="business__gallery">
            <div class="business__gallery-image">
              <div class="business__gallery-scene business__gallery-scene--1">
                <img
                  src="<?php echo get_template_directory_uri(); ?>/assets/images/common/business_img01.webp"
                  alt=""
                  loading="lazy" />
              </div>
              <div class="business__gallery-scene business__gallery-scene--2">
                <img
                  src="<?php echo get_template_directory_uri(); ?>/assets/images/common/business_img02.webp"
                  alt=""
                  loading="lazy" />
              </div>
              <div class="business__gallery-scene business__gallery-scene--3">
                <img
                  src="<?php echo get_template_directory_uri(); ?>/assets/images/common/business_img03.webp"
                  alt=""
                  loading="lazy" />
              </div>
              <div class="business__gallery-scene business__gallery-scene--4">
                <img
                  src="<?php echo get_template_directory_uri(); ?>/assets/images/common/business_img04.webp"
                  alt=""
                  loading="lazy" />
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="people layout-people">
      <div class="people__inner">
        <div class="people__wrap">
          <div class="people__content">
            <h2 class="people__title title">
              <span class="title__sub">member</span><br />
              <span class="title__main">新都市企画で働く人々</span>
            </h2>
            <p class="people__text">
              自らの情熱を原動力に、人生を最大化する変革の機会をつかみ取ってきた新都市企画社員へのインタビューをご紹介します。<br />
              あなたらしく働く未来をイメージするヒントを見つけてみませんか。
            </p>
            <a class="people__arrow-link arrow-link" href="">
              <span class="arrow-link__icon"></span>
              <span class="arrow-link__text">詳しくみる</span>
            </a>
          </div>
          <div class="people__slider people-slider">
            <div class="people-slider__controls">
              <div class="swiper-pagination"></div>
              <div class="swiper-navigation">
                <div
                  class="swiper-button-prev"
                  tabindex="0"
                  role="button"
                  aria-label="Previous slide"></div>
                <div
                  class="swiper-button-next"
                  tabindex="0"
                  role="button"
                  aria-label="Next slide"></div>
              </div>
            </div>
            <div class="swiper js-people-swiper">
              <div
                class="swiper-wrapper mouse-stalker-target"
                data-text="VIEW">
                <a class="card swiper-slide" href="">
                  <div class="card__image">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/common/member_img02.webp"
                      alt="" />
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
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/common/member_img03.webp"
                      alt="" />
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
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/common/member_img04.webp"
                      alt="" />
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
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/common/member_img05.webp"
                      alt="" />
                  </div>
                  <div class="card__content">
                    <div class="card__text">
                      <span>首都圏事業部 事業企画1部<br />課長<br />2017年
                        入社</span>
                    </div>
                  </div>
                </a>
                <a class="card swiper-slide" href="">
                  <div class="card__image">
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/common/member_img06.webp"
                      alt="" />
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
                    <img
                      src="<?php echo get_template_directory_uri(); ?>/assets/images/common/member_img08.webp"
                      alt="" />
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
        </div>
      </div>
    </section>

    <div class="special-loop layout-special-loop">
      <div class="special-loop__inner scroll-target">
        <div class="line-horizontal"></div>
        <div class="line-horizontal line-horizontal--bottom"></div>

        <ul class="special-loop__list">
          <li class="special-loop__item">
            <div class="special-loop__img">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/marquee_img01.webp" alt="" />
            </div>
            <span class="special-loop__text">special</span>
          </li>
          <li class="special-loop__item">
            <div class="special-loop__img">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/marquee_img02.webp" alt="" />
            </div>
            <span class="special-loop__text">special</span>
          </li>
          <li class="special-loop__item">
            <div class="special-loop__img">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/marquee_img03.webp" alt="" />
            </div>
            <span class="special-loop__text">special</span>
          </li>
          <li class="special-loop__item">
            <div class="special-loop__img">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/marquee_img04.webp" alt="" />
            </div>
            <span class="special-loop__text">special</span>
          </li>
          <li class="special-loop__item">
            <div class="special-loop__img">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/marquee_img01.webp" alt="" />
            </div>
            <span class="special-loop__text">special</span>
          </li>
          <li class="special-loop__item">
            <div class="special-loop__img">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/marquee_img02.webp" alt="" />
            </div>
            <span class="special-loop__text">special</span>
          </li>
          <li class="special-loop__item">
            <div class="special-loop__img">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/marquee_img03.webp" alt="" />
            </div>
            <span class="special-loop__text">special</span>
          </li>
          <li class="special-loop__item">
            <div class="special-loop__img">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/marquee_img04.webp" alt="" />
            </div>
            <span class="special-loop__text">special</span>
          </li>
        </ul>
      </div>
    </div>

    <section class="special layout-special">
      <div class="special__inner">
        <div class="special__wrap">
          <h2 class="special__title title">
            <span class="title__sub">special contents</span><br />
            <span class="title__main">スペシャルコンテンツ</span>
          </h2>
          <p class="special__text">
            新都市企画を様々な角度から深掘りする<br />
            4つのスペシャルコンテンツをご用意しました。
          </p>
        </div>
      </div>
      <div class="special__gallery">
        <a class="special__content" href="#">
          <div class="special__image zoom-in scroll-target">
            <picture>
              <source
                media="(min-width:751px)"
                srcset="<?php echo get_template_directory_uri(); ?>/assets/images/common/special_img01_pc.webp" />
              <img
                src="<?php echo get_template_directory_uri(); ?>/assets/images/common/special_img01_sp.webp"
                alt=""
                loading="lazy" />
            </picture>
            <span class="special__number">01</span>
          </div>
          <div class="special__arrow-link arrow-link arrow-link--small">
            <span class="arrow-link__icon arrow-link__icon--small"></span>
            <span class="arrow-link__text arrow-link__text--large">求める人財像</span>
          </div>
        </a>
        <a class="special__content" href="#">
          <div class="special__image zoom-in scroll-target">
            <picture>
              <source
                media="(min-width:751px)"
                srcset="<?php echo get_template_directory_uri(); ?>/assets/images/common/special_img01_pc.webp" />
              <img
                src="<?php echo get_template_directory_uri(); ?>/assets/images/common/special_img01_sp.webp"
                alt=""
                loading="lazy" />
            </picture>
            <span class="special__number">02</span>
          </div>
          <div class="special__arrow-link arrow-link arrow-link--small">
            <span class="arrow-link__icon arrow-link__icon--small"></span>
            <span class="arrow-link__text arrow-link__text--large">企画営業 対談</span>
          </div>
        </a>
        <a class="special__content" href="#">
          <div class="special__image zoom-in scroll-target">
            <picture>
              <source
                media="(min-width:751px)"
                srcset="<?php echo get_template_directory_uri(); ?>/assets/images/common/special_img01_pc.webp" />
              <img
                src="<?php echo get_template_directory_uri(); ?>/assets/images/common/special_img01_sp.webp"
                alt=""
                loading="lazy" />
            </picture>
            <span class="special__number">03</span>
          </div>
          <div class="special__arrow-link arrow-link arrow-link--small">
            <span class="arrow-link__icon arrow-link__icon--small"></span>
            <span class="arrow-link__text arrow-link__text--large">上司×部下 対談 <small>（キャリア入社者×面接官）</small></span>
          </div>
        </a>
        <a class="special__content" href="#">
          <div class="special__image zoom-in scroll-target">
            <picture>
              <source
                media="(min-width:751px)"
                srcset="<?php echo get_template_directory_uri(); ?>/assets/images/common/special_img01_pc.webp" />
              <img
                src="<?php echo get_template_directory_uri(); ?>/assets/images/common/special_img01_sp.webp"
                alt=""
                loading="lazy" />
            </picture>
            <span class="special__number">04</span>
          </div>
          <div class="special__arrow-link arrow-link arrow-link--small">
            <span class="arrow-link__icon arrow-link__icon--small"></span>
            <span class="arrow-link__text arrow-link__text--large">外から見た新都市企画<br class="u-mobile" />
              <small>（新都市企画×ヒューリック×三菱地所リアルエステートサービス）</small>
            </span>
          </div>
        </a>
      </div>
    </section>

    <section class="environment layout-environment">
      <div class="environment__inner scroll-target">
        <!-- ボーダー要素を追加 -->
        <div class="line-horizontal"></div>

        <div class="environment__wrap">
          <h2 class="environment__title title">
            <span class="title__sub">environment / culture</span><br />
            <span class="title__main">働く環境・カルチャー</span>
          </h2>
          <p class="environment__text">
            新都市企画での働き方、人事制度、福利厚生などをご紹介します。
          </p>
        </div>

        <!-- environment__wrapの下に線を追加 -->

        <div class="environment__content">
          <!-- コンテンツ下の線 -->
          <div class="line-horizontal"></div>

          <a class="environment__left" href="#">
            <div class="environment__image">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/culture_img01.webp" alt="" />
            </div>
            <div
              class="environment__arrow-link arrow-link arrow-link--environment">
              <span
                class="arrow-link__icon arrow-link__icon--environment"></span>
              <span class="arrow-link__text arrow-link__text--environment">ワークスタイル</span>
            </div>
          </a>

          <!-- 左右の間の縦線 -->
          <div class="line-vertical line-vertical--center u-desktop"></div>

          <a class="environment__right" href="#">
            <div class="line-horizontal u-mobile"></div>
            <div class="environment__image">
              <img
                src="<?php echo get_template_directory_uri(); ?>/assets/images/common/culture_img02_coming.webp"
                alt="" />
            </div>
            <div
              class="environment__arrow-link arrow-link arrow-link--environment">
              <span
                class="arrow-link__icon arrow-link__icon--environment"></span>
              <span class="arrow-link__text arrow-link__text--environment">数字・キーワードで見る新都市企画</span>
            </div>
          </a>
          <div class="line-horizontal line-horizontal--bottom"></div>
        </div>
      </div>
    </section>

    <section class="recruit layout-recruit">
      <div class="recruit__inner">
        <h2 class="recruit__title title">
          <span class="title__sub">requirement</span><br />
          <span class="title__main">募集要項・選考フロー</span>
        </h2>
        <div class="recruit__wrap">
          <p class="recruit__text">
            一緒に情熱を発揮し、価値創造していく仲間を求めています。
          </p>
          <a class="recruit__arrow-link arrow-link" href="#">
            <span class="arrow-link__icon"></span>
            <span class="arrow-link__text">詳しくみる</span>
          </a>
        </div>
      </div>
    </section>

    <a
      href="#"
      class="entry-banner layout-entry-banner mouse-stalker-target"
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