<?php
session_start();

// クリックジャッキング対策
header('X-Frame-Options: SAMEORIGIN');

// ワンタイムトークンの一致を確認
if (!isset($_POST['csrf_token_bewerbung']) || $_POST['csrf_token_bewerbung'] !== $_SESSION['csrf_token_bewerbung']) {
  header("Location: ./index.php");
  exit;
}

// ヘッダーインジェクション対策
function sanitize_header_value($value) {
// 改行を削除
  return str_replace(array("\r", "\n"), '', $value);
}

// ファイル名に使う文字列も除去（改行対策）
function sanitize_filename($filename) {
  return str_replace(array("\r", "\n"), '', $filename);
}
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
    <?php
      error_reporting(0);
      mb_language("Japanese");
      mb_internal_encoding("UTF-8");

      // postデータ取得(先にヘッダー用の値を安全化)
      $raw_name  = sanitize_header_value($_POST['name'] ?? '');
      $raw_email = sanitize_header_value($_POST['email'] ?? '');

      // POSTデータ取得
      $employmentType   = htmlspecialchars($_POST['employment_type'], ENT_QUOTES, 'UTF-8');
      $desiredPosition  = htmlspecialchars($_POST['desired_position'], ENT_QUOTES, 'UTF-8');
      $name             = htmlspecialchars($raw_name , ENT_QUOTES, 'UTF-8');
      $furigana         = htmlspecialchars($_POST['furigana'], ENT_QUOTES, 'UTF-8');
      $phone            = htmlspecialchars($_POST['phone'], ENT_QUOTES, 'UTF-8');
      $email            = htmlspecialchars($raw_email, ENT_QUOTES, 'UTF-8');

      if (empty($email)) {
        header("Location: ./index.php");
        exit;
      }

      // 送信先
      // $to = "kaneduka-keito@inforex.co.jp"; // テスト用（テスト時に適宜指定する）
      $to = "kanri@inforex.co.jp"; // 本番アドレス
      $subject = "【HPより】{$name} さんから採用応募がありました。";

      // 添付ファイル情報
      $resume_path = $_FILES['resume']['tmp_name'] ?? null;
      $resume_name = sanitize_filename($_FILES['resume']['name'] ?? '');
      $jobsheet_path = $_FILES['jobsheet']['tmp_name'] ?? null;
      $jobsheet_name = sanitize_filename($_FILES['jobsheet']['name'] ?? '');

      // 境界文字列を作成
      $boundary = md5(uniqid());

      // 送信元
      $headers = "From: " . mb_encode_mimeheader($name, "UTF-8") . " <{$email}>\r\n";
      $headers .= "Reply-To: {$email}\r\n";
      $headers .= "MIME-Version: 1.0\r\n";
      $headers .= "Content-Type: multipart/mixed; boundary=\"{$boundary}\"\r\n";

      //メール本文
      $body = <<<EOT
      差出人: {$name}（{$furigana}）
      メールアドレス: {$email}
      電話番号: {$phone}

      採用種別: {$employmentType}
      希望職種: {$desiredPosition}

      ----------------------------------------
      このメールはインフォレックス株式会社のウェブサイトの採用応募フォームから送信されたものです。
      EOT;

      // メール本文構築
      $message = "--{$boundary}\r\n";
      $message .= "Content-Type: text/plain; charset=\"UTF-8\"\r\n";
      $message .= "Content-Transfer-Encoding: base64\r\n\r\n";  // 7bitよりbase64推奨
      $message .= base64_encode($body) . "\r\n\r\n";


      $success = true;

      // 添付ファイル：履歴書
      if ($resume_path && is_uploaded_file($resume_path)) {

          // 拡張子が.pdfか？
          $ext = strtolower(pathinfo($resume_name, PATHINFO_EXTENSION));
            if ($ext !== 'pdf') {
            $success = false;
          }

          // MIMEタイプの取得処理(タイプ/サブタイプ)
          $finfo = finfo_open(FILEINFO_MIME_TYPE);
          $mime_type = finfo_file($finfo, $resume_path);
          finfo_close($finfo);

          // (application/pdf)か？
          if ($mime_type !== 'application/pdf') {
            $success = false;
          }

          // ファイルサイズ判定
          if (filesize($resume_path) > 1048576) { // 1MB = 1024 * 1024
            $success = false;
          }


          $file_data = chunk_split(base64_encode(file_get_contents($resume_path)));
          $message .= "--{$boundary}\n";
          $message .= "Content-Type: application/octet-stream; name=\"".mb_encode_mimeheader($resume_name)."\"\n";
          $message .= "Content-Transfer-Encoding: base64\n";
          $message .= "Content-Disposition: attachment; filename=\"".mb_encode_mimeheader($resume_name)."\"\n\n";
          $message .= $file_data . "\n\n";
      }

      // 添付ファイル：職務経歴書
      if ($jobsheet_path && is_uploaded_file($jobsheet_path)) {

          $ext = strtolower(pathinfo($jobsheet_name, PATHINFO_EXTENSION));
            if ($ext !== 'pdf') {
            $success = false;
          }

          // MIMEタイプの取得処理(タイプ/サブタイプ)
          $finfo = finfo_open(FILEINFO_MIME_TYPE);
          $mime_type = finfo_file($finfo, $jobsheet_path);
          finfo_close($finfo);

          // (application/pdf)か？
          if ($mime_type !== 'application/pdf') {
            $success = false;
          }

          // ファイルサイズ判定
          if (filesize($jobsheet_path) > 1048576) { // 1MB = 1024 * 1024
            $success = false;
          }

          $file_data = chunk_split(base64_encode(file_get_contents($jobsheet_path)));
          $message .= "--{$boundary}\n";
          $message .= "Content-Type: application/octet-stream; name=\"".mb_encode_mimeheader($jobsheet_name)."\"\n";
          $message .= "Content-Transfer-Encoding: base64\n";
          $message .= "Content-Disposition: attachment; filename=\"".mb_encode_mimeheader($jobsheet_name)."\"\n\n";
          $message .= $file_data . "\n\n";
      }

      // メール終了
      $message .= "--{$boundary}--";

      // メール送信
      if ($success) {
        $success = mb_send_mail($to, $subject, $message, $headers);
      }

      if ($success) {
        if($employmentType === "新卒の方"){//新卒の時の表示
            echo <<<HTML
              <div class="form-container">
                <h1>以下の内容で送信しました<h1>
                <div class="input-group">
                  <label><span class="emphasis">必須</span>採用種別</label>
                  <input type="text" id="employment_type" name="employment_type" value={$employmentType} readonly>
                </div>

                <div class="input-group">
                  <label><span class="emphasis">必須</span>希望職種</label>
                  <input type="text" name="desired_position" value={$desiredPosition} readonly>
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
                  <label><span class="emphasis">必須</span>電話番号</label><br>
                  <input type="text" name="phone" value={$phone} readonly>
                </div>

                <div class="input-group">
                  <label><span class="emphasis">必須</span>メールアドレス</label><br>
                  <input type="text" name="mail" value={$email} readonly>
                </div>

                <div class="input-group">
                  <label><span class="emphasis">必須</span>履歴書の添付</label><br>
                  <input type="text" name="resume" value={$resume_name} readonly>
                </div>
            </div>
          HTML;
        }else{ //中途の時の表示
          echo <<<HTML
              <div class="form-container">
                <h1>以下の内容で送信しました<h1>
                <div class="input-group">
                  <label><span class="emphasis">必須</span>採用種別</label>
                  <input type="text" id="employment_type" name="employment_type" value={$employmentType} readonly>
                </div>

                <div class="input-group">
                  <label><span class="emphasis">必須</span>希望職種</label>
                  <input type="text" name="desired_position" value={$desiredPosition} readonly>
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
                  <label><span class="emphasis">必須</span>電話番号</label><br>
                  <input type="text" name="phone" value={$phone} readonly>
                </div>

                <div class="input-group">
                  <label><span class="emphasis">必須</span>メールアドレス</label><br>
                  <input type="text" name="mail" value={$email} readonly>
                </div>

                <div class="input-group">
                  <label><span class="emphasis">必須</span>履歴書の添付</label><br>
                  <input type="text" name="resume" value={$resume_name} readonly>
                </div>
              
                <div class="input-group" id="jobsheet-block">
                  <label><span class="emphasis">必須</span>職務経歴書の添付</label><br>
                  <input type="text" name="jobsheet" value={$jobsheet_name} readonly>
                </div>
            </div>
          HTML;
        }
      } else {
        if($employmentType === "新卒の方"){
          echo <<<HTML
              <div class="form-container">
                <h1>送信できませんでした。もう一度送信してください<h1>
                <div class="input-group">
                  <label><span class="emphasis">必須</span>採用種別</label>
                  <input type="text" id="employment_type" name="employment_type" value={$employmentType} readonly>
                </div>

                <div class="input-group">
                  <label><span class="emphasis">必須</span>希望職種</label>
                  <input type="text" name="desired_position" value={$desiredPosition} readonly>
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
                  <label><span class="emphasis">必須</span>電話番号</label><br>
                  <input type="text" name="phone" value={$phone} readonly>
                </div>

                <div class="input-group">
                  <label><span class="emphasis">必須</span>メールアドレス</label><br>
                  <input type="text" name="mail" value={$email} readonly>
                </div>

                <div class="input-group">
                  <label><span class="emphasis">必須</span>履歴書の添付</label><br>
                  <input type="text" name="resume" value={$resume_name} readonly>
                </div>
            </div>
          HTML;
        }else{
          echo <<<HTML
              <div class="form-container">
                <h1>送信できませんでした。もう一度送信してください<h1>
                <div class="input-group">
                  <label><span class="emphasis">必須</span>採用種別</label>
                  <input type="text" id="employment_type" name="employment_type" value={$employmentType} readonly>
                </div>

                <div class="input-group">
                  <label><span class="emphasis">必須</span>希望職種</label>
                  <input type="text" name="desired_position" value={$desiredPosition} readonly>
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
                  <label><span class="emphasis">必須</span>電話番号</label><br>
                  <input type="text" name="phone" value={$phone} readonly>
                </div>

                <div class="input-group">
                  <label><span class="emphasis">必須</span>メールアドレス</label><br>
                  <input type="text" name="mail" value={$email} readonly>
                </div>

                <div class="input-group">
                  <label><span class="emphasis">必須</span>履歴書の添付</label><br>
                  <input type="text" name="resume" value={$resume_name} readonly>
                </div>
              
                <div class="input-group" id="jobsheet-block">
                  <label><span class="emphasis">必須</span>職務経歴書の添付</label><br>
                  <input type="text" name="jobsheet" value={$jobsheet_name} readonly>
                </div>
            </div>
          HTML;
        }
      }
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
  <script src="../javascript/back_to_top.js"></script>
  <button id="backToTop" title="ページの先頭へ">
    <div class="mark-container">
      <div class="line left"></div>
      <div class="line right"></div>
    </div>
  </button>
</body>
</html>