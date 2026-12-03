<?php
//gp:3 
    //ID:25530066 25531634 25529853 25529580
    //nm:Fung Kin Long, Mak Hau Ying, Tin Kam Fai, Zihan Liu
    //dt:2026-12-1
    //tl:Functionalities
    /* load common */
require __DIR__ . '/reset-common.php';

    /* check expired */
if (reset_code_expired()) {
    /* clear session */
    reset_clear_code();
    /* expired notice */
    $_SESSION['reset_error'] = '驗證碼已失效，請重新取得。';
    /* back to forget */
    header('Location: forgetpassword.php');
    /* exit */
    exit;
}

    /* error message */
$error = '';

    /* post handler */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    /* read code */
    $code = preg_replace('/\D/', '', (string) ($_POST['code'] ?? ''));

    /* code check */
    if ($code === '' || strlen($code) !== 6) {
    /* code error */
        $error = '請輸入 6 位數驗證碼。';
    /* verify code */
    } elseif (password_verify($code, (string) $_SESSION['reset_code'])) {
    /* mark verified */
        $_SESSION['reset_verified']    = true;
    /* verified time */
        $_SESSION['reset_verified_at'] = time();
    /* go reset page */
        header('Location: reset.php');
    /* exit */
        exit;
    /* wrong code */
    } else {
    /* wrong code error */
        $error = '驗證碼不正確，請重新輸入。';
    }
}

    /* minutes left */
$minutesLeft = max(1, (int) ceil(((int) $_SESSION['reset_expires'] - time()) / 60));
?>
<!DOCTYPE html>
<html lang="zh-Hant">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ehell</title>
  <link rel="icon"
    href="../img/title.avif">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">

  <style>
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
    .margin {
      margin-inline: 50px;
    }

    /* nav row */
    .i {
      display: flex;
      flex-wrap: nowrap;
      align-items: center;
      justify-content: space-between;


    }

    /* nav links */
    .i a {
      text-decoration: none;
    }

    /* footer row */
    .j {
      display: flex;
      flex-wrap: nowrap;
      align-items: center;
      margin-inline: 50px;
    }

    /* carousel images */
    #carouselExampleInterval .carousel-item img {
      width: 100%;
      height: 520px;
      object-fit: cover;
      object-position: center 20%;
    }


    /* carousel dots */
    #logoCarousel .carousel-indicators {
      bottom: -25px;
      z-index: 10;
    }

    /* footer links */
    .haha {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 16px 30px;
    }

    /* footer link colour */
    .haha a {
      color: #021250;
      text-decoration: none;
      white-space: nowrap;
    }
      
    /* mobile 768px */
@media (max-width: 768px) {
  .grid-box {
    grid-template-columns: 1fr 1fr ;
    margin: 0 ;
    gap: 10px ;
  }
  .grid-box > div {
    width: 100% ;
    padding: 10px 8px ;
    justify-self: start ;
  }
}



    /* tablet 992px */
@media (max-width: 992px) {
  .banner-wrap {
    height: auto ;
  }
  .banner-wrap > div {
    position: static ;
    width: auto ;
    inset: auto ;
    transform: none ;
    margin: 0 ;
  }
  .banner-wrap > img {
    height: auto ;
  }
}




      
    /* mobile 576px */
    @media (max-width: 576px) {
      .margin {
        margin-inline: 12px;
      }
      header .top-bt {
        width: auto;
      }
      header input.top-bt {
        flex: 1 1 100%;
        width: 100% ;
      }
      .details > div,
      .footermenu > div {
        float: none ;
        text-align: center;
      }
      .details .icons {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 8px;
      }
    }

    //body { padding-top: 100px; }
    /* page styles end */
  </style>
</head>

  <!-- body start -->
<body>
  <!-- bootstrap js -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"
          integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu"
          crossorigin="anonymous"></script>
  <!-- header -->
  <header class="sticky-top">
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
        <a href="login.php" class="btn btn-primary text-white"style="color:inherit; text-decoration:none;">立刻登記</a>
      </nav>


  </header>
  <!-- header end -->

  <!-- page wrapper -->
<div class="margin">

  <!-- main -->
<main class="container">
  <!-- page title -->
      <h1 class="mb-4">輸入驗證碼</h1>
  <!-- countdown text -->
      <p class="lead">
        我們已將 6 位數驗證碼發出，請在 <?php echo $minutesLeft; ?> 分鐘內輸入。
      </p>

  <!-- error alert -->
<?php if ($error !== ''): ?>
      <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

  <!-- form -->
      <form method="post" action="verify.php" style="max-width: 32rem;">
  <!-- code field -->
        <div class="mb-3">
          <label for="code" class="form-label">驗證碼</label>
          <input type="text" class="form-control" id="code" name="code" inputmode="numeric" pattern="[0-9]{6}"
            maxlength="6" autocomplete="one-time-code" placeholder="123456" required autofocus>
        </div>
  <!-- buttons -->
        <p>
          <button type="submit" class="btn btn-primary">驗證</button>
  <!-- retry link -->
          <a href="forgetpassword.php" class="btn btn-link">重新填寫資料</a>
        </p>
      </form>
</main>
  <!-- main end -->
</div>
  <!-- wrapper end -->

  <!-- footer -->
<footer class="margin">
    <!--<div class="margin">-->
  <!-- footer rule -->
      <hr>
      <div class="container-fluid">
        <div class="row">
          <div class="container details">
  <!-- footer logos left -->
            <div style="float: left;">
              <div class="icons">
                <a href="whats-new/events/20170331-ehrss-won-hkict-award-2017.html">
                  <img
                    src="https://plus.unsplash.com/premium_photo-1711134826471-437ee57e8455?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D"
                    alt="電子健康紀錄互通系統獲2017香港資訊及通訊科技獎" title="電子健康紀錄互通系統獲2017香港資訊及通訊科技獎" style="height: 60px;
    width: auto;  object-fit: contain;"></a>
                <a href="http://www.info.gov.hk/gia/general/201712/11/P2017121100684.htm" target="_blank"
                  rel="noopener noreferrer">
                  <img
                    src="https://images.unsplash.com/photo-1655199798186-23a85b12c4e4?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&amp;ixid=NHwxMjA3fDA%3D"
                    alt="電子健康紀錄互通系統獲亞太資訊及通訊科技大獎" title="電子健康紀錄互通系統獲亞太資訊及通訊科技大獎" style="height: 60px;
    width: auto; object-fit: contain;"></a>
                <a href="http://www.info.gov.hk/gia/general/201802/20/P2018022000285.htm" target="_blank"
                  rel="noopener noreferrer">
                  <img
                    src="https://images.unsplash.com/photo-1683117927786-f146451082fb?w=500&auto=format&fit=crop&q=60&amp;ixlib=rb-4.1.0&amp;ixid=NHwxMjA3fDA%3D"
                    alt="互通系統獲國際資訊及通訊科技奬項" title="互通系統獲國際資訊及通訊科技奬項"
                    style="height: 60px;  width: auto; object-fit: contain;"></a>
              </div>
            </div>
  <!-- footer logos right -->
            <div style="float: right;">
              <div class="icons">
                <a href="http://www.w3.org/WAI/WCAG2AA-Conformance" target="_blank" rel="noopener noreferrer">
                  <img
                    src="https://images.unsplash.com/photo-1612810806695-30f7a8258391?w=500&auto=format&fit=crop&q=60&amp;ixlib=rb-4.1.0&amp;ixid=NHwxMjA3fDA%3D"
                    alt="符合萬維網聯盟有關無障礙網頁設計指引中2.1AA級別的要求" title="符合萬維網聯盟有關無障礙網頁設計指引中2.1AA級別的要求"
                    style="height: 60px;  width: auto; object-fit: contain;"></a>
                <a href="https://www.ehealth.gov.hk/tc/chatbot/index.html">
                  <img
                    src="https://plus.unsplash.com/premium_photo-1666739387996-2a45b0a5dab7?w=500&auto=format&fit=crop&q=60&amp;ixlib=rb-4.1.0&amp;ixid=NHwxMjA3fDA%3D"
                    alt="醫健通助理 - 健仔" title="醫健通助理 - 健仔" style="height: 60px;  width: auto; object-fit: contain;"></a>
                <a href="https://www.brandhk.gov.hk/zh-hk" target="_blank" rel="noopener noreferrer">
                  <img
                    src="https://images.unsplash.com/photo-1611606063065-ee7946f0787a?w=500&auto=format&fit=crop&q=60&amp;ixlib=rb-4.1.0&amp;ixid=NHwxMjA3fDA%3D"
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
                <script nonce="3saQK8MBAEORJop6">lastmodify();</script>
              </div>
            </div>
          </div>
        </div>
      </div>
    <!--</div>-->
  </footer>
  <!-- footer end -->
</body>
  <!-- body end -->

</html>
