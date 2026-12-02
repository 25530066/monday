<?php

// Assignment: Final Project Part II
// Group: 3
// Author: Zihan Liu
// Student ID: 25529580
// Date: 2026-12-01
// Purpose: Display featured participants from XML on the existing home page.

require __DIR__ . "/includes/items.php";
$items = loadItems();

// Read the featured flag instead of hard-coding the number of home panels.
$featuredItems = array();
foreach ($items->item as $item) {
    if ((string) $item->featured === "1") {
        $featuredItems[] = $item;
    }
}

?>
<!DOCTYPE html>
<html lang="zh-Hant">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>首頁 - 醫健通</title>
  <link rel="icon" href="img/ehealth-logo.jpg">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">

  <link rel="stylesheet" href="css/home.css">
  <link rel="stylesheet" href="css/home-reference.css">
  <link rel="stylesheet" href="css/team-layout.css">
</head>

<body id="page-top">

  <!-- Shared navigation. --><header class="position-fixed top-0 end-0 start-0 bg-white text-blue sticky-top">
    <hr style="border: 0; border-top: 3px solid #5BC0BE; margin: 0 0 5px; opacity: 1;">
    <div class="container-fluid d-flex flex-wrap justify-content-between align-items-center gap-2 py-2">
        <div class="d-flex align-items-center gap-3">
          <a href="final-project-frontend.php"><img src="https://plus.unsplash.com/premium_photo-1675808577247-2281dc17147a?w=700&amp;auto=format&amp;fit=crop&amp;q=60&amp;ixlib=rb-4.1.0&amp;ixid=NHwxMjA3fDA%3D" alt="logo" class="d-block" style="height: 48px"></a>
          <a href="final-project-frontend.php" class="brand-link fs-4"style="color:inherit; text-decoration:none;">原子健康系統</a>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
          <a href="#" class="top-bt">文字大小</a>
          <a href="#" class="top-bt">Eng</a>
          <span>|</span>
          <a href="#" class="top-bt">简体</a>
          <input type="text" placeholder="搜尋🔍" class="top-bt border rounded px-2 w-auto">
        </div>
      </div>
    <nav class="container-fluid d-flex flex-wrap justify-content-between align-items-center gap-2 pb-2">
        <div class="d-flex flex-wrap gap-3">
          <a href="final-project-frontend.php#about-ehealth" class="white-space: nowrap;"style="color:inherit; text-decoration:none;">什麽是醫健通</a>
          <a href="item-detail.php?id=1" class="white-space: nowrap;"style="color:inherit; text-decoration:none;">你和家人</a>
          <a href="item-detail.php?id=2" class="white-space: nowrap;"style="color:inherit; text-decoration:none;">醫護機構和專業人員</a>
          <a href="#" class="white-space: nowrap;"style="color:inherit; text-decoration:none;">醫健通流動應用程式</a>
          <a href="#" class="white-space: nowrap;"style="color:inherit; text-decoration:none;">最新消息</a>
          <a href="contect.html" class="white-space: nowrap;"style="color:inherit; text-decoration:none;">聯絡我們</a>
        </div>
        <a href="register.html" class="btn btn-primary"style="color:inherit; text-decoration:none;">立刻登記</a>
      </nav>


  </header>

  <main id="home-content"><div class="hc-page-body">
  <!-- Reference-site promotional banners; images are stored locally. -->
<div id="carouselExampleInterval" class="carousel slide hc-carousel" data-bs-ride="carousel" data-bs-interval="6000"><div class="carousel-inner"><div class="carousel-item active"><a href="https://www.ehealth.gov.hk/filemanager/content/pdf/common/ehealth-app-booklet.pdf" target="_blank" rel="noopener noreferrer"><picture><source media="(max-width:600px)" srcset="img/home/ehealth-app-booklet-tc-mobile.jpg"><img src="img/home/ehealth-app-booklet-tc-desktop.jpg" alt="瀏覽全新醫健通流動應用程式小冊子"></picture><span class="hc-banner-more">了解更多</span></a></div><div class="carousel-item"><a href="https://app.ehealth.gov.hk/clinical-vaccine?lang=tc" target="_blank" rel="noopener noreferrer"><picture><source media="(max-width:600px)" srcset="img/home/e-consent-tc-mobile.jpg"><img src="img/home/e-consent-tc-desktop.jpg" alt="電子同意書"></picture><span class="hc-banner-more">了解更多</span></a></div><div class="carousel-item"><a href="https://www.info.gov.hk/gia/general/202606/09/P2026060900689.htm" target="_blank" rel="noopener noreferrer"><picture><source media="(max-width:600px)" srcset="img/home/beware-sms-hashtag-tc-mobile.jpg"><img src="img/home/beware-sms-hashtag-tc-desktop.jpg" alt="提防偽冒短訊 有「#」先係真 安心又放心 認住#eHealth #HA Go"></picture><span class="hc-banner-more">了解更多</span></a></div><div class="carousel-item"><a href="https://app.ehealth.gov.hk?lang=tc" target="_blank" rel="noopener noreferrer"><picture><source media="(max-width:600px)" srcset="img/home/ehealth-facelift-banner-tc-mobile.jpg"><img src="img/home/ehealth-facelift-banner-tc-desktop.jpg" alt="升級醫健通流動應用程式 助您踏上健康旅程"></picture><span class="hc-banner-more">了解更多</span></a></div><div class="carousel-item"><a href="https://app.ehealth.gov.hk/medical-certificate?lang=tc" target="_blank" rel="noopener noreferrer"><picture><source media="(max-width:600px)" srcset="img/home/medical-certificate-verification-platform-tc-mobile.jpg"><img src="img/home/medical-certificate-verification-platform-tc-desktop.jpg" alt="e+證書"></picture><span class="hc-banner-more">了解更多</span></a></div><div class="carousel-item"><a href="https://app.ehealth.gov.hk/promulgation?lang=tc" target="_blank" rel="noopener noreferrer"><picture><source media="(max-width:600px)" srcset="img/home/all-in-one-health-link-mobile.jpg"><img src="img/home/all-in-one-health-link-desktop.jpg" alt="唯獨醫健通 健康全接通"></picture><span class="hc-banner-more">了解更多</span></a></div><div class="carousel-item"><a href="https://app.ehealth.gov.hk/cross-boundary-health-record?lang=tc" target="_blank" rel="noopener noreferrer"><picture><source media="(max-width:600px)" srcset="img/home/cbhr-tc-mobile.jpg"><img src="img/home/cbhr-tc-desktop.jpg" alt="申請跨境醫健康紀錄"></picture><span class="hc-banner-more">了解更多</span></a></div><div class="carousel-item"><a href="https://app.ehealth.gov.hk/personal-folder?lang=zh-HK" target="_blank" rel="noopener noreferrer"><picture><source media="(max-width:600px)" srcset="img/home/ehealth-app-personal-folder-tc-mobile.jpg"><img src="img/home/ehealth-app-personal-folder-tc-desktop.jpg" alt="個人資料夾"></picture><span class="hc-banner-more">了解更多</span></a></div><div class="carousel-item"><a href="https://app.ehealth.gov.hk/getting-started?lang=tc" target="_blank" rel="noopener noreferrer"><picture><source media="(max-width:600px)" srcset="img/home/getting-started-hago-iamsmart-banner-tc-mobile.jpg"><img src="img/home/getting-started-hago-iamsmart-banner-tc-desktop.jpg" alt="你現在可以使用HA GO及智方便同時核實身份及完成醫健通登記"></picture><span class="hc-banner-more">了解更多</span></a></div><div class="carousel-item"><a href="https://app.ehealth.gov.hk/accreditation-scheme?lang=tc" target="_blank" rel="noopener noreferrer"><picture><source media="(max-width:600px)" srcset="img/home/epcas-banner-tc-mobile.jpg"><img src="img/home/epcas-banner-tc-desktop.jpg" alt="醫健通+連通認證計劃 讓市民個人健康紀錄盡在掌握！"></picture><span class="hc-banner-more">了解更多</span></a></div><div class="carousel-item"><a href="https://app.ehealth.gov.hk/caregiver?lang=tc" target="_blank" rel="noopener noreferrer"><picture><source media="(max-width:600px)" srcset="img/home/minor-reg-under-16-tc-mobile.jpg"><img src="img/home/minor-reg-under-16-tc-desktop.jpg" alt="為16歲以下子女一站式登記醫健通"></picture><span class="hc-banner-more">了解更多</span></a></div></div><div class="hc-carousel-controls"><button type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="prev" aria-label="上一張">‹</button><button type="button" id="hc-pause" aria-label="暫停輪播">Ⅱ</button><button type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="next" aria-label="下一張">›</button></div></div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
<section class="hc-search" aria-label="搜尋醫護機構">
    <div class="home-wide-container">

      <div class="hc-search-tabs" role="tablist"><button type="button" class="active" role="tab" aria-selected="true" aria-controls="hc-doctors" id="hc-doctor-tab">搜尋醫生</button><button type="button" role="tab" aria-selected="false" aria-controls="hc-providers" id="hc-provider-tab">搜尋醫護機構</button></div>
<div id="hc-doctors" role="tabpanel" aria-labelledby="hc-doctor-tab">
<h2>搜尋醫生</h2><form action="https://hcpr.ehealth.gov.hk/drs/tc/" method="get" target="_blank">
<p class="hc-search-note">* 最多可選擇5個關鍵字搜尋。</p>
<div class="hc-doctor-fields"><select name="type" aria-label="搜尋類別"><option value="PROF">醫護專業人員</option><option value="HCP">醫護機構</option></select><input name="tag" placeholder="請輸入關鍵字" aria-label="請輸入關鍵字" required><button class="hc-button" type="submit">搜尋 ⌕</button><button class="hc-button hc-reset" type="reset">重設 ↻</button></div>
<div class="hc-hotkeys"><span>熱門關鍵字</span><button type="button">家庭醫學</button><button type="button">內科</button><button type="button">兒科</button><a href="https://hcpr.ehealth.gov.hk/drs/tc/adv-search.php" target="_blank" rel="noopener noreferrer">進階搜尋</a></div>
</form></div>
<div id="hc-providers" role="tabpanel" aria-labelledby="hc-provider-tab" hidden>
      <h3 class="text-center">搜尋已參加的醫護機構</h3>
      <div style="color:red;">電子健康紀錄登記站及個別醫護機構的服務時間可能有所調整，到訪前請先向該醫護機構查詢。</div>
      <br>
      <form action="https://hcpr.ehealth.gov.hk/hcp/tc/" method="post" target="_blank">
<input type="hidden" name="page_type" value="index">
<div class="hc-provider-fields"><input name="hcp_search_words" placeholder="尋找診所、醫院或其他醫護機構" aria-label="尋找醫護機構">
<select name="hcp_type" aria-label="醫護機構類別"><option value="all">醫護機構類別</option><option value="DH">衞生署</option><option value="HA">醫院管理局</option><option value="DHC">基層醫療署</option><option value="CMH">香港中醫醫院</option><option value="CMCTR">中醫診所暨教研中心</option><option value="PH">私家醫院</option><option value="others">私家診所及其他</option></select>
<select name="hcp_district" aria-label="地區"><option value="all">地區</option><option value="CENTRAL &amp; WESTERN DISTRICT">中西區</option><option value="EASTERN DISTRICT">東區</option><option value="SOUTHERN DISTRICT">南區</option><option value="WAN CHAI DISTRICT">灣仔</option><option value="KOWLOON CITY DISTRICT">九龍城</option><option value="KWUN TONG DISTRICT">觀塘</option><option value="SHAM SHUI PO DISTRICT">深水埗</option><option value="WONG TAI SIN DISTRICT">黃大仙</option><option value="YAU TSIM MONG DISTRICT">油尖旺</option><option value="ISLANDS DISTRICT">離島</option><option value="KWAI TSING DISTRICT">葵青</option><option value="NORTH DISTRICT">北區</option><option value="SAI KUNG DISTRICT">西貢</option><option value="SHA TIN DISTRICT">沙田</option><option value="TAI PO DISTRICT">大埔</option><option value="TSUEN WAN DISTRICT">荃灣</option><option value="TUEN MUN DISTRICT">屯門</option><option value="YUEN LONG DISTRICT">元朗</option></select><button type="submit" class="hc-button">搜尋 ⌕</button></div></form>
      <br>
      <div class="link-row">
        <a href="https://www.ehealth.gov.hk/tc/you-and-your-family/how-to-register/register-in-person/ehr-registration-centres.html" target="_blank" rel="noopener noreferrer">尋找電子健康紀錄登記站</a>
        <a href="https://www.ehealth.gov.hk/tc/you-and-your-family/how-to-register/register-in-person/ehr-hcp-data-deposit.html" target="_blank" rel="noopener noreferrer">已獲認證可存放電子健康紀錄的醫護機構</a>
        <a href="https://www.ehealth.gov.hk/tc/you-and-your-family/search-hcp/gcf.html" target="_blank" rel="noopener noreferrer">特區政府或醫管局管理或控制的醫療機構</a>
        <a class="hc-button" href="https://www.ehealth.gov.hk/tc/you-and-your-family/how-to-register/register-in-person/search-sharable-data.html" target="_blank" rel="noopener noreferrer">以醫護機構可存放的電子健康紀錄類別搜尋</a>

      </div>
    </div></div>
  </section>
  <section id="featured-participants" class="hc-featured" aria-labelledby="hc-join-title">
    <h1 id="hc-join-title" class="hc-section-title">參加電子健康系統（醫健通）<br>為你和家人提供終身的電子健康紀錄</h1>
    <?php if (count($featuredItems) === 0) { ?>
      <p class="hc-empty">暫時沒有精選參加者資料。</p>
    <?php } ?>
    <?php foreach ($featuredItems as $item) { ?>
      <?php
      // Use a known layout class instead of accepting arbitrary CSS from XML.
      $positionClass = "hc-panel-left";
      if ((string) $item->home->alignment === "right") {
          $positionClass = "hc-panel-right";
      }
      ?>
      <div class="hc-feature <?php echo escapeHtml($positionClass); ?>">
        <img class="hc-feature-background" src="<?php echo escapeHtml($item->home->background); ?>" alt="">
        <div class="hc-feature-container">
          <div class="hc-feature-panel">
            <h2><?php echo escapeHtml($item->home->title); ?></h2>
            <p><?php echo escapeHtml($item->home->description); ?></p>
            <div class="hc-quick-links">
              <?php foreach ($item->home->links->link as $link) { ?>
                <?php
                // Reference pages open separately; local project links stay in this tab.
                $externalLink = strpos((string) $link->url, "https://") === 0;
                ?>
                <a href="<?php echo escapeHtml($link->url); ?>"<?php if ($externalLink) { echo ' target="_blank" rel="noopener noreferrer"'; } ?>>
                  <img src="<?php echo escapeHtml($link->icon); ?>" alt="">
                  <span><?php echo escapeHtml($link->label); ?></span>
                </a>
              <?php } ?>
            </div>
          </div>
        </div>
      </div>
    <?php } ?>

  </section>
  <!-- Reference-site explanatory cards. -->
  <section id="about-ehealth" class="hc-about" aria-labelledby="hc-about-title">
    <h2 id="hc-about-title" class="hc-section-title">甚麼是醫健通?</h2>
    <p class="hc-subtitle">一個全港性、以病人為本的免費電子互通平台。</p>
    <div class="hc-card-grid hc-container">
      <article class="hc-info-card">
        <img src="img/home/ehealth-plus-development-img.png" alt="「醫健通+」發展">
        <div class="hc-info-copy"><h3>「醫健通+」發展</h3><p>將醫健通轉型為一個集合醫療數據互通、服務提供，以及流程管理功能的綜合醫療資訊基建</p><a class="hc-button" href="https://www.ehealth.gov.hk/tc/whats-ehealth/ehealth-plus-development/index.html" target="_blank" rel="noopener noreferrer">了解更多</a></div>
      </article>
      <article class="hc-info-card">
        <img src="img/home/role-based-control-img.png" alt="按職能取覽">
        <div class="hc-info-copy"><h3>按職能取覽</h3><p>只有獲授權的醫護專業人員才可按職能和臨床需要查閱你的紀錄</p><a class="hc-button" href="https://www.ehealth.gov.hk/tc/whats-ehealth/access-control.html" target="_blank" rel="noopener noreferrer">了解更多</a></div>
      </article>
      <article class="hc-info-card">
        <img src="img/home/consent-img.png" alt="互通同意">
        <div class="hc-info-copy"><h3>互通同意</h3><p>視乎你的需要，透過給予「互通同意」容許個別私營醫護機構取覽你的醫健通紀錄</p><a class="hc-button" href="https://www.ehealth.gov.hk/tc/you-and-your-family/sharing-consent/index.html" target="_blank" rel="noopener noreferrer">如何選擇</a></div>
      </article>
      <article class="hc-info-card">
        <img src="img/home/more-providers-img.png" alt="流動登記站">
        <div class="hc-info-copy"><h3>流動登記站</h3><p>我們的同事即場為你講解和登記</p><a class="hc-button" href="https://www.ehealth.gov.hk/tc/you-and-your-family/how-to-register/register-in-person/mobile-registration-teams.html" target="_blank" rel="noopener noreferrer">更多登記地點</a></div>
      </article>
    </div>
  </section>
  <section class="hc-security" aria-labelledby="hc-security-title">
    <div class="hc-container hc-security-content">
      <img src="img/home/security-banner-img.png" alt="資料私隱保護插圖">
      <div><h2 id="hc-security-title">如何保障你的私隱</h2><p>只有得你授權的機構才能查閱，資料只會在「病人正接受其護理」和「有需要知道」的基礎上被取覽。</p></div>
      <a class="hc-button" href="https://www.ehealth.gov.hk/tc/whats-ehealth/security-and-privacy.html" target="_blank" rel="noopener noreferrer">保安及私隱</a>
    </div>
  </section>
  <section class="hc-statistics" aria-labelledby="hc-stat-title">
    <div class="hc-container">
      <h2 id="hc-stat-title">醫健通參加者*</h2>
      <p class="hc-subtitle">截至2026年10月底</p>
      <div class="hc-stat-grid">
        <div><img src="img/home/reg-data-people-icon.png" alt=""><p><span>6,610,000+</span>市民</p></div>
        <div><img src="img/home/reg-data-providers-icon.png" alt=""><p><span>4,800+</span>醫護機構</p></div>
        <div><img src="img/home/reg-data-doctors-icon.png" alt=""><p><span>65,700+</span>醫護專業人員</p></div>
      </div>
      <p class="hc-stat-note">*截至2023年11月底，申請登記醫健通的人數已達6百萬。</p>
    </div>
  </section>
<script>
// Switch the home search tabs without changing shared navigation.
const doctorTab = document.getElementById('hc-doctor-tab');
const providerTab = document.getElementById('hc-provider-tab');
function showSearch(doctors) {
 document.getElementById('hc-doctors').hidden = !doctors;
 document.getElementById('hc-providers').hidden = doctors;
 doctorTab.classList.toggle('active', doctors);
 providerTab.classList.toggle('active', !doctors);
 doctorTab.setAttribute('aria-selected', doctors);
 providerTab.setAttribute('aria-selected', !doctors);
}
doctorTab.addEventListener('click', function () { showSearch(true); });
providerTab.addEventListener('click', function () { showSearch(false); });
document.querySelectorAll('.hc-hotkeys button').forEach(function (button) {
 button.addEventListener('click', function () { document.querySelector('#hc-doctors input[name="tag"]').value = button.textContent; });
});
document.getElementById('hc-pause').addEventListener('click', function () {
 const slider = bootstrap.Carousel.getOrCreateInstance(document.getElementById('carouselExampleInterval'));
 const paused = this.getAttribute('aria-label') === '繼續輪播';
 if (paused) { slider.cycle(); } else { slider.pause(); }
 this.setAttribute('aria-label', paused ? '暫停輪播' : '繼續輪播');
 this.textContent = paused ? 'Ⅱ' : '▶';
});
</script>
</div><section>
    <a href="#page-top" class="d-inline-flex flex-column align-items-center gap-2
                   text-decoration-none position-fixed bottom-0 end-0 m-4">

      <span class="btn btn-primary rounded-circle shadow
               d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
        <span class="fs-4"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-bar-up" viewbox="0 0 16 16">
            <path fill-rule="evenodd" d="M8 10a.5.5 0 0 0 .5-.5V3.707l2.146 2.147a.5.5 0 0 0 .708-.708l-3-3a.5.5 0 0 0-.708 0l-3 3a.5.5 0 1 0 .708.708L7.5 3.707V9.5a.5.5 0 0 0 .5.5m-7 2.5a.5.5 0 0 1 .5-.5h13a.5.5 0 0 1 0 1h-13a.5.5 0 0 1-.5-.5"></path>
          </svg></span>
      </span>

      <span class="small">返回頁頂</span>
    </a>

    <div class="bg-primary py-1 m-0 text-white margin">
      <div class="mx-auto" style="padding: 0 20px;">

        <div class="d-grid  column-gap-3 mx-5 justify-items-center align-items-start my-4" style="grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr;">
          <div class="p-2 d-flex flex-column gap-2">
            <h2>快速連結</h2>
          </div>

          <div class="p-3">
            <a href="#" class="text-white text-decoration-none">
              <h5 class="fw-bold mb-3">什麽是醫健通</h5>
            </a>
            <ul class="mb-0 ps-3">
              <li class="mb-2"><a href="url" class="text-white text-decoration-none">「醫健通+」發展</a></li>
              <li class="mb-2"><a href="url" class="text-white text-decoration-none">誰可參加</a></li>
              <li class="mb-2"><a href="url" class="text-white text-decoration-none">好處</a></li>
              <li class="mb-2"><a href="url" class="text-white text-decoration-none">可互通資料</a></li>
              <li class="mb-2"><a href="url" class="text-white text-decoration-none">取覽限制</a></li>
              <li class="mb-2"><a href="url" class="text-white text-decoration-none">保安及私隱</a></li>
              <li class="mb-2"><a href="url" class="text-white text-decoration-none">條例</a></li>
              <li class="mb-2"><a href="url" class="text-white text-decoration-none">我們的團隊</a></li>
            </ul>
          </div>

          <div class="p-3">
            <a href="#" class="text-white text-decoration-none">
              <h5 class="fw-bold mb-3">你和家人</h5>
            </a>

            <ul class="mb-0 ps-3">
              <li class="mb-2"><a href="#" class="text-white text-decoration-none">如何登記</a></li>
              <li class="mb-2"><a href="#" class="text-white text-decoration-none">核實身份</a></li>
              <li class="mb-2"><a href="#" class="text-white text-decoration-none">互通同意</a></li>
              <li class="mb-2"><a href="#" class="text-white text-decoration-none">支援</a></li>
            </ul>
          </div>

          <div class="p-3">
            <a href="#" class="text-white text-decoration-none">
              <h5 class="fw-bold mb-3">醫護機構和專業人員</h5>
            </a>
            <ul class="mb-0 ps-3">
              <li class="mb-2"><a href="#" class="text-white text-decoration-none">如何登記</a></li>
              <li class="mb-2"><a href="#" class="text-white text-decoration-none">技術要求</a></li>
              <li class="mb-2"><a href="#" class="text-white text-decoration-none">eHealth Pro</a></li>
              <li class="mb-2"><a href="#" class="text-white text-decoration-none">資源</a></li>
              <li class="mb-2"><a href="#" class="text-white text-decoration-none">支援</a></li>
            </ul>
          </div>

          <div class="p-3">
            <a href="#" class="text-white text-decoration-none">
              <h5 class="fw-bold mb-3">醫健通流動應用程式</h5>
            </a>
          </div>
          <br>
          <div class="p-3">
          </div>
          <div class="p-3">
            <a href="#" class="text-white text-decoration-none">
              <h5 class="fw-bold mb-3">最新消息</h5>
            </a>
            <ul class="mb-0 ps-3">
              <li class="mb-2"><a href="#" class="text-white text-decoration-none">醫健通訊</a></li>
              <li class="mb-2"><a href="#" class="text-white text-decoration-none">活動</a></li>
              <li class="mb-2"><a href="#" class="text-white text-decoration-none">短片</a></li>
              <li class="mb-2"><a href="#" class="text-white text-decoration-none">宣傳刊物</a></li>
              <li class="mb-2"><a href="#" class="text-white text-decoration-none">協作</a></li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <div class="py-3" style="background:#f0f8fc;">
      <div>
        <div class="row g-5 margin">

          <div class="col-md-4">
            <h5 class="fw-bold mb-4 text-primary">查詢熱線</h5>
            <div class="d-flex align-items-center gap-3">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-telephone-fill" viewbox="0 0 16 16">
                <path fill-rule="evenodd" d="M1.885.511a1.745 1.745 0 0 1 2.61.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.68.68 0 0 0 .178.643l2.457 2.457a.68.68 0 0 0 .644.178l2.189-.547a1.75 1.75 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.6 18.6 0 0 1-7.01-4.42 18.6 18.6 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877z"></path>
              </svg>
              <div>
                <p class="mb-1">市民   <a href="tel:+85234676300" class="text-decoration-none">(852) 3467 6300</a>
                </p>
                <p class="mb-0">醫護人員   <a href="tel:+85234676230" class="text-decoration-none">(852) 3467 6230</a>
                </p>
              </div>
            </div>
          </div>

          <div class="col-md-4">
            <h5 class="fw-bold mb-4">流動應用程式</h5>
            <div class="d-flex align-items-center gap-3">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-app" viewbox="0 0 16 16">
                <path d="M11 2a3 3 0 0 1 3 3v6a3 3 0 0 1-3 3H5a3 3 0 0 1-3-3V5a3 3 0 0 1 3-3zM5 1a4 4 0 0 0-4 4v6a4 4 0 0 0 4 4h6a4 4 0 0 0 4-4V5a4 4 0 0 0-4-4z"></path>
              </svg>
              <div>
                <p class="mb-1"><a href="#" class="text-decoration-none"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-caret-right-fill" viewbox="0 0 16 16">
                      <path d="m12.14 8.753-5.482 4.796c-.646.566-1.658.106-1.658-.753V3.204a1 1 0 0 1 1.659-.753l5.48 4.796a1 1 0 0 1 0 1.506z"></path>
                    </svg>功能介紹</a></p>
                <p class="mb-0"><a href="#" class="text-decoration-none"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-caret-right-fill" viewbox="0 0 16 16">
                      <path d="m12.14 8.753-5.482 4.796c-.646.566-1.658.106-1.658-.753V3.204a1 1 0 0 1 1.659-.753l5.48 4.796a1 1 0 0 1 0 1.506z"></path>
                    </svg>下載流動應用程式</a></p>
              </div>
            </div>
          </div>

          <div class="col-md-4">
            <h5 class="fw-bold mb-4">關注我們</h5>
            <div class="d-flex align-items-center gap-3">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-app-indicator" viewbox="0 0 16 16">
                <path d="M5.5 2A3.5 3.5 0 0 0 2 5.5v5A3.5 3.5 0 0 0 5.5 14h5a3.5 3.5 0 0 0 3.5-3.5V8a.5.5 0 0 1 1 0v2.5a4.5 4.5 0 0 1-4.5 4.5h-5A4.5 4.5 0 0 1 1 10.5v-5A4.5 4.5 0 0 1 5.5 1H8a.5.5 0 0 1 0 1z"></path>
                <path d="M16 3a3 3 0 1 1-6 0 3 3 0 0 1 6 0"></path>
              </svg>
              <div>
                <p class="mb-1"><a href="#" class="text-decoration-none">▶ YouTube頻道</a></p>
                <p class="mb-1"><a href="#" class="text-decoration-none">▶ Facebook專頁</a></p>
                <p class="mb-0"><a href="#" class="text-decoration-none">▶ Instagram</a></p>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>

    <div id="logoCarousel" class="carousel slide carousel-dark p-3" data-bs-ride="carousel">

      <div class="carousel-inner">

        <div class="carousel-item active">
          <div class="row row-cols-5 g-3 px-5">
            <div class="col"><svg xmlns="http://www.w3.org/2000/svg" width="70" height="70" fill="currentColor" class="d-block mx-auto" viewbox="0 0 16 16">
                <path d="m10.213 1.471.691-1.26q.069-.124-.048-.192-.128-.057-.195.058l-.7 1.27A4.8 4.8 0 0 0 8.005.941q-1.032 0-1.956.404l-.7-1.27Q5.281-.037 5.154.02q-.117.069-.049.193l.691 1.259a4.25 4.25 0 0 0-1.673 1.476A3.7 3.7 0 0 0 3.5 5.02h9q0-1.125-.623-2.072a4.27 4.27 0 0 0-1.664-1.476ZM6.22 3.303a.37.37 0 0 1-.267.11.35.35 0 0 1-.263-.11.37.37 0 0 1-.107-.264.37.37 0 0 1 .107-.265.35.35 0 0 1 .263-.11q.155 0 .267.11a.36.36 0 0 1 .112.265.36.36 0 0 1-.112.264m4.101 0a.35.35 0 0 1-.262.11.37.37 0 0 1-.268-.11.36.36 0 0 1-.112-.264q0-.154.112-.265a.37.37 0 0 1 .268-.11q.155 0 .262.11a.37.37 0 0 1 .107.265q0 .153-.107.264M3.5 11.77q0 .441.311.75.311.306.76.307h.758l.01 2.182q0 .414.292.703a.96.96 0 0 0 .7.288.97.97 0 0 0 .71-.288.95.95 0 0 0 .292-.703v-2.182h1.343v2.182q0 .414.292.703a.97.97 0 0 0 .71.288.97.97 0 0 0 .71-.288.95.95 0 0 0 .292-.703v-2.182h.76q.436 0 .749-.308.31-.307.311-.75V5.365h-9zm10.495-6.587a.98.98 0 0 0-.702.278.9.9 0 0 0-.293.685v4.063q0 .406.293.69a.97.97 0 0 0 .702.284q.42 0 .712-.284a.92.92 0 0 0 .293-.69V6.146a.9.9 0 0 0-.293-.685 1 1 0 0 0-.712-.278m-12.702.283a1 1 0 0 1 .712-.283q.41 0 .702.283a.9.9 0 0 1 .293.68v4.063a.93.93 0 0 1-.288.69.97.97 0 0 1-.707.284 1 1 0 0 1-.712-.284.92.92 0 0 1-.293-.69V6.146q0-.396.293-.68"></path>
              </svg></div>
            <div class="col"><svg xmlns="http://www.w3.org/2000/svg" width="70" height="70" fill="currentColor" class="d-block mx-auto" viewbox="0 0 16 16">
                <path d="M2.541 0H13.5a2.55 2.55 0 0 1 2.54 2.563v8.297c-.006 0-.531-.046-2.978-.813-.412-.14-.916-.327-1.479-.536q-.456-.17-.957-.353a13 13 0 0 0 1.325-3.373H8.822V4.649h3.831v-.634h-3.83V2.121H7.26c-.274 0-.274.273-.274.273v1.621H3.11v.634h3.875v1.136h-3.2v.634H9.99c-.227.789-.532 1.53-.894 2.202-2.013-.67-4.161-1.212-5.51-.878-.864.214-1.42.597-1.746.998-1.499 1.84-.424 4.633 2.741 4.633 1.872 0 3.675-1.053 5.072-2.787 2.08 1.008 6.37 2.738 6.387 2.745v.105A2.55 2.55 0 0 1 13.5 16H2.541A2.55 2.55 0 0 1 0 13.437V2.563A2.55 2.55 0 0 1 2.541 0"></path>
                <path d="M2.309 9.27c-1.22 1.073-.49 3.034 1.978 3.034 1.434 0 2.868-.925 3.994-2.406-1.602-.789-2.959-1.353-4.425-1.207-.397.04-1.14.217-1.547.58Z"></path>
              </svg></div>
            <div class="col"><svg xmlns="http://www.w3.org/2000/svg" width="70" height="70" fill="currentColor" class="d-block mx-auto" viewbox="0 0 16 16">
                <path d="M10.813 11.968c.157.083.36.074.5-.05l.005.005a90 90 0 0 1 1.623-1.405c.173-.143.143-.372.006-.563l-.125-.17c-.345-.465-.673-.906-.673-1.791v-3.3l.001-.335c.008-1.265.014-2.421-.933-3.305C10.404.274 9.06 0 8.03 0 6.017 0 3.77.75 3.296 3.24c-.047.264.143.404.316.443l2.054.22c.19-.009.33-.196.366-.387.176-.857.896-1.271 1.703-1.271.435 0 .929.16 1.188.55.264.39.26.91.257 1.376v.432q-.3.033-.621.065c-1.113.114-2.397.246-3.36.67C3.873 5.91 2.94 7.08 2.94 8.798c0 2.2 1.387 3.298 3.168 3.298 1.506 0 2.328-.354 3.489-1.54l.167.246c.274.405.456.675 1.047 1.166ZM6.03 8.431C6.03 6.627 7.647 6.3 9.177 6.3v.57c.001.776.002 1.434-.396 2.133-.336.595-.87.961-1.465.961-.812 0-1.286-.619-1.286-1.533M.435 12.174c2.629 1.603 6.698 4.084 13.183.997.28-.116.475.078.199.431C13.538 13.96 11.312 16 7.57 16 3.832 16 .968 13.446.094 12.386c-.24-.275.036-.4.199-.299z"></path>
                <path d="M13.828 11.943c.567-.07 1.468-.027 1.645.204.135.176-.004.966-.233 1.533-.23.563-.572.961-.762 1.115s-.333.094-.23-.137c.105-.23.684-1.663.455-1.963-.213-.278-1.177-.177-1.625-.13l-.09.009q-.142.013-.233.024c-.193.021-.245.027-.274-.032-.074-.209.779-.556 1.347-.623"></path>
              </svg></div>
            <div class="col"><svg xmlns="http://www.w3.org/2000/svg" width="70" height="70" fill="currentColor" class="d-block mx-auto" viewbox="0 0 16 16">
                <path d="M2.76 3.061a.5.5 0 0 1 .679.2l1.283 2.352A8.9 8.9 0 0 1 8 5a8.9 8.9 0 0 1 3.278.613l1.283-2.352a.5.5 0 1 1 .878.478l-1.252 2.295C14.475 7.266 16 9.477 16 12H0c0-2.523 1.525-4.734 3.813-5.966L2.56 3.74a.5.5 0 0 1 .2-.678ZM5 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2m6 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2"></path>
              </svg></div>
            <div class="col"><svg xmlns="http://www.w3.org/2000/svg" width="70" height="70" fill="currentColor" class="d-block mx-auto" viewbox="0 0 16 16">
                <path d="m10.213 1.471.691-1.26q.069-.124-.048-.192-.128-.057-.195.058l-.7 1.27A4.8 4.8 0 0 0 8.005.941q-1.032 0-1.956.404l-.7-1.27Q5.281-.037 5.154.02q-.117.069-.049.193l.691 1.259a4.25 4.25 0 0 0-1.673 1.476A3.7 3.7 0 0 0 3.5 5.02h9q0-1.125-.623-2.072a4.27 4.27 0 0 0-1.664-1.476ZM6.22 3.303a.37.37 0 0 1-.267.11.35.35 0 0 1-.263-.11.37.37 0 0 1-.107-.264.37.37 0 0 1 .107-.265.35.35 0 0 1 .263-.11q.155 0 .267.11a.36.36 0 0 1 .112.265.36.36 0 0 1-.112.264m4.101 0a.35.35 0 0 1-.262.11.37.37 0 0 1-.268-.11.36.36 0 0 1-.112-.264q0-.154.112-.265a.37.37 0 0 1 .268-.11q.155 0 .262.11a.37.37 0 0 1 .107.265q0 .153-.107.264M3.5 11.77q0 .441.311.75.311.306.76.307h.758l.01 2.182q0 .414.292.703a.96.96 0 0 0 .7.288.97.97 0 0 0 .71-.288.95.95 0 0 0 .292-.703v-2.182h1.343v2.182q0 .414.292.703a.97.97 0 0 0 .71.288.97.97 0 0 0 .71-.288.95.95 0 0 0 .292-.703v-2.182h.76q.436 0 .749-.308.31-.307.311-.75V5.365h-9zm10.495-6.587a.98.98 0 0 0-.702.278.9.9 0 0 0-.293.685v4.063q0 .406.293.69a.97.97 0 0 0 .702.284q.42 0 .712-.284a.92.92 0 0 0 .293-.69V6.146a.9.9 0 0 0-.293-.685 1 1 0 0 0-.712-.278m-12.702.283a1 1 0 0 1 .712-.283q.41 0 .702.283a.9.9 0 0 1 .293.68v4.063a.93.93 0 0 1-.288.69.97.97 0 0 1-.707.284 1 1 0 0 1-.712-.284.92.92 0 0 1-.293-.69V6.146q0-.396.293-.68"></path>
              </svg></div>
          </div>
        </div>

        <div class="carousel-item">
          <div class="row row-cols-5 g-3 px-5">
            <div class="col"><svg xmlns="http://www.w3.org/2000/svg" width="70" height="70" fill="currentColor" class="d-block mx-auto" viewbox="0 0 16 16">
                <path fill-rule="evenodd" d="M9.218 2h2.402L16 12.987h-2.402zM4.379 2h2.512l4.38 10.987H8.82l-.895-2.308h-4.58l-.896 2.307H0L4.38 2.001zm2.755 6.64L5.635 4.777 4.137 8.64z"></path>
              </svg></div>
            <div class="col"><svg xmlns="http://www.w3.org/2000/svg" width="70" height="70" fill="currentColor" class="d-block mx-auto" viewbox="0 0 16 16">
                <path d="M11.182.008C11.148-.03 9.923.023 8.857 1.18c-1.066 1.156-.902 2.482-.878 2.516s1.52.087 2.475-1.258.762-2.391.728-2.43m3.314 11.733c-.048-.096-2.325-1.234-2.113-3.422s1.675-2.789 1.698-2.854-.597-.79-1.254-1.157a3.7 3.7 0 0 0-1.563-.434c-.108-.003-.483-.095-1.254.116-.508.139-1.653.589-1.968.607-.316.018-1.256-.522-2.267-.665-.647-.125-1.333.131-1.824.328-.49.196-1.422.754-2.074 2.237-.652 1.482-.311 3.83-.067 4.56s.625 1.924 1.273 2.796c.576.984 1.34 1.667 1.659 1.899s1.219.386 1.843.067c.502-.308 1.408-.485 1.766-.472.357.013 1.061.154 1.782.539.571.197 1.111.115 1.652-.105.541-.221 1.324-1.059 2.238-2.758q.52-1.185.473-1.282"></path>
                <path d="M11.182.008C11.148-.03 9.923.023 8.857 1.18c-1.066 1.156-.902 2.482-.878 2.516s1.52.087 2.475-1.258.762-2.391.728-2.43m3.314 11.733c-.048-.096-2.325-1.234-2.113-3.422s1.675-2.789 1.698-2.854-.597-.79-1.254-1.157a3.7 3.7 0 0 0-1.563-.434c-.108-.003-.483-.095-1.254.116-.508.139-1.653.589-1.968.607-.316.018-1.256-.522-2.267-.665-.647-.125-1.333.131-1.824.328-.49.196-1.422.754-2.074 2.237-.652 1.482-.311 3.83-.067 4.56s.625 1.924 1.273 2.796c.576.984 1.34 1.667 1.659 1.899s1.219.386 1.843.067c.502-.308 1.408-.485 1.766-.472.357.013 1.061.154 1.782.539.571.197 1.111.115 1.652-.105.541-.221 1.324-1.059 2.238-2.758q.52-1.185.473-1.282"></path>
              </svg></div>
            <div class="col"><svg xmlns="http://www.w3.org/2000/svg" width="70" height="70" fill="currentColor" class="d-block mx-auto" viewbox="0 0 16 16">
                <path fill-rule="evenodd" d="m10.995 0 .573.001q.241 0 .483.007c.35.01.705.03 1.051.093.352.063.68.166.999.329a3.36 3.36 0 0 1 1.47 1.468c.162.32.265.648.328 1 .063.347.084.7.093 1.051q.007.241.007.483l.001.573v5.99l-.001.573q0 .241-.008.483c-.01.35-.03.704-.092 1.05a3.5 3.5 0 0 1-.33 1 3.36 3.36 0 0 1-1.468 1.468 3.5 3.5 0 0 1-1 .33 7 7 0 0 1-1.05.092q-.241.007-.483.008l-.573.001h-5.99l-.573-.001q-.241 0-.483-.008a7 7 0 0 1-1.052-.092 3.6 3.6 0 0 1-.998-.33 3.36 3.36 0 0 1-1.47-1.468 3.6 3.6 0 0 1-.328-1 7 7 0 0 1-.093-1.05Q.002 11.81 0 11.568V5.005l.001-.573q0-.241.007-.483c.01-.35.03-.704.093-1.05a3.6 3.6 0 0 1 .329-1A3.36 3.36 0 0 1 1.9.431 3.5 3.5 0 0 1 2.896.1 7 7 0 0 1 3.95.008Q4.19.002 4.432 0h.573zm-.107 2.518-4.756.959H6.13a.66.66 0 0 0-.296.133.5.5 0 0 0-.16.31c-.004.027-.01.08-.01.16v5.952c0 .14-.012.275-.106.39-.095.115-.21.15-.347.177l-.31.063c-.393.08-.65.133-.881.223a1.4 1.4 0 0 0-.519.333 1.25 1.25 0 0 0-.332.995c.031.297.166.582.395.792.156.142.35.25.578.296.236.047.49.031.858-.043.196-.04.38-.102.555-.205a1.4 1.4 0 0 0 .438-.405 1.5 1.5 0 0 0 .233-.55c.042-.202.052-.386.052-.588V6.347c0-.276.08-.35.302-.404.024-.005 3.954-.797 4.138-.833.257-.049.378.025.378.294v3.524c0 .14-.001.28-.096.396-.094.115-.211.15-.348.178l-.31.062c-.393.08-.649.133-.88.223a1.4 1.4 0 0 0-.52.334 1.26 1.26 0 0 0-.34.994c.03.297.174.582.404.792a1.2 1.2 0 0 0 .577.294c.237.048.49.03.858-.044.197-.04.381-.098.556-.202a1.4 1.4 0 0 0 .438-.405q.173-.252.233-.549a2.7 2.7 0 0 0 .044-.589V2.865c0-.273-.143-.443-.4-.42-.04.003-.383.064-.424.073"></path>
              </svg></div>
            <div class="col"><svg xmlns="http://www.w3.org/2000/svg" width="70" height="70" fill="currentColor" class="d-block mx-auto" viewbox="0 0 16 16">
                <path d="M4.654 3c.461 0 .887.035 1.278.14.39.07.711.216.996.391s.497.426.641.747c.14.32.216.711.216 1.137 0 .496-.106.922-.356 1.242-.215.32-.566.606-.997.817.606.176 1.067.496 1.348.922s.461.957.461 1.563c0 .496-.105.922-.285 1.278a2.3 2.3 0 0 1-.782.887c-.32.215-.711.39-1.137.496a5.3 5.3 0 0 1-1.278.176L0 12.803V3zm-.285 3.978c.39 0 .71-.105.957-.285.246-.18.355-.497.355-.887 0-.216-.035-.426-.105-.567a1 1 0 0 0-.32-.355 1.8 1.8 0 0 0-.461-.176c-.176-.035-.356-.035-.567-.035H2.17v2.31c0-.005 2.2-.005 2.2-.005zm.105 4.193c.215 0 .426-.035.606-.07.176-.035.356-.106.496-.216s.25-.215.356-.39c.07-.176.14-.391.14-.641 0-.496-.14-.852-.426-1.102-.285-.215-.676-.32-1.137-.32H2.17v2.734h2.305zm6.858-.035q.428.427 1.278.426c.39 0 .746-.106 1.032-.286q.426-.32.53-.64h1.74c-.286.851-.712 1.457-1.278 1.848-.566.355-1.243.566-2.06.566a4.1 4.1 0 0 1-1.527-.285 2.8 2.8 0 0 1-1.137-.782 2.85 2.85 0 0 1-.712-1.172c-.175-.461-.25-.957-.25-1.528 0-.531.07-1.032.25-1.493.18-.46.426-.852.747-1.207.32-.32.711-.606 1.137-.782a4 4 0 0 1 1.493-.285c.606 0 1.137.105 1.598.355.46.25.817.532 1.102.958.285.39.496.851.641 1.348.07.496.105.996.07 1.563h-5.15c0 .58.21 1.11.496 1.396m2.24-3.732c-.25-.25-.642-.391-1.103-.391-.32 0-.566.07-.781.176s-.356.25-.496.39a.96.96 0 0 0-.25.497c-.036.175-.07.32-.07.46h3.196c-.07-.526-.25-.882-.497-1.132zm-3.127-3.728h3.978v.957h-3.978z"></path>
              </svg></div>
            <div class="col"><svg xmlns="http://www.w3.org/2000/svg" width="70" height="70" fill="currentColor" class="d-block mx-auto" viewbox="0 0 16 16">
                <path d="M8.35 5.046a.615.615 0 0 0-.54.575c-.009.13-.006.14.289.899.67 1.727.833 2.142.86 2.2q.101.215.277.395c.089.092.148.141.247.208.176.117.262.15.944.351.664.197 1.026.327 1.338.482.405.201.688.43.866.7.128.195.242.544.291.896.02.137.02.44 0 .564-.041.27-.124.495-.252.684-.067.1-.044.084.055-.039.278-.346.562-.938.707-1.475a4.42 4.42 0 0 0-2.14-5.028 70 70 0 0 0-.888-.465l-.53-.277-.353-.184c-.16-.082-.266-.138-.345-.18-.368-.192-.523-.27-.568-.283a1 1 0 0 0-.194-.03z"></path>
                <path d="M9.152 11.493a3 3 0 0 0-.135.083 320 320 0 0 0-1.513.934l-.8.496c-.012.01-.587.367-.876.543a1.9 1.9 0 0 1-.732.257c-.12.017-.349.017-.47 0a1.9 1.9 0 0 1-.884-.358 2.5 2.5 0 0 1-.365-.364 1.9 1.9 0 0 1-.34-.76 1 1 0 0 0-.027-.121c-.005-.006.004.092.022.22.018.132.057.324.098.489a4.1 4.1 0 0 0 2.487 2.796c.359.142.72.23 1.114.275.147.016.566.023.72.011a4.1 4.1 0 0 0 1.956-.661l.235-.149.394-.248.258-.163 1.164-.736c.51-.32.663-.433.9-.665.099-.097.248-.262.255-.283.002-.005.028-.046.059-.091a1.64 1.64 0 0 0 .25-.682c.02-.124.02-.427 0-.565a3 3 0 0 0-.213-.758c-.15-.314-.47-.6-.928-.83a2 2 0 0 0-.273-.12c-.006 0-.433.26-.948.58l-1.113.687z"></path>
                <path d="m3.004 12.184.03.129c.089.402.245.693.515.963a1.82 1.82 0 0 0 1.312.543c.361 0 .673-.09.994-.287l.472-.29.373-.23V5.334c0-1.537-.003-2.45-.008-2.521a1.82 1.82 0 0 0-.535-1.177c-.097-.096-.18-.16-.427-.33L4.183.24c-.239-.163-.258-.175-.33-.2a.63.63 0 0 0-.842.464c-.009.042-.01.603-.01 3.646l.003 8.035Z"></path>
              </svg></div>
          </div>
        </div>

      </div>

      <button class="carousel-control-prev" type="button" data-bs-target="#logoCarousel" data-bs-slide="prev" aria-label="上一頁圖示">
        <span class="carousel-control-prev-icon"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#logoCarousel" data-bs-slide="next" aria-label="下一頁圖示">
        <span class="carousel-control-next-icon"></span>
      </button>

      <div class="carousel-indicators">
        <button type="button" data-bs-target="#logoCarousel" data-bs-slide-to="0" class="active" aria-label="圖示第 1 頁"></button>
        <button type="button" data-bs-target="#logoCarousel" data-bs-slide-to="1" aria-label="圖示第 2 頁"></button>
      </div>

    </div>

  </section>

  </main><!-- Shared footer. --><footer>
    <div class="margin">
      <hr>
      <div class="container-fluid">
        <div class="row">
          <div class="container details">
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
              <div class="text">2020 © 醫健通 |
                <a href="https://www.ehealth.gov.hk/tc/important-notices/index.html">重要告示</a> |
                <a href="https://www.ehealth.gov.hk/tc/privacy-policy/index.html">私隱政策</a> |
                <a href="https://www.ehealth.gov.hk/tc/sitemap/index.html">網頁指南</a>
              </div>
            </div>
            <div style="float:right">
              <div class="text" id="lastmodify_box">修訂日期: 2026年11月5日
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </footer>
</body>

</html>
