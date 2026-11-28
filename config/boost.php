<?php

/*
 * Laravel Boost の一般論のうち、機械の検査が止めるもの・ほかの規則と重なるもの・このプロジェクトの決定と食い違うものを外す
 * (一部の行だけ直すものは .ai/guidelines/ の上書き)。
 * Laravel の設定は上の階層のキーごとに既定と合わさるので、ここに書いた 'guidelines' は Boost の既定の 'guidelines' を丸ごと置き換える。
 */
return [

    'guidelines' => [
        // deployments = Laravel Cloud の案内(配備は docs の 設計/公開の配備/README.md)。
        // pint/core = バイナリを直接呼ぶ案内(フォーマットとチェックは .ai/guidelines/intra-deliver.md の composer の script)。
        // php = PHP の書き方の一般論(pint・PHPStan が止めるか、兄弟ファイルの形で足りる)。
        // tests・phpunit/core = テストを足すこと・走らせ方(.ai/rules/general.md)と書き方(.ai/rules/tests.md)。
        // laravel/core = make:・factory・API の一般論(API の形 = foundation の上書き、--no-interaction = .ai/rules/general.md、
        // ほかは兄弟ファイルの形で足りる)。
        // inertia-react/core = skill を有効にする案内(foundation の Skills Activation と重なる)。
        'exclude' => [
            'deployments', 'pint/core', 'php', 'tests', 'phpunit/core', 'laravel/core', 'inertia-react/core',
        ],
    ],
];
