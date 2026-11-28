{{-- Boost の foundation の上書き(元 = vendor/laravel/boost/.ai/foundation.blade.php)。外した節の理由 = config/boost.php の冒頭と同じ。このプロジェクトの決定の行を足した。Boost を上げたら、元に新しい節が足されていないか見比べる。 --}}
@php
/** @var \Laravel\Boost\Install\GuidelineAssist $assist */
@endphp
# Laravel Boost Guidelines

@if (! empty(config('boost.purpose')))
Application purpose: {!! config('boost.purpose') !!}

@endif
@if($assist->hasSkillsEnabled())
## Skills Activation
This project has domain-specific skills available in `**/skills/**`. You MUST activate the relevant skill whenever you work in that domain—don't wait until you're stuck.
@endif

## Conventions
- 兄弟ファイルの形(構造・名前・書き方)に合わせる。兄弟ファイルが規則(Hard Rule・`.ai/rules`・docs)と食い違うときは、多い側でも、そろっていても、規則の側に合わせる(移行中の一覧・ベースラインに載った違反を写さない)。
- 画面と API の形は docs リポジトリの `設計/adr/` の ADR 0002・0003 に従う(状態行が挙げる置換・限定・拡張の ADR を先までたどって含む。含めてたどるのは状態が採用の ADR だけ。状態が提案・置換の ADR は含めず、その先もたどらない)。デモでは公開 API(`/api/v1`・OpenAPI)と MCP を作らず、API 用の Request・Resource も先回りで作らない(ADR 0003)。

## Dependencies
- 依存を足す・変えるのに承認は要らない。足した依存は報告に書く。外部のサービスの採用と有料の依存は、先にユーザーに確かめる。

## Documentation Files
- web に文書のファイルを作るのは、頼まれたときだけ。設計と経緯の文書は web に置かず、docs のリポジトリの規約(docs の README.md)に従って置く。AI の規則(`.ai/`)・skill(`.agents/skills/`・`.claude/skills/`)・README.md は、この行の外。
