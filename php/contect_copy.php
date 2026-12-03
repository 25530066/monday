<!--gp:3 
    ID:25530066 25531634 25529853 25529580
    nm:Fung Kin Long, Mak Hau Ying, Tin Kam Fai, Zihan Liu
    dt:2026-12-1
    tl:front-end design-->


<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $name=htmlspecialchars($_POST['name']);
  $email=htmlspecialchars($_POST['email']);
  $message=htmlspecialchars($_POST['message']);
  $xml=simplexml_load_file('xml/contact.xml');
  $newmsg=$xml->addChild('message');
  $newmsg->addChild('name',$name);
  $newmsg->addChild('email',$email);
  $newmsg->addChild('message',$message);
  $xml->asXML('xml/contact.xml');
  echo "<script>alert('送出成功！');</script>";

}

?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ehell</title>
  <link rel="icon" href="https://plus.unsplash.com/premium_photo-1673953509975-576678fa6710?w=700&auto=format&fit=crop&q=60">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX"
        crossorigin="anonymous">

  <style>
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

    .margin { margin-inline: 50px; }

    .i {
      display: flex;
      flex-wrap: nowrap;
      align-items: center;
      justify-content: space-between;
      margin-inline: 50px;
    }

    .i a {
      color: #021250;
      white-space: nowrap;
      padding: 0;
      text-decoration: none;
    }

    .header   {
      border-left: 6px solid #0d6efd;
      padding-left: 1.5rem;
      margin-bottom: 2rem;
    }
    
    .check_list li{
      margin-bottom: 0.75rem;
      display: flex;
      align-items: flex-start;
    }

    .phonum_link {
      font-size: 1.1rem;
      font-weight: 700;
      color: #0d6efd;
      text-decoration: none;
    }

    .contact_card {
      border-radius: 12px;
      background-color: #f3f4f4;
    }

    .banner {
      background-image: url('img/contact_bg1.jpg');
      background-size: cover;
      background-position: center;
      height: 300px;
      display: flex;
      align-items: center;
      justify-content: flex-start;
      padding-left: 5%;
    }

    .banner_word {
      color: #60c1e5;
      font-size: 3.5rem;
      font-weight: bold;
      margin: 0;
    }

    .btn_card {
    display: flex;
    align-items: center;
    background-color: #ffffff;
    border: #f3f4f4;
    border-radius: 12px;
    color: #363199;
    margin-bottom: 1.2rem;
    text-decoration: none;
    padding: 1.2rem 1.5rem;
    }

    .btn_icon1 {
      width: 60px ;
      height: 60px ;
      border-radius: 6px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 1rem;
      font-size: 1.5rem;
      overflow: hidden;
    }

    .btn_icon2 {
      width: 130px ;
      height: 130px ;
      border-radius: 6px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 1rem;
      font-size: 1.5rem;
      overflow: hidden;
    }

    .btn_icon1 img{
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .btn_icon2 img{
      width: 100%;
      height: 100%;
      object-fit: contain;
    }

    .btn_text{
      font-size: 1.1rem;
      font-weight: 600;
    }

    .back_top {
      position: fixed;
      bottom: 50px;
      right: 40px;
      width: 50px;
      height: 50px;
      border-radius: 50%;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-items: center;
    }

    .back_top img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    body { padding-top: 150px; }
  </style>
</head>
<body>
  <div id="top" style="position: absolute; top: 0;"></div>
  <header class="position-fixed top-0 end-0 start-0 bg-white text-blue sticky-top" >
<hr style="border: 0; border-top: 3px solid #5BC0BE; margin: 0 0 5px; opacity: 1;">
      <div style="display: flex; justify-content: space-between; align-items: center;">
    <div style="display: flex; align-items: center; gap: 12px;">
    <a href="#" style="margin-left:50px;"><img src="https://plus.unsplash.com/premium_photo-1675808577247-2281dc17147a?w=700&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D" alt="logo" style="height: 48px; display: block;"></a>
    <a href="#" style="text-decoration: none;font-size: 1.75rem; color: inherit;">原子健康系統</a>
  </div>

<div style="display: flex; align-items: center; gap: 8px;" class="margin">
    <a href="#" class="top-bt">文字大小</a>
    <a href="#" class="top-bt" style="width:3em">Eng</a>
    <span>|</span>
    <a href="#" class="top-bt" style="width:3em">简体</a>
    <input type="text" placeholder="搜尋🔍" class="top-bt">
  </div>
   </div>
<div class="i margin">
      <a href="">什麽是醫健通</a>
      <a href="">你和家人</a>
      <a href="">醫護機構和專業人員</a>
      <a href="">醫健通流動應用程式</a>
      <a href="">最新消息</a>
      <a href="contect_copy.php">聯絡我們</a>
      <a href="" style="padding-left:80px;"><button type="button" class="btn btn-primary">立刻登記</button></a>
    </div>
</header>
<body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"
          integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu"
          crossorigin="anonymous"></script>
<div class="row mb-4">
  <div class="col-12">
    <div class="banner">
      <h2 class="banner_word">聯絡我們</h2>
    </div>
  </div>
</div>   
    
<main class="container py-4 py-md-5">
<div class="row g-4 mb-4">
  <div class="col-12 col-lg-8">
    <div class="card border-0 contact_card h-100">
      <div class="card-body p-4">
        <h2 class="fw-bold">電子健康紀錄申請及諮詢中心</h2>
        <p>服務包括：</p>
        <ul>
          <li>處理及支援病人及醫護機構的登記</li>
          <li>透過24小時電話語音系統及於服務時間內由職員提供熱線電話查詢服務予病人、醫護人員及公眾人士</li>
          <li>查閱資料及改正電子健康紀錄服務</li>
          <li>為電子健康紀錄登記站及醫護機構提供有關醫健通的簡報會及培訓</li>
        </ul>
      </div>
    </div>
  </div>


  <div class="col-12 col-lg-4">
    <a href="FAQ_copy.php" class="btn_card">
      <div class="btn_icon1">
      <img src="img/contact_icon1.jpg" alt="btn_icon1">
      </div>
      <div class="btn_text">常見問題 ></div>
    </a>
    <a href="#" class="btn_card">
      <div class="btn_icon1">
      <img src="img/contact_icon2.jpg" alt="btn_icon2">
      </div>
      <div class="btn_text">下載表格 ></div>
    </a>
  </div>
</div>

<div class="row g-4 mb-4">
  <div class="col-12 col-lg-6">
    <div class="card border-0 h-100" style="background-color: #e3f2fd; border-radius: 12px;">
      <div class="card-body p-4 p-md-5">
        <h2 class="fw-bold mb-4">查詢熱線</h2>

        <div class="d-flex flex-column flex-sm-row align-items-sm-center">
          <div class="flex-shrink-0 me-sm-4 mb-4 mb-sm-0 text-center">
            <img src="img/contact_icon3.jpg" alt="call_icon" style="width: 130px; height: 130px; object-fit: contain;">
          </div>
          <div class="flex-grow-1">
            <div class="d-flex align-items-center mb-3">
              <span class="btn_text fs-5 text-nowrap" style="width: 150px;">市民：</span>
              <a href="tel:+85234676300" class="phonum_link text-decoration-none">(852) 3467 6300</a>
            </div>
            <div class="d-flex align-items-center">
              <span class="btn_text fs-5 text-nowrap" style="width: 150px;">醫護人員：</span>
              <a href="tel:+85234676230" class="phonum_link text-decoration-none">(852) 3467 6230</a>
            </div>
          </div>
        </div>
        <hr class="text-muted">
        <ul>
          <li>由24小時電話語音系統操作</li>
          <li>可聯絡熱線職員的服務時間為星期一至五，上午9:00至下午9:00 （公眾假期除外）</li>
          <li>熱線職員打出的電話，其來電顯示號碼為「3919 2455」及「3719 3039」</li>
          <li>為協助市民識別短訊發送人的身分，醫健通已登記參與「短訊發送人登記制」，並會使用以「#」號開頭的「已登記的短訊發送人名稱」發出短訊予醫健通用戶。醫健通的短訊發送人名稱為「#eHealth」。</li>
        </ul>
      </div>
    </div>
  </div>

  <div class="col-12 col-lg-6">
    <div class="card border-0 h-100" style="border-radius: 12px; background-color: #f3f4f4;">
      <div class="card-body p-4 p-md-5">
        <h2 class="fw-bold mb-4">其他聯絡方法</h2>
        <div class="fs-6">
          <div class="d-flex mb-2">
            <div style="color: #0d6efd; width: 130px;">@</div>
            <span class="btn_text fs-5" style="width: 150px;">電郵：</span>
            <a href="ehr@ehealth.gov.hk" class="phonum_link" style="color: #0d6efd;">ehr@ehealth.gov.hk</a>
          </div>
          <div class="d-flex mb-2">
            <div style="color: #0d6efd; width: 130px;">📠</div>
            <span class="btn_text fs-5" style="width: 150px;">傳真：</span>
            <a href="tel:+85234676099" class="phonum_link text-decoration-none">(852) 3467 6099</a> 
          </div>
          <div class="d-flex mb-2">
            <div style="color: #0d6efd; width: 130px;">🚩</div>
            <span class="btn_text fs-5" style="width: 150px;">地址：</span>
            <p class="btn_text fs-5">香港九龍灣臨澤街8號啟匯11樓1102室</p>
          </div>
          <div class="d-flex mb-2">
            <div style="color: #0d6efd; width: 130px;">🕛</div>
            <span class="btn_text fs-5" style="width: 150px;">開放時間：</span>
            <div class="flex-grow-1">
              <span class="d-block">星期一至五</span>
              <span class="d-block">上午九時半至中午十二時半</span>
              <span class="d-block">下午二時至五時</span>
              <span class="d-block">（星期六、日及公眾假期休息）</span>
            </div>
          </div>
          <div class="flex-shrink-0 me-sm-4 mb-4 mb-sm-0 text-center">
            <img src="img/contact_bg2.jpg" alt="map_img" style="width: 500px; height: 400px; object-fit: contain;">
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="row-12">
    <p>感謝你訪問我們的網站。如果你有對醫健通相關的意見或投訴，請將已填妥的表格及相關文件副本（如有）提交至電子健康紀錄申請及諮詢中心。</p>

    <form method="POST" action="">
      
      <div class="mb-3">
        <label>姓名：</label>
        <input type="text" name="name" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>電子郵件：</label>
        <input type="email" name="email" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>內容：</label>
        <textarea name="message" class="form-control" rows="3" required></textarea>
      </div>

      <button type="submit" class="btn btn-primary">送出</button>
    </form>

    <p>郵資不足的信件將不獲接收。為使寄予我們的郵件能送達我們，請確保郵件貼上足夠郵資。</p>
  </div>
</div>

<div class="col-12 col-lg-8">
  <div class="card border-0 h-100" style="border-radius: 12px; background-color: #f3f4f4;">
    <div class="card-body p-4 p-md-5">
      <p class="fw-bold">收集個人資料聲明</p>
      <p>請注意，你向電子健康紀錄申請及諮詢中心（諮詢中心）提供你的個人資料，屬自願性質。你提供的所有個人資料只會用於與處理你的意見、建議、查詢或投訴直接有關的用途。在處理過程中，有關個人資料可能會轉移給其他政府部門∕政策局或因處理你的意見、建議、查詢或投訴而涉及的有關人士或機構。你可以書面清楚表明不同意諮詢中心向其他人士或機構轉移你的個人資料。不過，在這情況下，諮詢中心可能難以妥善地、甚或無法處理你的個案。</p>
      <p>你有權要求查閱及改正諮詢中心所持有關於你的個人資料。查閱或改正該等資料的要求，可透過上述聯絡方式送交諮詢中心。</p>
    </div>
  </div>
</div>
<a href="#top" class="back_top" title="返回頁頂">
  <img src="img/contact_icon4.jpg" alt="arrow_icon">
</a>
<footer>
  <div class="margin">
    <hr>
    <div class="container-fluid">
      <div class="row">
        <div class="container details">
          <div style="float: left;">
            <div class="icons">
              <a href="whats-new/events/20170331-ehrss-won-hkict-award-2017.html">
                <img src="https://plus.unsplash.com/premium_photo-1711134826471-437ee57e8455?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D" alt="電子健康紀錄互通系統獲2017香港資訊及通訊科技獎" title="電子健康紀錄互通系統獲2017香港資訊及通訊科技獎"style="height: 60px; width: auto;  object-fit: contain;">
              </a>
              <a href="http://www.info.gov.hk/gia/general/201712/11/P2017121100684.htm" target="_blank" rel="noopener noreferrer">
                <img src="https://images.unsplash.com/photo-1655199798186-23a85b12c4e4?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D" alt="電子健康紀錄互通系統獲亞太資訊及通訊科技大獎" title="電子健康紀錄互通系統獲亞太資訊及通訊科技大獎"style="height: 60px; width: auto; object-fit: contain;">
              </a>
              <a href="http://www.info.gov.hk/gia/general/201802/20/P2018022000285.htm" target="_blank" rel="noopener noreferrer">
                <img src="https://images.unsplash.com/photo-1683117927786-f146451082fb?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D" alt="互通系統獲國際資訊及通訊科技奬項" title="互通系統獲國際資訊及通訊科技奬項"style="height: 60px;  width: auto; object-fit: contain;">
              </a>
            </div>
          </div>
          <div style="float: right;">
            <div class="icons" >
              <a href="http://www.w3.org/WAI/WCAG2AA-Conformance" target="_blank" rel="noopener noreferrer">
                <img src="https://images.unsplash.com/photo-1612810806695-30f7a8258391?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D" alt="符合萬維網聯盟有關無障礙網頁設計指引中2.1AA級別的要求" title="符合萬維網聯盟有關無障礙網頁設計指引中2.1AA級別的要求"style="height: 60px;  width: auto; object-fit: contain;">
              </a>
              <a href="https://www.ehealth.gov.hk/tc/chatbot/index.html">
                <img src="https://plus.unsplash.com/premium_photo-1666739387996-2a45b0a5dab7?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D" alt="醫健通助理 - 健仔" title="醫健通助理 - 健仔" style="height: 60px;  width: auto; object-fit: contain;">
              </a>
              <a href="https://www.brandhk.gov.hk/zh-hk" target="_blank" rel="noopener noreferrer">
                <img src="https://images.unsplash.com/photo-1611606063065-ee7946f0787a?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D" alt="香港品牌 - 亞洲國際都會" title="香港品牌 - 亞洲國際都會"style="height: 60px;  width: auto; object-fit: contain;">
              </a>
            </div>
          </div>
        </div>
        <br><hr class="my-3">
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
              <script nonce="3saQK8MBAEORJop6">lastmodify();</script>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</footer>
</body>
</html>
