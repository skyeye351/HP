<?php
// セッションの利用を開始
session_start();

// クリックジャッキング対策
header('X-Frame-Options: SAMEORIGIN');

// ワンタイムトークン生成
$toke_byte = openssl_random_pseudo_bytes(16);
$csrf_token = bin2hex($toke_byte);

// トークンをセッションに保存
$_SESSION['csrf_token'] = $csrf_token;
?>

<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="../image/logo.ico" type="image/x-icon">
  <title>お問い合わせ-インフォレックス株式会社</title>
  <link rel="stylesheet" href="../css/header.css">
  <link rel="stylesheet" href="../css/footer.css" type="text/css">
  <link rel="stylesheet" href="../css/bewerbung.css" type="text/css">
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
        <a href="../greeting">ご挨拶</a>
        <a href="../campany">会社情報</a>
        <a href="../introduction">事業紹介</a>
        <a href="../recruit">採用情報</a>
        <a href="../policy">プライバシーポリシー</a>
      </nav>
      <a href="../contact/index.php" class="contact-button active">お問い合わせ</a>
    </div>
    <div class="image-wrapper">
      <img src="../image/img_keshiki7.png" class="image-gazo">
      <div class="rounded-box">お問い合わせ</div>
    </div>
  </header>
  <main>
    <?php
    // 空白を削除
      $affiliation = preg_replace('/[\s　]+/u', '', $_POST['affiliation'] ?? '');
      $email = preg_replace('/[\s　]+/u', '', $_POST['email'] ?? '');

      // POSTで来たデータを受け取る（初回表示時は空）
      $contactType = htmlspecialchars($_POST['contact-type'] ?? '', ENT_QUOTES, 'UTF-8');
      $affiliation = htmlspecialchars($affiliation, ENT_QUOTES, 'UTF-8');
      $name        = htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES, 'UTF-8');
      $furigana    = htmlspecialchars($_POST['furigana'] ?? '', ENT_QUOTES, 'UTF-8');
      $email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
      $title       = htmlspecialchars($_POST['title'] ?? '', ENT_QUOTES, 'UTF-8');
      $content     = htmlspecialchars($_POST['content'] ?? '', ENT_QUOTES, 'UTF-8');
    ?>

    <form class="form-container" action="confirmation_mail.php" method="POST">
      <div class="input-group">
        <label><span class="emphasis">必須</span>お問い合わせ種別</label>
        <select name="contact-type" required>
          <option value="">--選択--</option>
          <option value="お仕事のご依頼について" <?= $contactType === 'お仕事のご依頼について' ? 'selected' : '' ?>>お仕事のご依頼について</option>
          <option value="採用について" <?= $contactType === '採用について' ? 'selected' : '' ?>>採用について</option>
          <option value="その他" <?= $contactType === 'その他' ? 'selected' : '' ?>>その他</option>
        </select>
      </div>

        <div class="input-group">
          <label><span class="optional">任意</span>会社名または学校名</label><br>
          <input type="text" id="affiliation" name="affiliation" placeholder="株式会社○○または○○学校"
          value="<?= $affiliation ?>">
        </div>

      <div class="input-group">
        <label><span class="emphasis">必須</span>氏名</label><br>
        <input type="text" id="name" name="name" required placeholder="山田 太郎" value="<?= $name ?>">
      </div>

      <div class="input-group">
        <label><span class="emphasis">必須</span>ふりがな</label><br>
        <input type="text" id="furigana" name="furigana" required placeholder="やまだ たろう" value="<?= $furigana ?>">
      </div>

      <div class="input-group">
        <label><span class="emphasis">必須</span>メールアドレス</label><br>
        <input type="email" id="mail" name="email" required placeholder="sample@inforex.com" value="<?= $email ?>">
      </div>

      <div class="input-group">
        <label><span class="emphasis">必須</span>件名</label><br>
        <input type="text" id="title" name="title" required placeholder="件名を入力してください" value="<?= $title ?>">
      </div>
      
      <div class="input-group">
        <label><span class="emphasis">必須</span>お問い合わせ内容</label>
        <textarea id="Content" name="content" required placeholder="お問い合わせ内容を入力してください"><?= $content ?></textarea>
      </div>

      <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>" />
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
