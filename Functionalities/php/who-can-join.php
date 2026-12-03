<?php

// Assignment: Final Project Part II
// Group: 3
// Author: Zihan Liu
// Student ID: 25529580
// Date: 2026-12-01
// Purpose: Display XML participant records and filter them by category.

    /* load items */
require __DIR__ . "/../includes/items.php";
    /* get items */
$items = loadItems();

// Collect the available categories from XML.
    /* category list */
$categories = array();
    /* loop items */
foreach ($items->item as $item) {
    $category = (string) $item->category;
    /* unique category */
    if ($category !== "" && !in_array($category, $categories, true)) {
        $categories[] = $category;
    }
}

// Read the selected category from the GET form.
    /* read filter */
$selectedCategory = "";
$filterError = "";
    /* get category */
if (isset($_GET["category"])) {
    if (is_string($_GET["category"])) {
        $selectedCategory = trim($_GET["category"]);
    /* validate category */
        if ($selectedCategory !== "" && !in_array($selectedCategory, $categories, true)) {
            $filterError = "找不到這個分類，請重新選擇。";
        }
    } else {
        $filterError = "分類格式不正確，請重新選擇。";
    }
}

// Keep only the records matching the selected category.
    /* visible list */
$visibleItems = array();
    /* filter loop */
if ($filterError === "") {
    foreach ($items->item as $item) {
    /* match category */
        if ($selectedCategory === "" || (string) $item->category === $selectedCategory) {
            $visibleItems[] = $item;
        }
    }
}

    /* php end */
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>誰可參加 - 醫健通</title>
  <link rel="icon" href="../img/title.avif">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX"
        crossorigin="anonymous">
  <style>
    /* Shared header and footer styles */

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

    body { padding-top: 150px; }
  

    /* Participant page styles */

    .eh-page {
      margin: 0;
      color: #333333;
      background-color: white;
      font-family: Arial, "Microsoft JhengHei", sans-serif;
      font-size: 16px;
      line-height: 1.6;
    }
    /* page paragraph */
    .eh-page p {
      margin-top: 8px;
      margin-bottom: 12px;
    }
    /* page button */
    .eh-page button {
      font-family: inherit;
      font-size: 14px;
      opacity: 1;
    }
    /* clear float */
    .eh-clear {
      clear: both;
    }
    /* page header */
    .eh-header {
      padding: 8px 3% 0;
      border-top: 3px solid #63aab5;
    }
    /* page logo */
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
    /* header tools */
    .eh-tools {
      float: right;
      margin-top: 14px;
      font-size: 14px;
    }
    /* page menu */
    .eh-menu {
      padding-top: 8px;
      padding-bottom: 8px;
    }
    /* menu items */
    .eh-menu span {
      display: inline-block;
      margin-right: 26px;
      padding: 8px 0;
      color: #233b50;
    }
    /* active menu item */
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
    /* page banner */
    .eh-banner {
      height: 180px;
      background-color: #edf7fa;
      background-position: center;
      background-repeat: no-repeat;
      background-size: auto 180px;
    }
    /* page container */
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
    /* page tabs */
    .eh-tabs {
      background-color: #074596;
      text-align: center;
      padding-top: 4px;
    }
    /* tab item */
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
    /* page actions */
    .eh-actions {
      margin: 10px 0 18px;
      text-align: right;
    }
    /* action buttons */
    .eh-actions button {
      border: 0;
      background-color: white;
      color: #8b6651;
    }
    /* blue text */
    .eh-blue {
      color: #3f689a;
    }
    /* page h2 */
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
    /* phone paragraph */
    .eh-phone-text p {
      margin: 0;
    }
    /* phone number */
    .eh-number {
      margin-left: 20px;
      color: #27568d;
      font-size: 26px;
    }
    /* contact block */
    .eh-contact {
      float: right;
      padding: 10px 0 10px 16px;
      border-left: 1px solid #bbcbd1;
      color: #3f689a;
      font-size: 14px;
    }
    /* back to top */
    .eh-back {
      margin: 12px 3%;
      text-align: right;
      font-size: 13px;
      color: #27568d;
    }
    /* page footer */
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
      background-image: url("../img/who-can-join-desktop.jpg");
    }
    /* filter row */
    .eh-filter {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 12px;
      margin-bottom: 18px;
    }
    /* filter select */
    .eh-filter select {
      padding: 6px 12px;
      border: 1px solid #aab7c4;
      border-radius: 3px;
      background-color: white;
      color: #333333;
      font: inherit;
    }
    /* filter link */
    .eh-filter a {
      color: #0750a0;
    }
    /* cards row */
    .eh-cards {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      row-gap: 20px;
    }
    /* card column */
    .eh-card {
      width: 48.5%;
    }
    /* card right */
    .eh-card-right {
      float: right;
    }
    /* card box */
    .eh-card-box {
      border: 1px solid #d3d3d3;
      border-radius: 3px;
    }
    /* card image */
    .eh-card img {
      display: block;
      width: 100%;
      border-bottom: 1px solid #dddddd;
    }
    /* card content */
    .eh-card-content {
      min-height: 165px;
      padding: 15px 20px;
    }
    /* card title */
    .eh-card h2 {
      display: inline-block;
      margin: 0 0 8px;
      padding-bottom: 4px;
      border-bottom: 2px solid #cc8577;
      font-size: 19px;
    }
    /* card text */
    .eh-card p {
      font-size: 15px;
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
  
    /* box sizing fix */
    .eh-page, .eh-card, .eh-card-box, .eh-card-content, .eh-button, .eh-hotline, .eh-phone-icon, .eh-contact { box-sizing: content-box; }
    /* h2 line height */
    .eh-page h2 { line-height: 1.5; }
    /* button opacity */
    .eh-page button:disabled { opacity: 1; }

  </style>
  <link rel="stylesheet" href="../css/team-layout.css">
</head>
  <!-- body start -->
<body>
  <!-- Shared header -->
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


  <!-- header end -->
  </header>
  <!-- Participant content -->
  <!-- page wrapper -->
  <div class="eh-page">
  <!-- banner -->
  <div class="eh-banner">
    <div class="eh-container">
  <!-- banner title -->
      <h1>誰可參加</h1>
    </div>
  </div>
  <!-- tab bar -->
  <div class="eh-tabs">
    <span>概覽</span>
    <span>「醫健通+」發展</span>
    <span class="eh-current">誰可參加</span>
    <span>好處</span>
    <span>可互通資料</span>
    <span>取覽限制</span>
    <span>保安及私隱</span>
    <span>條例</span>
    <span>我們的團隊</span>
  </div>
  <!-- content container -->
  <div class="eh-container">
  <!-- actions -->
    <div class="eh-actions">
      <button type="button" disabled>分享</button>
      <button type="button" disabled>列印</button>
    </div>
    <!-- Submit a category to this page using GET. -->
  <!-- filter form -->
    <form method="get" action="who-can-join.php" class="eh-filter">
      <label for="category">參加者分類：</label>
      <select name="category" id="category">
        <option value="">全部</option>
        <?php foreach ($categories as $category) { ?>
          <option value="<?php echo escapeHtml($category); ?>"<?php
            if ($selectedCategory === $category) {
                echo ' selected';
            }
          ?>><?php echo escapeHtml($category); ?></option>
        <?php } ?>
      </select>
      <button type="submit" class="eh-button">篩選</button>
      <a href="who-can-join.php">顯示全部</a>
    </form>

  <!-- filter error -->
    <?php if ($filterError !== "") { ?>
      <p role="alert"><?php echo escapeHtml($filterError); ?></p>
    <?php } else { ?>
  <!-- result count -->
      <p>共 <?php echo count($visibleItems); ?> 個結果</p>
    <?php } ?>

  <!-- empty message -->
    <?php if ($filterError === "" && count($visibleItems) === 0) { ?>
      <p>暫時沒有符合條件的資料。</p>
    <?php } ?>

    <!-- Render every matching participant record from XML. -->
  <!-- cards -->
    <div class="eh-cards">
      <?php foreach ($visibleItems as $item) { ?>
  <!-- card item -->
        <div class="eh-card">
          <div class="eh-card-box">
  <!-- card image -->
            <img
              src="<?php echo escapeHtml("../" . $item->image); ?>"
              alt="<?php echo escapeHtml($item->title); ?>"
            >
  <!-- card content -->
            <div class="eh-card-content">
  <!-- card title -->
              <h2><?php echo escapeHtml($item->title); ?></h2>
  <!-- card description -->
              <p><?php echo escapeHtml($item->description); ?></p>
  <!-- second description -->
              <?php if ((string) $item->description2 !== "") { ?>
                <p><?php echo escapeHtml($item->description2); ?></p>
              <?php } ?>

  <!-- detail link -->
              <a href="item-detail.php?id=<?php echo escapeHtml($item->id); ?>" class="eh-button">如何登記？</a>
            </div>
          </div>
        </div>
      <?php } ?>
  <!-- cards end -->
    </div>
    <div class="eh-clear"></div>
  <!-- hotline -->
    <div class="eh-hotline">
      <div class="eh-phone-icon">Tel</div>
      <div class="eh-phone-text">
        <h2>查詢熱線</h2>
        <p>市民<span class="eh-number">(852) 3467 6300</span></p>
        <p>醫護人員<span class="eh-number">(852) 3467 6230</span></p>
      </div>
      <div class="eh-contact">其他聯絡方法</div>
      <div class="eh-clear"></div>
    </div>
  </div>
  <!-- back to top -->
  <div class="eh-back">返回頁頂</div>
  <!-- wrapper end -->
  </div>
  <!-- End of participant content -->
  <!-- Shared footer -->
  <!-- footer -->
<footer>
  <!-- footer inner -->
    <div class="margin">
  <!-- footer rule -->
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
        <div class="row p-2">
          <div class="container details footermenu">
            <div style="float:left">
  <!-- copyright -->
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
  <!-- footer end -->
  </footer>
</body>
  <!-- body end -->
</html>
