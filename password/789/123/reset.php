<?php
require __DIR__ . '/reset-common.php';
if (empty($_SESSION['reset_verified'])) {
    reset_clear_code();
    $_SESSION['reset_error'] = '請先完成驗證碼驗證。';
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password  = (string) ($_POST['password'] ?? '');
    $password2 = (string) ($_POST['password2'] ?? '');

    if (strlen($password) < PASSWORD_MIN_LEN) {
        $error = '新密碼至少要 ' . PASSWORD_MIN_LEN . ' 個字元。';
    } elseif ($password !== $password2) {
        $error = '兩次輸入的新密碼不一樣。';
    } else {
        $username = (string) ($_SESSION['reset_username'] ?? '');
        $email    = (string) ($_SESSION['reset_email'] ?? '');

        if ($username !== '' && $email !== '' && update_password($username, $email, $password)) {
            reset_clear_code();

            header('Location: ../ppap/login.php?reset=1');
            exit;
        }
        header('Location: ../ppap/login.php');
        exit;
    }
}

$username = (string) ($_SESSION['reset_username'] ?? '');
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


    }

    .i a {
      text-decoration: none;
    }

    .j {
      display: flex;
      flex-wrap: nowrap;
      align-items: center;
      margin-inline: 50px;
    }

    .haha {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 16px 30px;
    }

    .haha a {
      color: #021250;
      text-decoration: none;
      white-space: nowrap;
    }

@media (max-width: 768px) {
  .grid-box {
    grid-template-columns: 1fr 1fr !important;
    margin: 0 !important;
    gap: 10px !important;
  }
  .grid-box > div {
    width: 100% !important;
    padding: 10px 8px !important;
    justify-self: start !important;
  }
}

@media (max-width: 992px) {
  .banner-wrap {
    height: auto !important;
  }
  .banner-wrap > div {
    position: static !important;
    width: auto !important;
    inset: auto !important;
    transform: none !important;
    margin: 0 !important;
  }
  .banner-wrap > img {
    height: auto !important;
  }
}

    @media (max-width: 576px) {
      .margin {
        margin-inline: 12px;
      }
      header .top-bt {
        width: auto;
      }
      header input.top-bt {
        flex: 1 1 100%;
        width: 100% !important;
      }
      .details > div,
      .footermenu > div {
        float: none !important;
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
  </style>
</head>

<body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"
          integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu"
          crossorigin="anonymous"></script>
  <header class="sticky-top">
    <hr style="border: 0; border-top: 3px solid #5BC0BE; margin: 0 0 5px; opacity: 1;">
    <div class="container-fluid d-flex flex-wrap justify-content-between align-items-center gap-2 py-2">
        <div class="d-flex align-items-center gap-3">
          <a href="#"><img src="https://plus.unsplash.com/premium_photo-1675808577247-2281dc17147a?w=700&amp;auto=format&amp;fit=crop&amp;q=60&amp;ixlib=rb-4.1.0&amp;ixid=NHwxMjA3fDA%3D" alt="logo" class="d-block" style="height: 48px"></a>
          <a href="#" class="brand-link fs-4"style="color:inherit; text-decoration:none;">原子健康系統</a>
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
          <a href="#" class="white-space: nowrap;"style="color:inherit; text-decoration:none;">什麽是醫健通</a>
          <a href="#" class="white-space: nowrap;"style="color:inherit; text-decoration:none;">你和家人</a>
          <a href="#" class="white-space: nowrap;"style="color:inherit; text-decoration:none;">醫護機構和專業人員</a>
          <a href="#" class="white-space: nowrap;"style="color:inherit; text-decoration:none;">醫健通流動應用程式</a>
          <a href="#" class="white-space: nowrap;"style="color:inherit; text-decoration:none;">最新消息</a>
          <a href="#" class="white-space: nowrap;"style="color:inherit; text-decoration:none;">聯絡我們</a>
        </div>
        <a href="#" class="btn btn-primary text-white"style="color:inherit; text-decoration:none;">立刻登記</a>
      </nav>


  </header>

<div class="margin">

<main class="container">
      <h1 class="mb-4">設定新密碼</h1>
      <p class="lead">
        帳戶 <?php echo htmlspecialchars($username); ?>
      </p>

<?php if ($error !== ''): ?>
      <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

      <form method="post" action="reset.php" style="max-width: 32rem;">
        <div class="mb-3">
          <label for="password" class="form-label">新密碼（至少 <?php echo PASSWORD_MIN_LEN; ?> 個字元）</label>
          <input type="password" class="form-control" id="password" name="password" minlength="<?php echo PASSWORD_MIN_LEN; ?>"
            autocomplete="new-password" required autofocus>
        </div>
        <div class="mb-3">
          <label for="password2" class="form-label">確認新密碼</label>
          <input type="password" class="form-control" id="password2" name="password2" minlength="<?php echo PASSWORD_MIN_LEN; ?>"
            autocomplete="new-password" required>
        </div>
        <p>
          <button type="submit" class="btn btn-primary">確認重設密碼</button>
          <a href="../ppap/login.php" class="btn btn-link">取消並返回登入</a>
        </p>
      </form>
</main>
</div>

<footer class="margin">
    <!--<div class="margin">-->
      <hr>
      <div class="container-fluid">
        <div class="row">
          <div class="container details">
            <div style="float: left;">
              <div class="icons">
                <a href="whats-new/events/20170331-ehrss-won-hkict-award-2017.html">
                  <img
                    src="https://plus.unsplash.com/premium_photo-1711134826471-437ee57e8455?w=500&auto=format&fit=crop&q=60&amp;ixlib=rb-4.1.0&amp;ixid=NHwxMjA3fDA%3D"
                    alt="電子健康紀錄互通系統獲2017香港資訊及通訊科技獎" title="電子健康紀錄互通系統獲2017香港資訊及通訊科技獎" style="height: 60px;
    width: auto;  object-fit: contain;"></a>
                <a href="http://www.info.gov.hk/gia/general/201712/11/P2017121100684.htm" target="_blank"
                  rel="noopener noreferrer">
                  <img
                    src="https://images.unsplash.com/photo-1655199798186-23a85b12c4e4?w=500&auto=format&fit=crop&q=60&amp;ixlib=rb-4.1.0&amp;ixid=NHwxMjA3fDA%3D"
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
    <!--</div>-->
  </footer>
</body>

</html>
