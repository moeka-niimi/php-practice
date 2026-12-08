# php-control-practice

## 概要
COACHTECH 教材 Tutorial 7-2「制御構文 ハンズオン演習」で作成した成果物です。
条件分岐とループ処理を用いて、成績判定プログラムを作成しました。

## 使用技術
- PHP 8.x 

## 学んだこと
- 連想配列での定義のしかた
-　if/elseifで点数に応じた評価をだすこと
-　foreachで統計を集計し、平均点、ごうかっく者数を出す方法

## 動作確認
1. Docker環境を起動
2. ブラウザで `http://localhost:8000/7-2-6_hands-on/practice/grade_calculator.php` にアクセス
3. 5人分の評価・判定と、合格者数（4人）・不合格者数（1人）・平均点（75.6点）が表示されることを確認
4. 確認後、`docker compose down` でコンテナを停止