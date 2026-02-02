<?php
// 文字コードをUTF-8で固定
header('Content-Type: text/html; charset=UTF-8');

// フォームからのアクセスかチェック
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'このページには直接アクセスできません。';
    exit;
}

// 必須項目の取得
$name    = isset($_POST['name'])    ? trim($_POST['name'])    : '';
$email   = isset($_POST['email'])   ? trim($_POST['email'])   : '';
$type    = isset($_POST['type'])    ? trim($_POST['type'])    : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

// 任意項目
$company = isset($_POST['company']) ? trim($_POST['company']) : '';
$how     = isset($_POST['how'])     ? trim($_POST['how'])     : '';

// 簡易バリデーション
$errors = [];

if ($name === '') {
    $errors[] = 'お名前が入力されていません。';
}
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'メールアドレスが正しくありません。';
}
if ($type === '') {
    $errors[] = 'ご相談の種類が選択されていません。';
}
if ($message === '') {
    $errors[] = 'ご相談内容が入力されていません。';
}

if (!empty($errors)) {
    // エラーがある場合は簡易表示（本当はHTMLで整えるとより良い）
    echo '<h2>入力内容にエラーがあります</h2>';
    echo '<ul>';
    foreach ($errors as $e) {
        echo '<li>' . htmlspecialchars($e, ENT_QUOTES, 'UTF-8') . '</li>';
    }
    echo '</ul>';
    echo '<p><a href="index.html">戻る</a></p>';
    exit;
}

// CSVファイルのパス（AppService上でも書き込み可能な相対パス）
$csvFile = __DIR__ . '/inquiry.csv';

// 追記モードで開く
$isNewFile = !file_exists($csvFile);
$fp = fopen($csvFile, 'a');

if ($fp === false) {
    echo 'お問い合わせの保存に失敗しました。';
    exit;
}

// 新規作成時はヘッダー行を書き込む
if ($isNewFile) {
    $header = ['日時', '名前', '会社名', 'メールアドレス', '相談種別', '相談内容', 'きっかけ'];
    fputcsv($fp, $header);
}

// 保存するデータ
$now = date('Y-m-d H:i:s');
$data = [
    $now,
    $name,
    $company,
    $email,
    $type,
    $message,
    $how
];

// CSVに書き込み（UTF-8のままでOK）
fputcsv($fp, $data);
fclose($fp);

// 完了画面（シンプル版）
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>お問い合わせ完了 | 株式会社Jecコンサルティング</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body style="font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;">
  <div style="max-width: 640px; margin: 40px auto; padding: 24px; border: 1px solid #ddd; border-radius: 12px;">
    <h1>お問い合わせありがとうございました。</h1>
    <p>お問い合わせ内容を受け付けました。通常、2営業日以内にご連絡いたします。</p>
    <p><a href="index.html">トップページに戻る</a></p>
  </div>
</body>
</html>
