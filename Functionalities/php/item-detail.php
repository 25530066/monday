<?php

// Assignment: Final Project Part II
// Group: 3
// Author: Zihan Liu
// Student ID: 25529580
// Date: 2026-12-01
// Purpose: Read one participant and its registration details using a URL ID.

    /* load items */
require __DIR__ . "/../includes/items.php";
    /* data */
$items = loadItems();
    /* item */
$item = null;
    /* error */
$errorMessage = "";

// Accept a single positive numeric ID. Do not use the ID as a file path.
    /* id check */
if (!isset($_GET["id"]) || !is_string($_GET["id"])) {
    /* missing id */
    http_response_code(400);
    $errorMessage = "請先從參加者列表選擇一個項目。";
} else {
    $id = trim($_GET["id"]);
    if ($id === "" || !ctype_digit($id) || $id === "0") {
        /* bad id format */
        http_response_code(400);
        $errorMessage = "項目編號格式不正確，請返回列表重新選擇。";
    } else {
        /* find item */
        $item = findItemById($items, $id);
        /* not found */
        if ($item === null) {
            http_response_code(404);
            $errorMessage = "找不到這個項目，請返回參加者列表。";
        } elseif (!isset($item->detail)) {
            /* no detail */
            http_response_code(500);
            $errorMessage = "詳細資料尚未準備好，請確認已更新 data/items.xml。";
            $item = null;
        }
    }
}

    /* page title */
$pageTitle = "登記資料";
    /* banner */
$banner = "../img/who-can-join-desktop.jpg";
    /* item meta */
if ($item !== null) {
    $pageTitle = (string) $item->detail->heading;
    $banner = "../" . (string) $item->detail->banner;
}

    /* php end */
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo escapeHtml($pageTitle); ?> - 醫健通</title>
  <link rel="icon" href="../img/title.avif">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX"
        crossorigin="anonymous">
  <style>
    /* Shared header and footer styles. */

    /* top buttons */
    .top-bt {
      width: 5em;
      height: 2.2em;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 0;
      border: 0;
      background: none;
      color: black;
      text-decoration: none;
      font: inherit;
      cursor: pointer;
    }

    /* page margin */
    .margin { margin-inline: 50px; }

    /* nav row */
    .i {
      display: flex;
      flex-wrap: nowrap;
      align-items: center;
      justify-content: space-between;
      margin-inline: 50px;
    }

    /* nav links */
    .i a {
      color: #021250;
      white-space: nowrap;
      padding: 0;
      text-decoration: none;
    }

     



   
    /* body padding */
    body { padding-top: 150px; }
  

    /* Registration detail styles. */

    /* eh page base */
    .eh-page {
      margin: 0;
      color: #333333;
      background-color: white;
      font-family: Arial, "Microsoft JhengHei", sans-serif;
      font-size: 16px;
      line-height: 1.6;
    }
    /* paragraph spacing */
    .eh-page p {
      margin-top: 8px;
      margin-bottom: 12px;
    }
    /* button reset */
    .eh-page button {
      font-family: inherit;
      font-size: 14px;
      opacity: 1;
    }
    /* clear float */
    .eh-clear {
      clear: both;
    }
    /* eh header */
    .eh-header {
      padding: 8px 3% 0;
      border-top: 3px solid #63aab5;
    }
    /* logo */
    .eh-logo {
      float: left;
      color: #174d71;
      font-size: 24px;
    }
    /* logo image */
    .eh-logo img {
      width: 75px;
      vertical-align: middle;
      margin-right: 12px;
    }
    /* tools */
    .eh-tools {
      float: right;
      margin-top: 14px;
      font-size: 14px;
    }
    /* menu */
    .eh-menu {
      padding-top: 8px;
      padding-bottom: 8px;
    }
    /* menu span */
    .eh-menu span {
      display: inline-block;
      margin-right: 26px;
      padding: 8px 0;
      color: #233b50;
    }
    /* active tab */
    .eh-menu .eh-active {
      border-bottom: 2px solid #b46658;
    }
    /* menu button */
    .eh-menu button {
      float: right;
      margin-top: 5px;
    }
    /* blue button */
    .eh-button {
      display: inline-block;
      padding: 5px 13px;
      border: 0;
      border-radius: 3px;
      background-color: #0750a0;
      color: white;
      font-size: 14px;
      line-height: 1.5;
      text-decoration: none;
    }
    /* banner */
    .eh-banner {
      height: 180px;
      background-color: #edf7fa;
      background-position: center;
      background-repeat: no-repeat;
      background-size: auto 180px;
    }
    /* container */
    .eh-container {
      width: 90%;
      max-width: 1140px;
      margin-left: auto;
      margin-right: auto;
    }
    /* banner title */
    .eh-banner h1 {
      margin: 0;
      padding-top: 63px;
      font-size: 30px;
      font-weight: normal;
      color: #18212b;
    }
    /* tabs */
    .eh-tabs {
      background-color: #074596;
      text-align: center;
      padding-top: 4px;
    }
    /* tab span */
    .eh-tabs span {
      display: inline-block;
      padding: 9px 12px;
      color: white;
    }
    /* current tab */
    .eh-tabs .eh-current {
      background-color: white;
      color: #234c7e;
      border-radius: 4px 4px 0 0;
    }
    /* actions */
    .eh-actions {
      margin: 10px 0 18px;
      text-align: right;
    }
    /* action button */
    .eh-actions button {
      border: 0;
      background-color: white;
      color: #8b6651;
    }
    /* blue text */
    .eh-blue {
      color: #3f689a;
    }
    /* h2 style */
    .eh-page h2 {
      font-size: 24px;
      font-weight: normal;
    }
    /* hotline box */
    .eh-hotline {
      width: 76%;
      margin-top: 36px;
      margin-bottom: 30px;
      padding: 24px 2%;
      background-color: #edf5f7;
    }
    /* phone icon */
    .eh-phone-icon {
      float: left;
      margin-right: 18px;
      padding: 12px;
      border-radius: 15px;
      background-color: #00a7b6;
      color: white;
      font-size: 24px;
    }
    /* phone text */
    .eh-phone-text {
      float: left;
    }
    /* phone title */
    .eh-phone-text h2 {
      margin: 0 0 8px;
      font-size: 22px;
    }
    /* phone text */
    .eh-phone-text p {
      margin: 0;
    }
    /* phone number */
    .eh-number {
      margin-left: 20px;
      color: #27568d;
      font-size: 26px;
    }
    /* contact box */
    .eh-contact {
      float: right;
      padding: 10px 0 10px 16px;
      border-left: 1px solid #bbcbd1;
      color: #3f689a;
      font-size: 14px;
    }
    /* back link */
    .eh-back {
      margin: 12px 3%;
      text-align: right;
      font-size: 13px;
      color: #27568d;
    }
    /* footer */
    .eh-footer {
      padding: 24px 3%;
      border-top: 4px solid #234d96;
      background-color: #fafafa;
      font-size: 13px;
    }
    /* footer left */
    .eh-footer-left {
      float: left;
    }
    /* footer right */
    .eh-footer-right {
      float: right;
    }

    /* banner image */
    .eh-banner {
      background-image: url("../img/hcp-how-to-join-desktop.jpg");
    }
    /* intro text */
    .eh-intro {
      padding: 10px 0 20px;
      text-align: center;
      font-size: 20px;
    }
    /* section */
    .eh-section {
      padding: 26px 16px;
    }
    /* section title */
    .eh-section h2 {
      margin-top: 0;
      margin-bottom: 24px;
    }
    /* document area */
    .eh-document-area {
      background-color: #f2f6f7;
    }
    /* document column */
    .eh-document {
      float: left;
      width: 33.333%;
    }
    /* document content */
    .eh-document-content {
      min-height: 490px;
      padding: 18px;
      border: 1px solid #dddddd;
    }
    /* document list */
    .eh-document ul {
      padding-left: 22px;
    }
    /* document item */
    .eh-document li {
      margin-bottom: 12px;
    }
    /* document image */
    .eh-document img {
      display: block;
      width: 140px;
      max-width: 100%;
      margin-top: 16px;
      margin-left: auto;
    }
    /* update tag */
    .eh-update {
      padding: 2px 8px;
      background-color: #bf2029;
      color: white;
      font-size: 13px;
    }
    /* center text */
    .eh-center {
      text-align: center;
    }
    /* step column */
    .eh-step {
      float: left;
      width: 20%;
      text-align: center;
    }
    /* step image */
    .eh-step img {
      width: 90px;
      height: 90px;
    }
    /* step text */
    .eh-step p {
      padding: 0 8px;
      font-size: 14px;
    }
    /* technical area */
    .eh-technical {
      background-color: #edf5f7;
    }
    /* setup row */
    .eh-setup {
      padding: 18px 0;
    }
    /* setup image */
    .eh-setup img {
      float: left;
      width: 90px;
      height: 90px;
    }
    /* setup text */
    .eh-setup-text {
      margin-left: 120px;
      min-height: 90px;
    }
    /* account block */
    .eh-account {
      margin-top: 12px;
      padding-top: 28px;
      border-top: 1px solid #c4d1d6;
    }
    /* gift column */
    .eh-gift {
      float: left;
      width: 25%;
      text-align: center;
    }
    /* gift image */
    .eh-gift img {
      width: 90px;
      height: 90px;
    }
    /* gift text */
    .eh-gift p {
      padding: 0 14px;
      font-size: 14px;
    }
    /* faq title */
    .eh-faq-title h2 {
      float: left;
    }
    /* faq button */
    .eh-faq-title button {
      float: right;
    }
    /* question */
    .eh-question {
      padding: 18px 8px;
      border-bottom: 1px solid #7c93ac;
    }

    /* mobile 760px */
    @media (max-width: 760px) {
      .eh-logo, .eh-tools, .eh-phone-text, .eh-contact, .eh-footer-left, .eh-footer-right {
        float: none;
      }
      .eh-tools {
        margin-bottom: 10px;
      }
      .eh-menu span {
        margin-right: 14px;
      }
      .eh-menu button {
        float: none;
      }
      .eh-tabs span {
        padding: 6px 8px;
      }
      .eh-hotline {
        width: auto;
      }
      .eh-contact {
        margin-top: 14px;
        padding-left: 0;
        border: 0;
      }
      .eh-phone-text {
        margin-left: 78px;
      }
      .eh-number {
        display: block;
        margin-left: 0;
        font-size: 22px;
      }
      .eh-card, .eh-document {
        float: none;
        width: 100%;
        margin-bottom: 20px;
      }
      .eh-card-content, .eh-document-content {
        min-height: 0;
      }
      .eh-step, .eh-gift {
        width: 50%;
        min-height: 190px;
      }
      .eh-setup img {
        width: 65px;
        height: 65px;
      }
      .eh-setup-text {
        margin-left: 82px;
      }
    }
  
    /* box sizing */
    .eh-page, .eh-section, .eh-document, .eh-document-content, .eh-step, .eh-gift, .eh-setup, .eh-setup-text, .eh-hotline, .eh-phone-icon, .eh-contact, .eh-button { box-sizing: content-box; }
    /* h2 line height */
    .eh-page h2 { line-height: 1.5; }
    /* disabled button */
    .eh-page button:disabled { opacity: 1; }

    /* detail summary */
      .eh-detail-summary { margin: 24px 0; }
    /* detail source */
    .eh-detail-source { margin: 20px 0; }
    /* detail banner */
    .eh-detail-banner { position: relative; overflow: hidden; }
    /* banner image */
    .eh-detail-banner > img { position: absolute; width: 100%; height: 180px; object-fit: cover; }
    /* banner container */
    .eh-detail-banner > .eh-container { position: relative; }
    /* detail context */
    .eh-detail-context { color: #0750a0; }
    /* mobile 760px */
    @media (max-width: 760px) {
      .eh-banner h1 { padding-top: 45px; font-size: 22px; }
    }
    /* page styles end */
  </style>
  <link rel="stylesheet" href="../css/team-layout.css">
</head>
<body>
  <!-- body start -->
  <!-- Shared header. -->
  <!-- header -->
<header class="position-fixed top-0 end-0 start-0 bg-white text-blue sticky-top">
    <!-- top border -->
    <hr style="border: 0; border-top: 3px solid #5BC0BE; margin: 0 0 5px; opacity: 1;">
    <!-- logo row -->
    <div class="container-fluid d-flex flex-wrap justify-content-between align-items-center gap-2 py-2">
        <div class="d-flex align-items-center gap-3">
          <!-- brand -->
          <a href="final-project-frontend.php"><img src="../img/logo.avif" alt="logo" class="d-block" style="height: 48px"></a>
          <a href="final-project-frontend.php" class="brand-link fs-4"style="color:inherit; text-decoration:none;">原子健康系統</a>
        </div>

        <!-- top tools -->
        <div class="d-flex flex-wrap align-items-center gap-2">
          <a href="#" class="top-bt">文字大小</a>
          <a href="#" class="top-bt">Eng</a>
          <span>|</span>
          <a href="#" class="top-bt">简体</a>
          <input type="text" placeholder="搜尋🔍" class="top-bt border rounded px-2 w-auto">
        </div>
      </div>
    <!-- nav menu -->
    <nav class="container-fluid d-flex flex-wrap justify-content-between align-items-center gap-2 pb-2">
        <div class="d-flex flex-wrap gap-3">
          <a href="who-can-join.php" class="white-space: nowrap;"style="color:inherit; text-decoration:none;">什麽是醫健通</a>
          <a href="item-detail.php?id=1" class="white-space: nowrap;"style="color:inherit; text-decoration:none;">你和家人</a>
          <a href="item-detail.php?id=2" class="white-space: nowrap;"style="color:inherit; text-decoration:none;">醫護機構和專業人員</a>
          <a href="#" class="white-space: nowrap;"style="color:inherit; text-decoration:none;">醫健通流動應用程式</a>
          <a href="#" class="white-space: nowrap;"style="color:inherit; text-decoration:none;">最新消息</a>
          <a href="contect_copy.php" class="white-space: nowrap;"style="color:inherit; text-decoration:none;">聯絡我們</a>
        </div>
        <a href="login.php" class="btn btn-primary"style="color:inherit; text-decoration:none;">立刻登記</a>
      </nav>


  </header>
  <!-- header end -->
  <!-- Display the selected XML record or a useful error message. -->
  <!-- main -->
  <main class="eh-page" id="page-top">
    <!-- banner -->
    <div class="eh-banner eh-detail-banner">
      <!-- banner image -->
      <img src="<?php echo escapeHtml($banner); ?>" alt="">
      <div class="eh-container"><h1>如何登記</h1></div>
    </div>
    <?php if ($item !== null && (string) $item->id === "2") { ?>
    <!-- tabs -->
    <div class="eh-tabs">
        <span>概覽</span>
        <span class="eh-current">如何登記</span>
        <span>技術要求</span>
        <span>eHealth Pro</span>
        <span>資源</span>
        <span>支援</span>
      </div>
    <?php } else { ?>
    <div class="eh-tabs"><span class="eh-current">如何登記</span></div>
    <?php } ?>
    <!-- container -->
    <div class="eh-container">
      <!-- back link -->
      <p class="eh-detail-summary"><a href="who-can-join.php">返回誰可參加</a></p>

      <!-- error case -->
      <?php if ($errorMessage !== "") { ?>
        <p role="alert"><?php echo escapeHtml($errorMessage); ?></p>
      <?php } else { ?>
      <!-- content case -->
        <p class="eh-detail-context"><?php echo escapeHtml($item->title); ?></p>
        <p class="eh-intro"><?php echo escapeHtml($item->detail->intro); ?></p>

        <!-- Each XML section contains a heading and a list of content blocks. -->
        <!-- section loop -->
        <?php foreach ($item->detail->sections->section as $section) { ?>
          <?php
          // Map known layouts to existing CSS classes.
          $layout = (string) $section->layout;
          $sectionClass = "eh-section";
          $blockClass = "eh-detail-block";
          $contentClass = "eh-detail-text";
          if ($layout === "documents") {
              $sectionClass = "eh-section eh-document-area";
              $blockClass = "eh-document";
              $contentClass = "eh-document-content";
          } elseif ($layout === "steps") {
              $blockClass = "eh-step";
          } elseif ($layout === "technical") {
              $sectionClass = "eh-section eh-technical";
              $blockClass = "eh-setup";
              $contentClass = "eh-setup-text";
          } elseif ($layout === "gifts") {
              $blockClass = "eh-gift";
          } elseif ($layout === "questions") {
              $blockClass = "eh-question";
          }
          ?>
          <!-- section -->
          <section class="<?php echo escapeHtml($sectionClass); ?>">
            <h2<?php if ($layout === "steps" || $layout === "gifts") { echo ' class="eh-center"'; } ?>><?php echo escapeHtml($section->heading); ?></h2>
            <!-- block loop -->
            <?php foreach ($section->blocks->block as $block) { ?>
              <div class="<?php echo escapeHtml($blockClass); ?>">
                <?php if ($layout !== "documents" && (string) $block->image !== "") { ?>
                  <img src="<?php echo escapeHtml("../" . $block->image); ?>" alt="<?php echo escapeHtml($block->caption); ?>">
                <?php } ?>
                <!-- text block -->
                <div class="<?php echo escapeHtml($contentClass); ?>">
                  <?php foreach ($block->paragraphs->paragraph as $paragraph) { ?>
                    <p><?php echo escapeHtml($paragraph); ?></p>
                  <?php } ?>
                  <?php if (count($block->points->point) > 0) { ?>
                    <ul>
                      <?php foreach ($block->points->point as $point) { ?>
                        <li><?php echo escapeHtml($point); ?></li>
                      <?php } ?>
                    </ul>
                  <?php } ?>
                  <?php foreach ($block->buttons->button as $button) { ?>
                    <button type="button" class="eh-button" disabled><?php echo escapeHtml($button); ?></button>
                  <?php } ?>
                  <?php if ($layout === "documents" && (string) $block->image !== "") { ?>
                    <img src="<?php echo escapeHtml("../" . $block->image); ?>" alt="<?php echo escapeHtml($block->caption); ?>">
                  <?php } ?>
                </div>
                <div class="eh-clear"></div>
              </div>
            <?php } ?>
            <div class="eh-clear"></div>
          </section>
        <?php } ?>

        <!-- source -->
        <p class="eh-detail-source">
          資料來源：
          <a href="<?php echo escapeHtml($item->detail->source); ?>" target="_blank" rel="noopener noreferrer">醫健通官方登記頁面</a>
        </p>
        <!-- hotline -->
        <div class="eh-hotline">
          <div class="eh-phone-icon">Tel</div>
          <div class="eh-phone-text">
            <h2>查詢熱線</h2>
            <p class="eh-number"><?php echo escapeHtml($item->detail->phone); ?></p>
          </div>
          <div class="eh-clear"></div>
        </div>
      <?php } ?>
    </div>
    <!-- back to top -->
    <div class="eh-back"><a href="#page-top">返回頁頂</a></div>
  </main>
  <!-- main end -->
  <!-- Shared footer. -->
  <!-- footer -->
<footer>
    <!-- footer rule -->
    <div class="margin">
      <hr>
      <div class="container-fluid">
        <div class="row">
          <div class="container details">
            <!-- footer logos left -->
            <div style="float: left;">
              <div class="icons">
                <a href="https://www.ehealth.gov.hk/tc/whats-new/events/20170331-ehrss-won-hkict-award-2017.html">
                  <img
                    src="https://plus.unsplash.com/premium_photo-1711134826471-437ee57e8455?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D"
                    alt="電子健康紀錄互通系統獲2017香港資訊及通訊科技獎" title="電子健康紀錄互通系統獲2017香港資訊及通訊科技獎" style="height: 60px;
    width: auto;  object-fit: contain;"></a>
                <a href="http://www.info.gov.hk/gia/general/201712/11/P2017121100684.htm" target="_blank"
                  rel="noopener noreferrer">
                  <img
                    src="https://images.unsplash.com/photo-1655199798186-23a85b12c4e4?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D"
                    alt="電子健康紀錄互通系統獲亞太資訊及通訊科技大獎" title="電子健康紀錄互通系統獲亞太資訊及通訊科技大獎" style="height: 60px;
    width: auto; object-fit: contain;"></a>
                <a href="http://www.info.gov.hk/gia/general/201802/20/P2018022000285.htm" target="_blank"
                  rel="noopener noreferrer">
                  <img
                    src="https://images.unsplash.com/photo-1683117927786-f146451082fb?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D"
                    alt="互通系統獲國際資訊及通訊科技奬項" title="互通系統獲國際資訊及通訊科技奬項"
                    style="height: 60px;  width: auto; object-fit: contain;"></a>
              </div>
            </div>
            <!-- footer logos right -->
            <div style="float: right;">
              <div class="icons">
                <a href="http://www.w3.org/WAI/WCAG2AA-Conformance" target="_blank" rel="noopener noreferrer">
                  <img
                    src="https://images.unsplash.com/photo-1612810806695-30f7a8258391?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D"
                    alt="符合萬維網聯盟有關無障礙網頁設計指引中2.1AA級別的要求" title="符合萬維網聯盟有關無障礙網頁設計指引中2.1AA級別的要求"
                    style="height: 60px;  width: auto; object-fit: contain;"></a>
                <a href="https://www.ehealth.gov.hk/tc/chatbot/index.html">
                  <img
                    src="https://plus.unsplash.com/premium_photo-1666739387996-2a45b0a5dab7?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D"
                    alt="醫健通助理 - 健仔" title="醫健通助理 - 健仔" style="height: 60px;  width: auto; object-fit: contain;"></a>
                <a href="https://www.brandhk.gov.hk/zh-hk" target="_blank" rel="noopener noreferrer">
                  <img
                    src="https://images.unsplash.com/photo-1611606063065-ee7946f0787a?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D"
                    alt="香港品牌 - 亞洲國際都會" title="香港品牌 - 亞洲國際都會" style="height: 60px;  width: auto; object-fit: contain;">
                </a>
              </div>
            </div>
          </div>
          <br>
          <hr class="my-3">
        </div>
        <!-- footer links -->
        <div class="row p-2">
          <div class="container details footermenu">
            <!-- copyright -->
            <div style="float:left">
              <div class="text">2020 © 醫健通 |
                <a href="https://www.ehealth.gov.hk/tc/important-notices/index.html">重要告示</a> |
                <a href="https://www.ehealth.gov.hk/tc/privacy-policy/index.html">私隱政策</a> |
                <a href="https://www.ehealth.gov.hk/tc/sitemap/index.html">網頁指南</a>
              </div>
            </div>
            <!-- last modify -->
            <div style="float:right">
              <div class="text" id="lastmodify_box">修訂日期: 2026年11月5日
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </footer>
  <!-- footer end -->
</body>
  <!-- body end -->

</html>
