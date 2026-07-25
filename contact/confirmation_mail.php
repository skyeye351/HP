<?php
session_start();

// クリックジャッキング対策
header('X-Frame-Options: SAMEORIGIN');

// ワンタイムトークンの一致を確認
if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
  header("Location: ./index.php");
  exit;
}

$csrf_token = $_POST['csrf_token'];

// ヘッダーインジェクション対策
function sanitize_header_value($value) {
    return str_replace(array("\r", "\n"), '', $value);
}
// 空白削除
$affiliation = preg_replace('/[\s　]+/u', '', $_POST['affiliation'] ?? '');
$email = preg_replace('/[\s　]+/u', '', $_POST['email'] ?? '');
?>

<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="robots" content="noindex">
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
      error_reporting(0);
      mb_language("Japanese");
      mb_internal_encoding("UTF-8");

      // 改行除去（ヘッダー用）
      $raw_name  = sanitize_header_value($_POST['name'] ?? '');
      $raw_email = sanitize_header_value($_POST['email'] ?? '');

      // POSTデータ取得
      $contactType = htmlspecialchars($_POST['contact-type'], ENT_QUOTES, 'UTF-8');
      $name = htmlspecialchars($raw_name , ENT_QUOTES, 'UTF-8');
      $furigana = htmlspecialchars($_POST['furigana'], ENT_QUOTES, 'UTF-8');
      $email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');

      if (empty($email)) {
        header("Location: ./"); // ← これが自動遷移の命令
        exit; // 処理を止める（これ重要）
      }

      $title = htmlspecialchars($_POST['title'], ENT_QUOTES, 'UTF-8');
      $content = htmlspecialchars($_POST['content'], ENT_QUOTES, 'UTF-8');
      // $content = mb_convert_kana($content, "KV"); // ← 半角カナ → 全角カナに変換
      $affiliation = htmlspecialchars($affiliation, ENT_QUOTES, 'UTF-8');

      // 所属が未記入用
      if (empty($affiliation)) {
        $affiliation = '　';
      }

      echo <<<HTML
        <div class="form-container">
            <h1>以下の内容で送信します</h1>
            <div class="input-group">
              <label><span class="emphasis">必須</span>お問い合わせ種別</label>
              <input type="text" name="contact-type" value={$contactType} readonly>
            </div>

            <div class="input-group">
              <label><span class="optional">任意</span>会社名または学校名</label><br>
              <input type="text" id="affiliation" name="affiliation" value={$affiliation} readonly>
            </div>

            <div class="input-group">
              <label><span class="emphasis">必須</span>氏名</label><br>
              <input type="text" name="name" value={$name} readonly>
            </div>

            <div class="input-group">
              <label><span class="emphasis">必須</span>ふりがな</label><br>
              <input type="text" name="furigana" value={$furigana} readonly>
            </div>

            <div class="input-group">
              <label><span class="emphasis">必須</span>メールアドレス</label><br>
              <input type="text" name="mail" value={$email} readonly>
            </div>

            <div class="input-group">
              <label><span class="emphasis">必須</span>件名</label><br>
              <input type="text" name="title" value={$title} readonly>
            </div>
            
            <div class="input-group">
              <label><span class="emphasis">必須</span>お問い合わせ内容</label>
              <textarea id="Content" name="content" readonly>{$content}</textarea>
            </div>

            <!-- <button type="button" onclick="history.back();">修正する</button> -->

            <!-- 修正ボタンが押されたら保持情報をindex.phpに渡す -->
            <form action="index.php" method="POST" style="display:inline; margin: 20px;">
                <input type="hidden" name="contact-type" value="{$contactType}">
                <input type="hidden" name="affiliation"   value="{$affiliation}">
                <input type="hidden" name="name"          value="{$name}">
                <input type="hidden" name="furigana"      value="{$furigana}">
                <input type="hidden" name="email"         value="{$email}">
                <input type="hidden" name="title"         value="{$title}">
                <input type="hidden" name="content"       value="{$content}">
                <input type="hidden" name="csrf_token" value="{$csrf_token}">
                <button type="submit" style="background-color: #808080; box-shadow: 0 7px 0 #666666;">修正する</button>
            </form>

            <!-- 送信ボタンが押されたら保持情報をcontact_mail.phpに渡す。 -->
            <form action="contact_mail.php" method="POST" style="display:inline; margin: 20px;">
                <input type="hidden" name="contact-type" value="{$contactType}">
                <input type="hidden" name="affiliation"   value="{$affiliation}">
                <input type="hidden" name="name"          value="{$name}">
                <input type="hidden" name="furigana"      value="{$furigana}">
                <input type="hidden" name="email"         value="{$email}">
                <input type="hidden" name="title"         value="{$title}">
                <input type="hidden" name="content"       value="{$content}">
                <input type="hidden" name="csrf_token" value="{$csrf_token}">
                <button type="submit">送信する</button>
            </form>
        </div>
        HTML;
    ?>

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
<button id="backToTop" title="ページの先頭へ">
  <div class="mark-container">
      <div class="line left"></div>
      <div class="line right"></div>
    </div>
</button>
</body>
</html>