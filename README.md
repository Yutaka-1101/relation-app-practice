# relation-app-practice

## 概要

COACHTECH 教材 Tutorial 9-5「リレーション ハンズオン演習」で作成した成果物です。
投稿とコメントの1対多リレーション、投稿とタグの多対多のリレーションを実装しました。

## 使用技術

- PHP 8.x
- Laravel 10.x
- Eloquent ORM（hasMany / belongsTo / belongsToMany）
- MySQL

## 学んだこと

- hasMany,belongsTo による1対多のリレーションの実装
- belongsToMany による多対多のリレーションの実装
- with() を使ったEagar Loading によるN＋1問題の回避
- whereHas() を使ったリレーション先の条件検索

## 動作確認

1. sailを起動
2. migrateを実行
3. Tinkerでテストデータを作成
4. http://localhost/posts にアクセス
5. 投稿一覧、投稿詳細、タグ絞り込みが動作することを確認
