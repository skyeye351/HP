<?php
// セッションの利用を開始
session_start();

// クリックジャッキング対策
header('X-Frame-Options: SAMEORIGIN');

// ワンタイムトークン生成
$toke_byte = openssl_random_pseudo_bytes(16);
$csrf_token = bin2hex($toke_byte);

// トークンをセッションに保存(キー：バリュー)
$_SESSION['csrf_token_bewerbung'] = $csrf_token;
?>

<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="../image/logo.ico" type="image/x-icon">
  <title>採用情報-インフォレックス株式会社</title>
  <link rel="stylesheet" href="../css/header.css">
  <link rel="stylesheet" href="../css/footer.css" type="text/css">
  <link rel="stylesheet" href="../css/bewerbung.css" type="text/css">
  <script src="../javascript/form.js" defer></script>
</head>

<body>
  <header class="top-header">
    <div class="info-bar">
      <div class="info-companys">
        <a href="../">
            <img src="../image/logo.jpg" alt="ロゴ" class="logo">
        </a>
        <span class="header-company-name">インフォレックス</span>
      </div>
      <!-- ハンバーガメニュー -->
      <input type="checkbox" class="header-menu-btn" id="header-menu-btn">
      <label for="header-menu-btn" class="header-menu-icon"><span class="navicon"></span></label>

      <ul class="header-menu">
        <li class="top"><a href="../">ホーム</a></li>
        <li><a href="../greeting">ご挨拶</a></li>
        <li><a href="../campany">会社情報</a></li>
        <li><a href="../introduction">事業紹介</a></li>
        <li><a href="../recruit">採用情報</a></li>
        <li><a href="../policy">プライバシーポリシー</a></li>
        <li><a href="../contact/index.php">お問い合わせ</a></li>
        <li><a href="../bewerbung/index.php">採用応募</a></li>
      </ul>  
    </div>

    <!-- 通常メニュー -->
    <div class="main-bar">
      <nav class="main-nav">
        <a href="../">ホーム</a>
        <a href="../greeting/">ご挨拶</a>
        <a href="../campany">会社情報</a>
        <a href="../introduction">事業紹介</a>
        <a href="../recruit">採用情報</a>
        <a href="../policy">プライバシーポリシー</a>
      </nav>
      <a href="../contact/index.php" class="contact-button">お問い合わせ</a>
    </div>
    <div class="image-wrapper">
      <img src="../image/img_keshiki7.png" class="image-gazo">
      <div class="rounded-box">エントリー</div>
    </div>
  </header>

  <main>
    <form class="form-container" action="bewerbung.php" method="post" enctype="multipart/form-data">
      <div class="input-group">
        <label><span class="emphasis">必須</span>採用種別</label>
        <select name="employment_type" required>
          <option value="">--選択--</option>
          <option value="中途の方">中途の方</option>
          <option value="新卒の方">新卒の方</option>
        </select>
      </div>

      <div class="input-group">
        <label><span class="emphasis">必須</span>希望職種</label>
        <select name="desired_position" id="employment_type" required>
          <option value="">--選択--</option>
          <option value="システムエンジニア">システムエンジニア</option>
          <option value="インフラエンジニア">インフラエンジニア</option>
        </select>
      </div>

      <div class="input-group">
        <label><span class="emphasis">必須</span>氏名</label><br>
        <input type="text" id="name" name="name" required placeholder="山田 太郎">
      </div>

      <div class="input-group">
        <label><span class="emphasis">必須</span>ふりがな</label><br>
        <input type="text" id="furigana" name="furigana" required placeholder="やまだ たろう">
      </div>

      <div class="input-group">
        <label><span class="emphasis">必須</span>電話番号</label><br>
        <input type="tel" id="phone" name="phone" required placeholder="000-0000-0000">
      </div>

      <div class="input-group">
        <label><span class="emphasis">必須</span>メールアドレス</label><br>
        <input type="email" id="mail" name="email" required placeholder="sample@inforex.com">
      </div>
      
      <div class="input-group">
        <label><span class="emphasis">必須</span>履歴書の添付</label><br>
        <input type="file" id="resume" name="resume" accept=".pdf" required>
        <p>※ 例）氏名_履歴書（pdfのみ可）で添付してください</p>
      </div>

      <div class="input-group" id="jobsheet-block">
        <label><span class="emphasis">必須</span>職務経歴書の添付</label><br>
        <input type="file" id="jobsheet" name="jobsheet" accept=".pdf" required>
        <p>※ 例）氏名_職務経歴書（pdfのみ可）で添付してください</p>
      </div>
      <input type="hidden" name="csrf_token_bewerbung" value="<?php echo $csrf_token; ?>" />
      <button type="submit">送信</button>
    </form>
  </main>

  <footer>
    <div class="footer-list">
        <ul class="menu">
            <li><a href="../">ホーム</a></li>
            <li><a href="../campany">会社概要</a></li>
            <li><a href="../introduction">事業紹介</a></li>
            <li><a href="../recruit">採用情報</a></li>
            <li><a href="../policy">プライバシーポリシー</a></li>
            <li><a href="../contact/index.php">お問い合わせ</a></li>
            <li><a href="../bewerbung/index.php">採用応募</a></li>
        </ul>
    </div>
    <div class="footer-info">
        <p class="footer-company-name">インフォレックス株式会社</p>
        <address>
        〒950-0087 新潟県新潟市中央区東大通2-5-1<br>
        カープ新潟ビル 10階<br>
        <a href="tel:025-212-2140" class="tel">TEL：025-212-2140</a> / FAX：025-212-2141
        </address>
    </div>
</footer>
<script src="../javascript/back_to_top.js"></script>
<button id="backToTop" title="ページの先頭へ">
  <div class="mark-container">
      <div class="line left"></div>
      <div class="line right"></div>
  </div>
</button>
</body>
</html>
