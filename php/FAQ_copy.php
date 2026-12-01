<?php
$xml = simplexml_load_file(__DIR__ . '/xml/faq.xml');
if ($xml === false) {
    die('無法載入 xml/faq.xml，請確認檔案路徑。');
}
?>
<!DOCTYPE html>
<html lang="zh-Hant">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ehell</title>
  <link rel="icon"
    href="https://plus.unsplash.com/premium_photo-1673953509975-576678fa6710?w=700&auto=format&fit=crop&q=60">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">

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

    .margin {
      margin-inline: 50px;
    }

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

    .banner {
      background-color: #b4e1eb;
      background-size: cover;
      background-position: center;
      height: 125px;
      display: flex;
      align-items: center;
      justify-content: flex-start;
      padding-left: 5%;
    }

    .banner_word {
      color: #000000;
      font-size: 2rem;
      font-weight: bold;
      margin: 0;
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

    .item_title {
      font-weight: bold;
      color: #2f39a9;
      padding-left: 15px;
      margin-top: 2rem;
      margin-bottom: 1rem;
    }

    .item_subtitle {
      font-size: 1.25rem;
      font-weight: bold;
      color: #2f39a9;
      margin-bottom: 1.5rem;
    }

    .accordion-button.button {
      font-weight: 500;
      background-color: #ffffff;
      color: #2f39a9;
      font-size: 1.15rem;
      padding: 1.2rem 15px;
      box-shadow: none;
      border-radius: 0;
    }

    .accordion-button.button:not(.collapsed) {
      background-color: #ffffff;
      color: #2f39a9;
      box-shadow: none;
    }

    .accordion-button.button::before {
      content: "";
      display: inline-block;
      width: 28px;
      height: 28px;
      background-image: url(img/faq_icon1.jpg);
      background-size: contain;
      background-position: center;
      margin-right: 15px;
      flex-shrink: 0;
    }

    .accordion-button.button::after {
      display: block;
      content: "+";
      background-image: none;
      margin-left: auto;
      font-size: 1.8rem;
      font-weight: 300;
      color: #2f39a9;
    }

    .accordion-button.button[aria-expanded="true"]::after {
      content: "-";
    }

    .accordion-body.body {
      line-height: 1.8;
      color: #000000;
      padding: 0 15px 1.5rem 58px;
    }

    .accordion-item {
      border: none;
      border-bottom: 2px solid #a0b5d1;
      background-color: transparent;
    }

    .accordion-item:first-of-type {
      border-top: none;
    }

    .footnote {
      font-size: 0.85rem;
      color: #555555;
    }

    .right_menu {
      border: 1px solid #e2e9f0;
      border-radius: 8px;
      padding: 1.5rem 0;
      top: 200px;
    }

    .right_title {
      font-size: 1.2rem;
      font-weight: bold;
      text-align: center;
      border-bottom: 1px solid #e2e9f0;
      padding-bottom: 1rem;
      margin-bottom: 1rem;
    }

    .right_menu ul {
      list-style: none;
      padding: 0;
    }

    .right_menu li a {
      padding: 0.75rem 1.5rem;
      color: #2f39a9;
      text-decoration: none;
    }

    body {
      padding-top: 150px;
    }
  </style>
</head>

<body>
  <div id="top" style="position: absolute; top: 0;"></div>
  <header class="position-fixed top-0 end-0 start-0 bg-white text-blue sticky-top">
    <hr style="border: 0; border-top: 3px solid #5BC0BE; margin: 0 0 5px; opacity: 1;">
    <div style="display: flex; justify-content: space-between; align-items: center;">
      <div style="display: flex; align-items: center; gap: 12px;">
        <a href="#" style="margin-left:50px;"><img
            src="https://plus.unsplash.com/premium_photo-1675808577247-2281dc17147a?w=700&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D"
            alt="logo" style="height: 48px; display: block;"></a>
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
      <a href="contect.html">聯絡我們</a>
      <a href="" style="padding-left:80px;"><button type="button" class="btn btn-primary">立刻登記</button></a>
    </div>
  </header>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu"
    crossorigin="anonymous"></script>
  <main class="container py-4">
    <div class="row mb-4">
      <div class="col-12">
        <div class="banner">
          <h2 class="banner_word">常見問題</h2>
        </div>
      </div>
    </div>

    <div class="row g-5">
      <div class="col-12 col-lg-8 mx-auto">
        <?php
        // 右側選單需要分類清單
        $groups = [];
        foreach ($xml->faq as $item) {
            $groups[trim((string)$item->t)][] = $item;
        }
        // 沿用原本五大分類的錨點 id，右側選單與外部連結都不會斷
        $catIds = [
            '甚麼是醫健通？'     => 'simple',
            '你和家人'           => 'family',
            '醫健通流動應用程式' => 'apps',
            'eHealth Pro'        => 'pro',
            '醫護機構和專業人員' => 'doctor',
        ];
        $lastT = null; $lastSub = null; $lastGrp = null;
        $gi = 0; $faqNo = 0; $qno = 0; $accOpen = false;
        ?>
<?php foreach ($xml->faq as $item): ?>
<?php
            $t   = trim((string)$item->t);
            $sub = trim((string)$item->subt);
            $grp = trim((string)$item->grp);

            // 換大分類：收掉上一組 accordion，印出 <h4>
            if ($t !== $lastT) {
                if ($accOpen) { echo "        </div>\n\n"; $accOpen = false; }
                $gi++;
                $anchor = isset($catIds[$t]) ? $catIds[$t] : 'cat' . $gi;
                echo '        <h4 class="item_title" id="' . $anchor . '" style="color: #000000;">'
                     . htmlspecialchars($t) . "</h4>\n\n";
                $lastT = $t;
                $lastSub = null;
                $lastGrp = null;
            }

            // 換小標：收掉上一組 accordion，印出 <div class="item_subtitle"> 再開新 accordion
            if ($grp !== $lastGrp) {
                if ($accOpen) { echo "        </div>\n\n"; $accOpen = false; }
                $faqNo++;
                echo '        <div class="item_subtitle">' . htmlspecialchars($sub) . "</div>\n";
                echo '        <div class="accordion accordion-flush" id="faq' . $faqNo . '">' . "\n";
                $accOpen = true;
                $lastSub = $sub;
                $lastGrp = $grp;
            }

            $qno++;
?>
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button button collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#q<?php echo $qno; ?>">
                <?php echo htmlspecialchars((string)$item->qus); ?>
              </button>
            </h2>
            <div id="q<?php echo $qno; ?>" class="accordion-collapse collapse" data-bs-parent="#faq<?php echo $faqNo; ?>">
              <div class="accordion-body body">
                <?php
                // 只保留 <img>，其餘像 <A4>、<Mac> 這類原本是純文字的標籤轉義，避免被瀏覽器吞掉
                $ans = preg_replace_callback('/<([^>]+)>/', function ($m) {
                    return preg_match('/img(?=[\s\/])/i', $m[1]) ? $m[0] : '&lt;' . $m[1] . '&gt;';
                }, (string)$item->ans);
                echo nl2br($ans);
                ?>
              </div>
            </div>
          </div>
<?php endforeach; ?>
<?php if ($accOpen) { echo "        </div>\n"; } ?>
      </div>

      <div class="col-12 col-lg-4">
        <div class="right_menu">
          <div class="right_title">常見問題</div>
          <ul>
            <?php $gi = 0; foreach ($groups as $t => $items): $gi++; $anchor = isset($catIds[$t]) ? $catIds[$t] : 'cat' . $gi; ?>
            <li><a href="#<?php echo $anchor; ?>" class="active"><?php echo htmlspecialchars($t); ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <img src="img/faq_icon7.jpg" style="height: 300px; width: 300px; object-fit: cover;">
      </div>
    </div>
  </main>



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
                <img
                  src="https://plus.unsplash.com/premium_photo-1711134826471-437ee57e8455?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D"
                  alt="電子健康紀錄互通系統獲2017香港資訊及通訊科技獎" title="電子健康紀錄互通系統獲2017香港資訊及通訊科技獎"
                  style="height: 60px; width: auto;  object-fit: contain;">
              </a>
              <a href="http://www.info.gov.hk/gia/general/201712/11/P2017121100684.htm" target="_blank"
                rel="noopener noreferrer">
                <img
                  src="https://images.unsplash.com/photo-1655199798186-23a85b12c4e4?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D"
                  alt="電子健康紀錄互通系統獲亞太資訊及通訊科技大獎" title="電子健康紀錄互通系統獲亞太資訊及通訊科技大獎"
                  style="height: 60px; width: auto; object-fit: contain;">
              </a>
              <a href="http://www.info.gov.hk/gia/general/201802/20/P2018022000285.htm" target="_blank"
                  rel="noopener noreferrer">
                  <img
                    src="https://images.unsplash.com/photo-1683117927786-f146451082fb?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D"
                    alt="互通系統獲國際資訊及通訊科技奬項" title="互通系統獲國際資訊及通訊科技奬項"
                    style="height: 60px;  width: auto; object-fit: contain;">
              </a>
            </div>
          </div>
          <div style="float: right;">
            <div class="icons">
              <a href="http://www.w3.org/WAI/WCAG2AA-Conformance" target="_blank" rel="noopener noreferrer">
                <img
                  src="https://images.unsplash.com/photo-1612810806695-30f7a8258391?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D"
                  alt="符合萬維網聯盟有關無障礙網頁設計指引中2.1AA級別的要求" title="符合萬維網聯盟有關無障礙網頁設計指引中2.1AA級別的要求"
                  style="height: 60px;  width: auto; object-fit: contain;">
              </a>
              <a href="https://www.ehealth.gov.hk/tc/chatbot/index.html">
                <img
                  src="https://plus.unsplash.com/premium_photo-1666739387996-2a45b0a5dab7?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D"
                  alt="醫健通助理 - 健仔" title="醫健通助理 - 健仔"
                  style="height: 60px;  width: auto; object-fit: contain;">
              </a>
              <a href="https://www.brandhk.gov.hk/zh-hk" target="_blank" rel="noopener noreferrer">
                <img
                  src="https://images.unsplash.com/photo-1611606063065-ee7946f0787a?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D"
                  alt="香港品牌 - 亞洲國際都會" title="香港品牌 - 亞洲國際都會"
                  style="height: 60px;  width: auto; object-fit: contain;">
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