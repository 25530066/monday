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
  <link rel="icon" href="img/ehealth/ehealth-logo.jpg">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">

  <link rel="stylesheet" href="css/home.css">
</head>

<body id="page-top">

  <!-- Shared navigation. --><header class="position-fixed top-0 end-0 start-0 bg-white text-blue sticky-top">
    <hr style="border: 0; border-top: 3px solid #5BC0BE; margin: 0 0 5px; opacity: 1;">
    <div style="display: flex; justify-content: space-between; align-items: center;">
      <div style="display: flex; align-items: center; gap: 12px;">
        <a href="final-project-frontend.php" style="margin-left:50px;"><img src="https://plus.unsplash.com/premium_photo-1675808577247-2281dc17147a?w=700&amp;auto=format&amp;fit=crop&amp;q=60&amp;ixlib=rb-4.1.0&amp;ixid=NHwxMjA3fDA%3D" alt="logo" style="height: 48px; display: block;"></a>
        <a href="final-project-frontend.php" style="text-decoration: none;font-size: 1.75rem; color: inherit;">原子健康系統</a>
      </div>

      <div style="display: flex; align-items: center; gap: 8px;" class="margin">
        <a href="#" class="top-bt">文字大小</a>
        <a href="#" class="top-bt" style="width:3em">Eng</a>
        <span>|</span>
        <a href="#" class="top-bt" style="width:3em">简体</a>
        <input type="text" placeholder="搜尋🔍" class="top-bt" aria-label="搜尋">
      </div>
    </div>
    <div class="i margin">
      <a href="#about-ehealth">什麽是醫健通</a>
      <a href="item-detail.php?id=1">你和家人</a>
      <a href="item-detail.php?id=2">醫護機構和專業人員</a>
      <a href="">醫健通流動應用程式</a>
      <a href="">最新消息</a>
      <a href="contect.html">聯絡我們</a>
      <a href="register.html" style="padding-left:80px;"><span class="btn btn-primary">立刻登記</span></a>
    </div>

  </header>

  <main id="home-content"><!-- Home content, including XML featured participants. --><div id="carouselExampleInterval" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
      <div class="carousel-item active" data-bs-interval="1500">
        <img src="https://media.istockphoto.com/id/2217159727/photo/group-of-medical-students-walking-in-the-corridor-at-the-hospital.webp?a=1&amp;b=1&amp;s=612x612&amp;w=0&amp;k=20&amp;c=5yvk9tvdtTuE4AeEZmvoJPcxqqtvXUKilx5PcXjYlHU=" class="d-block w-100" alt="醫健通首頁醫護圖片 1">
      </div>
      <div class="carousel-item" data-bs-interval="1500">
        <img src="https://media.istockphoto.com/id/1413603540/photo/doctor-researcher-or-scientist-browsing-the-internet-on-a-tablet-for-information-while.webp?a=1&amp;b=1&amp;s=612x612&amp;w=0&amp;k=20&amp;c=3gR1O1ouJJr5dleMv2nnisjvpjcyjlMvrEesiltJjtk=" class="d-block w-100" alt="醫健通首頁醫護圖片 2">
      </div>
      <div class="carousel-item" data-bs-interval="1500">
        <img src="https://media.istockphoto.com/id/2262800119/photo/middle-aged-woman-being-examined-by-a-doctor.webp?a=1&amp;b=1&amp;s=612x612&amp;w=0&amp;k=20&amp;c=1mLbsEhNb9G9qY6zEAmdrQZ9rzOKzZ7UXL63xgv9aqU=" class="d-block w-100" alt="醫健通首頁醫護圖片 3">
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>

  <section style="background-color: lightblue; padding: 20px 0;">
    <div class="home-wide-container">

      <button type="button" style="background: transparent; border: 0; width: 150px; height: 50px;
                   padding: 0; font: inherit; cursor: pointer;">
        搜尋醫護機構
      </button>

      <div style="display: flex;">
        <div style="height: 2px; flex: 0 0 150px; background: #ff4e33;"></div>
        <div style="height: 1px; flex: 1; background: gray;"></div>
      </div>

      <br>
      <h3 class="text-center">搜尋已參加的醫護機構</h3>
      <div style="color:red;">電子健康紀錄登記站及個別醫護機構的服務時間可能有所調整，到訪前請先向該醫護機構查詢。</div>
      <br>
      <form>
        <div class="i" style="gap: 20px">
          <input type="text" class="form-control" placeholder="尋找診所，醫院或其他醫護機構" style="flex: 1 1 0; min-width: 0;">
          <div class="dropdown">
            <button class="btn btn-light border dropdown-toggle w-100 d-flex justify-content-between align-items-center" type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
              <span>醫護機構類別</span>
            </button>

            <ul class="dropdown-menu p-1">

              <li>
                <label class="dropdown-item d-flex align-items-center gap-2">
                  <input class="form-check-input m-0" type="checkbox" value="衞生署" id="home-option-1">
                  <span>衞生署</span>
                </label>
              </li>

              <li>
                <label class="dropdown-item d-flex align-items-center gap-2">
                  <input class="form-check-input m-0" type="checkbox" value="醫院管理局" id="home-option-2">
                  <span>醫院管理局</span>
                </label>
              </li>

              <li>
                <label class="dropdown-item d-flex align-items-center gap-2">
                  <input class="form-check-input m-0" type="checkbox" value="基層醫療署" id="home-option-3">
                  <span>基層醫療署</span>
                </label>
              </li>

              <li>
                <label class="dropdown-item d-flex align-items-center gap-2">
                  <input class="form-check-input m-0" type="checkbox" value="香港中醫醫院" id="home-option-4">
                  <span>香港中醫醫院</span>
                </label>
              </li>

              <li>
                <label class="dropdown-item d-flex align-items-center gap-2">
                  <input class="form-check-input m-0" type="checkbox" value="中醫診所暨教研中心" id="home-option-5">
                  <span>中醫診所暨教研中心</span>
                </label>
              </li>

              <li>
                <label class="dropdown-item d-flex align-items-center gap-2">
                  <input class="form-check-input m-0" type="checkbox" value="私家醫院" id="home-option-6">
                  <span>私家醫院</span>
                </label>
              </li>

              <li>
                <label class="dropdown-item d-flex align-items-center gap-2">
                  <input class="form-check-input m-0" type="checkbox" value="私家診所及其他" id="home-option-7">
                  <span>私家診所及其他</span>
                </label>
              </li>

            </ul>
          </div>

          <div class="dropdown" style="flex: 1 1 0; min-width: 0;">
            <button class="btn btn-light border dropdown-toggle w-100 d-flex align-items-center" type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
              <span class="flex-grow-1 text-center">地區</span>
            </button>

            <div class="dropdown-menu p-0" style="min-width: 520px; max-height: 440px; overflow-y: auto;">

<div>
      <span class=" dropdown-item text-center">地區</span>
              </div>

              <div class="px-3 py-2 bg-light">
                <div class="form-check mb-0">
                  <input class="form-check-input" type="checkbox" id="home-option-8">
                  <label class="form-check-label" for="home-option-8">香港</label>
                </div>
              </div>

              <div class="px-3 py-2">
                <div class="row row-cols-3 g-2">
                  <div class="col">
                    <div class="form-check mb-0">
                      <input class="form-check-input" type="checkbox" value="中西區" id="home-option-9">
                      <label class="form-check-label" for="home-option-9">中西區</label>
                    </div>
                  </div>
                  <div class="col">
                    <div class="form-check mb-0">
                      <input class="form-check-input" type="checkbox" value="東區" id="home-option-10">
                      <label class="form-check-label" for="home-option-10">東區</label>
                    </div>
                  </div>
                  <div class="col">
                    <div class="form-check mb-0">
                      <input class="form-check-input" type="checkbox" value="南區" id="home-option-11">
                      <label class="form-check-label" for="home-option-11">南區</label>
                    </div>
                  </div>
                  <div class="col">
                    <div class="form-check mb-0">
                      <input class="form-check-input" type="checkbox" value="灣仔" id="home-option-12">
                      <label class="form-check-label" for="home-option-12">灣仔</label>
                    </div>
                  </div>
                </div>
              </div>

              <div class="px-3 py-2 bg-light">
                <div class="form-check mb-0">
                  <input class="form-check-input" type="checkbox" id="home-option-13">
                  <label class="form-check-label" for="home-option-13">九龍</label>
                </div>
              </div>

              <div class="px-3 py-2">
                <div class="row row-cols-3 g-2">
                  <div class="col">
                    <div class="form-check mb-0">
                      <input class="form-check-input" type="checkbox" id="home-option-14" value="九龍城">
                      <label class="form-check-label" for="home-option-14">九龍城</label>
                    </div>
                  </div>
                  <div class="col">
                    <div class="form-check mb-0">
                      <input class="form-check-input" type="checkbox" id="home-option-15" value="觀塘">
                      <label class="form-check-label" for="home-option-15">觀塘</label>
                    </div>
                  </div>
                  <div class="col">
                    <div class="form-check mb-0">
                      <input class="form-check-input" type="checkbox" id="home-option-16" value="深水埗">
                      <label class="form-check-label" for="home-option-16">深水埗</label>
                    </div>
                  </div>
                  <div class="col">
                    <div class="form-check mb-0">
                      <input class="form-check-input" type="checkbox" id="home-option-17" value="黃大仙">
                      <label class="form-check-label" for="home-option-17">黃大仙</label>
                    </div>
                  </div>
                  <div class="col">
                    <div class="form-check mb-0">
                      <input class="form-check-input" type="checkbox" id="home-option-18" value="油尖旺">
                      <label class="form-check-label" for="home-option-18">油尖旺</label>
                    </div>
                  </div>
                </div>
              </div>

              <div class="px-3 py-2 bg-light">
                <div class="form-check mb-0">
                  <input class="form-check-input" type="checkbox" id="home-option-19">
                  <label class="form-check-label" for="home-option-19">新界</label>
                </div>
              </div>

              <div class="px-3 py-2">
                <div class="row row-cols-3 g-2">
                  <div class="col">
                    <div class="form-check mb-0">
                      <input class="form-check-input" type="checkbox" id="home-option-20" value="離島">
                      <label class="form-check-label" for="home-option-20">離島</label>
                    </div>
                  </div>
                  <div class="col">
                    <div class="form-check mb-0">
                      <input class="form-check-input" type="checkbox" id="home-option-21" value="葵青">
                      <label class="form-check-label" for="home-option-21">葵青</label>
                    </div>
                  </div>
                  <div class="col">
                    <div class="form-check mb-0">
                      <input class="form-check-input" type="checkbox" id="home-option-22" value="北區">
                      <label class="form-check-label" for="home-option-22">北區</label>
                    </div>
                  </div>
                  <div class="col">
                    <div class="form-check mb-0">
                      <input class="form-check-input" type="checkbox" id="home-option-23" value="西貢">
                      <label class="form-check-label" for="home-option-23">西貢</label>
                    </div>
                  </div>
                  <div class="col">
                    <div class="form-check mb-0">
                      <input class="form-check-input" type="checkbox" id="home-option-24" value="沙田">
                      <label class="form-check-label" for="home-option-24">沙田</label>
                    </div>
                  </div>
                  <div class="col">
                    <div class="form-check mb-0">
                      <input class="form-check-input" type="checkbox" id="home-option-25" value="大補">
                      <label class="form-check-label" for="home-option-25">大補</label>
                    </div>
                  </div>
                  <div class="col">
                    <div class="form-check mb-0">
                      <input class="form-check-input" type="checkbox" id="home-option-26" value="荃灣">
                      <label class="form-check-label" for="home-option-26">荃灣</label>
                    </div>
                  </div>
                  <div class="col">
                    <div class="form-check mb-0">
                      <input class="form-check-input" type="checkbox" id="home-option-27" value="屯門">
                      <label class="form-check-label" for="home-option-27">屯門</label>
                    </div>
                  </div>
                  <div class="col">
                    <div class="form-check mb-0">
                      <input class="form-check-input" type="checkbox" id="home-option-28" value="元朗">
                      <label class="form-check-label" for="home-option-28">元朗</label>
                    </div>
                  </div>

                </div>
              </div>

            </div>
          </div>
          <button type="submit" class="btn text-white" style="background-color: #0033a0; border-color: #0033a0;">搜索🔍</button>

        </div>
      </form>
      <br>
      <div class="link-row">
        <a href="#">尋找電子健康紀錄登記站</a>
        <a href="#">已獲認證可存放電子健康紀錄的醫護機構</a>
        <a href="#">特區政府或醫管局管理或控制的醫療機構</a>
        <button class="btn text-white ms-auto" style="background-color: #0033a0; border-color: #0033a0;">以醫護機構可存放的電子健康紀錄類別搜尋</button>

      </div>
    </div>
  </section>
  <hr style="border: 0; border-top: 2px solid #5BC0BE; margin: 0; opacity: 1;">
  <br>
  <br>
  <section id="featured-participants">
    <h3 class="text-center">參加電子健康系統（醫健通）</h3>
    <h3 class="text-center">為你和家人提供終身的電子健康紀錄</h3>
    <br>

    <!-- Read each featured participant from the shared XML file. -->
    <?php if (count($featuredItems) === 0) { ?>
      <p class="text-center">暫時沒有精選參加者資料。</p>
    <?php } ?>

    <?php foreach ($featuredItems as $item) { ?>
      <div class="home-feature">
        <img
          src="<?php echo escapeHtml($item->image); ?>"
          alt="<?php echo escapeHtml($item->title); ?>"
          class="home-feature-image"
        >
        <div class="home-feature-panel">
          <p class="home-feature-category"><?php echo escapeHtml($item->category); ?></p>
          <h2><?php echo escapeHtml($item->title); ?></h2>
          <p><?php echo escapeHtml($item->description); ?></p>
          <?php if ((string) $item->description2 !== "") { ?>
            <p><?php echo escapeHtml($item->description2); ?></p>
          <?php } ?>
          <div class="home-feature-links">
            <a class="btn btn-primary" href="item-detail.php?id=<?php echo escapeHtml($item->id); ?>">如何登記</a>
            <a class="btn btn-outline-primary" href="who-can-join.php?category=<?php echo escapeHtml(urlencode((string) $item->category)); ?>">查看同類參加者</a>
            <a href="who-can-join.php">誰可參加</a>
          </div>
        </div>
      </div>
    <?php } ?>
    <p class="text-center my-4"><a href="who-can-join.php">查看所有參加者</a></p>
</section>
  <section id="about-ehealth">
    <br>
    <br>

    <h3 class="text-center">什麽是醫健通</h3>
    <h5 class="text-center">一個全港性，以病人爲本的免費電子互通平台。</h5>
    <br>
    <div class="d-flex flex-wrap justify-content-center gap-4">
      <div class="card" style="width: 18rem;">
        <img src="https://plus.unsplash.com/premium_photo-1675808577247-2281dc17147a?w=700&amp;auto=format&amp;fit=crop&amp;q=60&amp;ixlib=rb-4.1.0&amp;ixid=NHwxMjA3fDA%3D" class="card-img-top" alt="「醫健通+」發展">
        <div class="card-body text-center">
          <h5 class="card-title text-center" style="width: fit-content; margin: 0 auto; padding-bottom: 8px;
           border-bottom: 2px solid #ff4e33;">「醫健通+」發展</h5>

          <p class="card-text text-center">將醫健通轉型為一個集合醫療數據互通、服務提供，以及流程管理功能的綜合醫療資訊基建</p>
          <a href="#" class="btn btn-primary">了解更多</a>
        </div>
      </div>
      <div class="card" style="width: 18rem;">
        <img src="https://plus.unsplash.com/premium_photo-1673953509975-576678fa6710?w=700&amp;auto=format&amp;fit=crop&amp;q=60&amp;ixlib=rb-4.1.0&amp;ixid=NHwxMjA3fDA%3D" class="card-img-top" alt="按職能取覽">
        <div class="card-body text-center">
          <h5 class="card-title text-center" style="width: fit-content; margin: 0 auto; padding-bottom: 8px;
           border-bottom: 2px solid #ff4e33;">按職能取覽</h5>
          <p class="card-text text-center">只有獲授權的<br>醫護專業人員才可按職能和臨床需要查閲你的紀錄</p>
          <a href="#" class="btn btn-primary">了解更多</a>
        </div>
      </div>
      <div class="card" style="width: 18rem;">
        <img src="https://plus.unsplash.com/premium_photo-1661371394983-42485fed3a58?w=700&amp;auto=format&amp;fit=crop&amp;q=60&amp;ixlib=rb-4.1.0&amp;ixid=NHwxMjA3fDA%3D" class="card-img-top" alt="互通同意">
        <div class="card-body text-center">
          <h5 class="card-title text-center" style="width: fit-content; margin: 0 auto; padding-bottom: 8px;
           border-bottom: 2px solid #ff4e33;">互通同意</h5>
          <p class="card-text">視乎你的需要<br>透過給予「互通同意」容許個別私營醫護機構取覽你的醫健通紀錄</p>
          <a href="#" class="btn btn-primary">了解更多</a>
        </div>
      </div>
      <div class="card" style="width: 18rem;">
        <img src="https://images.unsplash.com/photo-1794940755592-1b49ae3ce354?w=700&amp;auto=format&amp;fit=crop&amp;q=60&amp;ixlib=rb-4.1.0&amp;ixid=NHwxMjA3fDA%3D" class="card-img-top" alt="流動登記站">
        <div class="card-body d-flex flex-column text-center">
          <h5 class="card-title text-center" style="width: fit-content; margin: 0 auto; padding-bottom: 8px;
           border-bottom: 2px solid #ff4e33;">流動登記站</h5>
          <p class="card-text text-center">我們的同事即場為你講解和登記</p>
          <a href="#" class="btn btn-primary mt-auto align-self-center">更多登記地點</a>
        </div>
      </div>
    </div>
  </section>
  <br>
  <br>
  <section>
    <div style="background-color: lightgray;">
      <section class="py-4">
        <div class="container" style="max-width: 960px;">

          <div class="d-flex align-items-center gap-4">

            <div class="flex-shrink-0">
              <img src="https://plus.unsplash.com/premium_photo-1676618539992-21c7d3b6df0f?w=700&amp;auto=format&amp;fit=crop&amp;q=60&amp;ixlib=rb-4.1.0&amp;ixid=NHwxMjA3fDA%3D" alt="" style="width: 200px;">
            </div>

            <div class="flex-grow-1">
              <h3 class="mb-2"><b>如何保障你的私隱</b></h3>
              <p class="mb-0">
                只有得你授權的機構才能查閱，資料只會在「病人正接受其護理」和「有需要知道」的基礎上被取覽。
              </p>
            </div>

            <div class="flex-shrink-0">
              <a href="#" class="btn btn-primary px-4">保安及私隱</a>
            </div>

          </div>
        </div>
      </section>

    </div>
    <br>
    <br>
    <section class="py-5">
      <div class="container">
        <h3 class="text-center"><b>醫健通參加者*</b></h3>
        <h5 class="text-center">截至2026年10月底</h5>
        <br>

        <div class="row g-4 align-items-center">

          <div class="col-12 col-md-4">
            <div class="d-flex align-items-center justify-content-center gap-3">
              <img src="https://images.unsplash.com/photo-1625630529864-51328a9a25a7?w=500&amp;auto=format&amp;fit=crop&amp;q=60&amp;ixlib=rb-4.1.0&amp;ixid=NHwxMjA3fDA%3D" alt="" class="flex-shrink-0" style="height: 80px;">
              <div class="text-start">
                <div class="fs-1 fw-normal text-nowrap">6,610,000+</div>
                <div class="text-secondary">市民</div>
              </div>
            </div>
          </div>

          <div class="col-12 col-md-4">
            <div class="d-flex align-items-center justify-content-center gap-3">
              <img src="https://images.unsplash.com/photo-1749087869560-1f00fe44b58e?w=500&amp;auto=format&amp;fit=crop&amp;q=60&amp;ixlib=rb-4.1.0&amp;ixid=NHwxMjA3fDA%3D" alt="" class="flex-shrink-0" style="height: 80px;">
              <div class="text-start">
                <div class="fs-1 fw-normal text-nowrap">4,800+</div>
                <div class="text-secondary">醫護機構</div>
              </div>
            </div>
          </div>

          <div class="col-12 col-md-4">
            <div class="d-flex align-items-center justify-content-center gap-3">
              <img src="https://images.unsplash.com/photo-1740953448394-86122e98c1be?w=500&amp;auto=format&amp;fit=crop&amp;q=60&amp;ixlib=rb-4.1.0&amp;ixid=NHwxMjA3fDA%3D" alt="" class="flex-shrink-0" style="height: 80px;">
              <div class="text-start">
                <div class="fs-1 fw-normal text-nowrap">65,700+</div>
                <div class="text-secondary">醫護專業人員</div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>
    <div class="home-wide-container">*截至2023年11月底，申請登記醫健通的人數已達6百萬。</div>
    <br>
    <br>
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
                <a href="whats-new/events/20170331-ehrss-won-hkict-award-2017.html">
                  <img src="https://plus.unsplash.com/premium_photo-1711134826471-437ee57e8455?w=500&amp;auto=format&amp;fit=crop&amp;q=60&amp;ixlib=rb-4.1.0&amp;ixid=NHwxMjA3fDA%3D" alt="電子健康紀錄互通系統獲2017香港資訊及通訊科技獎" title="電子健康紀錄互通系統獲2017香港資訊及通訊科技獎" style="height: 60px;
    width: auto;  object-fit: contain;"></a>
                <a href="http://www.info.gov.hk/gia/general/201712/11/P2017121100684.htm" target="_blank" rel="noopener noreferrer">
                  <img src="https://images.unsplash.com/photo-1655199798186-23a85b12c4e4?w=500&amp;auto=format&amp;fit=crop&amp;q=60&amp;ixlib=rb-4.1.0&amp;ixid=NHwxMjA3fDA%3D" alt="電子健康紀錄互通系統獲亞太資訊及通訊科技大獎" title="電子健康紀錄互通系統獲亞太資訊及通訊科技大獎" style="height: 60px;
    width: auto; object-fit: contain;"></a>
                <a href="http://www.info.gov.hk/gia/general/201802/20/P2018022000285.htm" target="_blank" rel="noopener noreferrer">
                  <img src="https://images.unsplash.com/photo-1683117927786-f146451082fb?w=500&amp;auto=format&amp;fit=crop&amp;q=60&amp;ixlib=rb-4.1.0&amp;ixid=NHwxMjA3fDA%3D" alt="互通系統獲國際資訊及通訊科技奬項" title="互通系統獲國際資訊及通訊科技奬項" style="height: 60px;  width: auto; object-fit: contain;"></a>
              </div>
            </div>
            <div style="float: right;">
              <div class="icons">
                <a href="http://www.w3.org/WAI/WCAG2AA-Conformance" target="_blank" rel="noopener noreferrer">
                  <img src="https://images.unsplash.com/photo-1612810806695-30f7a8258391?w=500&amp;auto=format&amp;fit=crop&amp;q=60&amp;ixlib=rb-4.1.0&amp;ixid=NHwxMjA3fDA%3D" alt="符合萬維網聯盟有關無障礙網頁設計指引中2.1AA級別的要求" title="符合萬維網聯盟有關無障礙網頁設計指引中2.1AA級別的要求" style="height: 60px;  width: auto; object-fit: contain;"></a>
                <a href="https://www.ehealth.gov.hk/tc/chatbot/index.html">
                  <img src="https://plus.unsplash.com/premium_photo-1666739387996-2a45b0a5dab7?w=500&amp;auto=format&amp;fit=crop&amp;q=60&amp;ixlib=rb-4.1.0&amp;ixid=NHwxMjA3fDA%3D" alt="醫健通助理 - 健仔" title="醫健通助理 - 健仔" style="height: 60px;  width: auto; object-fit: contain;"></a>
                <a href="https://www.brandhk.gov.hk/zh-hk" target="_blank" rel="noopener noreferrer">
                  <img src="https://images.unsplash.com/photo-1611606063065-ee7946f0787a?w=500&amp;auto=format&amp;fit=crop&amp;q=60&amp;ixlib=rb-4.1.0&amp;ixid=NHwxMjA3fDA%3D" alt="香港品牌 - 亞洲國際都會" title="香港品牌 - 亞洲國際都會" style="height: 60px;  width: auto; object-fit: contain;">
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
